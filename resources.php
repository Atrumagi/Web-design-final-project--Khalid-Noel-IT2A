<?php
$pageTitle = 'Cybersecurity Resources | Sentinel Academy';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero compact">
    <div class="container narrow reveal">
        <p class="eyebrow"><span></span> Learn beyond the classroom</p>
        <h1>Trusted resources for your next step.</h1>
        <p>A hand-picked starting point from CISA, NIST, and OWASP. Use the filters to find guidance for everyday security, teams, or developers.</p>
    </div>
</section>

<section class="section resource-section" aria-labelledby="resource-heading">
    <div class="container">
        <div class="resource-tools reveal">
            <h2 class="resource-tools-heading" id="resource-heading">Explore trusted guidance</h2>
            <label class="resource-search-label" for="resource-search">Search resources</label>
            <input id="resource-search" type="search" data-resource-search placeholder="Try phishing, small business, or web security">
            <div class="resource-filters" role="group" aria-label="Filter resources">
                <button class="resource-filter active" type="button" data-resource-filter="all" aria-pressed="true">All resources</button>
                <button class="resource-filter" type="button" data-resource-filter="awareness" aria-pressed="false">Everyday security</button>
                <button class="resource-filter" type="button" data-resource-filter="teams" aria-pressed="false">Teams and organizations</button>
                <button class="resource-filter" type="button" data-resource-filter="developers" aria-pressed="false">Developers</button>
            </div>
            <p class="resource-count" data-resource-count aria-live="polite">6 resources</p>
        </div>

        <div class="resource-grid" data-resource-grid>
            <article class="resource-card reveal" data-resource-category="awareness">
                <span class="resource-type">CISA · EVERYDAY SECURITY</span>
                <h2>Cybersecurity Awareness Month</h2>
                <p>Practical guidance on phishing, strong passwords, multifactor authentication, and software updates.</p>
                <a class="text-link" href="https://www.cisa.gov/cybersecurity-awareness-month" target="_blank" rel="noopener noreferrer">Explore CISA guidance <span aria-hidden="true">↗</span></a>
            </article>
            <article class="resource-card reveal" data-resource-category="teams">
                <span class="resource-type">CISA · SMALL BUSINESSES</span>
                <h2>Cyber Guidance for Small Businesses</h2>
                <p>An action-oriented starting point for business leaders, security program managers, and IT teams.</p>
                <a class="text-link" href="https://www.cisa.gov/cyber-guidance-small-businesses" target="_blank" rel="noopener noreferrer">Read the business guidance <span aria-hidden="true">↗</span></a>
            </article>
            <article class="resource-card reveal" data-resource-category="teams">
                <span class="resource-type">NIST · ORGANIZATIONS</span>
                <h2>Cybersecurity Framework 2.0</h2>
                <p>A framework for helping organizations understand, assess, prioritize, and communicate cybersecurity risk.</p>
                <a class="text-link" href="https://www.nist.gov/cyberframework" target="_blank" rel="noopener noreferrer">Explore NIST CSF 2.0 <span aria-hidden="true">↗</span></a>
            </article>
            <article class="resource-card reveal" data-resource-category="teams">
                <span class="resource-type">NIST · QUICK START</span>
                <h2>CSF 2.0 Quick-Start Guides</h2>
                <p>Focused guides for people who want practical entry points for using the NIST framework.</p>
                <a class="text-link" href="https://www.nist.gov/cyberframework/quick-start-guides" target="_blank" rel="noopener noreferrer">Find a quick-start guide <span aria-hidden="true">↗</span></a>
            </article>
            <article class="resource-card reveal" data-resource-category="developers">
                <span class="resource-type">OWASP · WEB APPLICATIONS</span>
                <h2>OWASP Top 10</h2>
                <p>An awareness document for developers covering major web application security risks.</p>
                <a class="text-link" href="https://owasp.org/Top10/2025/" target="_blank" rel="noopener noreferrer">Explore the OWASP Top 10 <span aria-hidden="true">↗</span></a>
            </article>
            <article class="resource-card reveal" data-resource-category="developers">
                <span class="resource-type">OWASP · DEVELOPER GUIDES</span>
                <h2>OWASP Cheat Sheet Series</h2>
                <p>Concise, practical references covering common application security topics and implementation choices.</p>
                <a class="text-link" href="https://cheatsheetseries.owasp.org/" target="_blank" rel="noopener noreferrer">Browse the cheat sheets <span aria-hidden="true">↗</span></a>
            </article>
        </div>
        <p class="resource-empty" data-resource-empty hidden>No resources match that search. Try another word or choose a different filter.</p>
    </div>
</section>

<section class="cta-section">
    <div class="container cta-banner reveal">
        <div>
            <p class="eyebrow light"><span></span> Keep learning</p>
            <h2>Ready to put your knowledge into practice?</h2>
        </div>
        <a class="button button-light" href="learning-lab.php">Visit the Learning Lab <span aria-hidden="true">&rarr;</span></a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
