// Wait for the DOM content to be fully loaded before running scripts
document.addEventListener('DOMContentLoaded', function() {

    // --- Use Case Toggle Functionality ---
    const toggleButtons = document.querySelectorAll('.use-case-toggle');
    const useCaseItems = document.querySelectorAll('.use-case-item');

    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetCase = this.getAttribute('data-case');

            // Remove active class from all buttons and items
            toggleButtons.forEach(btn => btn.classList.remove('active'));
            useCaseItems.forEach(item => item.classList.remove('active'));

            // Add active class to clicked button and corresponding item
            this.classList.add('active');

            const targetElement = document.getElementById(targetCase);
            if (targetElement) {
                targetElement.classList.add('active');
            }
        });
    });

    // --- Set Current Year in Footer ---
    const currentYearElement = document.getElementById('currentYear');
    if (currentYearElement) {
        currentYearElement.textContent = new Date().getFullYear();
    }

    // --- Features Carousel Functionality ---
    const track = document.getElementById('featuresTrack');
    const slides = document.querySelectorAll('.feature-slide');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const indicators = document.querySelectorAll('.indicator');
    const carousel = document.querySelector('.features-carousel-container');

    if (track && slides.length > 0) {
        let currentSlide = 0;
        const totalSlides = slides.length;
        let slidesToShow = 3; // Default for desktop
        let autoPlayInterval;

        // Update slides to show based on screen size
        function updateSlidesToShow() {
            if (window.innerWidth <= 576) {
                slidesToShow = 1;
            } else if (window.innerWidth <= 768) {
                slidesToShow = 2;
            } else {
                slidesToShow = 3;
            }
        }

        function updateCarousel() {
            const slideWidth = 100 / slidesToShow;
            // Calculate the max starting point to prevent over-scrolling
            const maxSlide = Math.max(0, totalSlides - slidesToShow);

            // Ensure currentSlide doesn't exceed the max possible slide index
            currentSlide = Math.min(currentSlide, maxSlide);

            const translateX = -(currentSlide * slideWidth);
            track.style.transform = `translateX(${translateX}%)`;

            // Update indicators
            indicators.forEach((indicator, index) => {
                // The correct logic for indicators should be based on the index of the first visible slide, not the current slide index, to match the visual representation
                indicator.classList.toggle('active', index === currentSlide);
            });

            // Update button states
            if (prevBtn) prevBtn.disabled = currentSlide === 0;
            if (nextBtn) nextBtn.disabled = currentSlide >= maxSlide;
        }

        function nextSlide() {
            const maxSlide = Math.max(0, totalSlides - slidesToShow);
            if (currentSlide < maxSlide) {
                currentSlide++;
                updateCarousel();
            }
        }

        function prevSlide() {
            if (currentSlide > 0) {
                currentSlide--;
                updateCarousel();
            }
        }

        function goToSlide(slideIndex) {
            const maxSlide = Math.max(0, totalSlides - slidesToShow);
            if (slideIndex >= 0 && slideIndex <= maxSlide) {
                currentSlide = slideIndex;
                updateCarousel();
            }
        }

        // Event listeners
        if (nextBtn) nextBtn.addEventListener('click', nextSlide);
        if (prevBtn) prevBtn.addEventListener('click', prevSlide);

        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => goToSlide(index));
        });

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowLeft') {
                prevSlide();
            } else if (e.key === 'ArrowRight') {
                nextSlide();
            }
        });

        // Auto-play functionality
        function startAutoPlay() {
            // Clear any existing interval before starting a new one
            clearInterval(autoPlayInterval);
            autoPlayInterval = setInterval(() => {
                const maxSlide = Math.max(0, totalSlides - slidesToShow);
                if (currentSlide < maxSlide) {
                    nextSlide();
                } else {
                    // Loop back to the first slide
                    currentSlide = 0;
                    updateCarousel();
                }
            }, 5000);
        }

        if (carousel) {
            startAutoPlay(); // Start auto-play

            // Pause auto-play on hover
            carousel.addEventListener('mouseenter', () => {
                clearInterval(autoPlayInterval);
            });

            carousel.addEventListener('mouseleave', () => {
                startAutoPlay();
            });
        }

        // Handle window resize
        window.addEventListener('resize', function() {
            updateSlidesToShow();
            updateCarousel();
        });

        // Initialize
        updateSlidesToShow();
        updateCarousel();
    }

    // --------------------------------------------------------------------------------
    // --- FIXED: FAQ Accordion Toggle Functionality (Manual Accordion Behavior) ---
    // --------------------------------------------------------------------------------
    document.querySelectorAll('.accordion-button-modern').forEach(button => {
        button.addEventListener('click', () => {
            const collapseTargetId = button.getAttribute('data-bs-target');
            const targetElement = document.querySelector(collapseTargetId);
            const parentItem = button.closest('.accordion-item-modern');

            // 1. Check if the current panel is already open
            const isCurrentlyOpen = !button.classList.contains('collapsed');

            // 2. Close all panels (to enforce single-open accordion behavior)
            document.querySelectorAll('.accordion-button-modern').forEach(btn => {
                btn.classList.add('collapsed');
                btn.setAttribute('aria-expanded', 'false');
                const target = document.querySelector(btn.getAttribute('data-bs-target'));
                if (target) {
                    // Assuming 'show' is the class that reveals the content
                    target.classList.remove('show'); 
                }
            });

            // 3. If the panel was not already open, open it now
            if (!isCurrentlyOpen) {
                // Toggle classes on the button
                button.classList.remove('collapsed');
                button.setAttribute('aria-expanded', 'true');

                // Toggle class on the content element
                if (targetElement) {
                    // Assuming 'show' is the class that reveals the content
                    targetElement.classList.add('show'); 
                }
            }
            
            // Optional: Scroll to the top of the opened panel's parent item
            if (!isCurrentlyOpen && parentItem) {
                parentItem.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
    // --------------------------------------------------------------------------------
});