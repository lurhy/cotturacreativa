// export default function(){
//     return{

//         shownHighlightPosts : true,
//         isLoadingPosts : false,

//         filtersActive : {},

//         checkIdInArray(type, value){
            
//             this.filtersActive = null;  
//             this.filtersActive[type.slice(0,-2)].push(value);

//             // if(type == "categories[]"){

//             //     // if (this.filtersActive['categories'].includes(value)) {
//             //     //     this.filtersActive['categories'] = [];
//             //     // } else {
//             //     //     this.filtersActive['categories'] = [];
//             //         this.filtersActive['categories'].push(value);
//             //     // }

//             // }

//             // if(type == "tags[]"){
//             //     // if (this.filtersActive['tags'].includes(value)) {
//             //     //     // this.filtersActive['tags'].splice(this.filtersActive['tags'].indexOf(value), 1);
//             //     //     this.filtersActive['tags'] = [];
//             //     // } else {
//             //     //     // this.filtersActive['tags'].push(value);
//             //     //     this.filtersActive['tags'] = [];
//             //         this.filtersActive['tags'].push(value);
//             //     // }
//             // }

//             // if(type == "authors[]"){
//             //     // if (this.filtersActive['authors'].includes(value)) {
//             //     //     // this.filtersActive['authors'].splice(this.filtersActive['authors'].indexOf(value), 1);
//             //     //     this.filtersActive['authors'] = [];
//             //     // } else {
//             //     //     // this.filtersActive['authors'].push(value);
//             //     //     this.filtersActive['authors'] = [];
//             //         this.filtersActive['authors'].push(value);
//             //     // }
//             // }

//             this.shownHighlightPosts = this.checkShowHighlights();

//             Alpine.nextTick(() => { this.submitForm(); });
            
//         },
        
//         isChecked(type, value){
//             if(type == "categories[]"){
//                 if (this.filtersActive['categories'].includes(value)) {
//                     return true;
//                 } else {
//                     return false;
//                 }
//             };
//             if(type == "tags[]"){
//                 if (this.filtersActive['tags'].includes(value)) {
//                     return true;
//                 } else {
//                     return false;
//                 }
//             };
//             if(type == "authors[]"){
//                 if (this.filtersActive['authors'].includes(value)) {
//                     return true;
//                 } else {
//                     return false;
//                 }
//             }
//         },

//         submitForm(){
//             this.shownHighlightPosts = this.checkShowHighlights();

//             this.isLoadingPosts = true;
//             oc.request('#c-filters-post', 'spaghetti_posts::onFilterPosts', {
//                 data : {
//                     'categories': this.filtersActive['categories'],
//                     'tags': this.filtersActive['tags'],
//                     'authors': this.filtersActive['authors'],
//                 },
//                 complete: ()=> {
//                     this.isLoadingPosts = false;
//                 }
//             })
//         },

//         removeCategories(){
//             this.filtersActive['categories'] = [];
//             this.submitForm();
//             this.shownHighlightPosts = this.checkShowHighlights();
//         },

//         removeAllFilters(){
//             this.filtersActive = {
//                 "categories" : [],
//                 "tags" : [],
//                 "authors" : [],
//             }

//             this.shownHighlightPosts = this.checkShowHighlights();
//             this.submitForm();
//         },
        
//         setCategories(value){
//             this.filtersActive = {
//                 "categories" : [],
//                 "tags" : [],
//                 "authors" : [],
//             }
//             this.shownHighlightPosts = this.checkShowHighlights();
//             this.filtersActive['categories'].push(value);            
//         },

//         onFiltersContents:{

//             ['@click'](){
//                 const type = this.$el.getAttribute("data-name");
//                 const value = this.$el.getAttribute("data-value");
//                 if(type == "categories[]"){
//                     this.setCategories(value);
//                 } else{
//                     this.checkIdInArray(type, value)
//                 }
//                 this.submitForm();
//             },

//             [':class'](){
//                 return {
//                     'is-active' : this.isChecked(this.$el.getAttribute("data-name"), this.$el.getAttribute("data-value"))
//                  }
//             }
//         },

//         onRemoveFilter:{
//             ['@click'](){
//                 // const type = this.$el.getAttribute("data-name");
//                 // const value = this.$el.getAttribute("data-value");
//                 // this.checkIdInArray(type, value)
//                 // this.submitForm();
//                 this.removeAllFilters();
//             },
//         },

//         checkShowHighlights(){
//             return Object.values(this.filtersActive).every(
//                 value => Array.isArray(value) && value.length === 0
//             );
//         }
        
//     }

// }