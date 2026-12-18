<?php
$pageTitle = 'Training Programs | Sentinel Academy';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero compact">
    <div class="container narrow reveal">
        <p class="eyebrow"><span></span> Training programs</p>
        <h1>Choose the right path to readiness.</h1>
        <p>Flexible courses for teams, professionals, and organizations of every size.</p>
    </div>
</section>
<section class="section">
    <div class="container program-grid">
        <article class="program-card reveal">
            <div class="program-top"><span>01</span><span class="tag">Most popular</span></div>
            <h2>Security Essentials</h2>
            <p>Core protection habits for every employee, delivered in short practical modules.</p>
            <ul><li>Phishing recognition</li><li>Password and MFA practices</li><li>Safe remote work</li></ul>
            <a class="text-link" href="contact.php?interest=security-essentials">Request this program &rarr;</a>
        </article>
        <article class="program-card reveal">
            <div class="program-top"><span>02</span><span class="tag">Technical</span></div>
            <h2>Defensive Operations</h2>
            <p>Hands-on labs for analysts learning to detect and investigate common threats.</p>
            <ul><li>Log analysis</li><li>Threat detection</li><li>Incident workflows</li></ul>
            <a class="text-link" href="contact.php?interest=defensive-operations">Request this program &rarr;</a>
        </article>
        <article class="program-card reveal">
            <div class="program-top"><span>03</span><span class="tag">Leadership</span></div>
            <h2>Incident Readiness</h2>
            <p>Tabletop exercises that prepare leaders and response teams to act with clarity.</p>
            <ul><li>Response planning</li><li>Executive scenarios</li><li>Recovery priorities</li></ul>
            <a class="text-link" href="contact.php?interest=incident-readiness">Request this program &rarr;</a>
        </article>
    </div>
</section>
<section class="section comparison-section" aria-labelledby="comparison-heading">
    <div class="container">
        <div class="section-heading reveal">
            <div>
                <p class="eyebrow"><span></span> Compare the programs</p>
                <h2 id="comparison-heading">Find the right starting point.</h2>
            </div>
            <p>Compare who each program is designed for and the main skills it covers.</p>
        </div>
        <div class="comparison-table-wrap reveal" role="region" aria-label="Training program comparison" tabindex="0">
            <table class="program-comparison">
                <thead>
                    <tr><th scope="col">Program</th><th scope="col">Designed for</th><th scope="col">Main focus</th><th scope="col">Topics</th></tr>
                </thead>
                <tbody>
                    <tr><th scope="row">Security Essentials</th><td>Employees and general learners</td><td>Building everyday security habits</td><td>Phishing, passwords, MFA, remote work</td></tr>
                    <tr><th scope="row">Defensive Operations</th><td>Analysts and technical teams</td><td>Detecting and investigating activity</td><td>Logs, threat detection, incident workflows</td></tr>
                    <tr><th scope="row">Incident Readiness</th><td>Leaders and response teams</td><td>Preparing to coordinate a response</td><td>Response plans, tabletop exercises, recovery</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
<section class="section section-tint faq-section" aria-labelledby="faq-heading">
    <div class="container faq-layout">
        <div class="faq-intro reveal">
            <p class="eyebrow"><span></span> Frequently asked questions</p>
            <h2 id="faq-heading">Good questions. Clear answers.</h2>
            <p>Need help choosing a program or asking about delivery options? Send a note and we can discuss what fits.</p>
            <a class="text-link" href="contact.php">Ask us a question &rarr;</a>
        </div>
        <div class="faq-list reveal">
            <details>
                <summary>Which program should I start with?</summary>
                <p>Security Essentials is designed for everyday learners. Defensive Operations focuses on technical investigation, while Incident Readiness is about response planning and coordination.</p>
            </details>
            <details>
                <summary>Do I need technical experience?</summary>
                <p>Security Essentials covers core habits for a general audience. Defensive Operations is aimed at analysts and technical teams. Contact us if you are unsure which level fits.</p>
            </details>
            <details>
                <summary>Are the programs online or instructor-led?</summary>
                <p>Delivery details are not fixed on this demo site. Use the contact form to discuss the format and options you need.</p>
            </details>
            <details>
                <summary>Does the Learning Lab replace a security audit?</summary>
                <p>No. The Learning Lab is an educational demonstration. Its activities do not assess your organization or guarantee that it is secure.</p>
            </details>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
