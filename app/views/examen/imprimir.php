<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-1">Examen (para imprimir)</h4>
    <div class="text-muted">Folio: <code><?= htmlspecialchars($examen['folio']) ?></code></div>
    <div class="text-muted">Nombre: <strong><?= htmlspecialchars($examen['nombre']) ?></strong></div>
  </div>

  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="index.php?c=Examen&a=crear">Volver</a>
    <a class="btn btn-primary" href="index.php?c=Examen&a=calificar&folio=<?= urlencode($examen['folio']) ?>">Calificar</a>
    <button class="btn btn-success" onclick="window.print()">Imprimir</button>
  </div>
</div>

<div class="print-hint alert alert-light border">
  <strong>Para imprimir:</strong> usa el botón “Imprimir”. Recomendado: márgenes normales y escala 100%.
</div>

<?php foreach ($preguntas as $p): ?>
  <div class="card mb-3 shadow-sm">
    <div class="card-body">
      <div class="d-flex justify-content-between gap-2">
        <div class="fw-semibold">
          <?= (int)$p['orden'] ?>. <?= htmlspecialchars($p['enunciado']) ?>
        </div>
        <span class="badge text-bg-light border"><?= htmlspecialchars($p['tema']) ?></span>
      </div>

      <div class="mt-3 d-grid gap-2">
        <?php foreach ($p['opciones'] as $op): ?>
          <div class="d-flex gap-2">
            <div class="fw-semibold" style="width:28px;"><?= htmlspecialchars($op['letra']) ?>)</div>
            <div><?= htmlspecialchars($op['texto']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
<?php endforeach; ?>

<style>
@media print{
  nav, footer, .btn, .print-hint { display:none !important; }
  .card { break-inside: avoid; }
}
</style>