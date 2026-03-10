import Alpine from "alpinejs";

export default function (isHomepage) {
    return {
        isScrolled: false,
        showMenu: false,
        stopScroll: 0,
        position: null,
        heightSVG: null,
        paddingTop: 0,
        paddingBottom : 0,
        lastScrollTop: 0,
        startAnimation : true,
        // svgMaxHeightAfterScroll : 130,
        // widthSVG: null,


        init() {    
            document.addEventListener("DOMContentLoaded", ()=>{
                this.initSVG();
                this.showHeader();
            })

            window.addEventListener('resize', () => {
                this.initSVG();
                this.logoAnimation();
                this.showHeader();
            });

            window.addEventListener("scroll", () => {
                this.isScrollingUp();
                this.logoAnimation();
            });

        },

        showHeader(){
            Alpine.store("StoreGlobal").isMobile ? this.showMenu = false : this.showMenu = true;
        },
        
        getPosition() {
            this.position = window.scrollY || window.pageYOffset || document.documentElement.scrollTop;
            // console.log(window.scrollY, window.pageYOffset, document.documentElement.scrollTop)
        },

        initSVG() {
            this.heightSVG = this.$refs.q_header_logo.querySelector("svg").clientHeight - this.paddingTop;
            // this.paddingBottom = Alpine.store("StoreGlobal").isMobile ? this.heightSVG - 37  : this.heightSVG + 12 ;
            this.updatePadding();
            // this.widthSVG = this.$refs.max_width.clientWidth;
            // this.paddingTop = Alpine.store("StoreGlobal").isMobile ? 0 : 54;
        },

        logoAnimation() {
            this.getPosition();

            // Zoom in
            if(this.position == 0 && !this.startAnimation){ 
                this.$refs.q_header_logo.classList.remove("q-reduce-logo");
                this.$refs.q_header_logo.classList.add("lg:pt-3");
                
                // this.paddingBottom = Alpine.store("StoreGlobal").isMobile ? this.heightSVG - 37  : this.heightSVG + 12 ;
                // this.paddingTop = Alpine.store("StoreGlobal").isMobile ? 0 : 54;
                this.updatePadding();
                setTimeout(() => { this.startAnimation = true; }, 500);

            }

            //  reduce
            if(this.position > 0 && this.startAnimation){
                this.$refs.q_header_logo.classList.add("q-reduce-logo");
                this.$refs.q_header_logo.classList.remove("lg:pt-3");

                // this.paddingBottom = 0;
                this.updatePadding();
                setTimeout(() => { this.startAnimation = false; }, 500);
            }

      
            
            // Alpine.store('StoreGlobal').isMobile && (this.svgMaxHeightAfterScroll = 110);
            // this.getPosition();
            // const scrollPercent = Math.min(1, window.scrollY / this.heightSVG);
            // const maxWidth = this.widthSVG - (this.widthSVG - this.svgMaxHeightAfterScroll) * scrollPercent;
            // this.$refs.q_header_logo.style.maxWidth = maxWidth + "px";
            // this.updatePadding(scrollPercent);
            // if(this.position == 0){ this.initSVG()  }
        },

        updatePadding(){
            this.$refs.container_header.style.paddingBottom = this.paddingBottom + "px";  
            // this.$refs.q_header_logo.style.paddingTop = this.paddingTop + "px";
        },

        // updatePadding(scrollPercent) {
        //     // top
        //     const newPosition = this.paddingTop - this.paddingTop * scrollPercent;
        //     this.$refs.q_header_logo.style.paddingTop = newPosition + "px";

        //     // bottom
        //     let paddingBottom = Alpine.store("StoreGlobal").isMobile ? this.heightSVG - 37  + "px" : this.heightSVG + 12 + "px" ;
        //     this.$refs.container_header.style.paddingBottom = paddingBottom;
        // },


        isScrollingUp() {
            var st = window.pageYOffset || document.documentElement.scrollTop;
            if (this.position > this.heightSVG && !this.stopScroll) {
                st < this.lastScrollTop ? (this.isScrolled = false) : (this.isScrolled = true);
            }
            this.lastScrollTop = st <= 0 ? 0 : st; // Imposta la posizione corrente come la "nuova" ultima posizione
        },

        header: {
            [":class"]() {
                return {
                    "-translate-y-full opacity-0":  !Alpine.store("StoreGlobal").isMobile && this.isScrolled && !this.isOpen,
                };
            },
        },

        mobilecart:{
            [":class"]() {
                return {
                    "hidden": this.position <= 10 && isHomepage,
                };
            },
        },

        hamburger: {
            [":class"]() {
                return {
                    "hidden":  this.position <= 10 && isHomepage,
                };
            },
            ["@click"]() {
                this.showMenu = !this.showMenu;
                this.showMenu ? (this.stopScroll = true) : (this.stopScroll = false); // disabilito lo scroll automatico su mobile, è un bugfix
                this.$refs.container_header.classList.toggle("z-[100]");
            },
        },

    };
}
