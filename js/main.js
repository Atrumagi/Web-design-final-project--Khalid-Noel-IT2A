(function () {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const animatedSections = Array.from(document.querySelectorAll('.hero, .page-hero'));
    if (!reducedMotion) {
        animatedSections.forEach((section) => {
            const canvas = document.createElement('canvas');
            canvas.className = 'matrix-wallpaper';
            canvas.setAttribute('aria-hidden', 'true');
            section.prepend(canvas);

            const context = canvas.getContext('2d');
            const fontSize = 18;
            let columns = 0;
            let drops = [];
            let animationFrame = 0;
            let lastDraw = 0;
            const frameInterval = 1000 / 30;

            function resizeMatrix() {
                const scale = window.devicePixelRatio || 1;
                const rect = section.getBoundingClientRect();
                canvas.width = rect.width * scale;
                canvas.height = rect.height * scale;
                canvas.style.width = rect.width + 'px';
                canvas.style.height = rect.height + 'px';
                context.setTransform(scale, 0, 0, scale, 0, 0);
                columns = Math.ceil(rect.width / fontSize);
                drops = Array.from({ length: columns }, () => Math.random() * -40);
            }

            function drawMatrix() {
                animationFrame = window.requestAnimationFrame(drawMatrix);
                const now = window.performance.now();
                if (now - lastDraw < frameInterval) return;
                lastDraw = now;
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
            }

            if (context) {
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
            } else {
                canvas.remove();
            }
        });
    }

    const navToggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.primary-nav');

    if (navToggle && nav) {
        function setNavigationOpen(open) {
            nav.classList.toggle('open', open);
            navToggle.setAttribute('aria-expanded', String(open));
            navToggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
            document.body.classList.toggle('nav-open', open);
        }

        navToggle.addEventListener('click', () => {
            setNavigationOpen(navToggle.getAttribute('aria-expanded') !== 'true');
        });

        nav.addEventListener('click', (event) => {
            if (event.target.closest('a')) setNavigationOpen(false);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && navToggle.getAttribute('aria-expanded') === 'true') {
                setNavigationOpen(false);
                navToggle.focus();
            }
        });
    }

    const themeToggle = document.querySelector('[data-theme-toggle]');
    const themeLabel = document.querySelector('[data-theme-label]');
    const themeIcon = document.querySelector('[data-theme-icon]');
    let savedTheme = null;
    try {
        savedTheme = window.localStorage.getItem('sentinelAcademyTheme');
    } catch (error) {
        console.warn('Theme preference could not be loaded from browser storage.', error);
    }

    function applyTheme(theme, savePreference) {
        const isLight = theme === 'light';
        document.documentElement.dataset.theme = isLight ? 'light' : 'dark';
        if (themeToggle) {
            themeToggle.setAttribute('aria-pressed', String(isLight));
            themeToggle.setAttribute('aria-label', isLight ? 'Switch to dark theme' : 'Switch to light theme');
        }
        if (themeLabel) themeLabel.textContent = isLight ? 'Dark mode' : 'Light mode';
        if (themeIcon) themeIcon.textContent = isLight ? '☾' : '☼';
        if (savePreference) {
            try {
                window.localStorage.setItem('sentinelAcademyTheme', isLight ? 'light' : 'dark');
            } catch (error) {
                console.warn('Theme preference could not be saved to browser storage.', error);
            }
        }
    }

    const initialTheme = savedTheme === 'light' || savedTheme === 'dark'
        ? savedTheme
        : (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark');
    applyTheme(initialTheme, false);
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const nextTheme = document.documentElement.dataset.theme === 'light' ? 'dark' : 'light';
            applyTheme(nextTheme, true);
        });
    }

    const resourceGrid = document.querySelector('[data-resource-grid]');
    if (resourceGrid) {
        const resourceCards = Array.from(resourceGrid.querySelectorAll('[data-resource-category]'));
        const resourceFilters = Array.from(document.querySelectorAll('[data-resource-filter]'));
        const resourceSearch = document.querySelector('[data-resource-search]');
        const resourceCount = document.querySelector('[data-resource-count]');
        const resourceEmpty = document.querySelector('[data-resource-empty]');
        let activeResourceFilter = 'all';

        function filterResources() {
            const query = resourceSearch ? resourceSearch.value.trim().toLowerCase() : '';
            let visibleCount = 0;
            resourceCards.forEach((card) => {
                const matchesCategory = activeResourceFilter === 'all' || card.dataset.resourceCategory === activeResourceFilter;
                const matchesSearch = !query || card.textContent.toLowerCase().includes(query);
                card.hidden = !(matchesCategory && matchesSearch);
                if (!card.hidden) visibleCount += 1;
            });
            if (resourceCount) resourceCount.textContent = visibleCount + (visibleCount === 1 ? ' resource shown' : ' resources shown');
            if (resourceEmpty) resourceEmpty.hidden = visibleCount !== 0;
        }

        resourceFilters.forEach((button) => {
            button.addEventListener('click', () => {
                activeResourceFilter = button.dataset.resourceFilter;
                resourceFilters.forEach((filter) => {
                    const active = filter === button;
                    filter.classList.toggle('active', active);
                    filter.setAttribute('aria-pressed', String(active));
                });
                filterResources();
            });
        });
        if (resourceSearch) resourceSearch.addEventListener('input', filterResources);
        filterResources();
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
        { title: 'Ethical Hacker', status: 'High demand', description: 'Find vulnerabilities before attackers do by testing systems, networks, and applications legally and responsibly.', skills: ['Penetration testing', 'Network security', 'Web security'], icon: '<svg viewBox="0 0 24 24"><path d="M12 3 19 6v5c0 4.6-2.9 8-7 9.8C7.9 19 5 15.6 5 11V6l7-3Z"/><path d="m9 12 2 2 4-5"/></svg>' },
        { title: 'Digital Forensics Analyst', status: 'Investigative', description: 'Investigate incidents by preserving evidence, examining digital devices, and reconstructing how security events happened.', skills: ['Evidence handling', 'Malware analysis', 'Incident response'], icon: '<svg viewBox="0 0 24 24"><circle cx="10" cy="10" r="5"/><path d="m14 14 5 5M8 10h4M10 8v4"/></svg>' },
        { title: 'Chief Information Security Officer', status: 'Leadership', description: 'Lead an organization’s security strategy, risk decisions, compliance programs, and executive reporting.', skills: ['Risk strategy', 'Governance', 'Business leadership'], icon: '<svg viewBox="0 0 24 24"><path d="M4 20v-9h16v9M7 11V7l5-3 5 3v4M9 20v-5h6v5M2 20h20"/></svg>' },
        { title: 'Cybersecurity Architect', status: 'Strategic', description: 'Design secure systems and defensive architectures that protect applications, data, cloud platforms, and users.', skills: ['Security design', 'Cloud security', 'Zero trust'], icon: '<svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="8.5" y="14" width="7" height="7" rx="1"/><path d="M6.5 10v2h11v-2M12 12v2"/></svg>' },
        { title: 'SOC Analyst', status: 'Fast response', description: 'Monitor alerts, investigate suspicious activity, and coordinate defensive action during security incidents.', skills: ['Threat monitoring', 'SIEM tools', 'Incident triage'], icon: '<svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="12" rx="2"/><path d="M8 21h8M12 17v4M8 9l2 2-2 2M13 13h3"/></svg>' },
        { title: 'Security Engineer', status: 'Technical', description: 'Build and maintain protective systems that secure software, networks, identity, and infrastructure.', skills: ['Security tooling', 'Automation', 'System hardening'], icon: '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/></svg>' },
        { title: 'Cloud Security Specialist', status: 'Cloud-first', description: 'Protect cloud workloads and identities through secure configuration, monitoring, and resilient architecture.', skills: ['Cloud IAM', 'Threat detection', 'Compliance'], icon: '<svg viewBox="0 0 24 24"><path d="M7 18h10a4 4 0 0 0 1-7.87A6 6 0 0 0 6.4 8.2 5 5 0 0 0 7 18Z"/><path d="M12 12v7M9 14l3-3 3 3"/></svg>' }
    ];

    const careerTabs = document.querySelectorAll('.career-tab');
    const careerDetail = document.querySelector('.career-detail');
    const careerTabList = document.querySelector('[role="tablist"]');
    let careerTimer = null;
    let careerPaused = false;
    let careerHovered = false;
    let careerFocused = false;
    let activeCareer = 0;

    function showCareer(index, userInitiated = false) {
        if (!careerDetail) return;
        activeCareer = index;
        const career = careers[index];

        careerTabs.forEach((tab, tabIndex) => {
            const active = tabIndex === index;
            tab.classList.toggle('active', active);
            tab.setAttribute('aria-selected', String(active));
            tab.tabIndex = active ? 0 : -1;
        });

        careerDetail.classList.remove('career-switch');
        void careerDetail.offsetWidth;
        careerDetail.innerHTML =
            '<div class="career-detail-head">' +
                '<span class="career-index">0' + (index + 1) + ' / 07</span>' +
                '<span class="career-status">' + career.status + '</span>' +
            '</div>' +
            '<div class="career-detail-icon" aria-hidden="true">' + career.icon + '</div>' +
            '<h3>' + career.title + '</h3>' +
            '<p>' + career.description + '</p>' +
            '<div class="career-skills">' +
                career.skills.map((skill) => '<span>' + skill + '</span>').join('') +
            '</div>' +
            '<a class="text-link" href="services.php">Explore training programs &rarr;</a>';
        careerDetail.classList.add('career-switch');

        if (userInitiated && !reducedMotion) restartCareerTimer();
    }

    function restartCareerTimer() {
        if (careerTimer) window.clearInterval(careerTimer);
        careerTimer = null;
        if (!reducedMotion && !careerPaused) {
            careerTimer = window.setInterval(() => {
                showCareer((activeCareer + 1) % careers.length);
            }, 4500);
        }
    }

    function updateCareerPause() {
        careerPaused = careerHovered || careerFocused;
        restartCareerTimer();
    }

    if (careerTabs.length && careerDetail) {
        careerTabs.forEach((tab, index) => {
            tab.addEventListener('click', () => showCareer(Number(tab.dataset.career), true));
            tab.addEventListener('keydown', (event) => {
                let nextIndex = index;
                if (event.key === 'ArrowRight' || event.key === 'ArrowDown') nextIndex = (index + 1) % careerTabs.length;
                else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') nextIndex = (index - 1 + careerTabs.length) % careerTabs.length;
                else if (event.key === 'Home') nextIndex = 0;
                else if (event.key === 'End') nextIndex = careerTabs.length - 1;
                else return;
                event.preventDefault();
                careerTabs[nextIndex].focus();
                showCareer(nextIndex, true);
            });
        });

        showCareer(activeCareer);
        if (careerTabList) {
            careerTabList.addEventListener('pointerenter', () => {
                careerHovered = true;
                updateCareerPause();
            });
            careerTabList.addEventListener('pointerleave', () => {
                careerHovered = false;
                updateCareerPause();
            });
            careerTabList.addEventListener('focusin', () => {
                careerFocused = true;
                updateCareerPause();
            });
            careerTabList.addEventListener('focusout', (event) => {
                if (!careerTabList.contains(event.relatedTarget)) {
                    careerFocused = false;
                    updateCareerPause();
                }
            });
        }
        restartCareerTimer();
    }

    const lab = document.querySelector('.lab-progress');
    if (lab) {
        const storageKey = 'sentinelAcademyLabProgress';
        const activities = ['career', 'phishing', 'readiness', 'knowledge'];
        const progress = { career: false, phishing: false, readiness: false, knowledge: false };
        const storageStatus = document.querySelector('[data-storage-status]');
        let storageAvailable = true;

        try {
            const saved = JSON.parse(window.localStorage.getItem(storageKey) || '{}');
            activities.forEach((activity) => {
                progress[activity] = saved[activity] === true;
            });
        } catch (error) {
            storageAvailable = false;
            if (storageStatus) storageStatus.textContent = 'Browser storage is unavailable; progress will last only for this visit.';
            console.warn('Learning Lab progress could not be loaded from browser storage.', error);
        }

        function renderProgress() {
            const completed = activities.filter((activity) => progress[activity]).length;
            const count = document.querySelector('#progress-count');
            const fill = document.querySelector('#progress-fill');
            const track = document.querySelector('.progress-track');

            if (count) count.textContent = String(completed);
            if (fill) fill.style.width = (completed / activities.length * 100) + '%';
            if (track) track.setAttribute('aria-valuenow', String(completed));
            document.querySelectorAll('[data-badge]').forEach((badge) => {
                const unlocked = progress[badge.dataset.badge] === true;
                badge.classList.toggle('unlocked', unlocked);
                badge.setAttribute('aria-label', badge.textContent.trim() + ' badge, ' + (unlocked ? 'earned' : 'locked'));
            });
        }

        function completeActivity(activity) {
            if (!activities.includes(activity)) return;
            progress[activity] = true;
            renderProgress();
            if (storageAvailable) {
                try {
                    window.localStorage.setItem(storageKey, JSON.stringify(progress));
                } catch (error) {
                    storageAvailable = false;
                    if (storageStatus) storageStatus.textContent = 'Browser storage is unavailable; progress will last only for this visit.';
                    console.warn('Learning Lab progress could not be saved to browser storage.', error);
                }
            }
        }

        renderProgress();

        const quiz = document.querySelector('[data-career-quiz]');
        if (quiz) {
            const questions = Array.from(quiz.querySelectorAll('.quiz-question'));
            const stepLabel = quiz.querySelector('[data-quiz-step]');
            const result = quiz.querySelector('[data-quiz-result]');
            const restart = quiz.querySelector('.quiz-restart');
            const answers = [];
            let questionIndex = 0;

            function showQuestion(index) {
                questionIndex = index;
                questions.forEach((question, itemIndex) => {
                    question.hidden = itemIndex !== index;
                    question.querySelectorAll('.quiz-option').forEach((option) => {
                        option.classList.remove('selected');
                        option.setAttribute('aria-pressed', 'false');
                        option.disabled = false;
                    });
                });
                if (stepLabel) stepLabel.textContent = 'Question ' + (index + 1) + ' of ' + questions.length;
            }

            function showQuizResult() {
                const tally = { investigate: 0, build: 0, defend: 0 };
                answers.forEach((answer) => { tally[answer] += 1; });
                const winner = Object.keys(tally).reduce((best, category) => tally[category] > tally[best] ? category : best, 'investigate');
                const matches = {
                    investigate: {
                        title: 'Digital Forensics Analyst',
                        text: 'You enjoy connecting clues and explaining what happened. Explore digital investigations, evidence handling, and incident response.',
                        skills: ['Digital forensics', 'Evidence analysis', 'Incident response']
                    },
                    build: {
                        title: 'Cybersecurity Architect',
                        text: 'You like designing and improving systems. Explore secure architecture, cloud security, and security engineering.',
                        skills: ['Secure design', 'Cloud security', 'Systems thinking']
                    },
                    defend: {
                        title: 'SOC Analyst',
                        text: 'You are drawn to monitoring and quick decisions. Explore threat detection, alert triage, and defensive operations.',
                        skills: ['Threat monitoring', 'Alert triage', 'Team response']
                    }
                };
                const match = matches[winner];
                result.replaceChildren();
                const title = document.createElement('h4');
                title.textContent = 'Your starting match: ' + match.title;
                const description = document.createElement('p');
                description.textContent = match.text;
                const skillList = document.createElement('ul');
                match.skills.forEach((skill) => {
                    const item = document.createElement('li');
                    item.textContent = skill;
                    skillList.appendChild(item);
                });
                const programLink = document.createElement('a');
                programLink.className = 'text-link';
                programLink.href = 'services.php';
                programLink.textContent = 'Explore training programs →';
                result.append(title, description, skillList, programLink);
                result.hidden = false;
                questions.forEach((question) => { question.hidden = true; });
                if (stepLabel) stepLabel.hidden = true;
                restart.hidden = false;
                completeActivity('career');
            }

            questions.forEach((question, index) => {
                question.querySelectorAll('.quiz-option').forEach((option) => {
                    option.setAttribute('aria-pressed', 'false');
                    option.addEventListener('click', () => {
                        answers[index] = option.dataset.value;
                        question.querySelectorAll('.quiz-option').forEach((other) => {
                            const selected = other === option;
                            other.classList.toggle('selected', selected);
                            other.setAttribute('aria-pressed', String(selected));
                            other.disabled = true;
                        });
                        window.setTimeout(() => {
                            if (index + 1 < questions.length) showQuestion(index + 1);
                            else showQuizResult();
                        }, 220);
                    });
                });
            });

            restart.addEventListener('click', () => {
                answers.length = 0;
                result.replaceChildren();
                result.hidden = true;
                restart.hidden = true;
                if (stepLabel) stepLabel.hidden = false;
                showQuestion(0);
            });
            showQuestion(questionIndex);
        }

        const phishingScenarios = [
            {
                sender: 'Payroll Team',
                address: 'payroll@acme-benefits.example',
                subject: 'Action required: confirm your pay details today',
                greeting: 'Hello employee,',
                body: 'We noticed a problem with your next payment. Confirm your account details before 5 PM today to prevent a delay.',
                cta: 'Review payment details',
                answer: 'phishing',
                explanation: 'It pressures you to act quickly and asks you to confirm sensitive account details through an unfamiliar sender.'
            },
            {
                sender: 'IT Helpdesk',
                address: 'it-support@sentinel-help.example',
                subject: 'Your mailbox access expires tonight',
                greeting: 'Hello,',
                body: 'Reply with your password and verification code so we can keep your mailbox active.',
                cta: 'Review mailbox status',
                answer: 'phishing',
                explanation: 'A legitimate support team should never ask you to send a password or one-time verification code by email.'
            },
            {
                sender: 'Benefits Desk',
                address: 'enrollments@employee-benefits.example',
                subject: 'Benefits profile needs immediate attention',
                greeting: 'Dear team member,',
                body: 'Your benefits may be cancelled today. Submit your personal and banking details to keep your coverage.',
                cta: 'Review benefits',
                answer: 'phishing',
                explanation: 'The unfamiliar sender, urgent threat, and request for highly sensitive information are strong warning signs.'
            },
            {
                sender: 'Document Sharing',
                address: 'notifications@share-center.example',
                subject: 'A payroll document was shared with you',
                greeting: 'Hello,',
                body: 'You were not expecting a payroll document. Sign in here with your work password to view it.',
                cta: 'Open shared document',
                answer: 'phishing',
                explanation: 'Unexpected documents and sign-in prompts from an unfamiliar domain should be verified through a known channel.'
            },
            {
                sender: 'Delivery Service',
                address: 'dispatch@parcel-update.example',
                subject: 'Delivery paused: small fee required',
                greeting: 'Hello customer,',
                body: 'A parcel is waiting. Pay a fee within one hour or it will be returned to the sender.',
                cta: 'Review delivery notice',
                answer: 'phishing',
                explanation: 'Unexpected payment requests paired with a short deadline are suspicious. Check delivery status using the service’s official app or site.'
            },
            {
                sender: 'Security Team',
                address: 'security@sentinel-academy.example',
                subject: 'Please send us the sign-in code you just received',
                greeting: 'Hi,',
                body: 'We are investigating an account issue. Reply with your latest multi-factor code so we can secure your profile.',
                cta: 'Respond to request',
                answer: 'phishing',
                explanation: 'Even if a sender name looks familiar, never share a multi-factor code. Contact the team through its established support channel.'
            },
            {
                sender: 'IT Services',
                address: 'it@sentinel-academy.example',
                subject: 'Scheduled maintenance: Friday at 8 PM',
                greeting: 'Hello team,',
                body: 'The staff portal will be unavailable for about 30 minutes during scheduled maintenance. No action is needed.',
                cta: 'View maintenance notice',
                answer: 'legitimate',
                explanation: 'This message gives a clear notice, requests no sensitive information, and does not pressure you to sign in or pay.'
            },
            {
                sender: 'Learning Team',
                address: 'learning@sentinel-academy.example',
                subject: 'Your monthly security lesson is ready',
                greeting: 'Hi team,',
                body: 'This month’s short lesson covers safer account habits. Open the learning portal using your usual bookmark when convenient.',
                cta: 'Open learning portal',
                answer: 'legitimate',
                explanation: 'It is a routine reminder, has no urgency, and directs you to use a bookmark you already trust.'
            },
            {
                sender: 'Payroll Team',
                address: 'payroll@sentinel-academy.example',
                subject: 'Your pay statement is available',
                greeting: 'Hello,',
                body: 'The latest statement is ready in the usual employee portal. Sign in using your normal bookmark whenever you are ready.',
                cta: 'Open employee portal',
                answer: 'legitimate',
                explanation: 'The note uses a familiar internal sender, asks for no details by email, and points you to your normal portal.'
            },
            {
                sender: 'Security Awareness',
                address: 'security@sentinel-academy.example',
                subject: 'Reminder: report suspicious messages',
                greeting: 'Hello team,',
                body: 'If a message seems unusual, use your mail app’s established reporting tool or contact the helpdesk through the staff directory.',
                cta: 'Review reporting steps',
                answer: 'legitimate',
                explanation: 'It gives general safety guidance and points to established reporting channels without asking you to reveal information.'
            }
        ];

        const phishingActions = document.querySelector('[data-phishing-actions]');
        const phishingFeedback = document.querySelector('[data-phishing-feedback]');
        const phishingRetry = document.querySelector('[data-phishing-retry]');
        const emailAvatar = document.querySelector('[data-email-avatar]');
        const emailSender = document.querySelector('[data-email-sender]');
        const emailAddress = document.querySelector('[data-email-address]');
        const emailSubject = document.querySelector('[data-email-subject]');
        const emailGreeting = document.querySelector('[data-email-greeting]');
        const emailBody = document.querySelector('[data-email-body]');
        const emailCta = document.querySelector('[data-email-cta]');
        const emailCounter = document.querySelector('[data-email-counter]');

        if (phishingActions && phishingFeedback && phishingRetry && emailAvatar && emailSender && emailAddress && emailSubject && emailGreeting && emailBody && emailCta && emailCounter) {
            let currentScenarioIndex = 0;

            function renderScenario(index) {
                const scenario = phishingScenarios[index];
                currentScenarioIndex = index;
                emailAvatar.textContent = scenario.sender.charAt(0);
                emailSender.textContent = scenario.sender;
                emailAddress.textContent = scenario.address;
                emailSubject.textContent = scenario.subject;
                emailGreeting.textContent = scenario.greeting;
                emailBody.textContent = scenario.body;
                emailCta.textContent = scenario.cta;
                emailCounter.textContent = 'Scenario ' + (index + 1) + ' of ' + phishingScenarios.length;
                phishingFeedback.hidden = true;
                phishingFeedback.classList.remove('incorrect');
                phishingRetry.hidden = true;
                phishingActions.querySelectorAll('button').forEach((answerButton) => {
                    answerButton.disabled = false;
                });
            }

            phishingActions.querySelectorAll('[data-phishing-answer]').forEach((button) => {
                button.addEventListener('click', () => {
                    const scenario = phishingScenarios[currentScenarioIndex];
                    const correct = button.dataset.phishingAnswer === scenario.answer;
                    const answerLabel = scenario.answer === 'phishing' ? 'suspicious' : 'legitimate';
                    phishingFeedback.classList.toggle('incorrect', !correct);
                    phishingFeedback.textContent = (correct ? 'Correct. ' : 'Not quite. ') +
                        'This message is ' + answerLabel + '. ' + scenario.explanation;
                    phishingFeedback.hidden = false;
                    phishingRetry.hidden = false;
                    phishingActions.querySelectorAll('button').forEach((answerButton) => {
                        answerButton.disabled = true;
                    });
                    if (correct) completeActivity('phishing');
                });
            });

            phishingRetry.addEventListener('click', () => {
                const nextIndex = Math.floor(Math.random() * (phishingScenarios.length - 1));
                renderScenario(nextIndex >= currentScenarioIndex ? nextIndex + 1 : nextIndex);
                phishingActions.querySelector('button').focus();
            });
        }

        const readinessList = document.querySelector('[data-readiness-list]');
        const readinessResult = document.querySelector('[data-readiness-result]');
        const readinessSubmit = document.querySelector('[data-readiness-submit]');
        if (readinessList && readinessResult && readinessSubmit) {
            readinessSubmit.addEventListener('click', () => {
                const items = Array.from(readinessList.querySelectorAll('.readiness-item'));
                const unanswered = items.filter((item) => !item.querySelector('input:checked'));
                if (unanswered.length) {
                    unanswered[0].querySelector('input').focus();
                    readinessResult.textContent = 'Please answer all ' + items.length + ' statements to see your snapshot.';
                    readinessResult.hidden = false;
                    return;
                }

                const yesCount = items.filter((item) => item.querySelector('input:checked').value === 'yes').length;
                const percentage = Math.round((yesCount / items.length) * 100);
                const recommendations = items
                    .filter((item) => item.querySelector('input:checked').value === 'no')
                    .map((item) => item.querySelector('legend').textContent);

                readinessResult.replaceChildren();
                const heading = document.createElement('h4');
                heading.textContent = 'Readiness snapshot: ' + percentage + '%';
                const summary = document.createElement('p');
                summary.textContent = yesCount === items.length
                    ? 'Great foundation. Keep reviewing these practices as your team and technology change.'
                    : 'You have ' + yesCount + ' of ' + items.length + ' practices in place. Consider prioritizing these next steps:';
                readinessResult.append(heading, summary);

                if (recommendations.length) {
                    const list = document.createElement('ul');
                    recommendations.forEach((recommendation) => {
                        const item = document.createElement('li');
                        item.textContent = recommendation;
                        list.appendChild(item);
                    });
                    readinessResult.appendChild(list);
                }

                const reset = document.createElement('button');
                reset.type = 'button';
                reset.textContent = 'Retake check';
                reset.addEventListener('click', () => {
                    readinessList.querySelectorAll('input[type="radio"]').forEach((input) => {
                        input.checked = false;
                    });
                    readinessResult.replaceChildren();
                    readinessResult.hidden = true;
                    readinessSubmit.hidden = false;
                });
                readinessResult.appendChild(reset);
                readinessResult.hidden = false;
                readinessSubmit.hidden = true;
                completeActivity('readiness');
            });
        }

        const knowledgeQuiz = document.querySelector('[data-knowledge-quiz]');
        if (knowledgeQuiz) {
            const questions = Array.from(knowledgeQuiz.querySelectorAll('[data-knowledge-question]'));
            const submit = knowledgeQuiz.querySelector('[data-knowledge-submit]');
            const retry = knowledgeQuiz.querySelector('[data-knowledge-retry]');
            const result = knowledgeQuiz.querySelector('[data-knowledge-result]');

            if (submit && retry && result) {
                submit.addEventListener('click', () => {
                    const unanswered = questions.filter((question) => !question.querySelector('input:checked'));
                    if (unanswered.length) {
                        unanswered[0].querySelector('input').focus();
                        result.textContent = 'Please answer all three questions to see your explanations.';
                        result.hidden = false;
                        return;
                    }

                    let score = 0;
                    const review = document.createElement('ul');
                    questions.forEach((question) => {
                        const selected = question.querySelector('input:checked');
                        const correctValue = question.dataset.correct;
                        const correctInput = Array.from(question.querySelectorAll('input'))
                            .find((input) => input.value === correctValue);
                        const isCorrect = selected.value === correctValue;
                        if (isCorrect) score += 1;

                        const item = document.createElement('li');
                        item.textContent = (isCorrect ? 'Correct: ' : 'Review: ') +
                            correctInput.parentElement.textContent.trim() + ' ' + question.dataset.explanation;
                        review.appendChild(item);
                    });

                    result.replaceChildren();
                    const heading = document.createElement('h3');
                    heading.textContent = 'You got ' + score + ' of ' + questions.length + ' correct.';
                    const summary = document.createElement('p');
                    summary.textContent = score === questions.length
                        ? 'Excellent instincts. Keep using trusted channels and official update sources.'
                        : 'Every question is a chance to practice. Review the safe responses below.';
                    result.append(heading, summary, review);
                    result.hidden = false;
                    submit.hidden = true;
                    retry.hidden = false;
                    completeActivity('knowledge');
                });

                retry.addEventListener('click', () => {
                    questions.forEach((question) => {
                        question.querySelectorAll('input').forEach((input) => { input.checked = false; });
                    });
                    result.replaceChildren();
                    result.hidden = true;
                    retry.hidden = true;
                    submit.hidden = false;
                    questions[0].querySelector('input').focus();
                });
            }
        }
    }
})();
