import Swiper from "swiper";
import "swiper/css";
import 'swiper/css/navigation';
import { Navigation, FreeMode, Mousewheel } from "swiper/modules";

Swiper.use([Navigation, FreeMode, Mousewheel]);

export default function () {
    return {
        init() {

            new Swiper(this.$el, {
                slidesPerView: "auto",
                spaceBetween: 20,
                mousewheel: {
                    forceToAxis: true,
                },
                freeMode: {
                    enabled: true,
                    momentumBounce: false,
                    momentumVelocityRatio: 0.5,
                },
                breakpoints: {
                    1023: {
                        spaceBetween: 30,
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