<?php use App\Helpers\Csrf; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Órdenes de Producción</title>
  <link href="/sistema_costeo/public/css/bootstrap.min.css" rel="stylesheet">
  <link href="/sistema_costeo/public/css/estilos.css" rel="stylesheet">
  <style>
    /* Ajustes específicos para colores */
    .bg-gradient-primary { background: linear-gradient(45deg, #0d6efd, #0a58ca); }
    .bg-gradient-info { background: linear-gradient(45deg, #0dcaf0, #0aa2c0); color: white; }
    .bg-gradient-dark { background: linear-gradient(45deg, #212529, #343a40); }
    .bg-gradient-warning { background: linear-gradient(45deg, #ffc107, #e0a800); }
    
    /* Kanban Styles */
    .kanban-board { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem; }
    @media (max-width: 768px) { .kanban-board { grid-template-columns: 1fr; } }
    .kanban-dropzone { min-height: 150px; border-radius: .75rem; border: 2px dashed #e0e0e0; padding: .75rem; background: #f8f9fa; transition: all .2s; }
    .kanban-dropzone-hover { border-color: #0d6efd; background: #e9f5ff; transform: scale(1.01); }
    .kanban-card { cursor: grab; border: 0; box-shadow: 0 2px 4px rgba(0,0,0,.05); transition: transform .15s; background: white; border-left: 4px solid #ccc; }
    .kanban-card:hover { transform: translateY(-3px); box-shadow: 0 4px 8px rgba(0,0,0,.1); }
    .kanban-card.dragging { opacity: .5; }
    
    /* Colores de borde para tarjetas kanban según estado */
    .card-ini { border-left-color: #ffc107 !important; }
    .card-proc { border-left-color: #0dcaf0 !important; }
    .card-term { border-left-color: #198754 !important; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid px-4">
    <a class="navbar-brand" href="/sistema_costeo/public/dashboard">Costeo</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/cif">CIF</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/materiales">Materiales</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/mano_obra">Mano de Obra</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/productos">Productos</a></li>
        <li class="nav-item"><a class="nav-link active" href="/sistema_costeo/public/ordenes">Órdenes</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/reportes">Reportes</a></li>
      </ul>
    </div>
    <div class="d-flex align-items-center gap-3">
      <span class="text-light small">Hola, <?= htmlspecialchars($_SESSION['user_nombre'] ?? 'Admin') ?></span>
      <a href="/sistema_costeo/public/logout" class="btn btn-sm btn-outline-danger">Salir</a>
    </div>
  </div>
</nav>

<main class="container-fluid px-4 py-4">
  <?php if ($ok && $ordCreada): ?>
    <div class="alert alert-success shadow-sm">Orden creada: <strong><?= htmlspecialchars($ordCreada) ?></strong></div>
  <?php endif; ?>
  <?php if ($mensaje): ?>
    <div class="alert alert-danger shadow-sm"><?= htmlspecialchars($mensaje) ?></div>
  <?php endif; ?>

  <div class="row g-4 mb-4">
    <div class="col-lg-4">
      <div class="card shadow border-0 h-100">
        <div class="card-header bg-gradient-primary text-white py-3">
          <h6 class="mb-0 fw-bold">✨ Nueva Orden de Producción</h6>
        </div>
        <div class="card-body bg-light bg-opacity-25">
          <form method="post" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">
            
            <input type="hidden" name="accion" value="crear_op">
            <div class="col-12">
              <label class="form-label fw-bold small text-muted text-uppercase">Producto</label>
              <select name="producto_id" class="form-select" required>
                <option value="">— Seleccionar —</option>
                <?php foreach ($productos as $p): ?>
                  <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['sku'].' — '.$p['nombre']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small text-muted text-uppercase">Cantidad</label>
              <input type="number" name="cantidad" class="form-control" min="1" step="1" required placeholder="Ej. 10">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold small text-muted text-uppercase">Fecha</label>
              <input type="date" name="fecha" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-12">
              <label class="form-label fw-bold small text-muted text-uppercase">Estado Inicial</label>
              <select name="estado" class="form-select" required>
                <option value="Inicialización">Inicialización</option>
                <option value="En proceso">En proceso</option>
                <option value="Terminado">Terminado</option>
              </select>
            </div>
            <div class="col-12 mt-4">
              <button class="btn btn-primary w-100 py-2 fw-bold shadow-sm">Crear Orden</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card shadow border-0 h-100">
        <div class="card-header bg-gradient-info py-3">
          <h6 class="mb-0 fw-bold text-white">🔍 Filtros de Búsqueda</h6>
        </div>
        <div class="card-body d-flex flex-column justify-content-center">
          <form class="row g-3" method="get">
            <div class="col-md-4">
              <label class="form-label fw-bold small text-muted">Desde</label>
              <input type="date" class="form-control" name="desde" value="<?= htmlspecialchars($f_desde) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small text-muted">Hasta</label>
              <input type="date" class="form-control" name="hasta" value="<?= htmlspecialchars($f_hasta) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold small text-muted">Producto</label>
              <select name="prod" class="form-select">
                <option value="0">Todos los productos</option>
                <?php foreach ($productos as $p): ?>
                  <option value="<?= $p['id'] ?>" <?= $f_prod===$p['id']?'selected':'' ?>>
                    <?= htmlspecialchars($p['sku']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 text-end mt-4">
              <a href="/sistema_costeo/public/ordenes" class="btn btn-outline-secondary me-2">Limpiar</a>
              <button class="btn btn-info text-white px-4 fw-bold shadow-sm">Aplicar Filtros</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="row mb-5">
    <div class="col-12">
      <div class="card shadow border-0">
        <div class="card-header bg-dark text-white py-2">
          <strong>📋 Listado de Órdenes Recientes</strong>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light text-secondary text-uppercase small">
                <tr>
                  <th class="ps-4 py-3">Código</th>
                  <th>Fecha</th>
                  <th>Producto</th>
                  <th class="text-end">Cant</th>
                  <th class="text-end">Costo Unit.</th>
                  <th class="text-end">Costo Total</th>
                  <th class="text-center pe-4">Estado</th>
                </tr>
              </thead>
              <tbody class="border-top-0">
              <?php foreach ($ordenes as $o): 
                  // Lógica de colores para estado
                  $badgeClass = match($o['estado']) {
                      'Inicialización' => 'bg-warning text-dark',
                      'En proceso' => 'bg-info text-white',
                      'Terminado' => 'bg-success',
                      default => 'bg-secondary'
                  };
              ?>
                <tr>
                  <td class="ps-4 fw-semibold text-primary"><?= htmlspecialchars($o['codigo']) ?></td>
                  <td class="text-muted small"><?= htmlspecialchars($o['fecha']) ?></td>
                  <td>
                    <span class="badge bg-light text-dark border me-1"><?= htmlspecialchars($o['sku']) ?></span>
                    <?= htmlspecialchars($o['producto']) ?>
                  </td>
                  <td class="text-end fw-bold"><?= (int)$o['cantidad'] ?></td>
                  <td class="text-end text-muted">S/ <?= number_format($o['unitario'], 2) ?></td>
                  <td class="text-end fw-bold text-success">S/ <?= number_format($o['costo_total_est'], 2) ?></td>
                  <td class="text-center pe-4">
                    <span class="badge rounded-pill <?= $badgeClass ?> shadow-sm px-3 py-2">
                      <?= htmlspecialchars($o['estado']) ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($ordenes)): ?>
                <tr><td colspan="7" class="text-center py-5 text-muted">No se encontraron órdenes con esos filtros.</td></tr>
              <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card shadow-lg border-0 bg-transparent">
        <div class="card-header bg-gradient-warning text-dark py-3 rounded-top">
          <h5 class="mb-0 fw-bold"><i class="bi bi-kanban"></i> Control Visual de Estados (Kanban)</h5>
        </div>
        <div class="card-body bg-white rounded-bottom">
          <div class="kanban-board">
            <div class="kanban-column">
              <h6 class="text-uppercase text-warning fw-bold mb-3 border-bottom pb-2">
                ⏳ Inicialización <span class="badge bg-warning text-dark rounded-pill float-end"><?= $cntIni ?></span>
              </h6>
              <div class="kanban-dropzone" data-estado="Inicialización">
                <?php foreach ($kanban['Inicialización'] as $o): ?>
                  <div class="card kanban-card card-ini mb-3 p-2" draggable="true" data-id="<?= $o['id'] ?>">
                    <div class="d-flex justify-content-between">
                      <strong class="text-primary small"><?= htmlspecialchars($o['codigo']) ?></strong>
                      <small class="text-muted"><?= $o['fecha'] ?></small>
                    </div>
                    <div class="mt-2 small text-truncate"><?= htmlspecialchars($o['producto']) ?></div>
                    <div class="mt-2 badge bg-light text-dark border">Cant: <?= $o['cantidad'] ?></div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="kanban-column">
              <h6 class="text-uppercase text-info fw-bold mb-3 border-bottom pb-2">
                ⚙️ En proceso <span class="badge bg-info text-white rounded-pill float-end"><?= $cntProc ?></span>
              </h6>
              <div class="kanban-dropzone" data-estado="En proceso">
                <?php foreach ($kanban['En proceso'] as $o): ?>
                  <div class="card kanban-card card-proc mb-3 p-2" draggable="true" data-id="<?= $o['id'] ?>">
                    <div class="d-flex justify-content-between">
                      <strong class="text-primary small"><?= htmlspecialchars($o['codigo']) ?></strong>
                      <small class="text-muted"><?= $o['fecha'] ?></small>
                    </div>
                    <div class="mt-2 small text-truncate"><?= htmlspecialchars($o['producto']) ?></div>
                    <div class="mt-2 badge bg-light text-dark border">Cant: <?= $o['cantidad'] ?></div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="kanban-column">
              <h6 class="text-uppercase text-success fw-bold mb-3 border-bottom pb-2">
                ✅ Terminado <span class="badge bg-success rounded-pill float-end"><?= $cntTerm ?></span>
              </h6>
              <div class="kanban-dropzone" data-estado="Terminado">
                <?php foreach ($kanban['Terminado'] as $o): ?>
                  <div class="card kanban-card card-term mb-3 p-2" draggable="true" data-id="<?= $o['id'] ?>">
                    <div class="d-flex justify-content-between">
                      <strong class="text-primary small"><?= htmlspecialchars($o['codigo']) ?></strong>
                      <small class="text-muted"><?= $o['fecha'] ?></small>
                    </div>
                    <div class="mt-2 small text-truncate"><?= htmlspecialchars($o['producto']) ?></div>
                    <div class="mt-2 badge bg-light text-dark border">Cant: <?= $o['cantidad'] ?></div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<script src="/sistema_costeo/public/js/bootstrap.bundle.min.js"></script>
<script src="/sistema_costeo/public/js/app.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const cards = document.querySelectorAll('.kanban-card');
  const zones = document.querySelectorAll('.kanban-dropzone');

  cards.forEach(card => {
    card.addEventListener('dragstart', e => {
      e.dataTransfer.setData('text/plain', card.dataset.id);
      card.classList.add('dragging');
    });
    card.addEventListener('dragend', () => card.classList.remove('dragging'));
  });

  zones.forEach(zone => {
    zone.addEventListener('dragover', e => {
      e.preventDefault();
      zone.classList.add('kanban-dropzone-hover');
    });
    zone.addEventListener('dragleave', () => zone.classList.remove('kanban-dropzone-hover'));
    zone.addEventListener('drop', e => {
      e.preventDefault();
      zone.classList.remove('kanban-dropzone-hover');
      const id = e.dataTransfer.getData('text/plain');
      const card = document.querySelector(`.kanban-card[data-id="${id}"]`);
      if (!card || zone.contains(card)) return;
      
      zone.prepend(card);
      
      // Actualizar colores de borde al mover
      const nuevoEstado = zone.dataset.estado;
      card.classList.remove('card-ini', 'card-proc', 'card-term');
      if(nuevoEstado === 'Inicialización') card.classList.add('card-ini');
      if(nuevoEstado === 'En proceso') card.classList.add('card-proc');
      if(nuevoEstado === 'Terminado') card.classList.add('card-term');

      const formData = new FormData();
      formData.append('accion', 'actualizar_estado');
      formData.append('orden_id', id);
      formData.append('estado', nuevoEstado);
      
      // PROTECCIÓN CSRF AGREGADA PARA AJAX
      formData.append('csrf_token', '<?= Csrf::getToken() ?>'); 

      // --- AQUÍ CAMBIAMOS LA RUTA AL CONTROLADOR MVC ---
      fetch('/sistema_costeo/public/ordenes', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => { if(data.ok) location.reload(); });
    });
  });
});
</script>
</body>
</html>