import Swiper from 'swiper';
import 'swiper/css';
import 'swiper/css/pagination';
import { Pagination } from 'swiper/modules';

export default function(){
    return{
        init(){
            new Swiper(this.$el, {
                modules: [Pagination],
                spaceBetween:10,
                grabCursor:true,
                slidesPerView:1,
                pagination: {
                    el: ".q_product-pagination",
                    clickable: true
                },
            })
        }
    }
}