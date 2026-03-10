import Alpine from "alpinejs";

Alpine.directive("marquee", (el) => {
    class Marquee {
        constructor(element, defaults) {
            const elem = element;
            const options = defaults || {};
            const speed = options.speed || 1;
            const direction = options.direction || "ltr";
            let position = 0;

            // Recupera le parole e genera l'HTML per il blocco
            const words = element.getAttribute("data-words")
                .split(",")
                .map((word) => word.trim());
            const blockHTML = words
                .map(word => `<span class="mr-10 whitespace-nowrap">${word}</span>`)
                .join("");

            // Funzione per creare un blocco (DIV) con il contenuto
            const createBlock = () => {
                const div = document.createElement("div");
                div.innerHTML = blockHTML;
                div.style.display = "inline-block";
                return div;
            };

            // Crea un blocco temporaneo per misurare la sua larghezza
            const tempBlock = createBlock();
            elem.appendChild(tempBlock);
            const blockWidth = tempBlock.clientWidth;
            elem.removeChild(tempBlock);

            // Misura la larghezza del contenitore padre
            const parentWidth = el.parentNode.clientWidth;

            // Calcola quante copie sono necessarie per coprire la larghezza
            const copiesNeeded = Math.ceil(parentWidth / blockWidth) + 1;

            // Aggiungi il numero necessario di blocchi
            for (let i = 0; i < copiesNeeded; i++) {
                elem.appendChild(createBlock());
            }

            // Assicuriamoci che l'elemento principale abbia overflow nascosto
            elem.style.overflow = "hidden";

            // Funzione di animazione
            const start = () => {
                position -= speed;

                // Se la traslazione supera la larghezza del primo blocco, resetta la posizione
                if (Math.abs(position) >= blockWidth) {
                    position = 0;

                    // 🔹 **Controllo aggiunto:** Verifica che esista un primo elemento prima di rimuoverlo
                    const firstChild = elem.firstElementChild;
                    if (firstChild) {
                        elem.removeChild(firstChild);
                        elem.appendChild(createBlock());
                    }
                }

                // Applica la trasformazione ai blocchi
                elem.querySelectorAll("div").forEach((item) => {
                    if (direction === "rtl") {
                        item.style.transform = `translateX(${-position}px)`;
                    } else {
                        item.style.transform = `translateX(${position}px)`;
                    }
                });

                requestAnimationFrame(start);
            };

            start();
        }
    }

    // Inizializza il Marquee
    new Marquee(el, {
        // Puoi impostare speed e direction qui
        // speed: 10,
        // direction: 'rtl'
    });
});
