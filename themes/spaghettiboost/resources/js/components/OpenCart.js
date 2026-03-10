import Alpine from "alpinejs";

export default function(){
    return {
        init(){
            this.$el.addEventListener("click", ()=>{
                Alpine.store("StoreGlobal").openCart = !Alpine.store("StoreGlobal").openCart;
            })
        }
    }
}