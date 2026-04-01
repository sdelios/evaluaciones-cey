<h4 class="mb-3">Folios generados</h4>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-striped align-middle mb-0">
      <thead>
        <tr>
          <th>Folio</th>
          <th>Nombre</th>
          <th class="text-center">Preguntas</th>
          <th>Creado</th>
          <th class="text-center">Estatus</th>
          <th class="text-center">Puntaje</th>
          <th class="text-center">%</th>
          <th style="width:360px;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($examenes as $e): ?>
          <tr>
            <td><code><?= htmlspecialchars($e['folio']) ?></code></td>
            <td><?= htmlspecialchars($e['nombre']) ?></td>
            <td class="text-center"><?= (int)$e['total_preguntas'] ?></td>
            <td><?= htmlspecialchars($e['fecha_creacion']) ?></td>
            <td class="text-center">
              <span class="badge
                <?= $e['estatus']=='generado' ? 'text-bg-secondary' : ($e['estatus']=='aplicado' ? 'text-bg-warning' : 'text-bg-success') ?>">
                <?= htmlspecialchars($e['estatus']) ?>
              </span>
            </td>
            <td class="text-center"><?= $e['puntaje'] === null ? '-' : (int)$e['puntaje'] ?></td>
            <td class="text-center"><?= $e['porcentaje'] === null ? '-' : htmlspecialchars($e['porcentaje']) ?></td>
            <td class="d-flex flex-wrap gap-2">
              <a class="btn btn-sm btn-outline-secondary"
                 href="index.php?c=Examen&a=imprimir&folio=<?= urlencode($e['folio']) ?>">Ver/Imprimir</a>

              <a class="btn btn-sm btn-outline-primary"
                 href="index.php?c=Examen&a=word&folio=<?= urlencode($e['folio']) ?>">Word</a>

              <a class="btn btn-sm btn-outline-dark"
                 href="index.php?c=Examen&a=calificar&folio=<?= urlencode($e['folio']) ?>">Calificar</a>

              <a class="btn btn-sm btn-outline-success"
                 href="index.php?c=Examen&a=resultado&folio=<?= urlencode($e['folio']) ?>">Resultado</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>