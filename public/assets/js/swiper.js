const bannerSwiper = new Swiper(".bannerSwiper", {
    slidesPerView: 1,
    spaceBetween: 0,
    loop: true,
    autoplay: {
        delay: 5000,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
    },
    speed: 800,
    effect: "slide",

    // Navigation arrows
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },

    // Pagination dots
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
        dynamicBullets: false,
    },

    // Accessibility
    a11y: {
        enabled: true,
    },
});
