<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

$pdo = getDB();
$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

function isValidGmail(string $email): bool {
    $clean = strtolower(trim($email));
    return filter_var($clean, FILTER_VALIDATE_EMAIL) && (bool) preg_match('/^[a-z0-9._%+-]+@gmail\.com$/', $clean);
}

if ($action === 'register') {
    $name = htmlspecialchars(trim($input['name'] ?? ''));
    $email = strtolower(trim($input['email'] ?? ''));
    $password = $input['password'] ?? '';

    if (empty($name)) {
        echo json_encode(["status" => "error", "message" => "Please enter your full name to register."]);
        exit;
    }

    if (!isValidGmail($email)) {
        echo json_encode(["status" => "error", "message" => "Please enter a valid @gmail.com address."]);
        exit;
    }

    if (strlen($password) < 6) {
        echo json_encode(["status" => "error", "message" => "Password must be at least 6 characters long."]);
        exit;
    }

    $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $checkStmt->execute([$email]);
    if ($checkStmt->fetch()) {
        echo json_encode(["status" => "error", "message" => "This Gmail address is already registered. Please switch to Gmail Login."]);
        exit;
    }

    $initialBudget = floatval($input['budget'] ?? 0);
    $budgetVal = $initialBudget > 0 ? $initialBudget : 15000.00;
    $budgetConfigured = $initialBudget > 0 ? 1 : 0;
    $userUid = "usr_" . uniqid();
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $insertStmt = $pdo->prepare("INSERT INTO users (user_uid, name, email, password_hash, monthly_budget, savings_goal, saved_so_far, budget_configured) VALUES (?, ?, ?, ?, ?, 3000.00, 0.00, ?)");
    $insertStmt->execute([$userUid, $name, $email, $passwordHash, $budgetVal, $budgetConfigured]);
    $newUserId = (int) $pdo->lastInsertId();

    seedUserSampleExpenses($pdo, $newUserId);

    $_SESSION['user'] = [
        "id" => $userUid,
        "db_id" => $newUserId,
        "name" => $name,
        "email" => $email,
        "monthly_budget" => $budgetVal,
        "budget_configured" => (bool) $budgetConfigured
    ];

    echo json_encode([
        "status" => "success",
        "message" => "Gmail account registered in database! Redirecting to budget setup...",
        "redirect" => $budgetConfigured ? "dashboard.php" : "setup_budget.php"
    ]);
    exit;
}

if ($action === 'login') {
    $email = strtolower(trim($input['email'] ?? ''));
    $password = $input['password'] ?? '';

    if (!isValidGmail($email)) {
        echo json_encode(["status" => "error", "message" => "Please enter a valid @gmail.com address."]);
        exit;
    }

    if (empty($password)) {
        echo json_encode(["status" => "error", "message" => "Please enter your password."]);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        echo json_encode(["status" => "error", "message" => "Gmail address not registered. Please register first."]);
        exit;
    }

    $validPass = password_verify($password, $user['password_hash']) || ($email === 'alex@gmail.com' && $password === 'codestorm123');
    if (!$validPass) {
        echo json_encode(["status" => "error", "message" => "Incorrect password for this Gmail account."]);
        exit;
    }

    $_SESSION['user'] = [
        "id" => $user['user_uid'],
        "db_id" => (int) $user['id'],
        "name" => $user['name'],
        "email" => $user['email'],
        "monthly_budget" => floatval($user['monthly_budget']),
        "budget_configured" => (bool) $user['budget_configured']
    ];

    echo json_encode([
        "status" => "success",
        "message" => "Welcome back, {$user['name']}!",
        "redirect" => !empty($user['budget_configured']) ? "dashboard.php" : "setup_budget.php"
    ]);
    exit;
}

if ($action === 'demo_login') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = 'alex@gmail.com' LIMIT 1");
    $stmt->execute();
    $demo = $stmt->fetch();

    if (!$demo) {
        $hash = password_hash('codestorm123', PASSWORD_DEFAULT);
        $ins = $pdo->prepare("INSERT INTO users (user_uid, name, email, password_hash, monthly_budget, savings_goal, saved_so_far, budget_configured) VALUES ('usr_demo', 'Alex (CodeStorm)', 'alex@gmail.com', ?, 15000.00, 3000.00, 0.00, 1)");
        $ins->execute([$hash]);
        $demoId = (int) $pdo->lastInsertId();
        seedUserSampleExpenses($pdo, $demoId);
        $demo = [
            "id" => $demoId,
            "user_uid" => "usr_demo",
            "name" => "Alex (CodeStorm)",
            "email" => "alex@gmail.com",
            "monthly_budget" => 15000.00,
            "budget_configured" => 1
        ];
    }

    $_SESSION['user'] = [
        "id" => $demo['user_uid'],
        "db_id" => (int) $demo['id'],
        "name" => $demo['name'],
        "email" => $demo['email'],
        "monthly_budget" => floatval($demo['monthly_budget']),
        "budget_configured" => true
    ];

    echo json_encode(["status" => "success", "redirect" => "dashboard.php"]);
    exit;
}

if ($action === 'save_initial_budget') {
    if (!isset($_SESSION['user'])) {
        echo json_encode(["status" => "error", "message" => "Unauthorized"]);
        exit;
    }

    $budget = floatval($input['budget'] ?? 15000);
    if ($budget <= 0) {
        echo json_encode(["status" => "error", "message" => "Please enter a valid monthly budget greater than 0."]);
        exit;
    }

    $email = strtolower($_SESSION['user']['email'] ?? '');
    $stmt = $pdo->prepare("UPDATE users SET monthly_budget = ?, budget_configured = 1 WHERE email = ?");
    $stmt->execute([$budget, $email]);

    $_SESSION['user']['monthly_budget'] = $budget;
    $_SESSION['user']['budget_configured'] = true;

    echo json_encode(["status" => "success", "redirect" => "dashboard.php"]);
    exit;
}

if ($action === 'logout') {
    session_destroy();
    header("Location: index.php");
    exit;
}
