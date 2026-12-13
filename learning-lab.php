<?php
$pageTitle = 'Interactive Learning Lab | Sentinel Academy';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero compact lab-hero">
    <div class="container narrow reveal">
        <p class="eyebrow"><span></span> Sentinel interactive lab</p>
        <h1>Learn by doing.<br><em>Stay cyber ready.</em></h1>
        <p>Try a career matcher, inspect a fictional message, and check your organization’s security basics.</p>
    </div>
</section>

<section class="lab-progress-section">
    <div class="container lab-progress reveal" aria-labelledby="progress-heading">
        <div class="progress-copy">
            <p class="eyebrow"><span></span> Your local progress</p>
            <h2 id="progress-heading">Small steps. Stronger instincts.</h2>
            <p>Your progress is saved in this browser only. No account or personal information needed.</p>
        </div>
        <div class="progress-overview">
            <div class="progress-count"><strong id="progress-count">0</strong><span>of 3 activities complete</span></div>
            <div class="progress-track" role="progressbar" aria-label="Activities completed" aria-valuemin="0" aria-valuemax="3" aria-valuenow="0">
                <span id="progress-fill"></span>
            </div>
            <span class="storage-status" data-storage-status aria-live="polite">Progress is stored locally in this browser.</span>
            <div class="badge-row" aria-label="Achievement badges">
                <span class="achievement-badge" data-badge="career" aria-label="Career Explorer badge, locked"><span aria-hidden="true">⌘</span> Career Explorer</span>
                <span class="achievement-badge" data-badge="phishing" aria-label="Signal Spotter badge, locked"><span aria-hidden="true">◈</span> Signal Spotter</span>
                <span class="achievement-badge" data-badge="readiness" aria-label="Readiness Ranger badge, locked"><span aria-hidden="true">⬡</span> Readiness Ranger</span>
            </div>
        </div>
    </div>
</section>

<section class="lab-section">
    <div class="container lab-section-heading reveal">
        <div>
            <p class="eyebrow"><span></span> Pick your next mission</p>
            <h2>Three quick ways to level up</h2>
        </div>
        <span class="lab-estimate">About 5 minutes total</span>
    </div>

    <div class="container lab-cards">
        <article class="lab-card reveal" id="career-quiz">
            <div class="lab-card-top"><span class="lab-icon" aria-hidden="true">⌘</span><span class="lab-kicker">01 / Career finder</span></div>
            <h3>Find your cyber path</h3>
            <p>Answer three quick questions about the kind of work you enjoy.</p>
            <div class="quiz-content" data-career-quiz>
                <div class="quiz-question" data-question="0">
                    <h4>What sounds most fun?</h4>
                    <div class="quiz-options">
                        <button type="button" class="quiz-option" data-value="investigate">Following clues to solve a mystery</button>
                        <button type="button" class="quiz-option" data-value="build">Designing and building useful things</button>
                        <button type="button" class="quiz-option" data-value="defend">Spotting unusual activity quickly</button>
                    </div>
                </div>
                <div class="quiz-question" data-question="1" hidden>
                    <h4>Which challenge would you choose?</h4>
                    <div class="quiz-options">
                        <button type="button" class="quiz-option" data-value="investigate">Analyze evidence and explain what happened</button>
                        <button type="button" class="quiz-option" data-value="build">Make a system safer by design</button>
                        <button type="button" class="quiz-option" data-value="defend">Coordinate a response to a security alert</button>
                    </div>
                </div>
                <div class="quiz-question" data-question="2" hidden>
                    <h4>What would you like to learn more about?</h4>
                    <div class="quiz-options">
                        <button type="button" class="quiz-option" data-value="investigate">Digital forensics and investigations</button>
                        <button type="button" class="quiz-option" data-value="build">Cloud security and architecture</button>
                        <button type="button" class="quiz-option" data-value="defend">Threat monitoring and incident response</button>
                    </div>
                </div>
                <p class="quiz-step" data-quiz-step aria-live="polite">Question 1 of 3</p>
                <div class="quiz-result" data-quiz-result hidden aria-live="polite"></div>
                <button class="button button-primary quiz-restart" type="button" hidden>Try again</button>
            </div>
        </article>

        <article class="lab-card reveal" id="phishing-challenge">
            <div class="lab-card-top"><span class="lab-icon" aria-hidden="true">◈</span><span class="lab-kicker">02 / Spot the signal</span></div>
            <h3>Would you trust this?</h3>
            <p>Review fictional training messages and decide whether each one is safe to trust. Examples use reserved placeholder domains and no real links.</p>
            <div class="sample-email" aria-label="Fictional training email">
                <div class="sample-email-head">
                    <span class="mail-avatar" data-email-avatar aria-hidden="true">P</span>
                    <span><strong data-email-sender>Payroll Team</strong><small data-email-address>payroll@acme-benefits.example</small></span>
                </div>
                <small class="fictional-note scenario-counter" data-email-counter aria-live="polite">Scenario 1 of 10</small>
                <p class="sample-subject" data-email-subject>Action required: confirm your pay details today</p>
                <p data-email-greeting>Hello employee,</p>
                <p data-email-body>We noticed a problem with your next payment. Confirm your account details before 5 PM today to prevent a delay.</p>
                <span class="fake-link"><span data-email-cta>Review payment details</span><span aria-hidden="true">↗</span></span>
                <small class="fictional-note">FICTIONAL TRAINING MESSAGE</small>
            </div>
            <div class="phishing-actions" data-phishing-actions>
                <button class="button button-outline" type="button" data-phishing-answer="legitimate">Looks legitimate</button>
                <button class="button button-primary" type="button" data-phishing-answer="phishing">Looks suspicious</button>
            </div>
            <div class="challenge-feedback" data-phishing-feedback role="status" hidden></div>
            <button class="text-button challenge-retry" type="button" data-phishing-retry hidden>Try another message</button>
        </article>

        <article class="lab-card reveal" id="readiness-check">
            <div class="lab-card-top"><span class="lab-icon" aria-hidden="true">⬡</span><span class="lab-kicker">03 / Team readiness</span></div>
            <h3>Quick security check</h3>
            <p>For each practice, choose “In place” if it’s routinely done by your team.</p>
            <div class="readiness-list" data-readiness-list>
                <fieldset class="readiness-item">
                    <legend>People use multi-factor authentication on important accounts.</legend>
                    <label><input type="radio" name="ready-mfa" value="yes"> In place</label>
                    <label><input type="radio" name="ready-mfa" value="no"> Not yet</label>
                </fieldset>
                <fieldset class="readiness-item">
                    <legend>Important data is backed up and recovery is tested.</legend>
                    <label><input type="radio" name="ready-backup" value="yes"> In place</label>
                    <label><input type="radio" name="ready-backup" value="no"> Not yet</label>
                </fieldset>
                <fieldset class="readiness-item">
                    <legend>Staff practice how to report suspicious messages.</legend>
                    <label><input type="radio" name="ready-training" value="yes"> In place</label>
                    <label><input type="radio" name="ready-training" value="no"> Not yet</label>
                </fieldset>
                <fieldset class="readiness-item">
                    <legend>Your team knows who coordinates an incident response.</legend>
                    <label><input type="radio" name="ready-response" value="yes"> In place</label>
                    <label><input type="radio" name="ready-response" value="no"> Not yet</label>
                </fieldset>
                <fieldset class="readiness-item">
                    <legend>Devices and software receive security updates promptly.</legend>
                    <label><input type="radio" name="ready-updates" value="yes"> In place</label>
                    <label><input type="radio" name="ready-updates" value="no"> Not yet</label>
                </fieldset>
                <button class="button button-primary" type="button" data-readiness-submit>See my snapshot <span aria-hidden="true">&rarr;</span></button>
            </div>
            <div class="readiness-result" data-readiness-result role="status" hidden></div>
        </article>
    </div>
</section>

<section class="lab-note-section">
    <div class="container lab-note reveal">
        <span class="lab-note-icon" aria-hidden="true">i</span>
        <p><strong>A quick note:</strong> The readiness check is educational, not a formal audit or guarantee of security. Results stay in your browser and are not sent to Sentinel Academy.</p>
        <a class="text-link" href="services.php">Explore training programs &rarr;</a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
