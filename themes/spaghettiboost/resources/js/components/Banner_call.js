import Alpine from "alpinejs";

export default function(){
    return{

        isOpen : true,
        
        button:{
            ['@click'](){
                this.isOpen = !this.isOpen;
            }
        }
        
    }
}