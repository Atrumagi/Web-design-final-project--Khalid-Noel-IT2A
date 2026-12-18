<?php
$pageTitle = 'Sentinel Academy | Cybersecurity Training';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy reveal">
            <p class="eyebrow"><span></span> Security starts with people</p>
            <h1>Build confidence.<br><em>Prevent incidents.</em></h1>
            <p class="hero-lead">Hands-on cybersecurity training that turns employees, students, and security teams into your strongest line of defense.</p>
            <div class="hero-actions">
                <a class="button button-primary" href="services.php">Explore programs <span aria-hidden="true">&rarr;</span></a>
                <a class="text-link" href="contact.php">Plan a training <span aria-hidden="true">&nearr;</span></a>
                <a class="text-link" href="learning-lab.php">Try the Learning Lab <span aria-hidden="true">&nearr;</span></a>
            </div>
        </div>
        <div class="hero-visual reveal" aria-label="Cybersecurity readiness overview">
            <div class="orbit orbit-one"></div>
            <div class="orbit orbit-two"></div>
            <div class="shield-core">
                <svg viewBox="0 0 80 80" role="img" aria-label="Shield symbol"><path d="M40 5 68 16v20c0 18-11.5 31-28 38C23.5 67 12 54 12 36V16L40 5Z"/><path d="M40 20v40M27 34l13-8 13 8"/></svg>
                <span>Ready</span>
            </div>
            <div class="metric-card metric-top"><strong>07</strong><span>career pathways</span></div>
            <div class="metric-card metric-bottom"><strong>10</strong><span>practice scenarios</span></div>
        </div>
    </div>
</section>

<section class="trust-strip" aria-label="Training areas">
    <div class="container trust-grid">
        <span>Build practical skills in</span>
        <strong>Cyber awareness</strong><strong>Threat defense</strong><strong>Incident response</strong><strong>Cloud security</strong>
    </div>
</section>

<section class="career-section" aria-labelledby="career-heading">
    <div class="container career-grid">
        <div class="career-copy reveal">
            <p class="eyebrow"><span></span> Career pathways</p>
            <h2 id="career-heading">Turn your training into a career.</h2>
            <p>Explore roles you could grow into through practical cybersecurity skills, continuous learning, and real-world experience.</p>
            <div class="career-tabs" role="tablist" aria-label="Cybersecurity careers">
                <button class="career-tab active" type="button" role="tab" aria-selected="true" aria-controls="career-detail" data-career="0">
                    <span class="career-tab-index">01</span>
                    <span class="career-tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3 19 6v5c0 4.6-2.9 8-7 9.8C7.9 19 5 15.6 5 11V6l7-3Z"/><path d="m9 12 2 2 4-5"/></svg></span>
                    <span class="career-tab-name">Ethical Hacker</span>
                </button>
                <button class="career-tab" type="button" role="tab" aria-selected="false" aria-controls="career-detail" data-career="1">
                    <span class="career-tab-index">02</span>
                    <span class="career-tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="10" cy="10" r="5"/><path d="m14 14 5 5M8 10h4M10 8v4"/></svg></span>
                    <span class="career-tab-name">Digital Forensics Analyst</span>
                </button>
                <button class="career-tab" type="button" role="tab" aria-selected="false" aria-controls="career-detail" data-career="2">
                    <span class="career-tab-index">03</span>
                    <span class="career-tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 20v-9h16v9M7 11V7l5-3 5 3v4M9 20v-5h6v5M2 20h20"/></svg></span>
                    <span class="career-tab-name">Chief Information Security Officer</span>
                </button>
                <button class="career-tab" type="button" role="tab" aria-selected="false" aria-controls="career-detail" data-career="3">
                    <span class="career-tab-index">04</span>
                    <span class="career-tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="8.5" y="14" width="7" height="7" rx="1"/><path d="M6.5 10v2h11v-2M12 12v2"/></svg></span>
                    <span class="career-tab-name">Cybersecurity Architect</span>
                </button>
                <button class="career-tab" type="button" role="tab" aria-selected="false" aria-controls="career-detail" data-career="4">
                    <span class="career-tab-index">05</span>
                    <span class="career-tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="12" rx="2"/><path d="M8 21h8M12 17v4M8 9l2 2-2 2M13 13h3"/></svg></span>
                    <span class="career-tab-name">SOC Analyst</span>
                </button>
                <button class="career-tab" type="button" role="tab" aria-selected="false" aria-controls="career-detail" data-career="5">
                    <span class="career-tab-index">06</span>
                    <span class="career-tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/></svg></span>
                    <span class="career-tab-name">Security Engineer</span>
                </button>
                <button class="career-tab" type="button" role="tab" aria-selected="false" aria-controls="career-detail" data-career="6">
                    <span class="career-tab-index">07</span>
                    <span class="career-tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 18h10a4 4 0 0 0 1-7.87A6 6 0 0 0 6.4 8.2 5 5 0 0 0 7 18Z"/><path d="M12 12v7M9 14l3-3 3 3"/></svg></span>
                    <span class="career-tab-name">Cloud Security Specialist</span>
                </button>
            </div>
        </div>
        <div class="career-display reveal">
            <div class="career-radar" aria-hidden="true">
                <span class="radar-ring ring-one"></span>
                <span class="radar-ring ring-two"></span>
                <span class="radar-sweep"></span>
                <span class="radar-dot dot-one"></span>
                <span class="radar-dot dot-two"></span>
                <span class="radar-dot dot-three"></span>
            </div>
            <article id="career-detail" class="career-detail" role="tabpanel" aria-live="polite">
                <div class="career-detail-head">
                    <span class="career-index">01 / 07</span>
                    <span class="career-status">High demand</span>
                </div>
                <div class="career-detail-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3 19 6v5c0 4.6-2.9 8-7 9.8C7.9 19 5 15.6 5 11V6l7-3Z"/><path d="m9 12 2 2 4-5"/></svg></div>
                <h3>Ethical Hacker</h3>
                <p>Find vulnerabilities before attackers do by testing systems, networks, and applications legally and responsibly.</p>
                <div class="career-skills">
                    <span>Penetration testing</span>
                    <span>Network security</span>
                    <span>Web security</span>
                </div>
                <a class="text-link" href="contact.php?interest=defensive-operations">Explore the pathway &rarr;</a>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading reveal">
            <div>
                <p class="eyebrow"><span></span> The learning difference</p>
                <h2>Training that changes behavior</h2>
            </div>
            <p>Explore practical lessons and activities designed to make cybersecurity easier to understand and apply.</p>
        </div>
        <div class="feature-grid">
            <article class="feature-card reveal">
                <span class="feature-number">01</span>
                <div class="feature-icon" aria-hidden="true">&#9678;</div>
                <h3>Practice safely</h3>
                <p>Use realistic simulations in controlled environments without putting real systems at risk.</p>
            </article>
            <article class="feature-card reveal">
                <span class="feature-number">02</span>
                <div class="feature-icon" aria-hidden="true">&#9638;</div>
                <h3>Learn with clarity</h3>
                <p>Connect security concepts to clear, practical steps people can use in everyday situations.</p>
            </article>
            <article class="feature-card reveal">
                <span class="feature-number">03</span>
                <div class="feature-icon" aria-hidden="true">&#9889;</div>
                <h3>Measure progress</h3>
                <p>Use short activities to check your understanding and find a useful next step.</p>
            </article>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container cta-banner reveal">
        <div>
            <p class="eyebrow light"><span></span> Start building resilience</p>
            <h2>Ready to strengthen your security culture?</h2>
        </div>
        <a class="button button-light" href="contact.php">Talk to an advisor <span aria-hidden="true">&rarr;</span></a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
