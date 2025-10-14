document.getElementById('presupuesto-form').addEventListener('submit', function(e) {
    const importe = parseFloat(this.importe.value);
    if(importe <= 0) {
        alert('El importe debe ser mayor que 0');
        e.preventDefault();
    }
});

document.addEventListener("DOMContentLoaded", () => {
    const table = document.getElementById("presupuestos-table");
    const headers = table.querySelectorAll("th");
    let sortDirection = {};

    headers.forEach((header, index) => {
        header.addEventListener("click", () => {
            const tbody = table.querySelector("tbody");
            const rows = Array.from(tbody.querySelectorAll("tr"));
            const isNumeric = index === 0 || index === 4; // ID e Importe son numéricos

            // Alternar dirección
            sortDirection[index] = !sortDirection[index];

            // Quitar clases activas previas
            headers.forEach(h => h.classList.remove("active-asc", "active-desc"));

            // Ordenar filas
            rows.sort((a, b) => {
                let aText = a.children[index].textContent.trim().replace("€", "").replace(",", ".");
                let bText = b.children[index].textContent.trim().replace("€", "").replace(",", ".");

                if (isNumeric) {
                    aText = parseFloat(aText);
                    bText = parseFloat(bText);
                }

                if (aText < bText) return sortDirection[index] ? -1 : 1;
                if (aText > bText) return sortDirection[index] ? 1 : -1;
                return 0;
            });

            // Actualizar dirección visual
            header.classList.add(sortDirection[index] ? "active-asc" : "active-desc");

            // Reinsertar filas ordenadas
            tbody.innerHTML = "";
            rows.forEach(row => tbody.appendChild(row));
        });
    });
});
