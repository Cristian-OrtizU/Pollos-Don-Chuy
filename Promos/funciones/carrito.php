<?php
session_start();
$total = 0;

if (!empty($_SESSION["carrito"])) {
    foreach ($_SESSION["carrito"] as $item) {
        echo "<div class='producto-carrito d-flex justify-content-between border-bottom py-2'>";
        echo "<div><h6 class='mb-0'>" . htmlspecialchars($item["nombre"]) . "</h6>";
        echo "<small>Cantidad: " . intval($item["cantidad"]) . "</small></div>";
        echo "<span>$" . number_format($item["precio"] * $item["cantidad"], 2) . "</span>";
        echo "</div>";

        $total += $item["precio"] * $item["cantidad"];
    }

    echo "<div class='text-end mt-3'><strong>Total: $" . number_format($total, 2) . "</strong></div>";
} else {
    echo "<p class='text-center'>Tu carrito está vacío</p>";
}
?>
