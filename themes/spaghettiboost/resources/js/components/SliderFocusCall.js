import Swiper from "swiper";
import "swiper/css";
import 'swiper/css/navigation';
import { Navigation } from "swiper/modules";
Swiper.use([Navigation]);

export default function(){
    return{
        init(){
            new Swiper(this.$el, {
                slidesPerView: 1,
                spaceBetween:4,
                navigation: {
                    nextEl: ".spaghetti-button-next",
                    prevEl: ".spaghetti-button-prev",
                  },
            });
        }
    }
}