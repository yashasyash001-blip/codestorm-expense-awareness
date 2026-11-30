<?php
// XAMPP MySQL Database Configuration
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'codestorm_pulse');
define('DB_USER', 'root');
define('DB_PASS', '');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode([
            "status" => "error",
            "message" => "MySQL connection failed. Start MySQL in XAMPP and import database.sql in phpMyAdmin."
        ]);
        exit;
    }
}

function getDefaultSampleExpenses(): array {
    return [
        ["id" => "exp_1", "title" => "Campus Canteen Lunch & Coffee", "amount" => 280, "category" => "Food & Dining", "type" => "Want", "date" => "2026-11-29", "note" => "Daily iced coffee + lunch combo"],
        ["id" => "exp_2", "title" => "Metro & Auto Commute Pass", "amount" => 1200, "category" => "Transport", "type" => "Need", "date" => "2026-11-28", "note" => "Monthly student transit recharge"],
        ["id" => "exp_3", "title" => "Hostel Wi-Fi & Mobile Data", "amount" => 699, "category" => "Utilities & Subs", "type" => "Need", "date" => "2026-11-26", "note" => "5G unlimited pack"],
        ["id" => "exp_4", "title" => "Late Night Food Delivery", "amount" => 650, "category" => "Food & Dining", "type" => "Impulse", "date" => "2026-11-25", "note" => "Ordered pizza at 1 AM while coding"],
        ["id" => "exp_5", "title" => "Data Structures Lab Manual & Printouts", "amount" => 420, "category" => "Academics", "type" => "Need", "date" => "2026-11-24", "note" => "Semester practical record"],
        ["id" => "exp_6", "title" => "Streaming & Music Bundle", "amount" => 299, "category" => "Utilities & Subs", "type" => "Want", "date" => "2026-11-22", "note" => "Student plan"],
        ["id" => "exp_7", "title" => "Weekend Gaming Cafe & Snacks", "amount" => 950, "category" => "Entertainment", "type" => "Impulse", "date" => "2026-11-20", "note" => "4 hours with friends"],
        ["id" => "exp_8", "title" => "Groceries & Fruits", "amount" => 1150, "category" => "Food & Dining", "type" => "Need", "date" => "2026-11-18", "note" => "Weekly essentials"],
        ["id" => "exp_9", "title" => "Sneakers Flash Sale", "amount" => 2499, "category" => "Shopping", "type" => "Impulse", "date" => "2026-11-15", "note" => "Bought during midnight sale"],
        ["id" => "exp_10", "title" => "Hackathon Cloud Credits & Domain", "amount" => 850, "category" => "Academics", "type" => "Want", "date" => "2026-11-12", "note" => "Project prototype hosting"]
    ];
}

function seedUserSampleExpenses(PDO $pdo, int $userId): void {
    $stmt = $pdo->prepare("INSERT INTO expenses (expense_uid, user_id, title, amount, category, type, expense_date, note) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    foreach (getDefaultSampleExpenses() as $exp) {
        $uid = $exp['id'] . '_' . $userId . '_' . substr(uniqid(), -4);
        $stmt->execute([
            $uid,
            $userId,
            $exp['title'],
            $exp['amount'],
            $exp['category'],
            $exp['type'],
            $exp['date'],
            $exp['note']
        ]);
    }
}
