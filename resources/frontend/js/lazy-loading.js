import jQuery from 'jquery'
window.$ = jQuery;

class lazyload {
    constructor() {
        this._init();
    }

    _init() {

        $(document).ready(function () {

            var lazyImages = [].slice.call(document.querySelectorAll("div.lazy"));

                if ("IntersectionObserver" in window) {
                    let lazyImageObserver = new IntersectionObserver(function(entries, observer) {
                        entries.forEach(function(entry) {
                            if (entry.isIntersecting) {
                                let lazyImage = entry.target;
                                lazyImage.classList.add("loaded");
                                lazyImage.classList.remove("lazy");
                                lazyImageObserver.unobserve(lazyImage);
                            }
                        });
                    });
                    lazyImages.forEach(function(lazyImage) {
                        let img = document.createElement("img");
                        img.src = $(lazyImage).attr('data-src');
                        img.setAttribute('class', $(lazyImage).attr('class'))
                        img.setAttribute('title', $(lazyImage).attr('title'))
                        img.setAttribute('alt', $(lazyImage).attr('alt'))
                        img.setAttribute('width', 'auto')
                        img.setAttribute('height', 'auto')
                        $(lazyImage).after(img);
                        $(lazyImage).remove();
                    });
                } else {
                    // Possibly fall back to event handlers here
                }

        });
    }
}

$(() => {
    new lazyload();
});


