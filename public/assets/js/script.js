// Mobile menu toggle
document.getElementById("menu-toggle")?.addEventListener("click", () => {
    const nav = document.querySelector(".nav-list");
    nav.classList.toggle("open");
});

document.querySelectorAll(".dropbtn").forEach((btn) => {
    btn.addEventListener("click", (e) => {
        if (window.innerWidth <= 768) {
            e.preventDefault();
            btn.parentElement.classList.toggle("open");
        }
    });
});

const slides = document.querySelectorAll(".slide");
let idx = 0;
const show = (i) => {
    slides[idx].classList.remove("active");
    idx = (i + slides.length) % slides.length;
    slides[idx].classList.add("active");
};
document
    .getElementById("next-slide")
    ?.addEventListener("click", () => show(idx + 1));
document
    .getElementById("prev-slide")
    ?.addEventListener("click", () => show(idx - 1));

document.addEventListener("DOMContentLoaded", () => {
    const slides = document.querySelectorAll(".slide");
    const prevBtn = document.getElementById("prev-slide");
    const nextBtn = document.getElementById("next-slide");
    let currentIndex = 0;
    const totalSlides = slides.length;
    let slideInterval;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.remove("active");
            if (i === index) slide.classList.add("active");
        });
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % totalSlides;
        showSlide(currentIndex);
    }

    function prevSlideFunc() {
        currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
        showSlide(currentIndex);
    }

    nextBtn.addEventListener("click", () => {
        nextSlide();
        resetInterval();
    });

    prevBtn.addEventListener("click", () => {
        prevSlideFunc();
        resetInterval();
    });

    function startInterval() {
        slideInterval = setInterval(nextSlide, 6000);
    }

    function resetInterval() {
        clearInterval(slideInterval);
        startInterval();
    }

    showSlide(currentIndex);
    startInterval();
});

document.addEventListener("DOMContentLoaded", () => {
    const elements = document.querySelectorAll(".animate-on-scroll");

    const observer = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("animate-active");
                    obs.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.2,
        }
    );

    elements.forEach((el) => observer.observe(el));
});

document.addEventListener("DOMContentLoaded", () => {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("animate-active");
                }
            });
        },
        { threshold: 0.2 }
    );

    document
        .querySelectorAll(".animate-on-scroll")
        .forEach((el) => observer.observe(el));

    const appsSection = document.querySelector(".apps-section");
    if (appsSection) {
        observer.observe(appsSection);
    }
});

// --- HERO CAROUSEL SCRIPT ---
document.addEventListener("DOMContentLoaded", () => {
    const heroSlides = document.querySelectorAll(".hero-slide");
    const heroPrevBtn = document.getElementById("hero-prev-slide");
    const heroNextBtn = document.getElementById("hero-next-slide");

    // Cek jika elemen-elemennya ada di halaman
    if (heroSlides.length > 0 && heroPrevBtn && heroNextBtn) {
        let heroCurrentIndex = 0;
        const totalHeroSlides = heroSlides.length;
        let heroSlideInterval;

        function showHeroSlide(index) {
            heroSlides.forEach((slide, i) => {
                slide.classList.remove("active");
                if (i === index) {
                    slide.classList.add("active");
                }
            });
        }

        function nextHeroSlide() {
            heroCurrentIndex = (heroCurrentIndex + 1) % totalHeroSlides;
            showHeroSlide(heroCurrentIndex);
        }

        function prevHeroSlide() {
            heroCurrentIndex =
                (heroCurrentIndex - 1 + totalHeroSlides) % totalHeroSlides;
            showHeroSlide(heroCurrentIndex);
        }

        function startHeroInterval() {
            // Ganti slide setiap 7 detik (7000 milidetik)
            heroSlideInterval = setInterval(nextHeroSlide, 3000);
        }

        function resetHeroInterval() {
            clearInterval(heroSlideInterval);
            startHeroInterval();
        }

        heroNextBtn.addEventListener("click", () => {
            nextHeroSlide();
            resetHeroInterval();
        });

        heroPrevBtn.addEventListener("click", () => {
            prevHeroSlide();
            resetHeroInterval();
        });

        // Mulai carousel
        showHeroSlide(heroCurrentIndex);
        startHeroInterval();
    }
});
