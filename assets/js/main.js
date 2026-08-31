document.addEventListener('DOMContentLoaded', function() {
    // Navbar scroll
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
    });

    // Mobile toggle
    const mobileToggle = document.getElementById('mobileToggle');
    const navLinks = document.getElementById('navLinks');
    if (mobileToggle) {
        mobileToggle.addEventListener('click', () => {
            const isOpen = mobileToggle.classList.toggle('active');
            navLinks.classList.toggle('active', isOpen);
            const navActions = document.querySelector('.nav-actions');
            if (navActions) navActions.classList.toggle('active', isOpen);
            mobileToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    // Close mobile nav on link click
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', () => {
            mobileToggle?.classList.remove('active');
            navLinks?.classList.remove('active');
            document.querySelector('.nav-actions')?.classList.remove('active');
            mobileToggle?.setAttribute('aria-expanded', 'false');
        });
    });

    // Counter animation
    const counters = document.querySelectorAll('.stat-number');
    if (counters.length) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(el.getAttribute('data-count'));
                    let current = 0;
                    const increment = target / 60;
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            el.textContent = target.toLocaleString();
                            clearInterval(timer);
                        } else {
                            el.textContent = Math.floor(current).toLocaleString();
                        }
                    }, 30);
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.5 });
        counters.forEach(c => observer.observe(c));
    }

    // Filter buttons
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            this.closest('.filter-bar').querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const grid = this.closest('.section')?.querySelector('.collections-grid, .gallery-grid');
            if (!grid) return;

            grid.querySelectorAll('.collection-card, .gallery-item').forEach(card => {
                if (filter === 'all') {
                    card.style.display = '';
                    return;
                }
                const isAvailable = card.getAttribute('data-available');
                const isVip = card.getAttribute('data-vip');
                const isNew = card.getAttribute('data-new');
                const category = card.getAttribute('data-category');
                
                let show = false;
                if (filter === 'available' && isAvailable === '1') show = true;
                if (filter === 'vip' && isVip === '1') show = true;
                if (filter === 'new' && isNew === '1') show = true;
                if (category === filter) show = true;
                
                card.style.display = show ? '' : 'none';
            });
        });
    });

    // Gallery lightbox
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    if (lightbox) {
        document.querySelectorAll('.gallery-item').forEach(item => {
            item.addEventListener('click', () => {
                const img = item.querySelector('img');
                if (img) {
                    lightboxImg.src = img.src;
                    lightboxImg.alt = img.alt;
                    lightbox.classList.add('active');
                }
            });
        });
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox || e.target.classList.contains('lightbox-close')) {
                lightbox.classList.remove('active');
            }
        });
    }

    // Scroll animations
    const animateElements = document.querySelectorAll('.service-card, .collection-card, .package-card, .feature-item');
    if (animateElements.length) {
        const animObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                    animObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        animateElements.forEach(el => animObserver.observe(el));
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Live Chat Widget
    const liveChatTrigger = document.getElementById('liveChatTrigger');
    const liveChatWidget = document.getElementById('liveChatWidget');
    const chatClose = document.getElementById('chatClose');
    const chatSend = document.getElementById('chatSend');
    const chatInput = document.getElementById('chatInput');

    if (liveChatTrigger && liveChatWidget) {
        liveChatTrigger.addEventListener('click', () => {
            liveChatWidget.classList.toggle('active');
        });
        if (chatClose) {
            chatClose.addEventListener('click', () => {
                liveChatWidget.classList.remove('active');
            });
        }
        if (chatSend && chatInput) {
            const sendMessage = () => {
                const msg = chatInput.value.trim();
                if (!msg) return;
                const body = document.querySelector('.chat-body');
                const div = document.createElement('div');
                div.className = 'chat-message user';
                div.innerHTML = '<div class="msg-text" style="background:var(--gold);color:var(--dark-bg);margin-left:auto;border-radius:12px;">' + msg + '</div>';
                body.appendChild(div);
                chatInput.value = '';
                body.scrollTop = body.scrollHeight;
            };
            chatSend.addEventListener('click', sendMessage);
            chatInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') sendMessage();
            });
        }
    }

    // Facility cards animation
    const facilityCards = document.querySelectorAll('.facility-card');
    if (facilityCards.length) {
        const facObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add('animate-in');
                    }, i * 80);
                    facObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        facilityCards.forEach(el => facObserver.observe(el));
    }
});
