
let appState = null;
let chartInstance = null;
let activeChartMode = 'category';

document.addEventListener('DOMContentLoaded', () => {
    const dateInput = document.getElementById('expenseDate');
    if (dateInput) dateInput.valueAsDate = new Date();
    fetchDashboard();
    bindEvents();
});

function bindEvents() {
    const modal = document.getElementById('expenseModal');
    document.getElementById('btnOpenModal').addEventListener('click', () => modal.classList.add('active'));
    document.getElementById('btnCloseModal').addEventListener('click', () => modal.classList.remove('active'));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.remove('active'); });

    document.getElementById('expenseForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = Object.fromEntries(new FormData(e.target).entries());
        const res = await fetch('api.php?action=add', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const state = await res.json();
        e.target.reset();
        document.getElementById('expenseDate').valueAsDate = new Date();
        modal.classList.remove('active');
        showToast('Expense logged!');
        if (payload.type === 'Need' && typeof confetti === 'function') {
            confetti({ particleCount: 35, spread: 55, origin: { y: 0.7 } });
        }
        if (state && state.status === 'success' && state.analytics) {
            appState = state;
            updateUI(appState);
        } else {
            fetchDashboard();
        }
    });

    const saveBudget = async () => {
        const budgetVal = parseFloat(document.getElementById('budgetInput').value);
        if (!budgetVal || budgetVal <= 0) {
            showToast('Enter a valid budget greater than 0');
            return;
        }
        const btn = document.getElementById('btnUpdateBudget');
        btn.disabled = true;
        btn.textContent = 'Saving...';
        try {
            const res = await fetch('api.php?action=budget', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ budget: budgetVal })
            });
            const state = await res.json();
            if (state && state.status === 'success') {
                showToast(`Monthly budget updated to ₹${budgetVal.toLocaleString('en-IN')}!`);
                if (state.analytics) {
                    appState = state;
                    updateUI(appState);
                } else {
                    await fetchDashboard();
                }
            } else {
                showToast((state && state.message) || 'Failed to save budget');
            }
        } catch (err) {
            showToast('Error saving budget. Check XAMPP server.');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Save';
        }
    };

    document.getElementById('btnUpdateBudget').addEventListener('click', saveBudget);
    document.getElementById('budgetInput').addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            saveBudget();
        }
    });

    document.getElementById('btnResetSample').addEventListener('click', async () => {
        const res = await fetch('api.php?action=reset_sample', { method: 'POST' });
        const state = await res.json();
        showToast('Sample data loaded!');
        if (state && state.analytics) {
            appState = state;
            updateUI(appState);
        } else {
            fetchDashboard();
        }
    });

    document.getElementById('btnClearAll').addEventListener('click', async () => {
        const res = await fetch('api.php?action=clear_all', { method: 'POST' });
        const state = await res.json();
        showToast('Ledger cleared!');
        if (state && state.analytics) {
            appState = state;
            updateUI(appState);
        } else {
            fetchDashboard();
        }
    });

    document.getElementById('btnSimulateImpulse').addEventListener('click', async () => {
        const samples = [
            { title: 'Midnight Food Craving', amount: 420, category: 'Food & Dining', type: 'Impulse', note: 'Simulated impulse spend' },
            { title: 'Iced Coffee Break', amount: 260, category: 'Food & Dining', type: 'Impulse', note: 'Simulated impulse spend' },
            { title: 'Flash Sale Gadget', amount: 599, category: 'Shopping', type: 'Impulse', note: 'Simulated impulse spend' }
        ];
        const pick = samples[Math.floor(Math.random() * samples.length)];
        pick.date = new Date().toISOString().split('T')[0];

        const res = await fetch('api.php?action=add', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(pick)
        });
        const state = await res.json();
        showToast(`Simulated: ${pick.title} (₹${pick.amount})`);
        if (state && state.analytics) {
            appState = state;
            updateUI(appState);
        } else {
            fetchDashboard();
        }
    });

    document.querySelectorAll('.seg-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.seg-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeChartMode = btn.dataset.chart;
            if (appState) renderChart(appState.analytics);
        });
    });

    document.getElementById('simSlider').addEventListener('input', updateSimulator);
    document.getElementById('searchInput').addEventListener('input', renderTable);
    document.getElementById('filterType').addEventListener('change', renderTable);

    // Monthly Savings Goal Modal & Funky Save Button
    const savingsModal = document.getElementById('savingsGoalModal');
    const savingsInput = document.getElementById('monthlySavingsGoalInput');
    const btnConfirmSavings = document.getElementById('btnConfirmSavingsGoal');

    function updateDailySavingsPreview() {
        if (!savingsInput) return;
        const goal = Math.max(0, parseFloat(savingsInput.value) || 0);
        const now = new Date();
        const daysInMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate();
        const dailyTarget = Math.ceil(goal / daysInMonth);
        const weeklyTarget = Math.ceil(goal / 4);

        const budget = (appState && appState.data && parseFloat(appState.data.budget)) || parseFloat(document.getElementById('budgetInput').value) || 15000;
        const spent = (appState && appState.analytics && parseFloat(appState.analytics.total_spent)) || 0;
        const remainingBudget = Math.max(0, budget - spent - goal);
        const safeDailySpend = Math.max(0, Math.round(remainingBudget / daysInMonth));

        document.getElementById('dailySavingsAmount').textContent = `₹${dailyTarget.toLocaleString('en-IN')}`;
        document.getElementById('dailySavingsSubtext').textContent = `Save ₹${dailyTarget.toLocaleString('en-IN')} every day for ${daysInMonth} days to reach ₹${goal.toLocaleString('en-IN')}`;
        document.getElementById('weeklySavingsAmount').textContent = `₹${weeklyTarget.toLocaleString('en-IN')} / wk`;
        document.getElementById('safeSpendAfterSavings').textContent = `₹${safeDailySpend.toLocaleString('en-IN')} / day`;
    }

    if (savingsModal && savingsInput) {
        document.getElementById('btnOpenSavingsModal').addEventListener('click', () => {
            btnConfirmSavings.classList.remove('is-saved');
            if (appState && appState.data && appState.data.savings_goal) {
                savingsInput.value = appState.data.savings_goal;
            }
            updateDailySavingsPreview();
            savingsModal.classList.add('active');
        });

        document.getElementById('btnCloseSavingsModal').addEventListener('click', () => {
            savingsModal.classList.remove('active');
        });

        savingsModal.addEventListener('click', (e) => {
            if (e.target === savingsModal) savingsModal.classList.remove('active');
        });

        savingsInput.addEventListener('input', () => {
            btnConfirmSavings.classList.remove('is-saved');
            document.querySelectorAll('#savingsPresetChips .chip').forEach(c => {
                c.classList.toggle('active', parseFloat(c.dataset.saveVal) === parseFloat(savingsInput.value));
            });
            updateDailySavingsPreview();
        });

        document.querySelectorAll('#savingsPresetChips .chip').forEach(chip => {
            chip.addEventListener('click', () => {
                document.querySelectorAll('#savingsPresetChips .chip').forEach(c => c.classList.remove('active'));
                chip.classList.add('active');
                savingsInput.value = chip.dataset.saveVal;
                btnConfirmSavings.classList.remove('is-saved');
                updateDailySavingsPreview();
            });
        });

        document.getElementById('savingsGoalForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const goalVal = parseFloat(savingsInput.value);
            if (!goalVal || goalVal <= 0) {
                showToast('Enter a valid monthly savings amount');
                return;
            }

            try {
                const res = await fetch('api.php?action=savings_goal', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ savings_goal: goalVal })
                });
                const state = await res.json();
                if (state && state.status === 'success') {
                    appState = state;
                    updateDailySavingsPreview();
                    btnConfirmSavings.classList.remove('is-saved');
                    void btnConfirmSavings.offsetWidth; // restart SVG stroke animation
                    btnConfirmSavings.classList.add('is-saved');

                    const now = new Date();
                    const daysInMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate();
                    const dailyTarget = Math.ceil(goalVal / daysInMonth);
                    const navLabel = document.getElementById('navSavingsLabel');
                    if (navLabel) {
                        navLabel.textContent = `Save ₹${dailyTarget}/day ✓`;
                    }

                    if (typeof confetti === 'function') {
                        confetti({ particleCount: 55, spread: 70, origin: { y: 0.65 } });
                    }
                    showToast(`Goal saved! Save ₹${dailyTarget}/day to hit ₹${goalVal.toLocaleString('en-IN')}`);
                }
            } catch (err) {
                showToast('Could not save goal. Check XAMPP.');
            }
        });
    }

}

async function fetchDashboard() {
    try {
        const res = await fetch(`api.php?action=get&_t=${Date.now()}`, { cache: 'no-store' });
        appState = await res.json();
        if (appState && appState.analytics) {
            updateUI(appState);
        }
    } catch (err) {
        console.error('Dashboard fetch error:', err);
    }
}

function updateUI(state) {
    const { data, analytics } = state;
    document.getElementById('budgetInput').value = data.budget;

    document.getElementById('kpiTotalSpent').textContent = `₹${Math.round(analytics.total_spent).toLocaleString('en-IN')}`;
    document.getElementById('kpiRemaining').textContent = `₹${Math.round(Math.max(0, analytics.remaining)).toLocaleString('en-IN')}`;
    document.getElementById('kpiImpulse').textContent = `${analytics.impulse_ratio}%`;
    document.getElementById('kpiScore').textContent = `${analytics.awareness_score}/100`;

    document.getElementById('kpiTxCount').textContent = `${data.expenses.length} entries`;
    document.getElementById('kpiDailySafe').textContent = `₹${Math.round(Math.max(0, analytics.remaining) / 30)} / day safe`;
    document.getElementById('kpiImpulseAmt').textContent = `₹${Math.round(analytics.type_totals.Impulse).toLocaleString('en-IN')} impulse`;
    document.getElementById('kpiScoreLabel').textContent = analytics.awareness_score >= 75 ? 'Mindful' : 'Needs Attention';

    const pct = Math.min(100, analytics.burn_rate);
    document.getElementById('budgetProgressBar').style.width = `${pct}%`;
    document.getElementById('burnRateText').textContent = `${analytics.burn_rate}% Used`;
    document.getElementById('daysLeftText').textContent = analytics.remaining < 0 ? 'Over Budget!' : 'On Track';

    renderNudges(analytics.nudges);
    renderChart(analytics);
    renderTable();
    updateSimulator();
    if (typeof data.savings_goal !== 'undefined') {
        const remGoal = Math.max(0, parseFloat(data.savings_goal) || 0);
        const navLabel = document.getElementById('navSavingsLabel');
        if (navLabel) navLabel.textContent = remGoal > 0 ? `Save Money (₹${remGoal.toLocaleString('en-IN')} left)` : 'Goal Completed ✓';
    }
}

function renderNudges(nudges) {
    const el = document.getElementById('nudgesContainer');
    el.innerHTML = nudges.map(n => `
        <div class="nudge-item ${n.level}">
            <h4>${n.title}</h4>
            <p>${n.desc}</p>
        </div>
    `).join('');
}

function updateSimulator() {
    if (!appState) return;
    const cut = parseInt(document.getElementById('simSlider').value, 10);
    document.getElementById('simPercentLabel').textContent = `Cut ${cut}%`;
    const monthlyImpulse = appState.analytics.type_totals.Impulse || 0;
    const yearly = Math.round(monthlyImpulse * (cut / 100) * 12);
    document.getElementById('simYearlySave').textContent = `₹${yearly.toLocaleString('en-IN')} / year`;
}

function renderChart(analytics) {
    const ctx = document.getElementById('spendingChart').getContext('2d');
    if (chartInstance) chartInstance.destroy();

    const labels = activeChartMode === 'category'
        ? Object.keys(analytics.category_totals)
        : Object.keys(analytics.type_totals);
    const values = activeChartMode === 'category'
        ? Object.values(analytics.category_totals)
        : Object.values(analytics.type_totals);
    const colors = activeChartMode === 'category'
        ? ['#0F766E', '#D97706', '#2563EB', '#E11D48', '#7C3AED', '#059669']
        : ['#0F766E', '#D97706', '#E11D48'];

    chartInstance = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{ data: values, backgroundColor: colors, borderColor: '#FFFFFF', borderWidth: 3 }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '64%',
            plugins: { legend: { position: 'right' } }
        }
    });
}

function renderTable() {
    if (!appState) return;
    const q = document.getElementById('searchInput').value.toLowerCase();
    const f = document.getElementById('filterType').value;
    const tbody = document.getElementById('expenseTableBody');

    const rows = appState.data.expenses.filter(exp =>
        (exp.title.toLowerCase().includes(q) || exp.category.toLowerCase().includes(q)) &&
        (f === 'ALL' || exp.type === f)
    );

    if (!rows.length) {
        tbody.innerHTML = `<tr><td colspan="6" class="center muted" style="padding:24px;">No expenses match. Click "Log Expense" or "Quick Simulate".</td></tr>`;
        return;
    }

    tbody.innerHTML = rows.map(exp => `
        <tr>
            <td><strong>${exp.title}</strong><br><small class="muted">${exp.note || 'Manual entry'}</small></td>
            <td>${exp.category}</td>
            <td><span class="pill-${exp.type}">${exp.type}</span></td>
            <td>${exp.date}</td>
            <td class="right"><strong>₹${Number(exp.amount).toLocaleString('en-IN')}</strong></td>
            <td class="center"><button type="button" class="icon-btn" onclick="deleteExpense('${exp.id}')"><i class="fa-solid fa-trash"></i></button></td>
        </tr>
    `).join('');
}

async function deleteExpense(id) {
    const res = await fetch('api.php?action=delete', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
    });
    const state = await res.json();
    showToast('Deleted');
    if (state && state.analytics) {
        appState = state;
        updateUI(appState);
    } else {
        fetchDashboard();
    }
}

function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2500);
}
