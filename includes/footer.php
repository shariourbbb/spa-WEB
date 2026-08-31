    <footer class="footer">
        <div class="footer-wave">
            <svg viewBox="0 0 1440 100" preserveAspectRatio="none">
                <path d="M0,40 C360,100 720,0 1080,60 C1260,80 1380,40 1440,50 L1440,100 L0,100 Z" fill="var(--dark-bg)"></path>
            </svg>
        </div>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="footer-logo">
                        <i class="fas fa-spa"></i>
                        <div>
                            <span class="footer-logo-name"><?= $siteNameBn ?></span>
                            <span class="footer-logo-sub">LUXURY SPA & WELLNESS</span>
                        </div>
                    </div>
                    <p class="footer-desc"><?= getSetting('footer_desc', 'Relax. Rejuvenate. Renew. Your well-being is our priority.') ?></p>
                    <div class="footer-social">
                        <a href="<?= getSetting('facebook', '#') ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?= getSetting('instagram', '#') ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $whatsapp) ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                        <a href="<?= getSetting('telegram_channel', '#') ?>" target="_blank"><i class="fab fa-telegram-plane"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4><i class="fas fa-link"></i> QUICK LINKS</h4>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="services.php">Services</a></li>
                        <li><a href="packages.php">Packages</a></li>
                        <li><a href="collections.php">Collections</a></li>
                        <li><a href="gallery.php">Gallery</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4><i class="fas fa-crown"></i> MEMBERSHIP</h4>
                    <p>Join our membership program and enjoy exclusive benefits and special discounts.</p>
                    <a href="membership.php" class="btn btn-gold btn-sm">JOIN NOW</a>
                </div>
                <div class="footer-col">
                    <h4><i class="fas fa-phone-alt"></i> CONTACT WITH US</h4>
                    <ul class="footer-contact">
                        <li><i class="fas fa-map-marker-alt"></i> <?= getSetting('address') ?></li>
                        <li><i class="fas fa-phone"></i> <?= $phone ?></li>
                        <li><i class="fas fa-envelope"></i> <?= getSetting('email') ?></li>
                        <li><i class="fas fa-globe"></i> <?= getSetting('footer_website', 'www.aponspa.com') ?></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4><i class="fas fa-share-alt"></i> JOIN OUR CHANNELS</h4>
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $whatsapp) ?>" target="_blank" class="channel-btn whatsapp">
                        <i class="fab fa-whatsapp"></i> WhatsApp Channel <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="<?= getSetting('telegram_channel', '#') ?>" target="_blank" class="channel-btn telegram">
                        <i class="fab fa-telegram-plane"></i> Telegram Channel <i class="fas fa-arrow-right"></i>
                    </a>
                    <div class="opening-hours">
                        <h5><i class="fas fa-clock"></i> OPENING HOURS</h5>
                        <p>Saturday - Thursday<br><?= getSetting('saturday_thursday_hours', '10:00 AM - 10:00 PM') ?></p>
                        <p>Friday<br><?= getSetting('friday_hours', '02:00 PM - 10:00 PM') ?></p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= $siteName ?>. <?= getSetting('footer_copyright', 'All Rights Reserved.') ?></p>
            </div>
        </div>
    </footer>

    <div class="bottom-sticky-bar">
        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $whatsapp) ?>" target="_blank" class="sticky-item sticky-whatsapp">
            <i class="fab fa-whatsapp"></i>
            <div>
                <small>WhatsApp</small>
                <span><?= $whatsapp ?></span>
            </div>
        </a>
        <a href="<?= getSetting('telegram_channel', '#') ?>" target="_blank" class="sticky-item sticky-telegram">
            <i class="fab fa-telegram-plane"></i>
            <div>
                <small>Telegram</small>
                <span><?= $telegram ?></span>
            </div>
        </a>
        <a href="<?= getSetting('whatsapp_channel', '#') ?>" target="_blank" class="sticky-item sticky-wa-channel">
            <i class="fab fa-whatsapp"></i>
            <div>
                <small>WhatsApp Channel</small>
                <span>Join for updates & offers</span>
            </div>
        </a>
        <a href="<?= getSetting('telegram_channel', '#') ?>" target="_blank" class="sticky-item sticky-tg-channel">
            <i class="fab fa-telegram-plane"></i>
            <div>
                <small>Telegram Channel</small>
                <span>Join for updates & offers</span>
            </div>
        </a>
        <div class="sticky-item sticky-chat" id="liveChatTrigger">
            <i class="fas fa-comment-dots"></i>
            <div>
                <small>Live Chat</small>
                <span>We're Online!</span>
            </div>
            <span class="chat-dot"></span>
        </div>
    </div>

    <div class="live-chat-widget" id="liveChatWidget">
        <div class="chat-header">
            <div class="chat-header-info">
                <i class="fas fa-spa"></i>
                <div>
                    <strong>Apon Spa Support</strong>
                    <small><span class="chat-online-dot"></span> Online</small>
                </div>
            </div>
            <button class="chat-close" id="chatClose">&times;</button>
        </div>
        <div class="chat-body">
            <div class="chat-message bot">
                <div class="msg-avatar"><i class="fas fa-spa"></i></div>
                <div class="msg-text">Welcome to Apon Luxury Spa! How can we help you today?</div>
            </div>
            <div class="chat-quick-replies">
                <a href="booking.php" class="quick-reply">Book Appointment</a>
                <a href="services.php" class="quick-reply">Our Services</a>
                <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $whatsapp) ?>" target="_blank" class="quick-reply">WhatsApp Us</a>
            </div>
        </div>
        <div class="chat-footer">
            <input type="text" placeholder="Type your message..." id="chatInput">
            <button class="chat-send" id="chatSend"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
