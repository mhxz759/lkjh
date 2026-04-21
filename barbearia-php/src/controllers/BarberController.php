<?php

class BarberController {
    private $db;
    private $barberId;

    public function __construct() {
        requireBarber();
        $this->db = Database::getInstance()->getConnection();
        $this->barberId = $_SESSION['barber_id'] ?? null;
        if (!$this->barberId) {
            $stmt = $this->db->prepare("SELECT id FROM barbers WHERE user_id=?");
            $stmt->execute([$_SESSION['user_id']]);
            $b = $stmt->fetch();
            if ($b) {
                $_SESSION['barber_id'] = $b['id'];
                $this->barberId = $b['id'];
            } else {
                flash('error', 'Perfil de barbeiro não encontrado.');
                redirect('/login');
            }
        }
    }

    public function dashboard() {
        $settings = getSettings();
        $today = date('Y-m-d');

        $todayApps = $this->db->prepare("SELECT a.*, s.name as service_name FROM appointments a JOIN services s ON a.service_id=s.id WHERE a.barber_id=? AND a.appointment_date=? AND a.status!='cancelled' ORDER BY a.appointment_time");
        $todayApps->execute([$this->barberId, $today]);
        $todayAppointments = $todayApps->fetchAll();

        $totalMonth = $this->db->prepare("SELECT COUNT(*) as cnt FROM appointments WHERE barber_id=? AND strftime('%Y-%m', appointment_date) = strftime('%Y-%m', 'now') AND status!='cancelled'");
        $totalMonth->execute([$this->barberId]);
        $totalMonthCount = $totalMonth->fetch()['cnt'];

        $revenueMonth = $this->db->prepare("SELECT COALESCE(SUM(price),0) as total FROM appointments WHERE barber_id=? AND strftime('%Y-%m', appointment_date) = strftime('%Y-%m', 'now') AND status='completed'");
        $revenueMonth->execute([$this->barberId]);
        $revenueMonthTotal = $revenueMonth->fetch()['total'];

        $unreadNotifications = $this->getUnreadNotifications();
        $flash = getFlash();
        include __DIR__ . '/../views/barber/dashboard.php';
    }

    public function appointments() {
        $settings = getSettings();
        $dateFilter = sanitize($_GET['date'] ?? '');
        $statusFilter = sanitize($_GET['status'] ?? '');

        $where = ['a.barber_id = ?'];
        $params = [$this->barberId];
        if ($dateFilter) { $where[] = 'a.appointment_date = ?'; $params[] = $dateFilter; }
        if ($statusFilter) { $where[] = 'a.status = ?'; $params[] = $statusFilter; }

        $sql = "SELECT a.*, s.name as service_name FROM appointments a JOIN services s ON a.service_id=s.id WHERE " . implode(' AND ', $where) . " ORDER BY a.appointment_date DESC, a.appointment_time DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $appointments = $stmt->fetchAll();

        $flash = getFlash();
        $unreadNotifications = $this->getUnreadNotifications();
        include __DIR__ . '/../views/barber/appointments.php';
    }

    public function updateStatus($id) {
        verifyCsrf();
        $status = sanitize($_POST['status'] ?? '');
        $allowed = ['pending','confirmed','completed','cancelled'];
        if (in_array($status, $allowed)) {
            $this->db->prepare("UPDATE appointments SET status=? WHERE id=? AND barber_id=?")->execute([$status,$id,$this->barberId]);
            flash('success', 'Status atualizado!');
        }
        redirect('/barber/appointments');
    }

    public function services() {
        $settings = getSettings();
        $services = $this->db->query("SELECT * FROM services WHERE active=1 ORDER BY name")->fetchAll();
        $stmt     = $this->db->prepare("SELECT service_id, custom_price FROM barber_services WHERE barber_id=?");
        $stmt->execute([$this->barberId]);
        $assignedServices = [];
        foreach ($stmt->fetchAll() as $bs) {
            $assignedServices[$bs['service_id']] = $bs['custom_price'];
        }
        $flash                = getFlash();
        $unreadNotifications  = $this->getUnreadNotifications();
        include __DIR__ . '/../views/barber/services.php';
    }

    public function servicesUpdate() {
        verifyCsrf();
        $this->db->prepare("DELETE FROM barber_services WHERE barber_id=?")->execute([$this->barberId]);
        if (!empty($_POST['services'])) {
            foreach ($_POST['services'] as $sid) {
                $sid = (int)$sid;
                $cp  = isset($_POST['custom_price'][$sid]) && $_POST['custom_price'][$sid] !== ''
                    ? (float)$_POST['custom_price'][$sid]
                    : null;
                $this->db->prepare("INSERT OR IGNORE INTO barber_services (barber_id, service_id, custom_price) VALUES (?,?,?)")
                    ->execute([$this->barberId, $sid, $cp]);
            }
        }
        flash('success', 'Serviços e preços salvos com sucesso!');
        redirect('/barber/services');
    }

    public function profile() {
        $settings = getSettings();
        $stmt = $this->db->prepare("SELECT b.*, u.email FROM barbers b JOIN users u ON b.user_id=u.id WHERE b.id=?");
        $stmt->execute([$this->barberId]);
        $barber = $stmt->fetch();

        $services = $this->db->query("SELECT * FROM services WHERE active=1 ORDER BY name")->fetchAll();
        $barberServices = $this->db->prepare("SELECT service_id, custom_price FROM barber_services WHERE barber_id=?");
        $barberServices->execute([$this->barberId]);
        $assignedServices = [];
        foreach ($barberServices->fetchAll() as $bs) {
            $assignedServices[$bs['service_id']] = $bs['custom_price'];
        }

        $flash = getFlash();
        $unreadNotifications = $this->getUnreadNotifications();
        include __DIR__ . '/../views/barber/profile.php';
    }

    public function profileUpdate() {
        verifyCsrf();
        $bio = sanitize($_POST['bio'] ?? '');

        $stmt = $this->db->prepare("SELECT b.*, u.id as uid FROM barbers b JOIN users u ON b.user_id=u.id WHERE b.id=?");
        $stmt->execute([$this->barberId]);
        $barber = $stmt->fetch();

        $photo = $barber['photo'];
        if (!empty($_FILES['photo']['name'])) {
            $newPhoto = uploadPhoto($_FILES['photo'], 'barbers');
            if ($newPhoto) $photo = $newPhoto;
        }

        $this->db->prepare("UPDATE barbers SET bio=?, photo=? WHERE id=?")->execute([$bio, $photo, $this->barberId]);

        if (!empty($_POST['password'])) {
            $hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $this->db->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hash, $barber['uid']]);
        }

        $this->db->prepare("DELETE FROM barber_services WHERE barber_id=?")->execute([$this->barberId]);
        if (!empty($_POST['services'])) {
            foreach ($_POST['services'] as $sid) {
                $customPrice = isset($_POST['custom_price'][$sid]) && $_POST['custom_price'][$sid] !== '' ? (float)$_POST['custom_price'][$sid] : null;
                $this->db->prepare("INSERT OR IGNORE INTO barber_services (barber_id, service_id, custom_price) VALUES (?,?,?)")->execute([$this->barberId, $sid, $customPrice]);
            }
        }

        flash('success', 'Perfil atualizado!');
        redirect('/barber/profile');
    }

    public function notifications() {
        $settings = getSettings();
        $stmt = $this->db->prepare("SELECT n.*, a.client_name, a.client_phone, a.appointment_date, a.appointment_time, s.name as service_name, a.price FROM notifications n JOIN appointments a ON n.appointment_id=a.id JOIN services s ON a.service_id=s.id WHERE n.barber_id=? ORDER BY n.created_at DESC LIMIT 50");
        $stmt->execute([$this->barberId]);
        $notifications = $stmt->fetchAll();

        $this->db->prepare("UPDATE notifications SET read_at=CURRENT_TIMESTAMP WHERE barber_id=? AND read_at IS NULL")->execute([$this->barberId]);

        $unreadNotifications = [];
        include __DIR__ . '/../views/barber/notifications.php';
    }

    public function getNotificationsJson() {
        header('Content-Type: application/json');
        $stmt = $this->db->prepare("SELECT n.*, a.client_name, a.appointment_date, a.appointment_time, s.name as service_name FROM notifications n JOIN appointments a ON n.appointment_id=a.id JOIN services s ON a.service_id=s.id WHERE n.barber_id=? AND n.read_at IS NULL ORDER BY n.created_at DESC LIMIT 10");
        $stmt->execute([$this->barberId]);
        $notifications = $stmt->fetchAll();
        echo json_encode(['notifications' => $notifications, 'count' => count($notifications)]);
        exit;
    }

    private function getUnreadNotifications() {
        $stmt = $this->db->prepare("SELECT COUNT(*) as cnt FROM notifications WHERE barber_id=? AND read_at IS NULL");
        $stmt->execute([$this->barberId]);
        return $stmt->fetch()['cnt'];
    }
}
