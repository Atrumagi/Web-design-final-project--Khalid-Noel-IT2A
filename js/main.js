(function () {
    const hero = document.querySelector('.hero');
    if (hero) {
        const canvas = document.createElement('canvas');
        canvas.className = 'matrix-wallpaper';
        canvas.setAttribute('aria-hidden', 'true');
        hero.prepend(canvas);

        const context = canvas.getContext('2d');
        const fontSize = 18;
        let columns = 0;
        let drops = [];
        let animationFrame = 0;

        function resizeMatrix() {
            const scale = window.devicePixelRatio || 1;
            const rect = hero.getBoundingClientRect();
            canvas.width = rect.width * scale;
            canvas.height = rect.height * scale;
            canvas.style.width = rect.width + 'px';
            canvas.style.height = rect.height + 'px';
            context.setTransform(scale, 0, 0, scale, 0, 0);
            columns = Math.ceil(rect.width / fontSize);
            drops = Array.from({ length: columns }, () => Math.random() * -40);
        }

        function drawMatrix() {
            context.fillStyle = 'rgba(5, 8, 6, 0.09)';
            context.fillRect(0, 0, canvas.clientWidth, canvas.clientHeight);
            context.fillStyle = '#39ff88';
            context.font = fontSize + 'px monospace';

            for (let i = 0; i < drops.length; i += 1) {
                const binary = Math.random() > 0.5 ? '1' : '0';
                const x = i * fontSize;
                const y = drops[i] * fontSize;
                context.shadowBlur = 7;
                context.shadowColor = 'rgba(57, 255, 136, 0.45)';
                context.fillText(binary, x, y);
                context.shadowBlur = 0;
                if (y > canvas.clientHeight && Math.random() > 0.955) {
                    drops[i] = 0;
                }
                drops[i] += 0.28;
            }
            animationFrame = window.requestAnimationFrame(drawMatrix);
        }

        resizeMatrix();
        drawMatrix();
        window.addEventListener('resize', resizeMatrix);
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                window.cancelAnimationFrame(animationFrame);
            } else {
                drawMatrix();
            }
        });
    }

    const navToggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.primary-nav');

    if (navToggle && nav) {
        navToggle.addEventListener('click', () => {
            const open = nav.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', String(open));
            navToggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
            document.body.classList.toggle('nav-open', open);
        });
    }

    const reveals = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        reveals.forEach((item) => observer.observe(item));
    } else {
        reveals.forEach((item) => item.classList.add('visible'));
    }

    const backToTop = document.querySelector('.back-to-top');
    if (backToTop) {
        window.addEventListener('scroll', () => {
            backToTop.classList.toggle('visible', window.scrollY > 500);
        }, { passive: true });
        backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    document.querySelectorAll('[data-validate]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
            }
        });
    });

    const careers = [
        { title: 'Ethical Hacker', status: 'High demand', description: 'Find vulnerabilities before attackers do by testing systems, networks, and applications legally and responsibly.', skills: ['Penetration testing', 'Network security', 'Web security'] },
        { title: 'Digital Forensics Analyst', status: 'Investigative', description: 'Investigate incidents by preserving evidence, examining digital devices, and reconstructing how security events happened.', skills: ['Evidence handling', 'Malware analysis', 'Incident response'] },
        { title: 'Chief Information Security Officer', status: 'Leadership', description: 'Lead an organization’s security strategy, risk decisions, compliance programs, and executive reporting.', skills: ['Risk strategy', 'Governance', 'Business leadership'] },
        { title: 'Cybersecurity Architect', status: 'Strategic', description: 'Design secure systems and defensive architectures that protect applications, data, cloud platforms, and users.', skills: ['Security design', 'Cloud security', 'Zero trust'] }
    ];

    const careerTabs = document.querySelectorAll('.career-tab');
    const careerDetail = document.querySelector('.career-detail');
    let careerTimer = null;
    let activeCareer = 0;

    function showCareer(index, userInitiated = false) {
        if (!careerDetail) return;
        activeCareer = index;
        const career = careers[index];

        careerTabs.forEach((tab, tabIndex) => {
            const active = tabIndex === index;
            tab.classList.toggle('active', active);
            tab.setAttribute('aria-selected', String(active));
        });

        careerDetail.classList.remove('career-switch');
        void careerDetail.offsetWidth;
        careerDetail.innerHTML =
            '<div class="career-detail-head">' +
                '<span class="career-index">0' + (index + 1) + ' / 04</span>' +
                '<span class="career-status">' + career.status + '</span>' +
            '</div>' +
            '<h3>' + career.title + '</h3>' +
            '<p>' + career.description + '</p>' +
            '<div class="career-skills">' +
                career.skills.map((skill) => '<span>' + skill + '</span>').join('') +
            '</div>' +
            '<a class="text-link" href="contact.php?interest=defensive-operations">Explore the pathway &rarr;</a>';
        careerDetail.classList.add('career-switch');

        if (userInitiated && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) restartCareerTimer();
    }

    function restartCareerTimer() {
        if (careerTimer) window.clearInterval(careerTimer);
        careerTimer = window.setInterval(() => {
            showCareer((activeCareer + 1) % careers.length);
        }, 4500);
    }

    if (careerTabs.length && careerDetail) {
        careerTabs.forEach((tab) => {
            tab.addEventListener('click', () => showCareer(Number(tab.dataset.career), true));
        });
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            restartCareerTimer();
        }
    }
})();
