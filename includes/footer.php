</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="brand footer-brand" href="index.php">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 40 40"><path d="M20 3 34 8v10c0 9.2-5.7 15.8-14 19-8.3-3.2-14-9.8-14-19V8l14-5Z"/><path d="M20 10v20M13 18l7-4 7 4"/></svg>
                </span>
                <span>Sentinel <strong>Academy</strong></span>
            </a>
            <p>Practical cyber readiness for people and teams.</p>
        </div>
        <div>
            <h2>Explore</h2>
            <a href="about.php">About us</a>
            <a href="services.php">Training programs</a>
            <a href="learning-lab.php">Interactive Learning Lab</a>
            <a href="resources.php">Cybersecurity resources</a>
            <a href="contact.php">Contact</a>
        </div>
        <div>
            <h2>Connect</h2>
            <a href="mailto:hello@sentinelacademy.test">hello@sentinelacademy.test</a>
            <a href="https://www.cisa.gov/cybersecurity-awareness-month" target="_blank" rel="noopener noreferrer">CISA resources</a>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>&copy; <?= date('Y') ?> Sentinel Academy</span>
        <span>Academic demonstration project</span>
    </div>
</footer>
<button class="back-to-top" type="button" aria-label="Back to top" title="Back to top">&uarr;</button>
<script src="js/main.js?v=<?= filemtime(__DIR__ . '/../js/main.js') ?>"></script>
</body>
</html>
