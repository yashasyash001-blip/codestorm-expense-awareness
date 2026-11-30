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
    <title>CODESTORM PULSE | Expense Awareness Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.2/dist/confetti.browser.min.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dash-body">
    <header class="editorial-nav">
        <div class="nav-left">
            <a href="dashboard.php" class="brand-link">
                <span class="brand-mark"><i class="fa-solid fa-bolt-lightning"></i></span>
                <span class="brand-wordmark">CodeStorm <small>PULSE • <?= strtoupper($userName) ?></small></span>
            </a>
        </div>

        <div class="nav-right">
            <a href="savings_goal.php" class="btn-funky-save-nav" id="btnOpenSavingsPage" style="text-decoration:none;">
                <span class="funky-coin"><i class="fa-solid fa-piggy-bank"></i></span>
                <span id="navSavingsLabel">Save Money</span>
                <span class="funky-sparkle">✦</span>
            </a>
            <button type="button" class="btn-outline-pill" id="btnSimulateImpulse">
                <i class="fa-solid fa-bolt"></i> Quick Simulate
            </button>
            <button type="button" class="btn-outline-pill" id="btnResetSample">
                <i class="fa-solid fa-rotate"></i> Sample Data
            </button>
            <button type="button" class="btn-solid-pill" id="btnOpenModal">
                <i class="fa-solid fa-plus"></i> Log Expense
            </button>
            <a href="auth.php?action=logout" class="btn-outline-pill">Logout</a>
        </div>
    </header>

    <main class="dash-container">
        <section class="dash-hero">
            <div>
                <span class="stage-kicker">EXPENSE AWARENESS &amp; BUDGET WORKSPACE</span>
                <h2>Track Spending Patterns, <span class="underline-accent">Stay in Control</span></h2>
                <p>Update and store your monthly expense budget anytime, log manual or sample expenses, and inspect Need vs. Want vs. Impulse triggers.</p>
            </div>
            <div class="budget-box">
                <label>Stored Monthly Expense Budget</label>
                <div class="budget-row">
                    <span>₹</span>
                    <input type="number" id="budgetInput" value="15000" min="500" step="500">
                    <button type="button" class="btn-solid-pill" id="btnUpdateBudget">Save</button>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" id="budgetProgressBar" style="width: 0%"></div>
                </div>
                <div class="budget-meta">
                    <span id="burnRateText">0% Used</span>
                    <span id="daysLeftText">Runway: Healthy</span>
                </div>
            </div>
        </section>

        <section class="kpi-grid">
            <div class="kpi-card">
                <span class="kpi-label">Total Spent</span>
                <h3 class="kpi-val" id="kpiTotalSpent">₹0</h3>
                <small id="kpiTxCount">0 transactions</small>
            </div>
            <div class="kpi-card">
                <span class="kpi-label">Remaining Balance</span>
                <h3 class="kpi-val" id="kpiRemaining">₹0</h3>
                <small id="kpiDailySafe">₹0 / day safe</small>
            </div>
            <div class="kpi-card">
                <span class="kpi-label">Impulse Leakage</span>
                <h3 class="kpi-val" id="kpiImpulse">0%</h3>
                <small id="kpiImpulseAmt">₹0 unplanned</small>
            </div>
            <div class="kpi-card">
                <span class="kpi-label">Awareness Score</span>
                <h3 class="kpi-val" id="kpiScore">0/100</h3>
                <small id="kpiScoreLabel">Analyzing...</small>
            </div>
        </section>

        <section class="dash-grid">
            <div class="dash-panel">
                <div class="panel-top">
                    <div>
                        <h3>Spending Breakdown</h3>
                        <p>Live visual pattern across categories &amp; triggers</p>
                    </div>
                    <div class="seg-tabs">
                        <button type="button" class="seg-btn active" data-chart="category">Category</button>
                        <button type="button" class="seg-btn" data-chart="behavior">Need vs Impulse</button>
                    </div>
                </div>
                <div class="chart-box">
                    <canvas id="spendingChart"></canvas>
                </div>
            </div>

            <div class="dash-panel">
                <h3>Pattern Insights &amp; Nudges</h3>
                <p class="panel-sub">Behavioral alerts based on your logged spending</p>
                <div id="nudgesContainer" class="nudges-list"></div>

                <div class="sim-card">
                    <div class="sim-top">
                        <span>Impulse Cut Simulator</span>
                        <strong id="simPercentLabel">Cut 50%</strong>
                    </div>
                    <input type="range" id="simSlider" min="10" max="100" value="50" step="10">
                    <p class="sim-copy">Potential yearly savings: <strong id="simYearlySave">₹0 / year</strong></p>
                </div>
            </div>
        </section>

        <section class="dash-panel">
            <div class="panel-top">
                <div>
                    <h3>Expense Ledger</h3>
                    <p>Search or filter transactions by trigger type</p>
                </div>
                <div class="ledger-actions">
                    <input type="text" id="searchInput" placeholder="Search expense...">
                    <select id="filterType">
                        <option value="ALL">All Triggers</option>
                        <option value="Need">Need</option>
                        <option value="Want">Want</option>
                        <option value="Impulse">Impulse</option>
                    </select>
                    <button type="button" class="btn-outline-pill" id="btnClearAll">Clear</button>
                </div>
            </div>

            <div class="table-wrap">
                <table class="ledger-table">
                    <thead>
                        <tr>
                            <th>Item &amp; Note</th>
                            <th>Category</th>
                            <th>Trigger</th>
                            <th>Date</th>
                            <th class="right">Amount</th>
                            <th class="center">Remove</th>
                        </tr>
                    </thead>
                    <tbody id="expenseTableBody"></tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- Add Expense Modal -->
    <div class="modal-backdrop" id="expenseModal">
        <div class="modal-box">
            <div class="modal-head">
                <h3>Log Student Expense</h3>
                <button type="button" id="btnCloseModal"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form id="expenseForm">
                <div class="form-group">
                    <label>Expense Title</label>
                    <input type="text" name="title" required placeholder="e.g., Cold Coffee, Bus Pass">
                </div>
                <div class="form-row-2">
                    <div class="form-group">
                        <label>Amount (₹)</label>
                        <input type="number" name="amount" required min="1" step="any" placeholder="250">
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="date" id="expenseDate" required>
                    </div>
                </div>
                <div class="form-row-2">
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category">
                            <option value="Food & Dining">Food &amp; Dining</option>
                            <option value="Transport">Transport</option>
                            <option value="Academics">Academics</option>
                            <option value="Entertainment">Entertainment</option>
                            <option value="Shopping">Shopping</option>
                            <option value="Utilities & Subs">Utilities &amp; Subs</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Behavior Trigger</label>
                        <select name="type">
                            <option value="Need">Need</option>
                            <option value="Want">Want</option>
                            <option value="Impulse">Impulse</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Context Note (Optional)</label>
                    <input type="text" name="note" placeholder="Why did you spend this?">
                </div>
                <button type="submit" class="btn-solid-pill btn-block">Save Expense</button>
            </form>
        </div>
    </div>

    <!-- Funky Monthly Savings Goal Modal -->
    <div class="modal-backdrop" id="savingsGoalModal">
        <div class="modal-box savings-modal-box">
            <div class="modal-head">
                <div style="display:flex; align-items:center; gap:10px;">
                    <span class="savings-badge-icon"><i class="fa-solid fa-piggy-bank"></i></span>
                    <div>
                        <h3 style="margin:0;">Monthly Savings Goal</h3>
                        <small class="muted">Lock in how much you want to save this month</small>
                    </div>
                </div>
                <button type="button" id="btnCloseSavingsModal"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form id="savingsGoalForm">
                <div class="form-group">
                    <label>Money to Save This Month (₹)</label>
                    <div class="budget-big-input savings-goal-input-wrap">
                        <span>₹</span>
                        <input type="number" id="monthlySavingsGoalInput" name="savings_goal" value="3000" min="100" step="50" required placeholder="3000">
                    </div>
                </div>

                <div class="preset-chips" id="savingsPresetChips">
                    <button type="button" class="chip" data-save-val="1500">₹1,500</button>
                    <button type="button" class="chip active" data-save-val="3000">₹3,000</button>
                    <button type="button" class="chip" data-save-val="5000">₹5,000</button>
                    <button type="button" class="chip" data-save-val="8000">₹8,000</button>
                </div>

                <!-- Live Daily Target Breakdown Card -->
                <div class="daily-savings-card" id="dailySavingsCard">
                    <div class="daily-savings-main">
                        <span class="daily-kicker">DAILY SAVINGS TARGET TO REACH GOAL</span>
                        <div class="daily-amount-row">
                            <strong id="dailySavingsAmount">₹100</strong>
                            <span>/ day</span>
                        </div>
                        <small id="dailySavingsSubtext">Based on 30 days in this month</small>
                    </div>
                    <div class="daily-savings-meta">
                        <div>
                            <span>Weekly Pace</span>
                            <strong id="weeklySavingsAmount">₹700 / wk</strong>
                        </div>
                        <div>
                            <span>Safe Daily Spend Left</span>
                            <strong id="safeSpendAfterSavings">₹400 / day</strong>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-funky-confirm" id="btnConfirmSavingsGoal">
                    <span class="btn-funky-content" id="btnFunkyContent">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        <span id="btnFunkyText">Saved</span>
                    </span>
                    <span class="btn-funky-check" id="btnFunkyCheck" aria-hidden="true">
                        <svg class="checkmark-svg" viewBox="0 0 52 52">
                            <circle class="checkmark-circle" cx="26" cy="26" r="24" fill="none"/>
                            <path class="checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                        </svg>
                        <span>Saved!</span>
                    </span>
                </button>
            </form>
        </div>
    </div>

    <div id="toast" class="toast"></div>
    <script src="assets/js/app.js"></script>
</body>
</html>
