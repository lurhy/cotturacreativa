import Alpine from "alpinejs";

export default function () {
    return {
        isScrolled: false,
        showMenu: false,
        stopScroll: false,
        position: null,
        widthSVG: null,
        heightSVG: null,
        paddingTop: 0,
        lastScrollTop: 0,
        svgMaxHeightAfterScroll : 130,

        init() {
                       

            document.addEventListener("DOMContentLoaded", ()=>{
                this.initSVG();
                this.updateSvg();
                this.showHeader();
                (this.position != 0) &&  window.scrollTo(0,0);
            })

            window.addEventListener('resize', () => {
                this.initSVG();
                this.updateSvg();
                this.showHeader();
            });

            window.addEventListener("scroll", () => {
                this.isScrollingUp();
                this.updateSvg();
            });
        },

        showHeader(){
            Alpine.store("StoreGlobal").isMobile ? this.showMenu = false : this.showMenu = true;
        },

        initSVG() {
            this.heightSVG = this.$refs.q_header_logo.clientHeight - this.paddingTop;
            this.widthSVG = this.$refs.max_width.clientWidth;
            this.paddingTop = Alpine.store("StoreGlobal").isMobile ? 0 : 54;
        },

        updateSvg() {
            Alpine.store('StoreGlobal').isMobile && (this.svgMaxHeightAfterScroll = 110);
            this.getPosition();
            const scrollPercent = Math.min(1, window.scrollY / this.heightSVG);
            const maxWidth = this.widthSVG - (this.widthSVG - this.svgMaxHeightAfterScroll) * scrollPercent;
            this.$refs.q_header_logo.style.maxWidth = maxWidth + "px";
            this.updatePadding(scrollPercent);
            if(this.position == 0){ this.initSVG()  }
        },

        updatePadding(scrollPercent) {
            // top
            const newPosition = this.paddingTop - this.paddingTop * scrollPercent;
            this.$refs.q_header_logo.style.paddingTop = newPosition + "px";

            // bottom
            let paddingBottom = Alpine.store("StoreGlobal").isMobile ? this.heightSVG - 37  + "px" : this.heightSVG + 12 + "px" ;
            this.$refs.container_header.style.paddingBottom = paddingBottom;
        },

        getPosition() {
            this.position = window.scrollY || window.pageYOffset || document.documentElement.scrollTop;
        },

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
                    "-translate-y-full opacity-0":
                        this.isScrolled && !this.isOpen,
                };
            },
        },

        mobilecart:{
            [":class"]() {
                return {
                    "!opacity-0 pointer-events-none": this.position < this.heightSVG - 100,
                };
            },
        },

        hamburger: {
            [":class"]() {
                return {
                    "opacity-0 pointer-events-none": this.position < this.heightSVG - 100,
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
