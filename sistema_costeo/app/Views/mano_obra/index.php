<?php use App\Helpers\Csrf; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mano de Obra</title>
  <link href="/sistema_costeo/public/css/bootstrap.min.css" rel="stylesheet">
  <link href="/sistema_costeo/public/css/estilos.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="/sistema_costeo/public/dashboard">Costeo</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/cif">CIF</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/materiales">Materiales</a></li>
        <li class="nav-item"><a class="nav-link active" href="/sistema_costeo/public/mano_obra">Mano de Obra</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/productos">Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/ordenes">Órdenes</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/reportes">Reportes</a></li>
      </ul>
      <form class="d-flex search-bar" method="get">
        <input class="form-control form-control-sm me-2" name="q" placeholder="Buscar puesto" value="<?= htmlspecialchars($q) ?>">
        <button class="btn btn-sm btn-outline-light" type="submit">Buscar</button>
      </form>
    </div>
    <div class="d-flex align-items-center gap-3">
    <span class="text-light small">
        Hola, <?= htmlspecialchars($_SESSION['user_nombre'] ?? 'Admin') ?>
        (<?= htmlspecialchars($_SESSION['rol'] ?? 'usuario') ?>)
    </span>
    <a href="/sistema_costeo/public/logout" class="btn btn-sm btn-outline-danger">Salir</a>
  </div>
  </div>
</nav>

<main class="container py-4">
  <div class="page-header-actions mb-3">
    <h4 class="mb-0">Puestos / Mano de Obra</h4>
    
    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPuesto" data-mode="crear">Nuevo puesto</button>
    <?php endif; ?>
  </div>

  <?php if ($mensaje): ?>
    <div class="alert alert-info"><?= htmlspecialchars($mensaje) ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <div class="table-wrap">
      <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Puesto</th>
            <th class="text-end">Tarifa / Hora</th>
            <th>Estado</th>
            
            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                <th style="width:140px;">Acciones</th>
            <?php endif; ?>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($puestos as $p): ?>
          <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td class="text-end"><?= number_format($p['tarifa_hora'], 2) ?></td>
            <td>
              <?php if ($p['activo']): ?>
                <span class="badge bg-success">Activo</span>
              <?php else: ?>
                <span class="badge bg-secondary">Inactivo</span>
              <?php endif; ?>
            </td>
            
            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
            <td class="actions">
              <button class="btn btn-sm btn-outline-primary"
                      data-bs-toggle="modal" data-bs-target="#modalPuesto"
                      data-mode="editar"
                      data-id="<?= $p['id'] ?>"
                      data-nombre='<?= htmlspecialchars($p["nombre"], ENT_QUOTES) ?>'
                      data-tarifa='<?= $p["tarifa_hora"] ?>'>
                Editar
              </button>

              <form method="post" class="d-inline">
                <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">
                <input type="hidden" name="accion" value="toggle">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <input type="hidden" name="activo" value="<?= $p['activo'] ? 0 : 1 ?>">
                <button type="submit" class="btn btn-sm <?= $p['activo'] ? 'btn-outline-warning' : 'btn-outline-success' ?>">
                  <?= $p['activo'] ? 'Desactivar' : 'Activar' ?>
                </button>
              </form>
            </td>
            <?php endif; ?>
            
          </tr>
        <?php endforeach; ?>
        <?php if (empty($puestos)): ?>
          <tr><td colspan="5" class="text-center text-muted">Sin registros</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<div class="modal fade" id="modalPuesto" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="post" class="needs-validation" novalidate>
        <div class="modal-header">
          <h5 class="modal-title" id="modalPuestoLabel">Puesto</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">
          <input type="hidden" name="accion" value="guardar">
          <input type="hidden" name="id" id="p-id" value="">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Nombre del puesto</label>
              <input type="text" name="nombre" id="p-nombre" class="form-control" maxlength="120" required>
              <div class="invalid-feedback">Nombre requerido.</div>
            </div>
            <div class="col-12">
              <label class="form-label">Tarifa por hora</label>
              <div class="input-group">
                <span class="input-group-text">S/</span>
                <input type="number" name="tarifa_hora" id="p-tarifa" class="form-control" step="0.01" min="0.01" required>
              </div>
              <div class="invalid-feedback">Tarifa > 0.</div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Guardar</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="/sistema_costeo/public/js/bootstrap.bundle.min.js"></script>
<script src="/sistema_costeo/public/js/app.js"></script>
<script>
// JS del modal (igual que antes)
const modal = document.getElementById('modalPuesto');
modal.addEventListener('show.bs.modal', event => {
  const btn = event.relatedTarget;
  const mode = btn.getAttribute('data-mode');

  document.getElementById('p-id').value = '';
  document.getElementById('p-nombre').value = '';
  document.getElementById('p-tarifa').value = '';

  if (mode === 'editar') {
    document.getElementById('modalPuestoLabel').textContent = 'Editar puesto';
    document.getElementById('p-id').value = btn.getAttribute('data-id');
    document.getElementById('p-nombre').value = btn.getAttribute('data-nombre');
    document.getElementById('p-tarifa').value = btn.getAttribute('data-tarifa');
  } else {
    document.getElementById('modalPuestoLabel').textContent = 'Nuevo puesto';
  }
});

(() => {
  'use strict';
  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) { event.preventDefault(); event.stopPropagation(); }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>
</body>
</html>