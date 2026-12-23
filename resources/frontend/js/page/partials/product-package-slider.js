
export function renderProductPackageSlider(Swiper, Pagination, swiperClass, paginationClass){
    new Swiper(swiperClass, {
        modules: [Pagination],
        slidesPerView: 1.14899,
        spaceBetween: 15,
        centeredSlides: true,
        //centeredSlidesBounds: true,
        pagination: {
            el: paginationClass,
            clickable: true,
        },
        breakpoints: {
            768: {
                centeredSlides: false,
                slidesPerView:2.5,
                spaceBetween: 18,
            },
            960: {
                centeredSlides: false,
                slidesPerView: 3,
                spaceBetween: 18,
            },
            1200: {
                centeredSlides: false,
                slidesPerView: 3.8055,
                spaceBetween: 18,
            },
        },
    });

}

