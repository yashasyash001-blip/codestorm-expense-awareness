# ⚡ CodeStorm Pulse — Student Expense Awareness & Daily Savings Vault

**CodeStorm Pulse** is a behavioral finance and expense awareness web application built specifically for students. Unlike standard expense trackers that merely list transactions, CodeStorm Pulse evaluates **spending psychology**—distinguishing **Needs**, **Wants**, and **Impulse** purchases—to calculate a live **Financial Awareness Score** and guide daily savings habits.

---

## ✨ Key Specialities & Features

### 1. 🚀 Instant One-Click Demo Mode
* **Zero-Friction Exploration:** Visitors or evaluators can launch the full dashboard in one click using **Demo Mode** (`alex@gmail.com` / `codestorm123`) without filling out a registration form.
* **Pre-Seeded Realistic Student Ledger:** Automatically loads a curated student financial profile (`₹15,000` monthly budget, `₹3,000` savings goal, and 10 categorized campus expenses across Food, Transport, Academics, Utilities, Entertainment, and Shopping) so charts, burn-rate meters, and behavioral nudges work immediately.
* **One-Click Sample Reset:** Includes a **Sample Data** button in the top navigation bar to restore demo transactions anytime during presentations or testing.

### 2. 💰 Goal-Shrinking "Save Money" Mode (`savings_goal.php`)
* **Dedicated Savings Vault Page:** Clicking **Save Money** in the dashboard header opens a focused savings page displaying remaining goal balance, total saved so far, completion progress bar, and a dynamically calculated daily savings target based on remaining days in the month.
* **Interactive "Save for Today" Deduction:** Pressing **Save for Today** actively **reduces** the saved amount directly from your remaining goal savings target, triggers celebratory confetti feedback, and records timestamped entries in the **Savings Log**.
* **Flexible Goal Targets:** Supports quick-select preset chips (`₹1,500`, `₹3,000`, `₹5,000`, `₹8,000`) or custom savings goals.

### 3. 🧠 Behavioral Spending Psychology & Awareness Score
* **Need vs. Want vs. Impulse Tagging:** Every logged expense is classified by intent rather than category alone, exposing hidden impulse leakage (e.g., midnight food deliveries or flash sales).
* **Dynamic Awareness Score (0–100):** Real-time algorithmic score factoring in monthly budget burn rate, impulse spending ratio, and Want-to-Need balance.
* **Actionable Smart Nudges & Quick Simulator:** Generates tailored alerts when impulse spending or single-category concentration crosses healthy thresholds, plus a **Quick Simulate** tool to preview how an unplanned purchase impacts your remaining budget before buying.

### 4. 🔐 Gmail Authentication & Guided 50/30/20 Onboarding
* **Strict `@gmail.com` Validation & Secure Hashing:** Supports Gmail registration and login backed by PHP `password_hash()` / `password_verify()` and MySQL persistence.
* **First-Time Budget Setup (`setup_budget.php`):** Guides newly registered users through setting their monthly allowance with live **50% Needs / 30% Wants / 20% Savings** allocation previews.

---

## 🛠️ Tech Stack

* **Frontend:** HTML5, CSS3 (Custom editorial UI & animations), Vanilla JavaScript (ES6+ Fetch API, Canvas Confetti)
* **Backend:** PHP 8+ with PDO (Prepared Statements)
* **Database:** MySQL / MariaDB (`database.sql` ready for XAMPP phpMyAdmin)

---

## 📂 Project Structure

```text
codestorm-expense-awareness/
├── index.php              # Landing page with Gmail Login, Register & Demo Mode
├── auth.php               # Authentication controller (Register, Login, Demo Login, Logout)
├── setup_budget.php       # Guided 50/30/20 monthly budget onboarding
├── dashboard.php          # Main expense awareness dashboard & analytics ledger
├── savings_goal.php       # Dedicated "Save Money" & "Save for Today" goal tracker page
├── api.php                # REST-style JSON API for expenses, budgets, analytics & savings
├── db.php                 # PDO MySQL database connection & sample data seeder
├── database.sql           # Complete MySQL schema & seed data for XAMPP import
├── assets/
│   ├── css/style.css      # Responsive styling & interactive animations
│   └── js/
│       ├── landing.js     # Scroll storytelling & auth form handlers
│       └── app.js         # Dashboard state, charts, nudges & quick simulator
└── README.md              # Project documentation
```

---

## ⚙️ Local Setup Guide (XAMPP + MySQL)

1. **Clone or Extract Repository**
   * Place the project folder inside your XAMPP web root:
     ```text
     C:\xampp\htdocs\codestorm-expense-awareness\
     ```
2. **Start Services**
   * Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. **Import MySQL Database**
   * Open **phpMyAdmin** at `http://localhost/phpmyadmin/`.
   * Click **Import** in the top menu, select `database.sql` from this repository, and click **Import / Go**.
   * This automatically creates the `codestorm_pulse` database with `users`, `expenses`, and `savings_logs` tables.
4. **Launch the App**
   * Visit `http://localhost/codestorm-expense-awareness/` in your browser.
   * Use **Demo Mode** or sign in with:
     * **Gmail:** `alex@gmail.com`
     * **Password:** `codestorm123`

---

## 👥 Team CodeStorm
Built to help students turn everyday spending data into mindful financial habits.
