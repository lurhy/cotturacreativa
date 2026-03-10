import Masonry from "masonry-layout";

export default function () {
    return {
        init() {
            window.addEventListener("load", ()=>{
                new Masonry(this.$el, {
                    itemSelector: ".q_grid-item",
                    columnWidth: ".q_grid-sizer",
                    percentPosition : true,
                    gutter: 10
                });
            })
        },
    };
}
