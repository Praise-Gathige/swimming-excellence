document.addEventListener('DOMContentLoaded', function() {
    // Reveal on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); } });
    }, { threshold: 0.2 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    // Active nav highlight - FIXED
    const sections = document.querySelectorAll('section[id], header[id]');
    const navLinks = document.querySelectorAll('.nav-links a');
    
    function updateActiveNav() {
        let current = '';
        const scrollPos = window.scrollY + 100;
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionBottom = sectionTop + section.offsetHeight;
            
            if (scrollPos >= sectionTop && scrollPos < sectionBottom) {
                current = section.getAttribute('id');
            }
        });
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            const href = link.getAttribute('href').substring(1);
            if (href === current) {
                link.classList.add('active');
            }
        });
    }
    
    window.addEventListener('scroll', updateActiveNav);
    updateActiveNav();

    // Smooth scroll
    document.querySelectorAll('.nav-links a, .primary-btn[href^="#"]').forEach(link => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            if (href && href.startsWith('#')) {
                e.preventDefault();
                const target = document.getElementById(href.substring(1));
                if (target) window.scrollTo({ top: target.offsetTop - 80, behavior: 'smooth' });
            }
        });
    });

    // Pace calculator
    const calcBtn = document.getElementById('calc-btn');
    if (calcBtn) {
        calcBtn.addEventListener('click', () => {
            const timeStr = document.getElementById('calc-time').value.trim();
            const dist = parseFloat(document.getElementById('calc-distance').value);
            const result = document.getElementById('pace-result');
            
            if (!timeStr || !dist) {
                result.innerHTML = 'Enter time and distance';
                return;
            }
            
            let secs;
            if (timeStr.includes(':')) {
                const parts = timeStr.split(':');
                secs = parseInt(parts[0]) * 60 + parseFloat(parts[1]);
            } else {
                secs = parseFloat(timeStr);
            }
            
            const pace = (secs / dist) * 100;
            const mins = Math.floor(pace / 60);
            const secPart = (pace % 60).toFixed(1);
            result.innerHTML = `<strong>${mins}:${secPart.padStart(4,'0')} /100m</strong>`;
        });
    }

    // Confirm before overwriting PB
    const form = document.querySelector('.challenge-form');
    if (form) {
        form.addEventListener('submit', (e) => {
            if (document.querySelector('.pb-display')) {
                if (!confirm('Overwrite your PB?')) e.preventDefault();
            }
        });
    }

    // Click stroke card to fill form
    document.querySelectorAll('.stroke-card').forEach(card => {
        card.addEventListener('click', function() {
            const name = this.querySelector('h3')?.textContent;
            const select = document.querySelector('select[name="stroke"]');
            if (select && name) select.value = name;
        });
    });
});