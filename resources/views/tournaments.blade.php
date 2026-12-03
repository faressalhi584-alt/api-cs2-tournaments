<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b1011">
    <meta name="description" content="Discover upcoming esports tournaments and find your next match.">
    <title>Next Round — Esports tournaments</title>
    <link rel="stylesheet" href="{{ asset('css/tournament-site.css') }}">
    <script defer src="{{ asset('js/tournament-site.js') }}"></script>
</head>
<body>
    <a class="skip-link" href="#tournaments">Skip to tournaments</a>

    <header class="site-header">
        <div class="page-shell header-content">
            <a class="brand" href="{{ route('home') }}" aria-label="Next Round home">
                <span class="brand-mark" aria-hidden="true">N<span>R</span></span>
                <span class="brand-name">NEXT<span>ROUND</span></span>
            </a>

            <nav class="main-nav" aria-label="Main navigation">
                <a class="nav-link nav-link-active" href="#tournaments">Discover</a>
                <a class="nav-link" href="#how-it-works">How it works</a>
            </nav>

            <a class="header-action" href="#tournaments">
                Explore events <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </header>

    <main>
        <section class="hero page-shell" aria-labelledby="hero-title">
            <div class="hero-copy">
                <p class="eyebrow"><span class="eyebrow-dot"></span> YOUR NEXT MATCH STARTS HERE</p>
                <h1 id="hero-title">Find your next<br><span>big moment.</span></h1>
                <p class="hero-description">
                    From local community cups to high-stakes online brackets, find the competition
                    that brings out your best game.
                </p>
                <a class="primary-button" href="#tournaments">
                    Browse tournaments
                    <span class="button-arrow" aria-hidden="true">&rarr;</span>
                </a>

                <div class="hero-stats" aria-label="Tournament platform statistics">
                    <div class="hero-stat">
                        <strong id="tournament-stat">--</strong>
                        <span>open events</span>
                    </div>
                    <span class="stat-divider" aria-hidden="true"></span>
                    <div class="hero-stat">
                        <strong id="game-stat">--</strong>
                        <span>games</span>
                    </div>
                    <span class="stat-divider" aria-hidden="true"></span>
                    <div class="hero-stat">
                        <strong>YOU</strong>
                        <span>choose the arena</span>
                    </div>
                </div>
            </div>

            <div class="hero-art" aria-label="A new esports season is waiting">
                <div class="art-grid" aria-hidden="true"></div>
                <div class="art-orbit orbit-one" aria-hidden="true"></div>
                <div class="art-orbit orbit-two" aria-hidden="true"></div>
                <div class="art-crosshair" aria-hidden="true">
                    <span></span><span></span><span></span><span></span>
                </div>
                <div class="art-label art-label-top">
                    <span class="live-dot"></span>
                    BUILT FOR THE NEXT ROUND
                </div>
                <div class="art-title">
                    <span class="art-title-small">QUEUE UP.</span>
                    <span class="art-title-large">SHOW UP.</span>
                    <span class="art-title-small art-title-accent">LEVEL UP.</span>
                </div>
                <div class="art-card">
                    <span class="art-card-icon" aria-hidden="true">+</span>
                    <div>
                        <strong>YOUR GAME.</strong>
                        <span>YOUR MOMENT.</span>
                    </div>
                    <span class="art-card-arrow" aria-hidden="true">&nearr;</span>
                </div>
                <span class="art-index" aria-hidden="true">NR / 001</span>
            </div>
        </section>

        <section class="tournament-section" id="tournaments" aria-labelledby="tournaments-title">
            <div class="page-shell">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow section-eyebrow">THE COMPETITION</p>
                        <h2 id="tournaments-title">Pick your <span>next arena.</span></h2>
                    </div>
                    <p class="section-description">
                        Find a tournament, bring your team, and make it count.
                    </p>
                </div>

                <div class="tournament-toolbar">
                    <label class="search-field">
                        <span class="visually-hidden">Search tournaments</span>
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="10.8" cy="10.8" r="6.8"></circle>
                            <path d="m16 16 4.5 4.5"></path>
                        </svg>
                        <input id="tournament-search" type="search" placeholder="Search events or regions">
                    </label>

                    <label class="game-filter">
                        <span class="visually-hidden">Filter by game</span>
                        <select id="game-filter">
                            <option value="">All games</option>
                        </select>
                        <span class="select-chevron" aria-hidden="true"></span>
                    </label>

                    <p class="results-count" id="results-count" aria-live="polite"></p>
                </div>

                <p class="results-message" id="results-message" role="status" aria-live="polite">
                    Loading tournaments...
                </p>
                <button class="retry-button" id="retry-button" type="button" hidden>Try again</button>
                <div class="tournament-grid" id="tournament-grid"></div>
            </div>
        </section>

        <section class="closing-section page-shell" id="how-it-works" aria-labelledby="closing-title">
            <div class="closing-mark" aria-hidden="true">NR</div>
            <div>
                <p class="eyebrow">YOUR TEAM IS WAITING</p>
                <h2 id="closing-title">Every great run starts<br>with <span>one match.</span></h2>
            </div>
            <a class="closing-link" href="#tournaments" aria-label="Explore tournaments">
                <span aria-hidden="true">&uarr;</span>
            </a>
        </section>
    </main>

    <footer class="site-footer">
        <div class="page-shell footer-content">
            <a class="brand footer-brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">N<span>R</span></span>
                <span class="brand-name">NEXT<span>ROUND</span></span>
            </a>
            <p>Find your game. Find your people. Play for the moment.</p>
            <span class="footer-note">POWERED BY THE TOURNAMENT API</span>
        </div>
    </footer>
</body>
</html>
