export default function(){
    return{

        user : {},
        step : 0,
        storeStep : 0,

        handleStep(newStep){
            this.step = newStep;
            if(this.storeStep < newStep){
                this.storeStep = newStep-1;
            }
            console.log(this.storeStep)
        }
    }
}