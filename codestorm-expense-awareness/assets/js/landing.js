
document.addEventListener('DOMContentLoaded', () => {
    initTypewriter();
    initScrollMoneyAnimation();
    initAuthControls();
});

function initTypewriter() {
    const words = ['next-gen', 'mindful', 'smart', 'zero-leak'];
    const el = document.getElementById('typewriterText');
    let wordIdx = 0;
    let charIdx = words[0].length;
    let deleting = true;

    setInterval(() => {
        const current = words[wordIdx];
        if (deleting) {
            charIdx--;
            el.textContent = current.slice(0, charIdx);
            if (charIdx === 0) {
                deleting = false;
                wordIdx = (wordIdx + 1) % words.length;
            }
        } else {
            charIdx++;
            el.textContent = current.slice(0, charIdx);
            if (charIdx === current.length) {
                setTimeout(() => { deleting = true; }, 1100);
            }
        }
    }, 115);
}

function initScrollMoneyAnimation() {
    const canvas = document.getElementById('moneyParticleCanvas');
    const ctx = canvas.getContext('2d');
    const stage = document.getElementById('money-flow');
    const floatingCards = document.querySelectorAll('.floating-money');
    const savingsEl = document.getElementById('scrollSimulatedSavings');
    const phaseEl = document.getElementById('scrollPhaseLabel');
    const headlineEl = document.getElementById('scrollStageHeadline');
    const progressEl = document.getElementById('scrollProgress');

    const symbols = ['₹', '$', '€', '₹', '₹'];
    const particles = Array.from({ length: 28 }, (_, i) => ({
        xRatio: (i * 37) % 100 / 100,
        yBase: (i * 53) % 100 / 100,
        radius: 14 + (i % 4) * 5,
        speed: 0.35 + (i % 5) * 0.14,
        symbol: symbols[i % symbols.length],
        hue: i % 3 === 0 ? '#111827' : (i % 3 === 1 ? '#0F766E' : '#B45309'),
        fill: i % 3 === 0 ? '#FEF9C3' : (i % 3 === 1 ? '#CCFBF1' : '#FEF3C7')
    }));

    let scrollProgress = 0;

    function resize() {
        const rect = canvas.getBoundingClientRect();
        canvas.width = rect.width * window.devicePixelRatio;
        canvas.height = rect.height * window.devicePixelRatio;
        ctx.setTransform(window.devicePixelRatio, 0, 0, window.devicePixelRatio, 0, 0);
    }
    resize();
    window.addEventListener('resize', resize);

    function updateScroll() {
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const globalPct = docHeight > 0 ? Math.min(1, Math.max(0, window.scrollY / docHeight)) : 0;
        if (progressEl) progressEl.style.width = `${globalPct * 100}%`;

        const stageRect = stage.getBoundingClientRect();
        const winH = window.innerHeight;
        const raw = (winH - stageRect.top) / (stageRect.height + winH);
        scrollProgress = Math.min(1, Math.max(0, raw));

        // Move floating money badges smoothly with scroll
        floatingCards.forEach(card => {
            const speed = parseFloat(card.dataset.speed || '0.5');
            const rot = parseFloat(card.dataset.rotate || '12');
            const yOffset = (scrollProgress - 0.5) * 220 * speed;
            const xOffset = Math.sin(scrollProgress * Math.PI * 2) * 26 * speed;
            const currentRot = (scrollProgress - 0.5) * rot * 2;
            card.style.transform = `translate3d(${xOffset}px, ${yOffset}px, 0) rotate(${currentRot}deg)`;
        });

        // Update simulated savings counter as user scrolls
        const simulatedSave = Math.round(scrollProgress * 36000);
        savingsEl.textContent = `₹${simulatedSave.toLocaleString('en-IN')}`;

        if (scrollProgress < 0.3) {
            phaseEl.textContent = 'Phase 1: Tracking daily student micro-spends...';
            headlineEl.textContent = 'Every scroll reveals hidden spending patterns';
        } else if (scrollProgress < 0.7) {
            phaseEl.textContent = 'Phase 2: Cutting impulse leakage boosts monthly runway';
            headlineEl.textContent = 'Watch unplanned leaks turn into savings';
        } else {
            phaseEl.textContent = 'Phase 3: Ready to set your real monthly budget!';
            headlineEl.textContent = 'Lock in your monthly expense awareness goal';
        }
    }

    window.addEventListener('scroll', updateScroll, { passive: true });
    updateScroll();

    function drawParticles() {
        const w = canvas.clientWidth;
        const h = canvas.clientHeight;
        ctx.clearRect(0, 0, w, h);

        particles.forEach((p, idx) => {
            const dir = idx % 2 === 0 ? -1 : 1;
            const y = ((p.yBase * h + scrollProgress * 260 * p.speed * dir) % h + h) % h;
            const x = p.xRatio * w + Math.sin(scrollProgress * Math.PI * 3 + idx) * 18;

            ctx.save();
            ctx.beginPath();
            ctx.arc(x, y, p.radius, 0, Math.PI * 2);
            ctx.fillStyle = p.fill;
            ctx.fill();
            ctx.lineWidth = 1.5;
            ctx.strokeStyle = 'rgba(17, 24, 39, 0.16)';
            ctx.stroke();

            ctx.fillStyle = p.hue;
            ctx.font = `700 ${Math.round(p.radius * 0.95)}px "Space Grotesk", sans-serif`;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(p.symbol, x, y + 1);
            ctx.restore();
        });

        requestAnimationFrame(drawParticles);
    }
    drawParticles();
}

function initAuthControls() {
    const tabLogin = document.getElementById('tabLogin');
    const tabRegister = document.getElementById('tabRegister');
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const alertBox = document.getElementById('authAlert');

    function switchAuthMode(mode) {
        alertBox.style.display = 'none';
        if (mode === 'register') {
            tabRegister.classList.add('active');
            tabLogin.classList.remove('active');
            registerForm.classList.add('active');
            loginForm.classList.remove('active');
        } else {
            tabLogin.classList.add('active');
            tabRegister.classList.remove('active');
            loginForm.classList.add('active');
            registerForm.classList.remove('active');
        }
    }

    document.querySelectorAll('.open-auth-btn, .open-auth-link').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const mode = btn.dataset.mode || 'login';
            switchAuthMode(mode);
            document.getElementById('auth-section').scrollIntoView({ behavior: 'smooth' });
        });
    });

    tabLogin.addEventListener('click', () => switchAuthMode('login'));
    tabRegister.addEventListener('click', () => switchAuthMode('register'));

    function showAlert(msg, isError = true) {
        alertBox.textContent = msg;
        alertBox.className = 'auth-alert ' + (isError ? 'error' : 'success');
        alertBox.style.display = 'block';
    }

    function isValidGmail(email) {
        return /^[a-z0-9._%+-]+@gmail\.com$/i.test((email || '').trim());
    }

    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = Object.fromEntries(new FormData(e.target).entries());
        if (!isValidGmail(formData.email)) {
            showAlert('Please enter a valid @gmail.com address.', true);
            return;
        }
        const res = await fetch('auth.php?action=login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(formData)
        });
        const data = await res.json();
        if (data.status === 'success') {
            showAlert(data.message, false);
            setTimeout(() => window.location.href = data.redirect, 450);
        } else {
            showAlert(data.message, true);
        }
    });

    registerForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = Object.fromEntries(new FormData(e.target).entries());
        if (!isValidGmail(formData.email)) {
            showAlert('Please enter a valid @gmail.com address.', true);
            return;
        }
        const res = await fetch('auth.php?action=register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(formData)
        });
        const data = await res.json();
        if (data.status === 'success') {
            showAlert(data.message, false);
            setTimeout(() => window.location.href = data.redirect, 450);
        } else {
            showAlert(data.message, true);
        }
    });

    document.getElementById('btnQuickDemo').addEventListener('click', async () => {
        const res = await fetch('auth.php?action=demo_login', { method: 'POST' });
        const data = await res.json();
        if (data.status === 'success') window.location.href = data.redirect;
    });
}
