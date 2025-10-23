<!DOCTYPE html>
<?php
    include 'permanent/header.php';
?>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Home | Saint Francis of Assisi College Bacoor</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/x-icon" href="/sfaccopy/img/sfac_logo.ico">
    <link rel="stylesheet" href="/sfaccopy/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
<body>
    
    <div class="hero-slideshow-container">

        <div class="slideshow-images">
            <img src="img/heropic1.png" alt="Building" class="slide active">
            <img src="img/heropic2.png" alt="HED 1" class="slide">
            <img src="img/heropic3.png" alt="HED 2" class="slide">
            <img src="img/heropic4.png" alt="HED 2" class="slide">
        </div>

        <div class="hero-content-overlay">
            
        <div class="hero-main-text">
            
            <img src="img/sfac_logo.png" alt="SFAC Logo" class="hero-logo">
            
            <div class="hero-text-content">
                <h1 class="hero-title">Welcome to <br>Saint Francis of Assisi College - Bacoor</h1>
                <p class="hero-subtitle">#96 Bayanan, City of Bacoor, Cavite</p>
                <a href="/sfaccopy/header/contact.php" class="cta-button-secondary">Contact Us!</a>
            </div>
        </div>
            
            <div class="hero-img">
                <img src="img/acadsndbeyond.png">
            </div>
            
        </div>
    </div>
    <div class="announcement-bar">
        <div class="marquee-content">
            <span>📣 ADMISSION FOR S.Y. 2025-2026 IS OPEN! (Jan 14, 2025) &nbsp;&nbsp;&nbsp;&nbsp;</span>
            <span>📢 ANNOUNCEMENT IS ONGOING FOR Preschool, Grade School, (Feb 28, 2025) &nbsp;&nbsp;&nbsp;&nbsp;</span>
            <span>📣 ADMISSION FOR S.Y. 2025-2026 IS OPEN! (Jan 14, 2025) &nbsp;&nbsp;&nbsp;&nbsp;</span>
            <span>📢 ANNOUNCEMENT IS ONGOING FOR Preschool, Grade School, (Feb 28, 2025) &nbsp;&nbsp;&nbsp;&nbsp;</span>
        </div>
    </div>
    <section>
        <div class="media-container">
            
            <!-- Left Column: Image Carousel (Slideshow) -->
            <div class="media-column shadow-xl">                
                <div class="carousel-wrapper" id="imageCarousel">
                    
                    <!-- Slides (Placeholder Images) -->
                    <div class="carousel-slide active">
                        <img src="img/poster1.png">
                    </div>
                    <div class="carousel-slide">
                        <img src="img/poster2.png">
                    </div>
                    <div class="carousel-slide">
                        <img src="img/poster3.png">
                    </div>
                    <div class="carousel-slide">
                        <img src="img/poster4.png">
                    </div>
                    <div class="carousel-slide">
                        <img src="img/poster5.png">
                    </div>
                    <div class="carousel-slide">
                        <img src="img/poster6.png">
                    </div>
                    <div class="carousel-slide">
                        <img src="img/poster7.png">
                    </div>
                    <div class="carousel-slide">
                        <img src="img/poster8.png">
                    </div>
                    
                    <!-- Navigation Buttons -->
                    <button class="carousel-btn" id="prevBtn"><i class="fas fa-chevron-left"></i></button>
                    <button class="carousel-btn" id="nextBtn"><i class="fas fa-chevron-right"></i></button>                
                </div>

                <!-- Progress Indicator -->
                <div class="progress-indicator-container" id="progressBarContainer"></div>

            </div>

            <!-- Right Column: YouTube Video Embed -->
            <div class="media-column shadow-xl">
                <div class="video-wrapper">
                    <iframe 
                        src="https://www.youtube.com/embed/LXdz4GEJBoc?si=Y4dDktrrJu6lqZIX" 
                        title="SFAC Campus Tour Video" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                        allowfullscreen
                        loading="lazy"
                    ></iframe>
                </div>
            </div>
        </div>
    </section>
    <div class="card-section-container">
        <a href="#" class="department-card-link">
            <div class="department-card">
                <div class="image-container">
                    <img src="img/bed.png" alt="Basic Education Students" class="card-image">
                </div>
                <div class="card-title">
                    Basic Education Department
                </div>
            </div>
        </a>

        <a href="#" class="department-card-link">
            <div class="department-card">
                <div class="image-container">
                    <img src="img/hed.png" alt="Higher Education Students" class="card-image">
                </div>
                <div class="card-title">
                    Higher Education Department
                </div>
            </div>
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleButton = document.getElementById('menuToggle');
            const mainNav = document.getElementById('mainNav');

            if (toggleButton && mainNav) {
                toggleButton.addEventListener('click', () => {
                    // Toggle the 'open' class to reveal/hide the menu
                    mainNav.classList.toggle('open');
                    
                    // Optional: Change the icon (hamburger <-> close X)
                    const icon = toggleButton.querySelector('i');
                    if (mainNav.classList.contains('open')) {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times'); // 'fa-times' is the close icon
                    } else {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });
            }
        });
        // ------------ JavaScript for the Hero
        document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.slideshow-images .slide');
        let currentSlide = 0;
        const slideInterval = 5000; // Change image every 5 seconds (5000ms)

        function nextSlide() {
            // Hide the current slide
            slides[currentSlide].classList.remove('active');
            
            // Move to the next slide, or loop back to the first
            currentSlide = (currentSlide + 1) % slides.length;
            
            // Show the next slide
            slides[currentSlide].classList.add('active');
        }

        // Start the slideshow
        setInterval(nextSlide, slideInterval);
        });

        // JavaScript for the Image Carousel
        document.addEventListener('DOMContentLoaded', () => {
            const carousel = document.getElementById('imageCarousel');
            const slides = carousel.querySelectorAll('.carousel-slide');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const progressBarContainer = document.getElementById('progressBarContainer');
            let currentIndex = 0;

            // --- Progress Bar Initialization ---
            const progressBars = [];
            slides.forEach((_, index) => { // <--- This loop runs once for EVERY slide found
                const bar = document.createElement('div');
                bar.classList.add('progress-bar');
                bar.dataset.index = index;
                progressBarContainer.appendChild(bar);
                progressBars.push(bar);
            });
            // ------------------------------------


            function updateCarousel() {
                slides.forEach((slide, index) => {
                    // Update Slides
                    slide.classList.remove('active');
                    if (index === currentIndex) {
                        slide.classList.add('active');
                    }
                    
                    // Update Progress Bars
                    const progressBar = progressBars[index];
                    progressBar.classList.remove('active');
                    if (index === currentIndex) {
                        progressBar.classList.add('active');
                    }
                });
            }

            function showNext() {
                currentIndex = (currentIndex + 1) % slides.length;
                updateCarousel();
            }

            function showPrev() {
                currentIndex = (currentIndex - 1 + slides.length) % slides.length;
                updateCarousel();
            }

            // Event Listeners for buttons
            nextBtn.addEventListener('click', showNext);
            prevBtn.addEventListener('click', showPrev);

            // Event listeners for clicking the progress bars
            progressBars.forEach(bar => {
                bar.addEventListener('click', (e) => {
                    const index = parseInt(e.target.dataset.index);
                    if (index >= 0) {
                        currentIndex = index;
                        updateCarousel();
                        // Reset the interval timer when a progress bar is clicked
                        clearInterval(autoAdvanceInterval);
                        autoAdvanceInterval = setInterval(showNext, 5000);
                    }
                });
            });

            // Auto-advance the carousel every 5 seconds
            let autoAdvanceInterval = setInterval(showNext, 5000);

            // Initialize the carousel
            updateCarousel();
        });   
        document.addEventListener('DOMContentLoaded', () => {
            const backToTopBtn = document.getElementById('backToTopBtn');
            
            // 1. Show/Hide Button on Scroll
            const toggleBackToTop = () => {
                // Show the button after the user scrolls down 100 pixels (or more)
                if (window.scrollY > 100) {
                    backToTopBtn.classList.add('active');
                } else {
                    backToTopBtn.classList.remove('active');
                }
            };

            // Attach the scroll listener to the window
            window.addEventListener('scroll', toggleBackToTop);
            
            // Call it once on load to check the initial position
            toggleBackToTop();


            // 2. Scroll to Top on Click
            backToTopBtn.addEventListener('click', (e) => {
                e.preventDefault(); // Stop the default anchor jump
                
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth' // This makes the scroll smooth!
                });
            });
        }); 
    </script>

<a href="#" id="backToTopBtn" class="back-to-top">
    <i class="fas fa-arrow-up"></i> 
    </a>
</body>
</html>


<?php
    include 'permanent/footer.php';
?>