import Alpine from "alpinejs";

export default function () {

    Alpine.store('StoreGlobal', {

        isMobile: null,
        headerHeight: null,
        isFilterOpen : false,
        openCart : false,
        openTicketRequest : false,
        mallcount:0,
        showNewsletterBanner: false,

        init() {

            ['resize', 'load'].forEach(event => {
                window.addEventListener(`${event}`, () => {
                    this.isMobile = this.isMobileF();
                    this.headerHeightF();
                });
            });

            ['DOMContentLoaded', 'scroll'].forEach(event => {
                document.addEventListener(`${event}`, () => {
                    this.isMobile = this.isMobileF();
                });
            });

            
                    
        },

        headerHeightF(){
            if(document.querySelector("header")){
                this.headerHeight = document.querySelector("header").offsetHeight;
                document.querySelector(':root').style.setProperty('--setHeaderHeight', this.headerHeight + "px");
                document.querySelector(':root').style.setProperty('--setHeaderHeightNegative', -this.headerHeight + "px");
                // console.log(this.headerHeight)
            }
        },

        isMobileF(){
            const ua = navigator.userAgent;
            if ((window.innerWidth < 1024) || /(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i.test(ua) || (/Mobile|Android|iP(hone|od)|IEMobile|BlackBerry|Kindle|Silk-Accelerated|(hpw|web)OS|Opera M(obi|ini)/.test(ua))) {
                return true;
            } else {
                return false;
            }
        },



    });


}
