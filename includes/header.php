<?php $bp = $base_path ?? ''; ?>
<!-- ===== HEADER ===== -->
<header class="header" id="header">
    <div class="container">
        <div class="header__inner">
            <a href="<?= $bp ?>index.php" class="header__logo">
                <svg class="header__logo-svg" viewBox="0 0 280 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <ellipse cx="20" cy="23" rx="16" ry="11" stroke="var(--primary)" stroke-width="2.5"/>
                    <ellipse cx="20" cy="17" rx="16" ry="6" fill="var(--primary)"/>
                    <line x1="11" y1="7" x2="23" y2="18" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="29" y1="7" x2="17" y2="18" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/>
                    <circle cx="11" cy="7" r="2.2" fill="#fff"/>
                    <circle cx="29" cy="7" r="2.2" fill="#fff"/>
                    <text x="46" y="30" font-family="'Montserrat','Arial Black',sans-serif" font-weight="900" font-size="27" letter-spacing="1.5" fill="#fff">БАРАБ<tspan fill="var(--primary)">ЭНД</tspan></text>
                </svg>
            </a>

            <nav class="header__nav" id="headerNav">
                <a href="<?= $bp ?>index.php#programs">Программы</a>
                <a href="<?= $bp ?>index.php#formats">Форматы шоу</a>
                <a href="<?= $bp ?>index.php#products">Услуги</a>
                <a href="<?= $bp ?>index.php#stats">О нас</a>
                <a href="<?= $bp ?>index.php#gallery">Галерея</a>
                <a href="#contact">Контакты</a>
            </nav>

            <div class="header__actions">
                <div class="header__social">
                    <a href="https://instagram.com/baraband_show" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://t.me/baraband_show" target="_blank" rel="noopener" aria-label="Telegram"><i class="fab fa-telegram-plane"></i></a>
                    <a href="tel:+375292203070" aria-label="Phone"><i class="fas fa-phone"></i></a>
                </div>
                <a href="#contact" class="btn btn--primary btn--sm">Оставить заявку</a>
            </div>

            <div class="header__burger" id="burger" aria-label="Menu">
                <span></span><span></span><span></span>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Navigation Overlay -->
<div class="mobile-nav" id="mobileNav">
    <a href="<?= $bp ?>index.php#programs" class="mobile-nav__link">Программы</a>
    <a href="<?= $bp ?>index.php#formats" class="mobile-nav__link">Форматы шоу</a>
    <a href="<?= $bp ?>index.php#products" class="mobile-nav__link">Услуги</a>
    <a href="<?= $bp ?>index.php#stats" class="mobile-nav__link">О нас</a>
    <a href="<?= $bp ?>index.php#gallery" class="mobile-nav__link">Галерея</a>
    <a href="#contact" class="mobile-nav__link">Контакты</a>
    <div class="mobile-nav__socials">
        <a href="https://instagram.com/baraband_show" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>
        <a href="https://t.me/baraband_show" target="_blank" rel="noopener"><i class="fab fa-telegram-plane"></i></a>
        <a href="https://wa.me/375292203070" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i></a>
        <a href="tel:+375292203070"><i class="fas fa-phone"></i></a>
    </div>
</div>
