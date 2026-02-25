// import AOS from "aos";
// import "aos/dist/aos.css";

document.addEventListener("DOMContentLoaded", function () {
    // AOS.init();

    // 1. Toggle Mobile Menu
    const menuBtn = document.getElementById("menu-btn");
    const mobileMenu = document.getElementById("mobile-menu");
    menuBtn?.addEventListener("click", () => {
        mobileMenu?.classList.toggle("hidden");
    });

    // 2. Toggle Services in Mobile Menu
    window.toggleMobileServices = function () {
        const dropdown = document.getElementById("mobile-services-dropdown");
        dropdown?.classList.toggle("hidden");
    };

    // 3. Desktop Services Dropdown Toggle
    const toggleBtn = document.getElementById("services-toggle");
    const menu = document.getElementById("services-menu");

    if (toggleBtn && menu) {
        toggleBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            menu.classList.toggle("hidden");
        });

        document.addEventListener("click", (e) => {
            const dropdown = document.getElementById("services-dropdown");
            if (!dropdown.contains(e.target)) {
                menu.classList.add("hidden");
            }
        });

        menu.addEventListener("mouseenter", () =>
            menu.classList.remove("hidden")
        );
        menu.addEventListener("mouseleave", () => menu.classList.add("hidden"));
    }

    // 4. Hero Carousel
    const heroSlides = document.querySelectorAll(".carousel-item");
    const heroIndicators = document.querySelectorAll(
        "#carousel-indicators button"
    );
    let heroCurrentIndex = 0;
    const heroIntervalTime = 5000;
    let heroAutoScroll;

    function showHeroSlide(index) {
        heroSlides.forEach((slide, i) => {
            slide.classList.toggle("hidden", i !== index);
            slide.classList.toggle("flex", i === index);
        });

        heroIndicators.forEach((dot, i) => {
            dot.classList.toggle("bg-yellow-400", i === index);
            dot.classList.toggle("bg-white", i !== index);
            dot.classList.toggle("opacity-50", i !== index);
        });

        heroCurrentIndex = index;
    }

    function nextHeroSlide() {
        const next = (heroCurrentIndex + 1) % heroSlides.length;
        showHeroSlide(next);
    }

    function startHeroScroll() {
        heroAutoScroll = setInterval(nextHeroSlide, heroIntervalTime);
    }

    function restartHeroScroll() {
        clearInterval(heroAutoScroll);
        startHeroScroll();
    }

    heroIndicators.forEach((dot) => {
        dot.addEventListener("click", () => {
            const index = parseInt(dot.getAttribute("data-index"));
            showHeroSlide(index);
            restartHeroScroll();
        });
    });

    if (heroSlides.length > 0) {
        showHeroSlide(heroCurrentIndex);
        startHeroScroll();
    }

    // 5. Featured Projects Carousel
    const featuredSlides = [
        {
            img: "public/assets/images/home/features/industrial-logical-hub.png",
            title: "Industrial Logistics Hub",
            desc: "Full-service drafting, full rendered layouts, connection drawings, BOM.",
        },
        {
            img: "public/assets/images/home/features/person.png",
            title: "Modern Retail Space",
            desc: "Turnkey design, MEP integration, and 3D rendering for commercial use.",
        },
        {
            img: "public/assets/images/home/features/team.png",
            title: "High-Tech Manufacturing Facility",
            desc: "Optimized layouts with precision detailing and compliance support.",
        },
    ];

    const featuredImage = document.getElementById("carousel-image");
    const featuredTitle = document.getElementById("carousel-title");
    const featuredDesc = document.getElementById("carousel-desc");
    const featuredProgress = document.getElementById("carousel-progress");
    const featuredPrevBtn = document.getElementById("prev-btn");
    const featuredNextBtn = document.getElementById("next-btn");

    let featuredIndex = 0;
    const featuredInterval = 6000;
    let featuredTimer;

    function updateFeaturedSlide(index) {
        const slide = featuredSlides[index];
        if (!slide) return;

        featuredImage.src = slide.img;
        featuredTitle.textContent = slide.title;
        featuredDesc.textContent = slide.desc;
        featuredProgress.style.width = `${
            ((index + 1) / featuredSlides.length) * 100
        }%`;
    }

    function nextFeaturedSlide() {
        featuredIndex = (featuredIndex + 1) % featuredSlides.length;
        updateFeaturedSlide(featuredIndex);
    }

    function prevFeaturedSlide() {
        featuredIndex =
            (featuredIndex - 1 + featuredSlides.length) % featuredSlides.length;
        updateFeaturedSlide(featuredIndex);
    }

    function startFeaturedAutoPlay() {
        featuredTimer = setInterval(nextFeaturedSlide, featuredInterval);
    }

    function restartFeaturedAutoPlay() {
        clearInterval(featuredTimer);
        startFeaturedAutoPlay();
    }

    if (featuredImage && featuredTitle && featuredDesc && featuredProgress) {
        updateFeaturedSlide(featuredIndex);
        startFeaturedAutoPlay();

        featuredNextBtn?.addEventListener("click", () => {
            nextFeaturedSlide();
            restartFeaturedAutoPlay();
        });

        featuredPrevBtn?.addEventListener("click", () => {
            prevFeaturedSlide();
            restartFeaturedAutoPlay();
        });
    }

    // 6. Testimonials Carousel
    const testimonialSlides = document.querySelectorAll(".testimonial-slide");
    const testimonialDots = document.querySelectorAll("[data-index]");
    let testimonialIndex = 0;
    const testimonialInterval = 7000;
    let testimonialTimer;

    function showTestimonial(index) {
        testimonialSlides.forEach((slide, i) => {
            slide.style.opacity = i === index ? "1" : "0";
            slide.style.position = i === index ? "relative" : "absolute";
        });

        testimonialDots.forEach((dot, i) => {
            dot.classList.toggle("opacity-100", i === index);
            dot.classList.toggle("opacity-50", i !== index);
        });

        testimonialIndex = index;
    }

    function nextTestimonial() {
        testimonialIndex = (testimonialIndex + 1) % testimonialSlides.length;
        showTestimonial(testimonialIndex);
    }

    function startTestimonialAuto() {
        testimonialTimer = setInterval(nextTestimonial, testimonialInterval);
    }

    function restartTestimonialAuto() {
        clearInterval(testimonialTimer);
        startTestimonialAuto();
    }

    testimonialDots.forEach((dot) => {
        dot.addEventListener("click", () => {
            const index = parseInt(dot.getAttribute("data-index"));
            showTestimonial(index);
            restartTestimonialAuto();
        });
    });

    if (testimonialSlides.length > 0) {
        showTestimonial(testimonialIndex);
        startTestimonialAuto();
    }

    // 7. Recent Blogs Section with Pagination
});
