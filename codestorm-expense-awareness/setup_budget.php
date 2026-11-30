<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
$userName = htmlspecialchars($_SESSION['user']['name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Monthly Budget | CODESTORM PULSE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="editorial-body">
    <header class="editorial-nav">
        <div class="nav-left">
            <a href="index.php" class="brand-link">
                <span class="brand-mark"><i class="fa-solid fa-bolt-lightning"></i></span>
                <span class="brand-wordmark">CodeStorm <small>PULSE</small></span>
            </a>
        </div>
        <div class="nav-right">
            <a href="auth.php?action=logout" class="btn-outline-pill">Logout</a>
        </div>
    </header>

    <main class="setup-stage">
        <div class="auth-card setup-card">
            <span class="stage-kicker">STEP 2 • MONTHLY BUDGET SETUP</span>
            <h2 style="margin: 8px 0;">Welcome, <?= $userName ?></h2>
            <p style="color: #64748B; margin-bottom: 20px; font-size: 14px; line-height: 1.5;">
                Set and store your monthly student expense budget. This powers your remaining balance, daily safe spend limit, and awareness score.
            </p>

            <form id="budgetSetupForm">
                <div class="form-group">
                    <label>Monthly Expense Budget (₹)</label>
                    <div class="budget-big-input">
                        <span>₹</span>
                        <input type="number" id="initialBudgetInput" name="budget" value="15000" min="500" step="100" required>
                    </div>
                </div>

                <div class="preset-chips">
                    <button type="button" class="chip" data-val="5000">₹5,000</button>
                    <button type="button" class="chip" data-val="10000">₹10,000</button>
                    <button type="button" class="chip active" data-val="15000">₹15,000</button>
                    <button type="button" class="chip" data-val="25000">₹25,000</button>
                </div>

                <div class="rule-preview">
                    <div><span>Needs (50%)</span><strong id="prevNeed">₹7,500</strong></div>
                    <div><span>Wants (30%)</span><strong id="prevWant">₹4,500</strong></div>
                    <div><span>Buffer (20%)</span><strong id="prevSave" style="color:#0F766E;">₹3,000</strong></div>
                </div>

                <button type="submit" class="btn-solid-pill btn-block">
                    <i class="fa-solid fa-floppy-disk"></i> Save Monthly Budget &amp; Open Expense Page
                </button>
            </form>
        </div>
    </main>

    <script>
        const input = document.getElementById('initialBudgetInput');
        function updateSplit() {
            const val = parseFloat(input.value) || 0;
            document.getElementById('prevNeed').textContent = '₹' + Math.round(val * 0.5).toLocaleString('en-IN');
            document.getElementById('prevWant').textContent = '₹' + Math.round(val * 0.3).toLocaleString('en-IN');
            document.getElementById('prevSave').textContent = '₹' + Math.round(val * 0.2).toLocaleString('en-IN');
        }
        input.addEventListener('input', updateSplit);

        document.querySelectorAll('.chip').forEach(chip => {
            chip.addEventListener('click', () => {
                document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
                chip.classList.add('active');
                input.value = chip.dataset.val;
                updateSplit();
            });
        });

        document.getElementById('budgetSetupForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const res = await fetch('auth.php?action=save_initial_budget', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ budget: input.value })
            });
            const data = await res.json();
            if (data.status === 'success') {
                window.location.href = data.redirect;
            }
        });
    </script>
</body>
</html>
