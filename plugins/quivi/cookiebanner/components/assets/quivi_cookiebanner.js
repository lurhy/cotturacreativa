window.addEventListener('load', () => {

    const banner = document.querySelector('#quivi-cookie-banner');
        /*cookies-policy-setted*/
    if (banner.getAttribute('data-cookies-policy-setted') == 0) {
        banner.classList.add('open');
    } else{
        banner.classList.add('close');
    }

})


function quivi_cookiebanner_close() {
    document.querySelector('#quivi-cookie-banner').classList.remove('open');

}

function quivi_cookiebanner_open() {
    document.querySelector('#quivi-cookie-banner').classList.add('open');
}
