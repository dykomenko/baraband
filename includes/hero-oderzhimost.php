<!-- ===== HERO: ОДЕРЖИМОСТЬ ===== -->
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
                <i class="fas fa-skull"></i>
                Флагманская программа БАРАБЭНД
            </div>

            <h1 class="hero__title">
                ОДЕРЖИМОСТЬ.<br>
                Демоны на сцене.<br>
                <span class="text-gradient">Первобытная ярость.</span>
            </h1>

            <p class="hero__subtitle">
                Неудержимые крики. Дикая хореография. Театральный грим.
                Синтез перкуссии, театра и первобытной энергии — жанр, который мы создали.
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
                    <div class="hero__stat-number" data-count="50">0</div>
                    <div class="hero__stat-label">артистов на сцене</div>
                </div>
                <div class="hero__stat">
                    <div class="hero__stat-number" data-count="60">0</div>
                    <div class="hero__stat-label">минут максимальное шоу</div>
                </div>
                <div class="hero__stat">
                    <div class="hero__stat-number" data-count="600" data-suffix="+">0</div>
                    <div class="hero__stat-label">выступлений</div>
                </div>
            </div>
        </div>
    </div>

    <div class="hero__scroll">
        <span>Листайте</span>
        <div class="hero__scroll-line"></div>
    </div>
</section>
