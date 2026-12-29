<?php
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="landing-page">
    <section class="hero-section welcome-hero">
        <h1>Tvoj kampus, prepojený.</h1>
        <p>Zdieľaj jazdu, požičaj si, čo potrebuješ, alebo spoznaj nových ľudí na jednom mieste.</p>
        <div class="welcome-actions">
            <a href="<?= $link->url('auth.login') ?>" class="comment-submit-button welcome-btn">Prihlásiť sa</a>
            <a href="<?= $link->url('auth.register') ?>" class="reset-filter-btn welcome-btn">Registrovať sa</a>
        </div>
    </section>

    <section class="landing-features">
        <div class="feature-card">
            <span class="feature-icon">🚗</span>
            <h3>Odvoz</h3>
            <p>Nájdi spolujazdu na víkend domov alebo do mesta a ušetri na ceste.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">🎉</span>
            <h3>Eventy & Učenie</h3>
            <p>Spoj sa so spolužiakmi na skúšku alebo objav dianie na internáte.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">📦</span>
            <h3>Požičovňa</h3>
            <p>Potrebuješ vŕtačku, skriptá alebo nabíjačku? Požičaj si od ostatných.</p>
        </div>
    </section>

    <section class="landing-steps">
        <h2>Ako to funguje?</h2>
        <div class="steps-grid">
            <div class="step-item"><strong>1.</strong> Zaregistruj sa študentským účtom</div>
            <div class="step-item"><strong>2.</strong> Filtruj príspevky podľa lokality a ceny</div>
            <div class="step-item"><strong>3.</strong> Dohodni sa priamo v komentároch</div>
        </div>
    </section>
</div>