<?php
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
require_once __DIR__ . '/db.php';

$pdo = getDB();

// Resolve active user record from MySQL
$userRow = null;
if (!empty($_SESSION['user']['email'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([strtolower($_SESSION['user']['email'])]);
    $userRow = $stmt->fetch();
}
if (!$userRow) {
    $stmt = $pdo->query("SELECT * FROM users ORDER BY id ASC LIMIT 1");
    $userRow = $stmt->fetch();
}
if (!$userRow) {
    echo json_encode(["status" => "error", "message" => "No user found. Please import database.sql in phpMyAdmin."]);
    exit;
}

$userId = (int) $userRow['id'];
$action = $_GET['action'] ?? 'get';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawBody = file_get_contents('php://input');
    $input = json_decode($rawBody, true);
    if (!is_array($input)) {
        $input = $_POST;
    }

    if ($action === 'add') {
        $expUid = "exp_" . uniqid();
        $title = htmlspecialchars(trim($input['title'] ?? 'Untitled Expense'));
        $amount = floatval($input['amount'] ?? 0);
        $category = htmlspecialchars(trim($input['category'] ?? 'Food & Dining'));
        $type = htmlspecialchars(trim($input['type'] ?? 'Want'));
        $date = htmlspecialchars(trim($input['date'] ?? date('Y-m-d')));
        $note = htmlspecialchars(trim($input['note'] ?? ''));

        $ins = $pdo->prepare("INSERT INTO expenses (expense_uid, user_id, title, amount, category, type, expense_date, note) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $ins->execute([$expUid, $userId, $title, $amount, $category, $type, $date, $note]);

    } elseif ($action === 'delete') {
        $id = $input['id'] ?? '';
        $del = $pdo->prepare("DELETE FROM expenses WHERE expense_uid = ? AND user_id = ?");
        $del->execute([$id, $userId]);

    } elseif ($action === 'budget') {
        $newBudget = floatval($input['budget'] ?? 0);
        if ($newBudget <= 0) {
            echo json_encode(["status" => "error", "message" => "Please enter a valid budget greater than 0."]);
            exit;
        }
        $upd = $pdo->prepare("UPDATE users SET monthly_budget = ?, budget_configured = 1 WHERE id = ?");
        $upd->execute([$newBudget, $userId]);
        if (isset($_SESSION['user'])) {
            $_SESSION['user']['monthly_budget'] = $newBudget;
            $_SESSION['user']['budget_configured'] = true;
        }

    } elseif ($action === 'reset_sample') {
        $pdo->prepare("DELETE FROM expenses WHERE user_id = ?")->execute([$userId]);
        seedUserSampleExpenses($pdo, $userId);

    } elseif ($action === 'clear_all') {
        $pdo->prepare("DELETE FROM expenses WHERE user_id = ?")->execute([$userId]);

    } elseif ($action === 'savings_goal') {
        $newGoal = floatval($input['savings_goal'] ?? 0);
        if ($newGoal < 0) {
            echo json_encode(["status" => "error", "message" => "Please enter a valid savings goal."]);
            exit;
        }
        $upd = $pdo->prepare("UPDATE users SET savings_goal = ? WHERE id = ?");
        $upd->execute([$newGoal, $userId]);

    } elseif ($action === 'save_today') {
        $saveAmt = floatval($input['amount'] ?? 0);
        if ($saveAmt <= 0) {
            echo json_encode(["status" => "error", "message" => "Please enter a valid amount to save today."]);
            exit;
        }

        $freshStmt = $pdo->prepare("SELECT savings_goal, saved_so_far FROM users WHERE id = ?");
        $freshStmt->execute([$userId]);
        $freshUser = $freshStmt->fetch();
        $currentGoal = floatval($freshUser['savings_goal'] ?? 0);

        if ($currentGoal <= 0) {
            echo json_encode(["status" => "error", "message" => "Your goal savings is already ₹0! Set a new goal first."]);
            exit;
        }

        $actualDeducted = min($currentGoal, $saveAmt);
        $updatedGoal = max(0, round($currentGoal - $actualDeducted, 2));
        $updatedSaved = round(floatval($freshUser['saved_so_far'] ?? 0) + $actualDeducted, 2);

        $pdo->prepare("UPDATE users SET savings_goal = ?, saved_so_far = ? WHERE id = ?")
            ->execute([$updatedGoal, $updatedSaved, $userId]);

        $logUid = "sav_" . uniqid();
        $pdo->prepare("INSERT INTO savings_logs (log_uid, user_id, amount, log_date, log_time, remaining_goal) VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([$logUid, $userId, $actualDeducted, date('Y-m-d'), date('h:i A'), $updatedGoal]);

    } elseif ($action === 'reset_savings_logs') {
        $pdo->prepare("UPDATE users SET saved_so_far = 0 WHERE id = ?")->execute([$userId]);
        $pdo->prepare("DELETE FROM savings_logs WHERE user_id = ?")->execute([$userId]);
    }
}

// Re-fetch latest user state & expenses from MySQL
$uStmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$uStmt->execute([$userId]);
$userRow = $uStmt->fetch();

$expStmt = $pdo->prepare("SELECT expense_uid AS id, title, amount, category, type, expense_date AS date, note FROM expenses WHERE user_id = ? ORDER BY expense_date DESC, id DESC");
$expStmt->execute([$userId]);
$expenses = $expStmt->fetchAll();

$logStmt = $pdo->prepare("SELECT log_uid AS id, amount, log_date AS date, log_time AS time, remaining_goal FROM savings_logs WHERE user_id = ? ORDER BY id DESC");
$logStmt->execute([$userId]);
$savingsLogs = $logStmt->fetchAll();

$currentData = [
    "budget" => floatval($userRow['monthly_budget']),
    "savings_goal" => floatval($userRow['savings_goal']),
    "saved_so_far" => floatval($userRow['saved_so_far']),
    "student_name" => $userRow['name'],
    "expenses" => $expenses,
    "savings_logs" => $savingsLogs
];

$totalSpent = 0;
$categoryTotals = [];
$typeTotals = ["Need" => 0, "Want" => 0, "Impulse" => 0];

foreach ($expenses as $exp) {
    $amt = floatval($exp['amount'] ?? 0);
    $totalSpent += $amt;
    $cat = $exp['category'] ?? 'Other';
    $typ = $exp['type'] ?? 'Want';
    $categoryTotals[$cat] = ($categoryTotals[$cat] ?? 0) + $amt;
    $typeTotals[$typ] = ($typeTotals[$typ] ?? 0) + $amt;
}

arsort($categoryTotals);
$topCategory = !empty($categoryTotals) ? array_key_first($categoryTotals) : 'None';
$topCategoryAmount = !empty($categoryTotals) ? $categoryTotals[$topCategory] : 0;

$budget = floatval($currentData['budget']);
$remaining = $budget - $totalSpent;
$burnRatePercent = $budget > 0 ? round(($totalSpent / $budget) * 100, 1) : 0;
$impulseRatio = $totalSpent > 0 ? round(($typeTotals['Impulse'] / $totalSpent) * 100, 1) : 0;

$awarenessScore = 100;
if ($burnRatePercent > 85) $awarenessScore -= 25;
elseif ($burnRatePercent > 65) $awarenessScore -= 10;
if ($impulseRatio > 30) $awarenessScore -= 30;
elseif ($impulseRatio > 15) $awarenessScore -= 15;
if ($typeTotals['Want'] > $typeTotals['Need']) $awarenessScore -= 10;
$awarenessScore = max(12, min(100, $awarenessScore));

$nudges = [];
if ($impulseRatio >= 25) {
    $nudges[] = [
        "level" => "danger",
        "title" => "High Impulse Leakage ({$impulseRatio}%)",
        "desc" => "₹" . number_format($typeTotals['Impulse']) . " went to unplanned buys. A 24h pause could save ₹" . number_format($typeTotals['Impulse'] * 0.7) . "/mo."
    ];
}
if ($topCategoryAmount > ($budget * 0.3)) {
    $nudges[] = [
        "level" => "warning",
        "title" => "Top Category: {$topCategory}",
        "desc" => "{$topCategory} uses " . round(($topCategoryAmount / max(1, $budget)) * 100) . "% of your monthly budget."
    ];
}
if (empty($nudges)) {
    $nudges[] = [
        "level" => "success",
        "title" => "Healthy Spending Balance",
        "desc" => "₹" . number_format(max(0, $remaining)) . " remaining in your monthly budget."
    ];
}

echo json_encode([
    "status" => "success",
    "data" => $currentData,
    "analytics" => [
        "total_spent" => $totalSpent,
        "remaining" => $remaining,
        "burn_rate" => $burnRatePercent,
        "awareness_score" => $awarenessScore,
        "impulse_ratio" => $impulseRatio,
        "top_category" => $topCategory,
        "top_category_amount" => $topCategoryAmount,
        "category_totals" => $categoryTotals,
        "type_totals" => $typeTotals,
        "nudges" => $nudges
    ]
]);
