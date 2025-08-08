// Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Set angka sesuai target 
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 100;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer); //selesai
                    element.textContent = target + '+';
                } else {
                    element.textContent = Math.floor(current) + '+';
                }
            }, 20);
        }

        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px'
        };

        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.dataset.count);
                    animateCounter(counter, target);
                    counterObserver.unobserve(counter);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.counter').forEach(counter => {
            counterObserver.observe(counter);
        });

        // Fungsi button "Back to Top"
        const backToTopBtn = document.getElementById('backToTop');
        
        //tampilkan button saat scroll kebawah dan menghapus saat di atas
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopBtn.classList.remove('translate-y-16', 'opacity-0');
                backToTopBtn.classList.add('translate-y-0', 'opacity-100');
            } else {
                backToTopBtn.classList.add('translate-y-16', 'opacity-0');
                backToTopBtn.classList.remove('translate-y-0', 'opacity-100');
            }
        });

        // membuat scroll ke atas saat button di klik
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // membuat scroll ke atas saat navbar link di klik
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

        // Mobile Menu Toggle
        const mobileMenuBtn = document.querySelector('.md\\:hidden i');
        const mobileMenu = document.createElement('div');
        mobileMenu.className = 'md:hidden absolute top-full left-0 w-full glass-effect py-4 px-6 space-y-4 transform -translate-y-4 opacity-0 pointer-events-none transition-all duration-300';
        mobileMenu.innerHTML = `
            <a href="#beranda" class="block text-white hover:text-primary transition-colors duration-300 font-medium">Beranda</a>
            <a href="login.php" class="block text-white hover:text-primary transition-colors duration-300 font-medium">Login</a>
            <a href="literasi.php" class="block text-white hover:text-primary transition-colors duration-300 font-medium">Literasi</a>
        `;
        
        document.querySelector('nav .container').appendChild(mobileMenu);
        
        let mobileMenuOpen = false;
        mobileMenuBtn.addEventListener('click', () => {
            if (!mobileMenuOpen) {
                mobileMenu.classList.remove('-translate-y-4', 'opacity-0', 'pointer-events-none');
                mobileMenu.classList.add('translate-y-0', 'opacity-100');
                mobileMenuBtn.className = 'fas fa-times text-2xl cursor-pointer';
                mobileMenuOpen = true;
            } else {
                mobileMenu.classList.add('-translate-y-4', 'opacity-0', 'pointer-events-none');
                mobileMenu.classList.remove('translate-y-0', 'opacity-100');
                mobileMenuBtn.className = 'fas fa-bars text-2xl cursor-pointer';
                mobileMenuOpen = false;
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (mobileMenuOpen && !e.target.closest('nav')) {
                mobileMenu.classList.add('-translate-y-4', 'opacity-0', 'pointer-events-none');
                mobileMenu.classList.remove('translate-y-0', 'opacity-100');
                mobileMenuBtn.className = 'fas fa-bars text-2xl cursor-pointer';
                mobileMenuOpen = false;
            }
        });

        const navbar = document.querySelector('nav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                navbar.classList.add('backdrop-blur-md');
                navbar.style.background = 'rgba(0, 0, 0, 0.8)';
            } else {
                navbar.classList.remove('backdrop-blur-md');
                navbar.style.background = 'rgba(255, 255, 255, 0.1)';
            }
        });

        // tambahkan efek 3d
        document.querySelectorAll('.card-3d').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'perspective(1000px) rotateX(-5deg) rotateY(5deg) translateY(-10px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0px)';
            });
        });

        // Add ripple effect to buttons
        document.querySelectorAll('button, .btn').forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.cssText = `
                    position: absolute;
                    width: ${size}px;
                    height: ${size}px;
                    left: ${x}px;
                    top: ${y}px;
                    background: rgba(255,255,255,0.5);
                    border-radius: 50%;
                    transform: scale(0);
                    animation: ripple 0.6s linear;
                    pointer-events: none;
                `;
                
                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        
        document.head.appendChild(style);