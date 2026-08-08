/* ─── TAFRAN FAST FOOD — main.js ─────────────────────── */

// ─── CURSOR ───────────────────────────────────────────────
document.addEventListener('mousemove', e => {
    document.documentElement.style.setProperty('--cx', e.clientX + 'px');
    document.documentElement.style.setProperty('--cy', e.clientY + 'px');
});

// ─── PRELOADER ────────────────────────────────────────────
window.addEventListener('load', () => {
    setTimeout(() => {
        document.getElementById('preloader').classList.add('hidden');
    }, 2000);
});

// ─── NAVBAR SCROLL ────────────────────────────────────────
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    if (window.scrollY > 60) navbar.classList.add('scrolled');
    else navbar.classList.remove('scrolled');
}, { passive: true });

// ─── PARTICLE CANVAS ──────────────────────────────────────
const canvas = document.getElementById('particleCanvas');
const ctx = canvas.getContext('2d');

function resize() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
}
resize();
window.addEventListener('resize', resize, { passive: true });

const PARTICLE_COUNT = 55;
const particles = [];

const COLORS = [
    'rgba(232, 40, 28, ALPHA)',
    'rgba(255, 107, 44, ALPHA)',
    'rgba(255, 184, 0, ALPHA)',
];

class Particle {
    constructor() { this.reset(true); }
    reset(init) {
        this.x = Math.random() * canvas.width;
        this.y = init ? Math.random() * canvas.height : canvas.height + 10;
        this.r = Math.random() * 2 + 0.5;
        this.speed = Math.random() * 0.4 + 0.15;
        this.drift = (Math.random() - 0.5) * 0.3;
        this.alpha = Math.random() * 0.5 + 0.1;
        this.color = COLORS[Math.floor(Math.random() * COLORS.length)].replace('ALPHA', this.alpha);
        this.pulse = Math.random() * Math.PI * 2;
        this.pulseSpeed = Math.random() * 0.02 + 0.005;
    }
    update() {
        this.y -= this.speed;
        this.x += this.drift;
        this.pulse += this.pulseSpeed;
        if (this.y < -10) this.reset(false);
    }
    draw() {
        const r = this.r + Math.sin(this.pulse) * 0.5;
        ctx.beginPath();
        ctx.arc(this.x, this.y, r, 0, Math.PI * 2);
        ctx.fillStyle = this.color;
        ctx.fill();
    }
}

for (let i = 0; i < PARTICLE_COUNT; i++) particles.push(new Particle());

function animateParticles() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    particles.forEach(p => { p.update(); p.draw(); });
    requestAnimationFrame(animateParticles);
}
animateParticles();

// ─── HERO PARALLAX ────────────────────────────────────────
const heroScene = document.getElementById('heroScene');
if (heroScene) {
    window.addEventListener('mousemove', e => {
        const cx = window.innerWidth / 2;
        const cy = window.innerHeight / 2;
        const dx = (e.clientX - cx) / cx;
        const dy = (e.clientY - cy) / cy;

        const foods = heroScene.querySelectorAll('.floating-food');
        foods.forEach((el, i) => {
            const depth = (i + 1) * 6;
            el.style.transform += `translate(${dx * depth}px, ${dy * depth}px)`;
        });
    }, { passive: true });
}

// ─── ABOUT 3D CARD TILT ───────────────────────────────────
const card3d = document.getElementById('about3dCard');
if (card3d) {
    card3d.parentElement.addEventListener('mousemove', e => {
        const rect = card3d.getBoundingClientRect();
        const cx = rect.left + rect.width / 2;
        const cy = rect.top + rect.height / 2;
        const dx = (e.clientX - cx) / rect.width * 16;
        const dy = (e.clientY - cy) / rect.height * 10;
        card3d.style.transform = `rotateY(${dx}deg) rotateX(${-dy}deg)`;
    });
    card3d.parentElement.addEventListener('mouseleave', () => {
        card3d.style.transform = 'rotateY(0) rotateX(0)';
        card3d.style.transition = 'transform 0.5s ease';
    });
    card3d.parentElement.addEventListener('mouseenter', () => {
        card3d.style.transition = 'transform 0.1s linear';
    });
}

// ─── MENU FILTER ──────────────────────────────────────────
const filterBtns = document.querySelectorAll('.filter-btn');
const menuCards = document.querySelectorAll('.menu-card');

filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const cat = btn.dataset.cat;
        menuCards.forEach(card => {
            if (cat === 'all' || card.dataset.cat === cat) {
                card.classList.remove('hidden');
                card.classList.add('fade-in');
                setTimeout(() => card.classList.remove('fade-in'), 400);
            } else {
                card.classList.add('hidden');
            }
        });
    });
});

// ─── MENU CARD 3D TILT ────────────────────────────────────
menuCards.forEach(card => {
    card.addEventListener('mousemove', e => {
        const rect = card.getBoundingClientRect();
        const cx = rect.left + rect.width / 2;
        const cy = rect.top + rect.height / 2;
        const dx = (e.clientX - cx) / rect.width * 12;
        const dy = (e.clientY - cy) / rect.height * 8;
        const inner = card.querySelector('.card-inner');
        inner.style.transform = `translateY(-6px) rotateY(${dx}deg) rotateX(${-dy}deg)`;
    });
    card.addEventListener('mouseleave', () => {
        const inner = card.querySelector('.card-inner');
        inner.style.transform = 'translateY(0) rotateY(0) rotateX(0)';
        inner.style.transition = 'transform 0.5s ease, box-shadow 0.5s ease, border-color 0.5s ease';
    });
    card.addEventListener('mouseenter', () => {
        const inner = card.querySelector('.card-inner');
        inner.style.transition = 'transform 0.08s linear, box-shadow 0.5s ease, border-color 0.5s ease';
    });
});

// ─── SCROLL REVEAL ────────────────────────────────────────
const revealEls = document.querySelectorAll('.reveal');
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.15 });

revealEls.forEach(el => revealObserver.observe(el));

// ─── CART ─────────────────────────────────────────────────
let cart = [];

function addToCart(name, price, emoji) {
    cart.push({ name, price, emoji });
    renderCart();
    showToast(`${emoji} ${name} added!`);
    animateCartBadge();
}

function renderCart() {
    const itemsEl = document.getElementById('cartItems');
    const totalEl = document.getElementById('cartTotal');
    const countEl = document.getElementById('cartCount');

    countEl.textContent = cart.length;

    if (cart.length === 0) {
        itemsEl.innerHTML = '<p style="color:var(--text-dim);font-size:0.8rem;text-align:center;padding:1rem">No items yet</p>';
        totalEl.textContent = '₹0';
        return;
    }

    itemsEl.innerHTML = cart.map((item, i) => `
        <div class="cart-item">
            <span>${item.emoji}</span>
            <span class="cart-item-name">${item.name}</span>
            <span class="cart-item-price">₹${item.price}</span>
            <button onclick="removeFromCart(${i})" style="background:none;border:none;color:var(--text-dim);cursor:pointer;font-size:0.75rem;">✕</button>
        </div>
    `).join('');

    const total = cart.reduce((s, i) => s + i.price, 0);
    totalEl.textContent = '₹' + total;
}

function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
    animateCartBadge();
}

function toggleCart() {
    const panel = document.getElementById('cartPanel');
    panel.classList.toggle('open');
}

function showToast(msg) {
    const toast = document.getElementById('cartToast');
    document.getElementById('toastMsg').textContent = msg;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 2200);
}

function animateCartBadge() {
    const badge = document.getElementById('cartCount');
    badge.classList.remove('bounce');
    void badge.offsetWidth;
    badge.classList.add('bounce');
}

// Initialize cart display
renderCart();

// ─── SMOOTH ACTIVE NAV LINK ───────────────────────────────
const sections = document.querySelectorAll('section[id]');
const navLinks = document.querySelectorAll('.nav-link');

const sectionObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            navLinks.forEach(l => l.style.color = '');
            const active = document.querySelector(`.nav-link[href="#${entry.target.id}"]`);
            if (active) active.style.color = '#E8281C';
        }
    });
}, { threshold: 0.5 });

sections.forEach(s => sectionObserver.observe(s));

// ─── CLOSE CART ON OUTSIDE CLICK ─────────────────────────
document.addEventListener('click', e => {
    const panel = document.getElementById('cartPanel');
    const cartBtn = document.getElementById('floatCart');
    if (panel.classList.contains('open') && !panel.contains(e.target) && !cartBtn.contains(e.target)) {
        panel.classList.remove('open');
    }
});

// ─── FOOD EMOJI CLICK BURST ───────────────────────────────
document.querySelectorAll('.floating-food').forEach(el => {
    el.style.cursor = 'pointer';
    el.addEventListener('click', e => {
        const burst = document.createElement('div');
        burst.style.cssText = `
            position:fixed;
            left:${e.clientX}px;
            top:${e.clientY}px;
            font-size:2rem;
            pointer-events:none;
            z-index:9999;
            transform:translate(-50%,-50%);
            animation:burstOut 0.6s ease forwards;
        `;
        burst.textContent = el.textContent;
        document.body.appendChild(burst);
        setTimeout(() => burst.remove(), 600);
    });
});

// Add burst keyframes dynamically
const burstStyle = document.createElement('style');
burstStyle.textContent = `@keyframes burstOut {
    from { transform:translate(-50%,-50%) scale(1); opacity:1; }
    to   { transform:translate(-50%,-120%) scale(2); opacity:0; }
}`;
document.head.appendChild(burstStyle);

console.log('%cTafran Fast Food 🍕', 'color:#E8281C;font-size:2rem;font-weight:bold');
console.log('%cBuilt with ❤️ for Mumbai', 'color:#FFB800;font-size:1rem');