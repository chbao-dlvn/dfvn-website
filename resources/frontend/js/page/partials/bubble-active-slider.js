
export function renderBubbleActiveSlider(Swiper, Pagination, Navigation, swiperClass, nextButtonCls, prevButtonClass){
    new Swiper(swiperClass, {
        modules: [Pagination, Navigation],
    slidesPerView: 1,
    spaceBetween: 0,
    centeredSlides: true,
    centeredSlidesBounds: true,
    loop: true,
    navigation: {
        nextEl: nextButtonCls,
        prevEl: prevButtonClass,
    },

    breakpoints: {
        768: {
            centeredSlides: true,
            slidesPerView: 3,
            spaceBetween: 0,
        },
    },
    });
}

