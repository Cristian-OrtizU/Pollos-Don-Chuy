document.addEventListener("DOMContentLoaded", function () {
    const categorias = document.querySelectorAll(".categoria-card");
    categorias.forEach(function (card) {
        card.addEventListener("click", function () {
            const idCategoria = card.getAttribute("data-id");
            window.location.href = "/PROYECTO/Menu/vistas/index.php?id=" + idCategoria;
        });
    });
});