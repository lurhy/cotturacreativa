window.addEventListener('DOMContentLoaded', (event) => {

    var UrlParams = new URLSearchParams(window.location.search);
    var modal_id = UrlParams.get('modal');

    if (modal_id && document.querySelector('#button-'+modal_id)) {
        document.querySelector('#button-'+modal_id).click();
    }

});

