import Swiper from "swiper";
import "swiper/css";
import 'swiper/css/navigation';
import { Navigation, FreeMode, Mousewheel } from "swiper/modules";

Swiper.use([Navigation, FreeMode, Mousewheel]);

export default function () {
    return {
        init() {
            const slideDesktop = this.$el.getAttribute("data-slide-desktop");
            const slideTablet = this.$el.getAttribute("data-slide-tablet");
            const slideMobile = this.$el.getAttribute("data-slide-mobile");
            // const slideCentered = this.$el.getAttribute("data-slide-center");

            new Swiper(this.$el, {
                slidesPerView: slideMobile ? slideMobile : "auto",
                spaceBetween: 6,
                mousewheel: {
                    forceToAxis: true,
                },
                freeMode: {
                    enabled: true,
                    momentumBounce: false,
                    momentumVelocityRatio: 0.5,
                },
                navigation: {
                    nextEl: ".spaghetti-button-next",
                    prevEl: ".spaghetti-button-prev",
                  },
                breakpoints: {
                    1024: {
                        slidesPerView: slideDesktop ? slideDesktop : "auto",
                        spaceBetween: 10,
                    },
                    568: {
                        slidesPerView: slideTablet ? slideTablet : "auto",
                    },
                },
            });
        },
    };
}


/*
    Example:

    <div class="swiper" x-data="SliderMainstream();" data-slide-desktop="3" data-slide-tablet="2.4" data-slide-mobile="1.4">
        <div class="swiper-wrapper">
            {% for i in 0..2 %}
               [...]
            {% endfor %}
        </div>
    </div>
*/