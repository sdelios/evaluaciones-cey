<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-1">Resultado</h4>
    <div class="text-muted">Folio: <code><?= htmlspecialchars($examen['folio']) ?></code></div>
    <div class="text-muted">Nombre: <strong><?= htmlspecialchars($examen['nombre']) ?></strong></div>
  </div>

  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="index.php?c=Examen&a=imprimir&folio=<?= urlencode($examen['folio']) ?>">Ver/Imprimir</a>
    <a class="btn btn-outline-secondary" href="index.php?c=Examen&a=crear">Nuevo examen</a>
  </div>
</div>

<?php if (!$resumen): ?>
  <div class="alert alert-warning">Aún no hay respuestas capturadas para este folio.</div>
<?php else: ?>
  <div class="row g-3 mb-3">
    <div class="col-12 col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="text-muted">Aciertos</div>
          <div class="display-6 fw-semibold"><?= (int)$resumen['aciertos'] ?></div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="text-muted">Total</div>
          <div class="display-6 fw-semibold"><?= (int)$resumen['total_preguntas'] ?></div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="text-muted">Porcentaje</div>
          <div class="display-6 fw-semibold"><?= htmlspecialchars($resumen['porcentaje']) ?>%</div>
        </div>
      </div>
    </div>
  </div>

  <div class="card shadow-sm">
    <div class="card-header fw-semibold">Detalle por pregunta</div>
    <div class="table-responsive">
      <table class="table table-striped align-middle mb-0">
        <thead>
          <tr>
            <th style="width:70px;">#</th>
            <th style="width:180px;">Tema</th>
            <th>Pregunta</th>
            <th style="width:160px;">Marcada</th>
            <th style="width:160px;">Correcta</th>
            <th style="width:90px;">OK</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($detalle as $d): ?>
            <tr>
              <td><?= (int)$d['orden'] ?></td>
              <td><?= htmlspecialchars($d['tema']) ?></td>
              <td><?= htmlspecialchars($d['enunciado']) ?></td>
              <td><strong><?= htmlspecialchars($d['opcion_marcada'] ?? '-') ?></strong> <?= htmlspecialchars($d['texto_marcado'] ?? '') ?></td>
              <td><strong><?= htmlspecialchars($d['opcion_correcta'] ?? '-') ?></strong> <?= htmlspecialchars($d['texto_correcto'] ?? '') ?></td>
              <td>
                <?php if ((int)$d['es_acierto'] === 1): ?>
                  <span class="badge text-bg-success">Sí</span>
                <?php else: ?>
                  <span class="badge text-bg-danger">No</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>