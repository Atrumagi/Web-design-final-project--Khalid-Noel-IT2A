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
            </div>
        </div>
        <div class="hero-visual reveal" aria-label="Cybersecurity readiness overview">
            <div class="orbit orbit-one"></div>
            <div class="orbit orbit-two"></div>
            <div class="shield-core">
                <svg viewBox="0 0 80 80" role="img" aria-label="Shield symbol"><path d="M40 5 68 16v20c0 18-11.5 31-28 38C23.5 67 12 54 12 36V16L40 5Z"/><path d="M40 20v40M27 34l13-8 13 8"/></svg>
                <span>Ready</span>
            </div>
            <div class="metric-card metric-top"><strong>98%</strong><span>completion rate</span></div>
            <div class="metric-card metric-bottom"><strong>24/7</strong><span>learning access</span></div>
        </div>
    </div>
</section>

<section class="trust-strip" aria-label="Training areas">
    <div class="container trust-grid">
        <span>Trusted learning in</span>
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
                    <span>01</span> Ethical Hacker
                </button>
                <button class="career-tab" type="button" role="tab" aria-selected="false" aria-controls="career-detail" data-career="1">
                    <span>02</span> Digital Forensics Analyst
                </button>
                <button class="career-tab" type="button" role="tab" aria-selected="false" aria-controls="career-detail" data-career="2">
                    <span>03</span> Chief Information Security Officer
                </button>
                <button class="career-tab" type="button" role="tab" aria-selected="false" aria-controls="career-detail" data-career="3">
                    <span>04</span> Cybersecurity Architect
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
                    <span class="career-index">01 / 04</span>
                    <span class="career-status">High demand</span>
                </div>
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
            <p>Move beyond policy documents with practical scenarios, measurable progress, and expert guidance.</p>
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
                <h3>Learn with experts</h3>
                <p>Train with practitioners who turn complex security concepts into clear, actionable knowledge.</p>
            </article>
            <article class="feature-card reveal">
                <span class="feature-number">03</span>
                <div class="feature-icon" aria-hidden="true">&#9889;</div>
                <h3>Measure progress</h3>
                <p>Track completion and comprehension so leaders know exactly where readiness needs work.</p>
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
