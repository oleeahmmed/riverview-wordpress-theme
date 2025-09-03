// আপনার HTML ফাইলের <script> ট্যাগের ভেতরের সমস্ত জাভাস্ক্রিপ্ট কোড এখানে থাকবে।
// এটি functions.php থেকে এনকিউ করা হবে।

(function($) { // WordPress এ jQuery ব্যবহারের জন্য এই রেপার ফাংশনটি ব্যবহার করুন।
    $(document).ready(function() {
        // Language Toggle Functionality
        const languageSwitcher = document.getElementById('language-switcher'); // language-switcher সিলেক্ট এলিমেন্ট ধরুন
        const body = document.body;

        function setLanguage(lang) {
            if (lang === 'en') {
                body.classList.add('lang-english');
                localStorage.setItem('language', 'en');
                document.documentElement.lang = 'en';
            } else {
                body.classList.remove('lang-english');
                localStorage.setItem('language', 'bn');
                document.documentElement.lang = 'bn';
            }
            // সিলেক্ট বক্সের মান আপডেট করুন
            if (languageSwitcher) {
                languageSwitcher.value = lang;
            }
        }

        // Load saved language or default to Bengali
        const savedLang = localStorage.getItem('language') || 'bn';
        setLanguage(savedLang);

        // language-switcher এর পরিবর্তনের জন্য ইভেন্ট লিসেনার যোগ করুন
        if (languageSwitcher) {
            languageSwitcher.addEventListener('change', (event) => {
                setLanguage(event.target.value);
            });
        }

        // Mobile menu functionality
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const closeMobileMenu = document.getElementById('close-mobile-menu');
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');

        function openMobileMenu() {
            if (mobileMenu) mobileMenu.classList.add('active');
            if (mobileMenuOverlay) mobileMenuOverlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenuFunc() {
            if (mobileMenu) mobileMenu.classList.remove('active');
            if (mobileMenuOverlay) mobileMenuOverlay.classList.add('hidden');
            document.body.style.overflow = '';
        }

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', openMobileMenu);
        }
        if (closeMobileMenu) {
            closeMobileMenu.addEventListener('click', closeMobileMenuFunc);
        }
        if (mobileMenuOverlay) {
            mobileMenuOverlay.addEventListener('click', closeMobileMenuFunc);
        }

        // Mobile dropdown functionality
        document.querySelectorAll('.mobile-dropdown-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const menu = this.nextElementSibling;
                const icon = this.querySelector('svg');
                
                if (menu) menu.classList.toggle('hidden');
                if (icon) {
                    if (menu && menu.classList.contains('hidden')) {
                        icon.style.transform = 'rotate(0deg)';
                    } else {
                        icon.style.transform = 'rotate(180deg)';
                    }
                }
            });
        });

        // Carousel functionality
        let currentSlide = 0;
        const slides = document.querySelectorAll('.carousel-item');
        const indicators = document.querySelectorAll('.carousel-indicator');
        const totalSlides = slides.length;

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.remove('active', 'prev');
                if (i === index) {
                    slide.classList.add('active');
                } else if (i < index) {
                    slide.classList.add('prev');
                }
            });

            indicators.forEach((indicator, i) => {
                indicator.classList.toggle('opacity-100', i === index);
                indicator.classList.toggle('opacity-50', i !== index);
            });
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            showSlide(currentSlide);
        }

        // Carousel controls
        const nextBtn = document.getElementById('next-btn');
        const prevBtn = document.getElementById('prev-btn');

        if (nextBtn) {
            nextBtn.addEventListener('click', nextSlide);
        }
        if (prevBtn) {
            prevBtn.addEventListener('click', prevSlide);
        }

        // Carousel indicators
        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => {
                currentSlide = index;
                showSlide(currentSlide);
            });
        });

        // Auto-play carousel
        if (totalSlides > 0) { // Only auto-play if there are slides
            setInterval(nextSlide, 5000);
        }

        // Back to top functionality
        const backToTopBtn = document.getElementById('back-to-top');

        window.addEventListener('scroll', () => {
            if (backToTopBtn) {
                if (window.pageYOffset > 300) {
                    backToTopBtn.classList.remove('opacity-0', 'invisible');
                    backToTopBtn.classList.add('opacity-100', 'visible');
                } else {
                    backToTopBtn.classList.add('opacity-0', 'invisible');
                    backToTopBtn.classList.remove('opacity-100', 'visible');
                }
            }
        });

        if (backToTopBtn) {
            backToTopBtn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add loading animation
        window.addEventListener('load', () => {
            document.body.classList.add('loaded');
            
            // Animate elements on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-in');
                    }
                });
            }, observerOptions);

            // Observe all cards and sections
            document.querySelectorAll('.border').forEach(el => {
                observer.observe(el);
            });

            // Initialize Lucide icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    });
})(jQuery);
