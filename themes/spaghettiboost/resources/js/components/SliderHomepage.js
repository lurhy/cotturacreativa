import Swiper from "swiper";
import "../../../../../node_modules/swiper/swiper-bundle.min.css"; // questo risolve il bug dell'accopiata autoplay/fade
import { EffectFade, Autoplay } from "swiper/modules";

Swiper.use([Autoplay, EffectFade]);

export default function () {
    return {
        init() {
            new Swiper(this.$el, {
                slidesPerView: 1,
                spaceBetween: 0,
                effect: 'fade', // Abilita l'effetto fade
                fadeEffect: {
                    crossFade: false // Imposta il crossfade se lo desideri
                },
                autoplay: {
                    delay: 0,
                },
                speed:250,
                loop: true
            });
        },
    };
}
