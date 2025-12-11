<!-- Modal del carrito -->
<div class="modal fade" id="ventanaCarrito" tabindex="-1">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Tu Carrito</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <!-- Productos en el carrito -->
        <?php if ($resultado_carrito->num_rows > 0): ?>
          <?php while ($row = $resultado->fetch_assoc()): ?>
            <div class="producto-carrito d-flex justify-content-between border-bottom py-2">
              <div>
                <h6 class="mb-0"><?= htmlspecialchars($row["nombre"]); ?></h6>
                <small>Cantidad: <?= intval($row["cantidad"]); ?></small>
              </div>
              <span>$<?= number_format($row["precio"] * $row["cantidad"], 2); ?></span>
            </div>
            <?php $total += ($row["precio"] * $row["cantidad"]); ?>
          <?php endwhile; ?>
          <div class="text-end mt-3">
            <strong>Total: $<?= number_format($total, 2); ?></strong>
          </div>
        <?php else: ?>
          <p class="text-center">Tu carrito está vacío</p>
        <?php endif; ?>

        <!-- Mostrar dirección guardada si existe -->
        <?php if (isset($_SESSION['direccion']) && trim($_SESSION['direccion']) !== ''): ?>
          <div class="alert alert-success mt-3">
            <strong>Dirección de entrega:</strong><br>
            <?= htmlspecialchars($_SESSION['direccion']); ?><br>
            Teléfono: <?= htmlspecialchars($_SESSION['telefono'] ?? ''); ?><br>
            Forma de Pago: <?= htmlspecialchars($_SESSION['formaPago'] ?? ''); ?>
          </div>
        <?php else: ?>
          <div class="alert alert-warning mt-3">
            <strong>¡Atención!</strong> Aún no has agregado tu dirección. <br>
            <button type="button" class="btn btn-sm btn-warning mt-2" data-bs-toggle="modal" data-bs-target="#modalDireccion">Agregar Dirección</button>
          </div>
        <?php endif; ?>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Seguir Comprando</button>

        <?php if (isset($_SESSION['direccion']) && trim($_SESSION['direccion']) !== ''): ?>
          <form action="../funciones/finalizar_pedido.php" method="POST">
            <button type="submit" class="btn btn-danger">Finalizar Pedido</button>
          </form>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div>

<!-- Modal Dirección (Bootstrap) -->
<div class="modal fade" id="modalDireccion" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title">Ingresa tus Datos de Entrega</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formDireccion">
          <div class="mb-3">
            <label for="direccion" class="form-label">Dirección:</label>
            <input type="text" id="direccion" class="form-control" placeholder="Batanes Sanbuenaventura #42" required>
          </div>
          <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono:</label>
            <input type="text" id="telefono" class="form-control" placeholder="4610000000" required>
          </div>
          <div class="mb-3">
            <label for="formaPago" class="form-label">Forma de Pago:</label>
            <select id="formaPago" class="form-select" required>
              <option value="efectivo">Efectivo</option>
              <option value="tarjeta">Tarjeta</option>
            </select>
          </div>
          <button type="submit" class="btn btn-warning">Confirmar</button>
        </form>
      </div>
    </div>
  </div>
</div>
