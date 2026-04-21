<?php

class ClientController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function home() {
        $settings = getSettings();
        $barbers = $this->db->query("SELECT b.*, u.email FROM barbers b JOIN users u ON b.user_id=u.id WHERE b.active=1 ORDER BY b.name")->fetchAll();
        foreach ($barbers as &$barber) {
            $stmt = $this->db->prepare("SELECT s.*, COALESCE(bs.custom_price, s.price) as final_price FROM services s JOIN barber_services bs ON s.id=bs.service_id WHERE bs.barber_id=? AND s.active=1 ORDER BY s.name");
            $stmt->execute([$barber['id']]);
            $barber['services'] = $stmt->fetchAll();
        }
        $flash = getFlash();
        include __DIR__ . '/../views/client/home.php';
    }

    public function getAvailableSlots() {
        header('Content-Type: application/json');
        $barberId = (int)($_GET['barber_id'] ?? 0);
        $serviceId = (int)($_GET['service_id'] ?? 0);
        $date = sanitize($_GET['date'] ?? '');

        if (!$barberId || !$date) {
            echo json_encode(['slots' => []]);
            exit;
        }

        $settings = getSettings();
        $openDays = explode(',', $settings['open_days']);
        $dayOfWeek = (int)date('w', strtotime($date));

        if (!in_array($dayOfWeek, $openDays)) {
            echo json_encode(['slots' => [], 'message' => 'Barbearia fechada neste dia.']);
            exit;
        }

        if ($date < date('Y-m-d')) {
            echo json_encode(['slots' => [], 'message' => 'Data no passado.']);
            exit;
        }

        $allSlots = generateTimeSlots($settings['open_time'], $settings['close_time'], $settings['slot_duration']);

        $bookedStmt = $this->db->prepare("SELECT appointment_time FROM appointments WHERE barber_id=? AND appointment_date=? AND status!='cancelled'");
        $bookedStmt->execute([$barberId, $date]);
        $bookedTimes = array_column($bookedStmt->fetchAll(), 'appointment_time');

        $availableSlots = [];
        $isToday = ($date === date('Y-m-d'));
        // Adiciona buffer de 15 minutos para horário atual
        $cutoff = date('H:i', strtotime('+15 minutes'));

        foreach ($allSlots as $slot) {
            $slotFormatted = substr($slot, 0, 5);
            $booked = false;
            foreach ($bookedTimes as $bt) {
                if (substr($bt, 0, 5) === $slotFormatted) { $booked = true; break; }
            }
            $isPast = $isToday && ($slotFormatted < $cutoff);
            $availableSlots[] = [
                'time'      => $slotFormatted,
                'available' => !$booked && !$isPast,
                'booked'    => $booked,
                'past'      => $isPast,
            ];
        }

        // Remove slots passados de hoje do resultado para não confundir
        if ($isToday) {
            $availableSlots = array_filter($availableSlots, function($s) {
                return !$s['past'];
            });
            $availableSlots = array_values($availableSlots);
        }

        echo json_encode(['slots' => $availableSlots]);
        exit;
    }

    public function book() {
        verifyCsrf();
        $barberId = (int)($_POST['barber_id'] ?? 0);
        $serviceId = (int)($_POST['service_id'] ?? 0);
        $clientName = sanitize($_POST['client_name'] ?? '');
        $clientPhone = sanitize($_POST['client_phone'] ?? '');
        $date = sanitize($_POST['date'] ?? '');
        $time = sanitize($_POST['time'] ?? '');

        if (!$barberId || !$serviceId || empty($clientName) || empty($clientPhone) || empty($date) || empty($time)) {
            flash('error', 'Preencha todos os campos.');
            redirect('/');
        }

        // Check conflict
        $conflict = $this->db->prepare("SELECT id FROM appointments WHERE barber_id=? AND appointment_date=? AND appointment_time=? AND status!='cancelled'");
        $conflict->execute([$barberId, $date, $time . ':00']);
        if ($conflict->fetch()) {
            flash('error', 'Horário indisponível. Escolha outro horário.');
            redirect('/');
        }

        // Get price
        $priceStmt = $this->db->prepare("SELECT COALESCE(bs.custom_price, s.price) as final_price FROM services s LEFT JOIN barber_services bs ON s.id=bs.service_id AND bs.barber_id=? WHERE s.id=?");
        $priceStmt->execute([$barberId, $serviceId]);
        $priceRow = $priceStmt->fetch();
        $price = $priceRow ? $priceRow['final_price'] : 0;

        $stmt = $this->db->prepare("INSERT INTO appointments (barber_id, service_id, client_name, client_phone, appointment_date, appointment_time, price) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$barberId, $serviceId, $clientName, $clientPhone, $date, $time . ':00', $price]);
        $appointmentId = $this->db->lastInsertId();

        // Create notification for barber
        $serviceStmt = $this->db->prepare("SELECT name FROM services WHERE id=?");
        $serviceStmt->execute([$serviceId]);
        $service = $serviceStmt->fetch();

        $msg = "Novo agendamento: {$clientName} - {$service['name']} - " . formatDate($date) . " às " . formatTime($time);
        $notifStmt = $this->db->prepare("INSERT INTO notifications (barber_id, appointment_id, message) VALUES (?,?,?)");
        $notifStmt->execute([$barberId, $appointmentId, $msg]);

        $barberStmt = $this->db->prepare("SELECT name FROM barbers WHERE id=?");
        $barberStmt->execute([$barberId]);
        $barberData = $barberStmt->fetch();

        flash('success', "Agendamento confirmado! {$clientName}, seu horário com {$barberData['name']} está marcado para " . formatDate($date) . " às " . formatTime($time) . ". Pagamento presencial na barbearia.");
        redirect('/');
    }

    public function getServices() {
        header('Content-Type: application/json');
        $barberId = (int)($_GET['barber_id'] ?? 0);
        if (!$barberId) { echo json_encode(['services' => []]); exit; }

        $stmt = $this->db->prepare("SELECT s.*, COALESCE(bs.custom_price, s.price) as final_price FROM services s JOIN barber_services bs ON s.id=bs.service_id WHERE bs.barber_id=? AND s.active=1 ORDER BY s.name");
        $stmt->execute([$barberId]);
        $services = $stmt->fetchAll();
        echo json_encode(['services' => $services]);
        exit;
    }
}
