
export function renderDistributeSlider(Swiper, Pagination){

    new Swiper(".mySwiper", {
        modules: [Pagination],
        slidesPerView: 2,
        spaceBetween: 5,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        breakpoints: {
            768: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 55,
            },
            1200: {
                slidesPerView: 4,
                spaceBetween: 55,
            },
        },
    });
}

