<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reportes</title>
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
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/productos">Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/ordenes">Órdenes</a></li>
        <li class="nav-item"><a class="nav-link active" href="/sistema_costeo/public/reportes">Reportes</a></li>
      </ul>
    </div>
    <div class="d-flex align-items-center gap-3">
    <span class="text-light small">
        Hola, <?= htmlspecialchars($_SESSION['user_nombre'] ?? 'Admin') ?>
    </span>
    <a href="/sistema_costeo/public/logout" class="btn btn-sm btn-outline-danger">Salir</a>
  </div>
  </div>
</nav>

<main class="container py-4">
  <div class="row g-4">

    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <strong>Costo unitario por producto (estándar actual)</strong>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-sm table-striped align-middle">
              <thead class="table-light">
                <tr>
                  <th>SKU</th>
                  <th>Producto</th>
                  <th class="text-end">Materiales</th>
                  <th class="text-end">Mano de Obra</th>
                  <th class="text-end">CIF</th>
                  <th class="text-end">Unitario</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($costosProductos as $r): ?>
                  <tr>
                    <td><?= htmlspecialchars($r['sku']) ?></td>
                    <td><?= htmlspecialchars($r['nombre']) ?></td>
                    <td class="text-end">S/ <?= number_format($r['mat'],2) ?></td>
                    <td class="text-end">S/ <?= number_format($r['mo'],2) ?></td>
                    <td class="text-end">S/ <?= number_format($r['cif'],2) ?></td>
                    <td class="text-end"><strong>S/ <?= number_format($r['total'],2) ?></strong></td>
                  </tr>
                <?php endforeach; ?>
                <?php if (empty($costosProductos)): ?>
                  <tr><td colspan="6" class="text-center text-muted">No hay productos activos.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
          <div class="small text-muted">
            * Estos costos se calculan con la <strong>BOM + Operaciones + %CIF</strong> vigentes en este momento.
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card shadow-sm mt-4">
        <div class="card-header bg-light">
          <div class="d-flex align-items-center justify-content-between">
            <strong>Órdenes (filtro por rango de fechas y producto)</strong>
            <form class="row g-2 align-items-center" method="get" action="/sistema_costeo/public/reportes">
              <div class="col-auto">
                <input type="date" class="form-control form-control-sm" name="desde" value="<?= htmlspecialchars($f_desde) ?>">
              </div>
              <div class="col-auto">
                <input type="date" class="form-control form-control-sm" name="hasta" value="<?= htmlspecialchars($f_hasta) ?>">
              </div>
              <div class="col-auto">
                <select name="prod" class="form-select form-select-sm">
                  <option value="0">Todos</option>
                  <?php foreach ($productos as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= ($f_prod == (int)$p['id']) ? 'selected' : '' ?>>
                      <?= htmlspecialchars($p['sku']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-auto">
                <button class="btn btn-sm btn-outline-secondary">Filtrar</button>
                <div class="btn-group">
                  <a class="btn btn-sm btn-success"
                     href="/sistema_costeo/public/reportes?accion=export_csv&desde=<?= urlencode($f_desde) ?>&hasta=<?= urlencode($f_hasta) ?>&prod=<?= (int)$f_prod ?>">
                    Exportar CSV
                  </a>
                  <button type="button" onclick="window.print()" class="btn btn-sm btn-danger">
                    🖨️ Imprimir / PDF
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th>Código</th>
                  <th>Fecha</th>
                  <th>Producto</th>
                  <th class="text-end">Cantidad</th>
                  <th class="text-end">Unitario</th>
                  <th class="text-end">Total</th>
                </tr>
              </thead>
              <tbody>
              <?php foreach ($ordenes as $o): ?>
                <tr>
                  <td><?= htmlspecialchars($o['codigo']) ?></td>
                  <td><?= htmlspecialchars($o['fecha']) ?></td>
                  <td><?= htmlspecialchars($o['sku'].' — '.$o['producto']) ?></td>
                  <td class="text-end"><?= (int)$o['cantidad'] ?></td>
                  <td class="text-end">S/ <?= number_format($o['unitario'], 2) ?></td>
                  <td class="text-end">S/ <?= number_format($o['costo_total_est'], 2) ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($ordenes)): ?>
                <tr><td colspan="6" class="text-center text-muted">Sin órdenes en el rango seleccionado</td></tr>
              <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</main>

<script src="/sistema_costeo/public/js/bootstrap.bundle.min.js"></script>
<script src="/sistema_costeo/public/js/app.js"></script>
</body>
</html>