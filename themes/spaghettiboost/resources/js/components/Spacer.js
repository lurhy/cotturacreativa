import Alpine from "alpinejs";

export default function (dk_top, dk_bottom, sm_top, sm_bottom) {

    return {

        dk_paddingTop: dk_top ? dk_top : 0,
        dk_paddingBottom: dk_bottom ? dk_bottom : 0,
        sm_paddingTop: sm_top ? sm_top : 0,
        sm_paddingBottom: sm_bottom ? sm_bottom : 0,

        container: {
            [":style"]() {
                if (Alpine.store("StoreGlobal").isMobile) {
                    return {
                        paddingTop: this.sm_paddingTop+"px",
                        paddingBottom: this.sm_paddingBottom+"px"
                    };
                } else {
                    return {
                        paddingTop: this.dk_paddingTop+"px",
                        paddingBottom: this.dk_paddingBottom+"px"
                    };
                }
            },
        },

    };
}
