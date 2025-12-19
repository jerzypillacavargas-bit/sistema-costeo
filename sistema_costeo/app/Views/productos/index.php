<?php 
use App\Helpers\Csrf; 
// Detectar si es admin una sola vez para usarlo abajo
$isAdmin = (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin');
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Productos</title>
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
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/mano_obra">Mano de Obra</a></li>
        <li class="nav-item"><a class="nav-link active" href="/sistema_costeo/public/productos">Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/ordenes">Órdenes</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/reportes">Reportes</a></li>
      </ul>
      <form class="d-flex" method="get" action="/sistema_costeo/public/productos">
        <select name="id" class="form-select form-select-sm me-2">
          <option value="0">— Seleccionar producto —</option>
          <?php foreach ($productos as $p): ?>
            <option value="<?= $p['id'] ?>" <?= ($producto_id == (int)$p['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($p['sku'].' — '.$p['nombre']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-sm btn-outline-light" type="submit">Abrir</button>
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
  <?php if ($mensaje): ?>
    <div class="alert alert-info"><?= htmlspecialchars($mensaje) ?></div>
  <?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card shadow-sm">
        <div class="card-header bg-light">
          <strong><?= $producto ? 'Detalle de producto' : 'Nuevo producto' ?></strong>
        </div>
        <div class="card-body">
          <form method="post" class="row g-3" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">
            <input type="hidden" name="accion" value="guardar_producto">
            <input type="hidden" name="producto_id" value="<?= $producto['id'] ?? '' ?>">
            
            <div class="col-md-4">
              <label class="form-label">SKU</label>
              <input type="text" name="sku" class="form-control" maxlength="40" required
                     value="<?= htmlspecialchars($producto['sku'] ?? '') ?>" <?= $isAdmin ? '' : 'readonly' ?>>
            </div>
            <div class="col-md-8">
              <label class="form-label">Nombre</label>
              <input type="text" name="nombre" class="form-control" maxlength="120" required
                     value="<?= htmlspecialchars($producto['nombre'] ?? '') ?>" <?= $isAdmin ? '' : 'readonly' ?>>
            </div>
            <div class="col-md-4">
              <label class="form-label">Unidad</label>
              <input type="text" name="unidad" class="form-control" maxlength="20" placeholder="pza, set, m²…" required
                     value="<?= htmlspecialchars($producto['unidad'] ?? '') ?>" <?= $isAdmin ? '' : 'readonly' ?>>
            </div>
            <div class="col-md-8">
              <label class="form-label">Imagen</label>
              <?php if ($isAdmin): ?>
                <input type="file" name="imagen" class="form-control" accept="image/png, image/jpeg, image/webp">
              <?php endif; ?>
              
              <?php if (!empty($producto['imagen'])): ?>
                  <div class="mt-2">
                      <small class="text-muted">Actual:</small><br>
                      <img src="/sistema_costeo/public/uploads/<?= htmlspecialchars($producto['imagen']) ?>" 
                           alt="Prod" style="height: 50px; border-radius: 4px; border: 1px solid #ddd;">
                  </div>
              <?php endif; ?>
            </div>

            <div class="col-12">
              <?php if ($isAdmin): ?>
                  <button class="btn btn-success">Guardar</button>
                  <?php if ($producto_id): ?>
                    <a href="/sistema_costeo/public/productos" class="btn btn-secondary">Nuevo</a>
                  <?php endif; ?>
              <?php else: ?>
                  <div class="alert alert-secondary py-2 small mb-0">
                      <i class="bi bi-lock"></i> Solo lectura. Contacte al administrador para editar.
                  </div>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>

      <?php if ($producto_id): ?>
      
      <div class="card mt-4">
        <div class="card-header bg-light"><strong>Lista de Materiales (BOM)</strong></div>
        <div class="card-body">
          
          <?php if ($isAdmin): ?>
          <form class="row g-3" method="post">
            <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">
            <input type="hidden" name="accion" value="agregar_material">
            <input type="hidden" name="producto_id" value="<?= $producto_id ?>">
            <div class="col-md-6">
              <label class="form-label">Material</label>
              <select name="material_id" class="form-select" required>
                <option value="">— seleccionar —</option>
                <?php foreach ($materiales as $m): ?>
                  <option value="<?= $m['id'] ?>">
                    <?= htmlspecialchars($m['codigo'].' — '.$m['nombre'].' ('.$m['unidad'].')') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Cantidad por unidad</label>
              <input type="number" step="0.001" min="0.001" name="cantidad_por_unidad" class="form-control" required>
            </div>
            <div class="col-md-2 d-grid">
              <label class="form-label d-none d-md-block">&nbsp;</label>
              <button class="btn btn-primary">Agregar</button>
            </div>
          </form>
          <?php endif; ?>

          <div class="table-responsive mt-3">
            <table class="table table-sm table-striped align-middle">
              <thead class="table-light">
                <tr>
                  <th>Material</th>
                  <th class="text-end">Cant/U</th>
                  <th class="text-end">Merma %</th>
                  <th class="text-end">Precio</th>
                  <th class="text-end">Costo línea</th>
                  <th style="width:90px;"></th>
                </tr>
              </thead>
              <tbody>
              <?php
              $sumMat = 0;
              foreach ($listaBOM as $b):
                $costoLinea = ($b['cantidad_por_unidad'] * (1+$b['merma_pct']/100.0)) * $b['precio'];
                $sumMat += $costoLinea;
              ?>
                <tr>
                  <td><?= htmlspecialchars($b['codigo'].' — '.$b['nombre']) ?></td>
                  <td class="text-end"><?= number_format($b['cantidad_por_unidad'],3) . ' ' . htmlspecialchars($b['unidad']) ?></td>
                  <td class="text-end"><?= number_format($b['merma_pct'],2) ?></td>
                  <td class="text-end"><?= number_format($b['precio'],2) ?></td>
                  <td class="text-end"><?= number_format($costoLinea,2) ?></td>
                  <td>
                    <?php if ($isAdmin): ?>
                    <form method="post" class="d-inline">
                      <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">
                      <input type="hidden" name="accion" value="eliminar_pm">
                      <input type="hidden" name="producto_id" value="<?= $producto_id ?>">
                      <input type="hidden" name="material_id" value="<?= $b['material_id'] ?>">
                      <button class="btn btn-sm btn-outline-danger">Quitar</button>
                    </form>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($listaBOM)): ?>
                <tr><td colspan="6" class="text-center text-muted">Sin materiales</td></tr>
              <?php endif; ?>
              </tbody>
              <tfoot>
                <tr>
                  <th colspan="4" class="text-end">Subtotal Materiales</th>
                  <th class="text-end"><?= number_format($sumMat,2) ?></th>
                  <th></th>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>

      <div class="card mt-4">
        <div class="card-header bg-light"><strong>Operaciones / Mano de Obra</strong></div>
        <div class="card-body">
          
          <?php if ($isAdmin): ?>
          <form class="row g-3" method="post">
            <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">
            <input type="hidden" name="accion" value="agregar_operacion">
            <input type="hidden" name="producto_id" value="<?= $producto_id ?>">
            <div class="col-md-6">
              <label class="form-label">Puesto</label>
              <select name="puesto_id" class="form-select" required>
                <option value="">— seleccionar —</option>
                <?php foreach ($puestos as $p): ?>
                  <option value="<?= $p['id'] ?>">
                    <?= htmlspecialchars($p['nombre'].' — $'.number_format($p['tarifa_hora'],2).'/hr') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Minutos por unidad</label>
              <input type="number" min="1" step="1" name="minutos_por_unidad" class="form-control" required>
            </div>
            <div class="col-md-2 d-grid">
              <label class="form-label d-none d-md-block">&nbsp;</label>
              <button class="btn btn-primary">Agregar</button>
            </div>
          </form>
          <?php endif; ?>

          <div class="table-responsive mt-3">
            <table class="table table-sm table-striped align-middle">
              <thead class="table-light">
                <tr>
                  <th>Puesto</th>
                  <th class="text-end">Min/U</th>
                  <th class="text-end">Tarifa/Hr</th>
                  <th class="text-end">Costo línea</th>
                  <th style="width:90px;"></th>
                </tr>
              </thead>
              <tbody>
              <?php
              $sumMO = 0;
              foreach ($listaOP as $o):
                $costoLinea = ($o['minutos_por_unidad']/60.0) * $o['tarifa_hora'];
                $sumMO += $costoLinea;
              ?>
                <tr>
                  <td><?= htmlspecialchars($o['nombre']) ?></td>
                  <td class="text-end"><?= (int)$o['minutos_por_unidad'] ?></td>
                  <td class="text-end"><?= number_format($o['tarifa_hora'],2) ?></td>
                  <td class="text-end"><?= number_format($costoLinea,2) ?></td>
                  <td>
                    <?php if ($isAdmin): ?>
                    <form method="post" class="d-inline">
                      <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">
                      <input type="hidden" name="accion" value="eliminar_po">
                      <input type="hidden" name="producto_id" value="<?= $producto_id ?>">
                      <input type="hidden" name="puesto_id" value="<?= $o['puesto_id'] ?>">
                      <button class="btn btn-sm btn-outline-danger">Quitar</button>
                    </form>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($listaOP)): ?>
                <tr><td colspan="5" class="text-center text-muted">Sin operaciones</td></tr>
              <?php endif; ?>
              </tbody>
              <tfoot>
                <tr>
                  <th colspan="3" class="text-end">Subtotal Mano de Obra</th>
                  <th class="text-end"><?= number_format($sumMO,2) ?></th>
                  <th></th>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <div class="col-lg-4">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white"><strong>Costo Estándar (por unidad)</strong></div>
        <div class="card-body">
          <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between">
              <span>Materiales</span><strong>S/ <?= number_format($costos['mat'],2) ?></strong>
            </li>
            <li class="list-group-item d-flex justify-content-between">
              <span>Mano de Obra</span><strong>S/ <?= number_format($costos['mo'],2) ?></strong>
            </li>
            <li class="list-group-item d-flex justify-content-between">
              <span>CIF (<?= number_format($costos['cif_pct'],2) ?>%)</span>
              <strong>S/ <?= number_format($costos['cif'],2) ?></strong>
            </li>
            <li class="list-group-item d-flex justify-content-between">
              <span class="fw-bold">Costo Unitario</span><strong class="fw-bold">S/ <?= number_format($costos['total'],2) ?></strong>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</main>

<script src="/sistema_costeo/public/js/bootstrap.bundle.min.js"></script>
<script src="/sistema_costeo/public/js/app.js"></script>
</body>
</html>