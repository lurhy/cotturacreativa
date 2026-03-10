import flatpickr from "flatpickr";
import '/node_modules/flatpickr/dist/flatpickr.min.css';
import "flatpickr/dist/l10n/it.js";

export function InputFiles() {
    return {
        isUploaded: false,
        inputFile: null,

        inputfiles: {
            ["@change"](e) {
                this.isUploaded = e.target.files[0].name;
                this.inputFile = this.$el;
            },
        },

        removeFile() {
            this.inputFile = "";
            this.isUploaded = "";
        },
    };
}

export function DateForm() {
    return{

        maxDate: "",

        init(){
            this.isAdult();
            const pageLang = document.documentElement.lang || 'en';
            flatpickr(this.$refs.dateInput, {
                altFormat: 'F j, Y',
                dateFormat: 'Y-m-d',
                maxDate: this.maxDate,
                disableMobile: true,
                locale: pageLang === 'it' ? "it" : "en"
            })
        },

        isAdult() {
            const date = new Date();
            const date18YearsAgo = new Date(date.getFullYear() - 18, date.getMonth(), date.getDate());
            const formattedDate = `${date18YearsAgo.getFullYear()}-${String(date18YearsAgo.getMonth() + 1).padStart(2, '0')}-${String(date18YearsAgo.getDate()).padStart(2, '0')}`;
            this.maxDate = formattedDate;
        }

    }
}
