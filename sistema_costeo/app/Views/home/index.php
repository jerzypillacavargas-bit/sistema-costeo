<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistema de Costeo — Dashboard</title>
  
  <link href="/sistema_costeo/public/css/bootstrap.min.css" rel="stylesheet">
  <link href="/sistema_costeo/public/css/estilos.css" rel="stylesheet">
  
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/reportes">Reportes</a></li>
      </ul>
    </div>
    <div class="d-flex align-items-center gap-3">
    <span class="text-light small">
        Hola, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?>
    </span>
    <a href="/sistema_costeo/public/logout" class="btn btn-sm btn-outline-danger">Salir</a>
  </div>
  </div>
</nav>

<main class="container py-4">
  <div class="row g-3">
    <div class="col-md-4">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <div>
              <div class="text-muted">Productos activos</div>
              <div class="h3 mb-0"><?= $productos_activos ?></div>
            </div>
            <div class="display-6">🪵</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <div>
              <div class="text-muted">Órdenes este mes</div>
              <div class="h3 mb-0"><?= $ordenes_mes ?></div>
            </div>
            <div class="display-6">🧾</div>
          </div>
          <div class="small text-muted">Del <?= htmlspecialchars($primer_dia_mes) ?> al <?= htmlspecialchars($hoy) ?></div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <div>
              <div class="text-muted">% CIF vigente</div>
              <div class="h3 mb-0"><?= number_format($cif_pct,2) ?>%</div>
            </div>
            <div class="display-6">⚙️</div>
          </div>
          <div class="small"><a href="/sistema_costeo/public/cif">Cambiar %</a></div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mt-1">
    <div class="col-lg-7">
      <div class="card shadow-sm">
        <div class="card-header bg-light"><strong>Órdenes recientes</strong></div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th>Código</th>
                  <th>Fecha</th>
                  <th>Producto</th>
                  <th class="text-end">Cant</th>
                  <th class="text-end">Unitario</th>
                  <th class="text-end">Total</th>
                </tr>
              </thead>
              <tbody>
              <?php foreach ($ultimas as $o): ?>
                <tr>
                  <td><?= htmlspecialchars($o['codigo']) ?></td>
                  <td><?= htmlspecialchars($o['fecha']) ?></td>
                  <td><?= htmlspecialchars($o['sku']) ?></td>
                  <td class="text-end"><?= (int)$o['cantidad'] ?></td>
                  <td class="text-end">S/ <?= number_format($o['unitario'],2) ?></td>
                  <td class="text-end">S/ <?= number_format($o['total'],2) ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($ultimas)): ?>
                <tr><td colspan="6" class="text-center text-muted">No hay órdenes aún.</td></tr>
              <?php endif; ?>
              </tbody>
            </table>
          </div>
          <a href="/sistema_costeo/public/ordenes" class="btn btn-sm btn-outline-primary">Ir a Órdenes</a>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card shadow-sm">
        <div class="card-header bg-light"><strong>Top 5 productos por costo unitario</strong></div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-sm table-striped align-middle">
              <thead class="table-light">
                <tr>
                  <th>SKU</th>
                  <th>Producto</th>
                  <th class="text-end">Unitario</th>
                </tr>
              </thead>
              <tbody>
              <?php foreach ($top as $t): ?>
                <tr>
                  <td><?= htmlspecialchars($t['sku']) ?></td>
                  <td><?= htmlspecialchars($t['nombre']) ?></td>
                  <td class="text-end"><strong>S/ <?= number_format($t['unitario'],2) ?></strong></td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($top)): ?>
                <tr><td colspan="3" class="text-center text-muted">Define productos con BOM y operaciones.</td></tr>
              <?php endif; ?>
              </tbody>
            </table>
          </div>
          
          <?php if (!empty($top)): ?>
            <hr class="my-4">
            <h6 class="text-muted mb-3 text-center">Comparativa Visual (Los más costosos)</h6>
            <div style="height: 200px;">
                <canvas id="chartTopProductos"></canvas>
            </div>
          <?php endif; ?>
          
          <div class="mt-3">
            <a href="/sistema_costeo/public/productos" class="btn btn-sm btn-outline-primary">Ir a Productos</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<script src="/sistema_costeo/public/js/bootstrap.bundle.min.js"></script>
<script src="/sistema_costeo/public/js/app.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Obtenemos los datos PHP en formato JSON
    const topProductos = <?= json_encode($top) ?>;

    if (topProductos.length > 0) {
        // Extraemos etiquetas (Nombres) y datos (Costos)
        const labels = topProductos.map(p => p.nombre);
        const dataCostos = topProductos.map(p => p.unitario);

        const ctx = document.getElementById('chartTopProductos');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar', // 'bar' con indexAxis 'y' crea barras horizontales
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Costo Unitario (S/)',
                        data: dataCostos,
                        backgroundColor: 'rgba(30, 136, 229, 0.7)', // --c-primary con transparencia
                        borderColor: '#1e88e5',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    indexAxis: 'y', // Hacemos las barras horizontales para leer mejor los nombres
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }, // Ocultamos la leyenda
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return ' S/ ' + context.parsed.x.toFixed(2);
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) { return 'S/ ' + value; }
                            }
                        },
                        y: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    }
});
</script>

</body>
</html>