<?php

class AdminController {
    private $db;

    public function __construct() {
        requireAdmin();
        $this->db = Database::getInstance()->getConnection();
    }

    public function dashboard() {
        $settings = getSettings();
        $totalBarbers = $this->db->query("SELECT COUNT(*) as cnt FROM barbers WHERE active=1")->fetch()['cnt'];
        $totalToday = $this->db->query("SELECT COUNT(*) as cnt FROM appointments WHERE appointment_date = date('now') AND status != 'cancelled'")->fetch()['cnt'];
        $totalMonth = $this->db->query("SELECT COUNT(*) as cnt FROM appointments WHERE strftime('%Y-%m', appointment_date) = strftime('%Y-%m', 'now') AND status != 'cancelled'")->fetch()['cnt'];
        $revenueMonth = $this->db->query("SELECT COALESCE(SUM(price),0) as total FROM appointments WHERE strftime('%Y-%m', appointment_date) = strftime('%Y-%m', 'now') AND status = 'completed'")->fetch()['total'];

        $upcomingStmt = $this->db->query("SELECT a.*, b.name as barber_name, s.name as service_name FROM appointments a JOIN barbers b ON a.barber_id = b.id JOIN services s ON a.service_id = s.id WHERE a.appointment_date >= date('now') AND a.status != 'cancelled' ORDER BY a.appointment_date, a.appointment_time LIMIT 10");
        $upcomingAppointments = $upcomingStmt->fetchAll();

        $barberStats = $this->db->query("SELECT b.name, COUNT(a.id) as total, COALESCE(SUM(CASE WHEN a.status='completed' THEN a.price ELSE 0 END),0) as revenue FROM barbers b LEFT JOIN appointments a ON b.id = a.barber_id AND strftime('%Y-%m', a.appointment_date) = strftime('%Y-%m', 'now') GROUP BY b.id ORDER BY revenue DESC")->fetchAll();

        $flash = getFlash();
        include __DIR__ . '/../views/admin/dashboard.php';
    }

    // BARBERS
    public function barbers() {
        $settings = getSettings();
        $barbers = $this->db->query("SELECT b.*, u.email, u.active as user_active FROM barbers b JOIN users u ON b.user_id = u.id ORDER BY b.name")->fetchAll();
        $flash = getFlash();
        include __DIR__ . '/../views/admin/barbers.php';
    }

    public function barberCreate() {
        $settings = getSettings();
        $services = $this->db->query("SELECT * FROM services WHERE active=1 ORDER BY name")->fetchAll();
        $flash = getFlash();
        include __DIR__ . '/../views/admin/barber_form.php';
    }

    public function barberStore() {
        verifyCsrf();
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $bio = sanitize($_POST['bio'] ?? '');

        if (empty($name) || empty($email) || empty($password)) {
            flash('error', 'Preencha todos os campos obrigatórios.');
            redirect('/admin/barbers/create');
        }

        $check = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            flash('error', 'Email já cadastrado.');
            redirect('/admin/barbers/create');
        }

        $photo = null;
        if (!empty($_FILES['photo']['name'])) {
            $photo = uploadPhoto($_FILES['photo'], 'barbers');
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'barber')");
        $stmt->execute([$name, $email, $hash]);
        $userId = $this->db->lastInsertId();

        $stmt2 = $this->db->prepare("INSERT INTO barbers (user_id, name, bio, photo) VALUES (?, ?, ?, ?)");
        $stmt2->execute([$userId, $name, $bio, $photo]);
        $barberId = $this->db->lastInsertId();

        if (!empty($_POST['services'])) {
            foreach ($_POST['services'] as $sid) {
                $customPrice = isset($_POST['custom_price'][$sid]) && $_POST['custom_price'][$sid] !== '' ? (float)$_POST['custom_price'][$sid] : null;
                $stmt3 = $this->db->prepare("INSERT OR IGNORE INTO barber_services (barber_id, service_id, custom_price) VALUES (?, ?, ?)");
                $stmt3->execute([$barberId, $sid, $customPrice]);
            }
        }

        flash('success', 'Barbeiro criado com sucesso!');
        redirect('/admin/barbers');
    }

    public function barberEdit($id) {
        $settings = getSettings();
        $stmt = $this->db->prepare("SELECT b.*, u.email, u.active as user_active FROM barbers b JOIN users u ON b.user_id = u.id WHERE b.id = ?");
        $stmt->execute([$id]);
        $barber = $stmt->fetch();
        if (!$barber) { flash('error', 'Barbeiro não encontrado.'); redirect('/admin/barbers'); }

        $services = $this->db->query("SELECT * FROM services WHERE active=1 ORDER BY name")->fetchAll();
        $barberServices = $this->db->prepare("SELECT service_id, custom_price FROM barber_services WHERE barber_id = ?");
        $barberServices->execute([$id]);
        $assignedServices = [];
        foreach ($barberServices->fetchAll() as $bs) {
            $assignedServices[$bs['service_id']] = $bs['custom_price'];
        }

        $flash = getFlash();
        include __DIR__ . '/../views/admin/barber_form.php';
    }

    public function barberUpdate($id) {
        verifyCsrf();
        $stmt = $this->db->prepare("SELECT b.*, u.id as uid FROM barbers b JOIN users u ON b.user_id = u.id WHERE b.id = ?");
        $stmt->execute([$id]);
        $barber = $stmt->fetch();
        if (!$barber) { flash('error', 'Barbeiro não encontrado.'); redirect('/admin/barbers'); }

        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $bio = sanitize($_POST['bio'] ?? '');
        $active = isset($_POST['active']) ? 1 : 0;

        $photo = $barber['photo'];
        if (!empty($_FILES['photo']['name'])) {
            $newPhoto = uploadPhoto($_FILES['photo'], 'barbers');
            if ($newPhoto) $photo = $newPhoto;
        }

        $this->db->prepare("UPDATE barbers SET name=?, bio=?, photo=?, active=? WHERE id=?")->execute([$name, $bio, $photo, $active, $id]);
        $this->db->prepare("UPDATE users SET name=?, email=?, active=? WHERE id=?")->execute([$name, $email, $active, $barber['uid']]);

        if (!empty($_POST['password'])) {
            $hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $this->db->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hash, $barber['uid']]);
        }

        $this->db->prepare("DELETE FROM barber_services WHERE barber_id=?")->execute([$id]);
        if (!empty($_POST['services'])) {
            foreach ($_POST['services'] as $sid) {
                $customPrice = isset($_POST['custom_price'][$sid]) && $_POST['custom_price'][$sid] !== '' ? (float)$_POST['custom_price'][$sid] : null;
                $this->db->prepare("INSERT OR IGNORE INTO barber_services (barber_id, service_id, custom_price) VALUES (?, ?, ?)")->execute([$id, $sid, $customPrice]);
            }
        }

        flash('success', 'Barbeiro atualizado com sucesso!');
        redirect('/admin/barbers');
    }

    public function barberDelete($id) {
        verifyCsrf();
        $stmt = $this->db->prepare("SELECT user_id FROM barbers WHERE id=?");
        $stmt->execute([$id]);
        $barber = $stmt->fetch();
        if ($barber) {
            $this->db->prepare("DELETE FROM users WHERE id=?")->execute([$barber['user_id']]);
        }
        flash('success', 'Barbeiro removido.');
        redirect('/admin/barbers');
    }

    // SERVICES
    public function services() {
        $settings = getSettings();
        $services = $this->db->query("SELECT * FROM services ORDER BY name")->fetchAll();
        $flash = getFlash();
        include __DIR__ . '/../views/admin/services.php';
    }

    public function serviceCreate() {
        $settings = getSettings();
        $flash = getFlash();
        include __DIR__ . '/../views/admin/service_form.php';
    }

    public function serviceStore() {
        verifyCsrf();
        $name = sanitize($_POST['name'] ?? '');
        $desc = sanitize($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $duration = (int)($_POST['duration'] ?? 30);

        if (empty($name)) { flash('error', 'Nome obrigatório.'); redirect('/admin/services/create'); }

        $this->db->prepare("INSERT INTO services (name, description, price, duration) VALUES (?,?,?,?)")->execute([$name, $desc, $price, $duration]);
        flash('success', 'Serviço criado com sucesso!');
        redirect('/admin/services');
    }

    public function serviceEdit($id) {
        $settings = getSettings();
        $stmt = $this->db->prepare("SELECT * FROM services WHERE id=?");
        $stmt->execute([$id]);
        $service = $stmt->fetch();
        if (!$service) { flash('error', 'Serviço não encontrado.'); redirect('/admin/services'); }
        $flash = getFlash();
        include __DIR__ . '/../views/admin/service_form.php';
    }

    public function serviceUpdate($id) {
        verifyCsrf();
        $name = sanitize($_POST['name'] ?? '');
        $desc = sanitize($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $duration = (int)($_POST['duration'] ?? 30);
        $active = isset($_POST['active']) ? 1 : 0;
        $this->db->prepare("UPDATE services SET name=?,description=?,price=?,duration=?,active=? WHERE id=?")->execute([$name,$desc,$price,$duration,$active,$id]);
        flash('success', 'Serviço atualizado!');
        redirect('/admin/services');
    }

    public function serviceDelete($id) {
        verifyCsrf();
        $this->db->prepare("DELETE FROM services WHERE id=?")->execute([$id]);
        flash('success', 'Serviço removido.');
        redirect('/admin/services');
    }

    // APPOINTMENTS
    public function appointments() {
        $settings = getSettings();
        $barberFilter = sanitize($_GET['barber'] ?? '');
        $dateFilter = sanitize($_GET['date'] ?? '');
        $statusFilter = sanitize($_GET['status'] ?? '');

        $where = ['1=1'];
        $params = [];
        if ($barberFilter) { $where[] = 'a.barber_id = ?'; $params[] = $barberFilter; }
        if ($dateFilter) { $where[] = 'a.appointment_date = ?'; $params[] = $dateFilter; }
        if ($statusFilter) { $where[] = 'a.status = ?'; $params[] = $statusFilter; }

        $sql = "SELECT a.*, b.name as barber_name, s.name as service_name FROM appointments a JOIN barbers b ON a.barber_id=b.id JOIN services s ON a.service_id=s.id WHERE " . implode(' AND ', $where) . " ORDER BY a.appointment_date DESC, a.appointment_time DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $appointments = $stmt->fetchAll();

        $barbers = $this->db->query("SELECT * FROM barbers WHERE active=1 ORDER BY name")->fetchAll();
        $flash = getFlash();
        include __DIR__ . '/../views/admin/appointments.php';
    }

    public function appointmentUpdateStatus($id) {
        verifyCsrf();
        $status = sanitize($_POST['status'] ?? '');
        $allowed = ['pending','confirmed','completed','cancelled'];
        if (in_array($status, $allowed)) {
            $this->db->prepare("UPDATE appointments SET status=? WHERE id=?")->execute([$status, $id]);
            flash('success', 'Status atualizado!');
        }
        redirect('/admin/appointments');
    }

    // SETTINGS
    public function settings() {
        $settings = getSettings();
        $flash = getFlash();
        include __DIR__ . '/../views/admin/settings.php';
    }

    public function settingsUpdate() {
        verifyCsrf();
        $shopName = sanitize($_POST['shop_name'] ?? '');
        $openTime = sanitize($_POST['open_time'] ?? '09:00');
        $closeTime = sanitize($_POST['close_time'] ?? '19:00');
        $slotDuration = (int)($_POST['slot_duration'] ?? 30);
        $openDays = isset($_POST['open_days']) ? implode(',', array_map('intval', $_POST['open_days'])) : '';
        $address = sanitize($_POST['address'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');

        $this->db->prepare("UPDATE settings SET shop_name=?,open_time=?,close_time=?,slot_duration=?,open_days=?,address=?,phone=?,updated_at=CURRENT_TIMESTAMP WHERE id=1")->execute([$shopName,$openTime,$closeTime,$slotDuration,$openDays,$address,$phone]);
        flash('success', 'Configurações salvas!');
        redirect('/admin/settings');
    }
}
