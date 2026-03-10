import Alpine from "alpinejs";

Alpine.directive("cursor", (el) => {

    function onMouseMove(e) {
        el.style.top = e.pageY - window.pageYOffset + 'px';
        el.style.left = e.pageX + 'px';
    }
    
    document.addEventListener('mousemove', onMouseMove);
    
});