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
    <title>Save Money &amp; Goal Tracker | CODESTORM PULSE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
            <a href="dashboard.php" class="btn-outline-pill" style="text-decoration:none;">
                <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
            </a>
            <a href="auth.php?action=logout" class="btn-outline-pill" style="text-decoration:none;">Logout</a>
        </div>
    </header>

    <main class="dash-container">
        <section class="dash-hero">
            <div>
                <span class="stage-kicker">DAILY SAVINGS VAULT &amp; GOAL TRACKER</span>
                <h2>Save Today, <span class="underline-accent">Shrink Your Goal</span></h2>
                <p>Set your target savings goal, and each time you press <strong>Save for Today</strong>, the saved amount is deducted directly from your remaining goal savings.</p>
            </div>
            <div class="budget-box">
                <label>Remaining Goal Savings Target</label>
                <div style="display:flex; align-items:baseline; justify-content:space-between; margin: 6px 0;">
                    <strong id="heroRemainingGoal" style="font-family:'Space Grotesk',sans-serif; font-size:32px; color:#0F766E;">₹3,000</strong>
                    <span id="heroSavedBadge" style="font-size:12.5px; font-weight:700; color:#2563EB;">₹0 Saved So Far</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" id="goalProgressBar" style="width: 0%; background:#059669;"></div>
                </div>
                <div class="budget-meta">
                    <span id="goalCompletionText">0% Completed</span>
                    <span id="dailySuggestedMeta">Daily Target: ₹100/day</span>
                </div>
            </div>
        </section>

        <section class="dash-grid">
            <!-- Left Panel: Set Goal & Press Save for Today -->
            <div class="dash-panel">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
                    <span class="savings-badge-icon"><i class="fa-solid fa-piggy-bank"></i></span>
                    <div>
                        <h3 style="margin:0;">Goal Savings &amp; Daily Deposit</h3>
                        <p style="margin:2px 0 0;">Set your target or log today's savings deduction</p>
                    </div>
                </div>

                <!-- Update / Set Goal Form -->
                <form id="setGoalForm" style="margin-bottom:22px; padding-bottom:18px; border-bottom:1px solid #E2E8F0;">
                    <div class="form-group">
                        <label>Goal Savings Target (₹)</label>
                        <div class="budget-row">
                            <span>₹</span>
                            <input type="number" id="goalTargetInput" min="0" step="50" value="3000" required>
                            <button type="submit" class="btn-outline-pill" id="btnSetGoal">Set Goal</button>
                        </div>
                    </div>
                    <div class="preset-chips" id="goalPresetChips" style="margin-bottom:0;">
                        <button type="button" class="chip" data-goal-val="1500">₹1,500</button>
                        <button type="button" class="chip active" data-goal-val="3000">₹3,000</button>
                        <button type="button" class="chip" data-goal-val="5000">₹5,000</button>
                        <button type="button" class="chip" data-goal-val="8000">₹8,000</button>
                    </div>
                </form>

                <!-- Save For Today Action Card -->
                <div class="daily-savings-card" style="margin-bottom:16px;">
                    <div class="daily-savings-main">
                        <span class="daily-kicker">RECOMMENDED SAVE FOR TODAY</span>
                        <div class="daily-amount-row">
                            <strong id="dailyTargetDisplay">₹100</strong>
                            <span>/ today</span>
                        </div>
                        <small id="dailyTargetHint">Pressing "Save for Today" deducts this amount from your remaining goal savings.</small>
                    </div>

                    <div class="form-group" style="margin-top:14px; margin-bottom:12px;">
                        <label>Amount to Save Today (₹)</label>
                        <div class="budget-big-input savings-goal-input-wrap" style="background:#FFFFFF;">
                            <span>₹</span>
                            <input type="number" id="saveTodayAmountInput" min="1" step="any" value="100" required>
                        </div>
                    </div>

                    <button type="button" class="btn-funky-confirm" id="btnSaveForToday">
                        <span class="btn-funky-content">
                            <i class="fa-solid fa-coins"></i>
                            <span id="btnSaveTodayText">Save for Today</span>
                        </span>
                        <span class="btn-funky-check" aria-hidden="true">
                            <svg class="checkmark-svg" viewBox="0 0 52 52">
                                <circle class="checkmark-circle" cx="26" cy="26" r="24" fill="none"/>
                                <path class="checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                            </svg>
                            <span>Deducted from Goal!</span>
                        </span>
                    </button>
                </div>
            </div>

            <!-- Right Panel: Savings Deduction History -->
            <div class="dash-panel">
                <div class="panel-top">
                    <div>
                        <h3>Today &amp; Recent Savings Log</h3>
                        <p>Each entry shows money saved and reduced from your goal</p>
                    </div>
                    <button type="button" class="btn-outline-pill" id="btnResetSavingsLogs">Reset Log</button>
                </div>

                <div class="table-wrap">
                    <table class="ledger-table">
                        <thead>
                            <tr>
                                <th>Date &amp; Time</th>
                                <th class="right">Saved Today</th>
                                <th class="right">Remaining Goal</th>
                            </tr>
                        </thead>
                        <tbody id="savingsLogBody">
                            <tr>
                                <td colspan="3" class="center muted" style="padding:24px;">No daily savings recorded yet. Click "Save for Today" to start!</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <div id="toast" class="toast"></div>

    <script>
        let currentRemainingGoal = 3000;
        let currentSavedSoFar = 0;

        document.addEventListener('DOMContentLoaded', () => {
            loadSavingsState();
            bindSavingsEvents();
        });

        async function loadSavingsState() {
            try {
                const res = await fetch(`api.php?action=get&_t=${Date.now()}`, { cache: 'no-store' });
                const payload = await res.json();
                if (payload && payload.data) {
                    renderSavingsState(payload.data);
                }
            } catch (err) {
                console.error('Failed to load savings state:', err);
            }
        }

        function renderSavingsState(data) {
            currentRemainingGoal = Math.max(0, parseFloat(data.savings_goal ?? 0));
            currentSavedSoFar = Math.max(0, parseFloat(data.saved_so_far ?? 0));
            const logs = Array.isArray(data.savings_logs) ? data.savings_logs : [];

            const now = new Date();
            const daysInMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate();
            const remainingDays = Math.max(1, daysInMonth - now.getDate() + 1);
            const dailySuggested = currentRemainingGoal > 0 ? Math.max(1, Math.ceil(currentRemainingGoal / remainingDays)) : 0;

            document.getElementById('heroRemainingGoal').textContent = `₹${currentRemainingGoal.toLocaleString('en-IN')}`;
            document.getElementById('heroSavedBadge').textContent = `₹${currentSavedSoFar.toLocaleString('en-IN')} Saved So Far`;
            document.getElementById('goalTargetInput').value = currentRemainingGoal;
            document.getElementById('dailyTargetDisplay').textContent = `₹${dailySuggested.toLocaleString('en-IN')}`;
            document.getElementById('dailySuggestedMeta').textContent = `Daily Target: ₹${dailySuggested.toLocaleString('en-IN')}/day`;

            if (dailySuggested > 0) {
                document.getElementById('saveTodayAmountInput').value = dailySuggested;
            }

            const totalOriginal = currentRemainingGoal + currentSavedSoFar;
            const pct = totalOriginal > 0 ? Math.min(100, Math.round((currentSavedSoFar / totalOriginal) * 100)) : 100;
            document.getElementById('goalProgressBar').style.width = `${pct}%`;
            document.getElementById('goalCompletionText').textContent = `${pct}% Completed`;

            const tbody = document.getElementById('savingsLogBody');
            if (!logs.length) {
                tbody.innerHTML = `<tr><td colspan="3" class="center muted" style="padding:24px;">No daily savings recorded yet. Click "Save for Today" to start!</td></tr>`;
            } else {
                tbody.innerHTML = logs.map(item => `
                    <tr>
                        <td><strong>${item.date}</strong><br><small class="muted">${item.time || ''}</small></td>
                        <td class="right"><span class="pill-Need">-₹${Number(item.amount).toLocaleString('en-IN')}</span></td>
                        <td class="right"><strong>₹${Number(item.remaining_goal).toLocaleString('en-IN')}</strong></td>
                    </tr>
                `).join('');
            }
        }

        function bindSavingsEvents() {
            const goalInput = document.getElementById('goalTargetInput');
            const btnSaveToday = document.getElementById('btnSaveForToday');

            document.querySelectorAll('#goalPresetChips .chip').forEach(chip => {
                chip.addEventListener('click', () => {
                    document.querySelectorAll('#goalPresetChips .chip').forEach(c => c.classList.remove('active'));
                    chip.classList.add('active');
                    goalInput.value = chip.dataset.goalVal;
                });
            });

            document.getElementById('setGoalForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const val = parseFloat(goalInput.value);
                if (isNaN(val) || val < 0) {
                    showToast('Enter a valid goal amount');
                    return;
                }
                const res = await fetch('api.php?action=savings_goal', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ savings_goal: val })
                });
                const payload = await res.json();
                if (payload && payload.status === 'success') {
                    renderSavingsState(payload.data);
                    showToast(`Goal savings updated to ₹${val.toLocaleString('en-IN')}!`);
                } else {
                    showToast(payload.message || 'Could not update goal');
                }
            });

            btnSaveToday.addEventListener('click', async () => {
                const amt = parseFloat(document.getElementById('saveTodayAmountInput').value);
                if (!amt || amt <= 0) {
                    showToast('Enter a valid amount to save today');
                    return;
                }
                if (currentRemainingGoal <= 0) {
                    showToast('Goal savings is already ₹0! Set a new goal above.');
                    return;
                }

                const res = await fetch('api.php?action=save_today', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ amount: amt })
                });
                const payload = await res.json();
                if (payload && payload.status === 'success') {
                    renderSavingsState(payload.data);
                    btnSaveToday.classList.remove('is-saved');
                    void btnSaveToday.offsetWidth;
                    btnSaveToday.classList.add('is-saved');

                    if (typeof confetti === 'function') {
                        confetti({ particleCount: 60, spread: 70, origin: { y: 0.65 } });
                    }
                    showToast(`Saved ₹${amt.toLocaleString('en-IN')} today! Remaining goal: ₹${Number(payload.data.savings_goal).toLocaleString('en-IN')}`);

                    setTimeout(() => {
                        btnSaveToday.classList.remove('is-saved');
                    }, 1800);
                } else {
                    showToast(payload.message || 'Unable to save today');
                }
            });

            document.getElementById('btnResetSavingsLogs').addEventListener('click', async () => {
                const res = await fetch('api.php?action=reset_savings_logs', { method: 'POST' });
                const payload = await res.json();
                if (payload && payload.status === 'success') {
                    renderSavingsState(payload.data);
                    showToast('Savings history reset');
                }
            });
        }

        function showToast(msg) {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.classList.add('show');
            setTimeout(() => t.classList.remove('show'), 2600);
        }
    </script>
</body>
</html>
