<?php

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $dbPath = __DIR__ . '/../../data/barbearia.db';
        $dir = dirname($dbPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        try {
            $this->pdo = new PDO('sqlite:' . $dbPath);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->pdo->exec('PRAGMA foreign_keys = ON');
            $this->pdo->exec('PRAGMA journal_mode = WAL');
            $this->initSchema();
        } catch (PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }

    private function initSchema() {
        $sql = "
            CREATE TABLE IF NOT EXISTS settings (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                shop_name TEXT NOT NULL DEFAULT 'Barbearia',
                open_time TEXT NOT NULL DEFAULT '09:00',
                close_time TEXT NOT NULL DEFAULT '19:00',
                slot_duration INTEGER NOT NULL DEFAULT 30,
                open_days TEXT NOT NULL DEFAULT '1,2,3,4,5,6',
                address TEXT DEFAULT '',
                phone TEXT DEFAULT '',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                role TEXT NOT NULL DEFAULT 'barber',
                active INTEGER NOT NULL DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS barbers (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                name TEXT NOT NULL,
                photo TEXT DEFAULT NULL,
                bio TEXT DEFAULT '',
                active INTEGER NOT NULL DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            );

            CREATE TABLE IF NOT EXISTS services (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                description TEXT DEFAULT '',
                price REAL NOT NULL DEFAULT 0,
                duration INTEGER NOT NULL DEFAULT 30,
                active INTEGER NOT NULL DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS barber_services (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                barber_id INTEGER NOT NULL,
                service_id INTEGER NOT NULL,
                custom_price REAL DEFAULT NULL,
                FOREIGN KEY (barber_id) REFERENCES barbers(id) ON DELETE CASCADE,
                FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE,
                UNIQUE(barber_id, service_id)
            );

            CREATE TABLE IF NOT EXISTS appointments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                barber_id INTEGER NOT NULL,
                service_id INTEGER NOT NULL,
                client_name TEXT NOT NULL,
                client_phone TEXT NOT NULL,
                appointment_date TEXT NOT NULL,
                appointment_time TEXT NOT NULL,
                status TEXT NOT NULL DEFAULT 'pending',
                price REAL NOT NULL DEFAULT 0,
                notes TEXT DEFAULT '',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (barber_id) REFERENCES barbers(id),
                FOREIGN KEY (service_id) REFERENCES services(id)
            );

            CREATE TABLE IF NOT EXISTS notifications (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                barber_id INTEGER NOT NULL,
                appointment_id INTEGER NOT NULL,
                message TEXT NOT NULL,
                read_at DATETIME DEFAULT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (barber_id) REFERENCES barbers(id),
                FOREIGN KEY (appointment_id) REFERENCES appointments(id)
            );
        ";
        $this->pdo->exec($sql);
        $this->seedDefaults();
    }

    private function seedDefaults() {
        $stmt = $this->pdo->query("SELECT COUNT(*) as cnt FROM settings");
        $row = $stmt->fetch();
        if ($row['cnt'] == 0) {
            $this->pdo->exec("INSERT INTO settings (shop_name, open_time, close_time, slot_duration, open_days) VALUES ('BarberPro', '09:00', '19:00', 30, '1,2,3,4,5,6')");
        }

        $stmt = $this->pdo->query("SELECT COUNT(*) as cnt FROM users WHERE role = 'admin'");
        $row = $stmt->fetch();
        if ($row['cnt'] == 0) {
            $hash = password_hash('admin123', PASSWORD_BCRYPT);
            $this->pdo->exec("INSERT INTO users (name, email, password, role) VALUES ('Administrador', 'admin@barbearia.com', '$hash', 'admin')");
        }

        $stmt = $this->pdo->query("SELECT COUNT(*) as cnt FROM services");
        $row = $stmt->fetch();
        if ($row['cnt'] == 0) {
            $services = [
                ['Corte Degradê', 'Corte moderno com degradê', 35.00, 30],
                ['Corte Social', 'Corte clássico social', 25.00, 30],
                ['Barba', 'Aparar e modelar a barba', 20.00, 20],
                ['Corte + Barba', 'Corte e barba completo', 50.00, 60],
                ['Sobrancelha', 'Design de sobrancelha', 15.00, 15],
            ];
            foreach ($services as $s) {
                $this->pdo->exec("INSERT INTO services (name, description, price, duration) VALUES ('{$s[0]}', '{$s[1]}', {$s[2]}, {$s[3]})");
            }
        }
    }
}
