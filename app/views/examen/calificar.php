<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-1">Capturar respuestas</h4>
    <div class="text-muted">Folio: <code><?= htmlspecialchars($examen['folio']) ?></code></div>
    <div class="text-muted">Nombre: <strong><?= htmlspecialchars($examen['nombre']) ?></strong></div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="index.php?c=Examen&a=imprimir&folio=<?= urlencode($examen['folio']) ?>">Ver/Imprimir</a>
  </div>
</div>

<form method="POST" action="index.php?c=Examen&a=guardar_respuestas" class="d-grid gap-3">
  <input type="hidden" name="folio" value="<?= htmlspecialchars($examen['folio']) ?>">

  <?php foreach ($preguntas as $p): ?>
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between gap-2">
          <div class="fw-semibold">
            <?= (int)$p['orden'] ?>. <?= htmlspecialchars($p['enunciado']) ?>
          </div>
          <span class="badge text-bg-light border"><?= htmlspecialchars($p['tema']) ?></span>
        </div>

        <div class="mt-3 d-grid gap-2">
          <?php foreach ($p['opciones'] as $op): ?>
            <label class="d-flex gap-2 align-items-start p-2 border rounded">
              <input class="form-check-input mt-1"
                     type="radio"
                     name="resp[<?= (int)$p['id_pregunta'] ?>]"
                     value="<?= (int)$op['id_opcion'] ?>"
                     required>
              <div>
                <div class="fw-semibold"><?= htmlspecialchars($op['letra']) ?>)</div>
                <div><?= htmlspecialchars($op['texto']) ?></div>
              </div>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <div class="d-flex justify-content-end">
    <button class="btn btn-primary btn-lg">Guardar y calificar</button>
  </div>
</form>