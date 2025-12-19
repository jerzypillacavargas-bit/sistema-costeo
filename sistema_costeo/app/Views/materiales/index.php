<?php use App\Helpers\Csrf; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Materiales</title>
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
        <li class="nav-item"><a class="nav-link active" href="/sistema_costeo/public/materiales">Materiales</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/mano_obra">Mano de Obra</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/productos">Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/ordenes">Órdenes</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/reportes">Reportes</a></li>
      </ul>
      <form class="d-flex search-bar" method="get">
        <input class="form-control form-control-sm me-2" name="q" placeholder="Buscar..." value="<?= htmlspecialchars($q) ?>">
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
    <h4 class="mb-0">Materiales</h4>
    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalMaterial" data-mode="crear">Nuevo material</button>
    <?php endif; ?>
  </div>

  <?php if ($mensaje): ?>
    <div class="alert alert-info"><?= htmlspecialchars($mensaje) ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Código</th>
          <th>Nombre</th>
          <th>Unidad</th>
          <th class="text-end">Precio</th>
          <th>Estado</th>
          <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
              <th style="width:140px;">Acciones</th>
          <?php endif; ?>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($materiales as $m): ?>
        <tr>
          <td><?= $m['id'] ?></td>
          <td><?= htmlspecialchars($m['codigo']) ?></td>
          <td><?= htmlspecialchars($m['nombre']) ?></td>
          <td><?= htmlspecialchars($m['unidad']) ?></td>
          <td class="text-end"><?= number_format($m['precio'], 2) ?></td>
          <td>
            <?php if ($m['activo']): ?>
              <span class="badge bg-success">Activo</span>
            <?php else: ?>
              <span class="badge bg-secondary">Inactivo</span>
            <?php endif; ?>
          </td>
          <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
          <td class="actions">
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalMaterial"
                    data-mode="editar" data-id="<?= $m['id'] ?>"
                    data-codigo='<?= htmlspecialchars($m["codigo"], ENT_QUOTES) ?>'
                    data-nombre='<?= htmlspecialchars($m["nombre"], ENT_QUOTES) ?>'
                    data-categoria='<?= htmlspecialchars($m["categoria"], ENT_QUOTES) ?>'
                    data-unidad='<?= htmlspecialchars($m["unidad"], ENT_QUOTES) ?>'
                    data-precio='<?= $m["precio"] ?>'
                    data-merma='<?= $m["merma_pct"] ?>'>Editar</button>
            
            <form method="post" class="d-inline">
              <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">
              
              <input type="hidden" name="accion" value="toggle">
              <input type="hidden" name="id" value="<?= $m['id'] ?>">
              <input type="hidden" name="activo" value="<?= $m['activo'] ? 0 : 1 ?>">
              <button type="submit" class="btn btn-sm <?= $m['activo'] ? 'btn-outline-warning' : 'btn-outline-success' ?>">
                <?= $m['activo'] ? 'Desactivar' : 'Activar' ?>
              </button>
            </form>
          </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if ($total_paginas > 1): ?>
  <nav aria-label="Paginación" class="mt-4">
    <ul class="pagination justify-content-center">
      <li class="page-item <?= ($pagina <= 1) ? 'disabled' : '' ?>">
        <a class="page-link" href="?page=<?= $pagina - 1 ?>&q=<?= urlencode($q) ?>">Anterior</a>
      </li>

      <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
        <li class="page-item <?= ($i === $pagina) ? 'active' : '' ?>">
          <a class="page-link" href="?page=<?= $i ?>&q=<?= urlencode($q) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>

      <li class="page-item <?= ($pagina >= $total_paginas) ? 'disabled' : '' ?>">
        <a class="page-link" href="?page=<?= $pagina + 1 ?>&q=<?= urlencode($q) ?>">Siguiente</a>
      </li>
    </ul>
    <div class="text-center text-muted small mt-2">
        Mostrando página <?= $pagina ?> de <?= $total_paginas ?> (Total: <?= $total_registros ?> registros)
    </div>
  </nav>
  <?php endif; ?>

</main>

<div class="modal fade" id="modalMaterial" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="post" class="needs-validation" novalidate>
        <div class="modal-header">
          <h5 class="modal-title" id="modalMaterialLabel">Material</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">
          
          <input type="hidden" name="accion" value="guardar">
          <input type="hidden" name="id" id="m-id" value="">
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Código</label><input type="text" name="codigo" id="m-codigo" class="form-control" required></div>
            <div class="col-md-8"><label class="form-label">Nombre</label><input type="text" name="nombre" id="m-nombre" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Categoría</label><input type="text" name="categoria" id="m-categoria" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Unidad</label><input type="text" name="unidad" id="m-unidad" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Precio</label><input type="number" step="0.01" name="precio" id="m-precio" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Merma %</label><input type="number" step="0.01" name="merma_pct" id="m-merma" class="form-control" required></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="/sistema_costeo/public/js/bootstrap.bundle.min.js"></script>
<script src="/sistema_costeo/public/js/app.js"></script>
<script>
// JS del modal (igual que antes)
const modal = document.getElementById('modalMaterial');
modal.addEventListener('show.bs.modal', event => {
  const button = event.relatedTarget;
  const mode = button.getAttribute('data-mode');
  // ... (Limpieza de campos) ...
  document.getElementById('m-id').value = '';
  document.getElementById('m-codigo').value = '';
  document.getElementById('m-nombre').value = '';
  document.getElementById('m-categoria').value = '';
  document.getElementById('m-unidad').value = '';
  document.getElementById('m-precio').value = '';
  document.getElementById('m-merma').value = '0';

  if (mode === 'editar') {
    document.getElementById('modalMaterialLabel').textContent = 'Editar material';
    document.getElementById('m-id').value = button.getAttribute('data-id');
    document.getElementById('m-codigo').value = button.getAttribute('data-codigo');
    document.getElementById('m-nombre').value = button.getAttribute('data-nombre');
    document.getElementById('m-categoria').value = button.getAttribute('data-categoria');
    document.getElementById('m-unidad').value = button.getAttribute('data-unidad');
    document.getElementById('m-precio').value = button.getAttribute('data-precio');
    document.getElementById('m-merma').value = button.getAttribute('data-merma');
  } else {
    document.getElementById('modalMaterialLabel').textContent = 'Nuevo material';
  }
});
</script>
</body>
</html>