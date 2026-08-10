<div class="alert alert-danger">
    <h5 class="mb-2">Ocurrió un error</h5>
    <p class="mb-3"><?= htmlspecialchars($error ?? 'No fue posible completar la operación.', ENT_QUOTES, 'UTF-8') ?></p>
    <a href="javascript:history.back()" class="btn btn-secondary btn-sm">Volver</a>
</div>