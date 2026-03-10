import Alpine from "alpinejs";

export default function(){
    return {
        init(){
            this.$el.addEventListener("click", ()=>{
                Alpine.store("StoreGlobal").openTicketRequest = !Alpine.store("StoreGlobal").openTicketRequest;
            })
        }
    }
}