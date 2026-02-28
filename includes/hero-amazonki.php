<!-- ===== HERO: АМАЗОНКИ ===== -->
<section class="hero page-pattern" id="hero">
    <div class="hero__video-bg">
        <video autoplay muted loop playsinline poster="img/hero-poster.jpg">
            <source src="img/hero-video.mp4" type="video/mp4">
        </video>
    </div>
    <div class="hero__overlay"></div>

    <div class="container">
        <div class="hero__content">
            <div class="hero__badge">
                <i class="fas fa-venus"></i>
                100% женский состав — единственное в Беларуси
            </div>

            <h1 class="hero__title">
                АМАЗОНКИ.<br>
                Женская сила.<br>
                <span class="text-gradient">Красота и мощь барабанов.</span>
            </h1>

            <p class="hero__subtitle">
                Белорусские амазонки: пластика, грация и сокрушительная мощь ударных.
                Исключительно женский состав. Четыре уникальных стиля в одном ансамбле.
            </p>

            <div class="hero__buttons">
                <a href="#contact" class="btn btn--primary">
                    <i class="fas fa-paper-plane"></i>
                    Заказать шоу
                </a>
                <button class="btn btn--outline" id="heroVideoBtn">
                    <i class="fas fa-play"></i>
                    Смотреть промо
                </button>
                <a href="<?= $base_path ?? '' ?>index.php#programs" class="btn btn--ghost">
                    <i class="fas fa-arrow-left"></i>
                    Все программы
                </a>
            </div>

            <div class="hero__stats">
                <div class="hero__stat">
                    <div class="hero__stat-number" data-count="100" data-suffix="%">0</div>
                    <div class="hero__stat-label">женский состав</div>
                </div>
                <div class="hero__stat">
                    <div class="hero__stat-number" data-count="4">0</div>
                    <div class="hero__stat-label">суб-программы</div>
                </div>
                <div class="hero__stat">
                    <div class="hero__stat-number" data-count="30">0</div>
                    <div class="hero__stat-label">артисток на сцене</div>
                </div>
            </div>
        </div>
    </div>

    <div class="hero__scroll">
        <span>Листайте</span>
        <div class="hero__scroll-line"></div>
    </div>
</section>
