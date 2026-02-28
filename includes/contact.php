<!-- ===== CONTACT FORM ===== -->
<section class="section contact" id="contact">
    <div class="container">
        <div data-aos="fade-up">
            <div class="section-label">Связаться с нами</div>
            <h2 class="section-title">Оставьте заявку — <span class="text-gradient">мы перезвоним</span></h2>
            <p class="section-subtitle">Наш продюсер ответит на ваши вопросы и поможет подобрать идеальный формат шоу для вашего мероприятия</p>
        </div>

        <div class="contact__grid">
            <div data-aos="fade-up" data-aos-delay="100">
                <form class="contact-form" id="contactForm" action="send.php" method="POST">
                    <div class="form-message form-message--success" id="formSuccess">
                        Заявка отправлена! Продюсер свяжется с вами в ближайшее время.
                    </div>
                    <div class="form-message form-message--error" id="formError">
                        Произошла ошибка. Попробуйте ещё раз или напишите нам в Telegram.
                    </div>

                    <div class="form-group">
                        <label for="name">Ваше имя</label>
                        <input type="text" class="form-input" id="name" name="name" placeholder="Как вас зовут?" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Телефон</label>
                        <input type="tel" class="form-input" id="phone" name="phone" placeholder="+375 (__) ___-__-__" required>
                    </div>

                    <div class="form-submit">
                        <button type="submit" class="btn btn--primary" style="width:100%;">
                            <i class="fas fa-paper-plane"></i>
                            Перезвоните мне
                        </button>
                    </div>
                    <p class="form-note">Нажимая кнопку, вы соглашаетесь на обработку персональных данных</p>
                </form>
            </div>

            <div class="contact-info" data-aos="fade-up" data-aos-delay="200">
                <div class="contact-info__item">
                    <div class="contact-info__icon"><i class="fas fa-user-tie"></i></div>
                    <div class="contact-info__text">
                        <h4>Продюсер — Александр</h4>
                        <a href="tel:+375292203070">+375 (29) 220-30-70</a>
                    </div>
                </div>

                <div class="contact-info__item">
                    <div class="contact-info__icon"><i class="fas fa-user"></i></div>
                    <div class="contact-info__text">
                        <h4>Руководитель — Вадим</h4>
                        <a href="tel:+375333589445">+375 (33) 358-94-45</a>
                    </div>
                </div>

                <div class="contact-info__item">
                    <div class="contact-info__icon"><i class="fas fa-envelope"></i></div>
                    <div class="contact-info__text">
                        <h4>Email</h4>
                        <a href="mailto:info@baraband.by">info@baraband.by</a>
                    </div>
                </div>

                <div class="contact-info__item">
                    <div class="contact-info__icon"><i class="fas fa-location-dot"></i></div>
                    <div class="contact-info__text">
                        <h4>Адрес</h4>
                        <p>Беларусь, Брест</p>
                        <p style="font-size:0.8rem;color:var(--text-muted);margin-top:4px;">Работаем по всей Беларуси и России</p>
                    </div>
                </div>

                <div>
                    <h4 style="margin-bottom: 12px;">Мы в социальных сетях</h4>
                    <div class="contact-info__socials">
                        <a href="https://instagram.com/baraband_show" target="_blank" rel="noopener" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://t.me/baraband_show" target="_blank" rel="noopener" aria-label="Telegram">
                            <i class="fab fa-telegram-plane"></i>
                        </a>
                        <a href="https://wa.me/375292203070" target="_blank" rel="noopener" aria-label="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="https://vk.com/baraband_show" target="_blank" rel="noopener" aria-label="VK">
                            <i class="fab fa-vk"></i>
                        </a>
                    </div>
                </div>

                <div style="padding:24px;background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
                    <h4 style="margin-bottom:8px;"><i class="fas fa-clock" style="color:var(--primary);margin-right:8px;"></i>Быстрый ответ</h4>
                    <p style="font-size:0.9rem;color:var(--text-secondary);line-height:1.6;">
                        Напишите продюсеру напрямую в Telegram — ответим в течение 15 минут в рабочее время.
                    </p>
                    <a href="https://t.me/baraband_producer" target="_blank" rel="noopener" class="btn btn--ghost btn--sm" style="margin-top:16px;">
                        <i class="fab fa-telegram-plane"></i> Написать в Telegram
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
