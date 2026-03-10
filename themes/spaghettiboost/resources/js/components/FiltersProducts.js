export default function(){
    return{

        isLoadingProducts : false,

        filtersActive : {
            "category" : [],
            "brands" : [],
            "artists" : [],
            "years":[],
            "sizeCategories" : [],
            "materials" : [],
            "formats" : []
        },

        checkIdInArray(type, value){
            const arrType = type.slice(0, -2);

            console.log(this.filtersActive, this.filtersActive[arrType]);

            if (this.filtersActive[arrType].includes(value)) {
                this.filtersActive[arrType].splice(this.filtersActive[arrType].indexOf(value), 1);
            } else {
                this.filtersActive[arrType].push(value);
            }

            Alpine.nextTick(() => { this.submitForm(); });
            
        },
        
        isChecked(type, value){
            const arrType = type.slice(0, -2);
            if (this.filtersActive[arrType].includes(value)) {
                return true;
            } else {
                return false;
            }
    
        },

        submitForm(){
            this.isLoadingProducts = true;
            oc.request('#c-filters-post', 'spaghetti_products::onFilterProducts', {
                data : {
                    'category': this.filtersActive['category'],
                    'brands': this.filtersActive['brands'],
                    'artists': this.filtersActive['artists'],
                    "years":this.filtersActive['years'],
                    "sizeCategories" : this.filtersActive['sizeCategories'],
                    "materials" : this.filtersActive['materials'],
                    "formats" : this.filtersActive['formats']
                },
                complete: ()=> {
                    this.isLoadingProducts = false;
                }
            })
        },

        removeAllFilters(){
            this.filtersActive = {
                "category" : [],
                "brands" : [],
                "artists" : [],
                "years":[],
                "sizeCategories" : [],
                "materials" : [],
                "formats" : []
            }
            this.submitForm();
        },

        onFiltersContents:{

            ['@click'](){
                const type = this.$el.getAttribute("data-name");
                const value = this.$el.getAttribute("data-value");
                this.checkIdInArray(type, value);
                this.submitForm();
            },

            [':class'](){
                return {
                    'is-active' : this.isChecked(this.$el.getAttribute("data-name"), this.$el.getAttribute("data-value"))
                 }
            }
        },

        onRemoveFilter:{
            ['@click'](){
                const type = this.$el.getAttribute("data-name");
                const value = this.$el.getAttribute("data-value");
                this.checkIdInArray(type, value)
            },
        },
        
    }

}