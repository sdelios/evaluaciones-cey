<?php
$ok = isset($_GET['ok']) && $_GET['ok'] == '1';
$folio = $_GET['folio'] ?? '';
?>
<div class="row g-4">
  <div class="col-12 col-lg-10 mx-auto">

    <div class="card shadow-sm">
      <div class="card-header d-flex align-items-center justify-content-between">
        <div class="d-flex flex-column">
          <h5 class="mb-0">Generar evaluación</h5>
          <small class="text-muted">Selecciona temas y cantidad de preguntas por tema</small>
        </div>
        <span class="badge text-bg-secondary">MVC + Bootstrap</span>
      </div>

      <div class="card-body">

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($ok): ?>
          <div class="alert alert-success d-flex justify-content-between align-items-center flex-wrap gap-2">
            <a class="btn btn-primary btn-sm" href="index.php?c=Examen&a=imprimir&folio=<?= urlencode($folio) ?>">Ver/Imprimir</a>
<a class="btn btn-outline-dark btn-sm" href="index.php?c=Examen&a=calificar&folio=<?= urlencode($folio) ?>">Calificar</a>
            <div>
              <strong>Examen generado.</strong>
              <div>Folio: <code><?= htmlspecialchars($folio) ?></code></div>
            </div>
            <div class="d-flex gap-2">
              <!-- luego agregaremos: Ver / Aplicar -->
              <a href="index.php?c=Examen&a=crear" class="btn btn-success btn-sm">Generar otro</a>
            </div>
          </div>
        <?php endif; ?>

        <form method="POST" action="index.php?c=Examen&a=guardar" class="d-grid gap-3">

          <div class="row g-3">
            <div class="col-12 col-md-8">
              <label class="form-label">Nombre de la evaluación</label>
              <input type="text" name="nombre" class="form-control" placeholder="Ej. Programador - Marzo 2026 - Turno 1" required>
            </div>
            <div class="col-12 col-md-4 d-flex align-items-end">
              <div class="w-100 d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-primary w-100">Generar</button>
              </div>
            </div>
          </div>

          <div class="topics-grid">
            <?php foreach ($temas as $t): ?>
              <div class="topic-card">
                <div class="d-flex justify-content-between align-items-start gap-2">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="tema[<?= (int)$t['id_tema'] ?>]" value="1" id="t<?= (int)$t['id_tema'] ?>">
                    <label class="form-check-label fw-semibold" for="t<?= (int)$t['id_tema'] ?>">
                      <?= htmlspecialchars($t['nombre']) ?>
                    </label>
                    <div class="text-muted small">
                      Disponibles: <strong><?= (int)$t['disponibles'] ?></strong>
                    </div>
                  </div>

                  <div class="d-flex flex-column align-items-end">
                    <label class="form-label small mb-1">Preguntas</label>
                    <input
                      type="number"
                      class="form-control form-control-sm text-end"
                      style="max-width:120px"
                      name="cant[<?= (int)$t['id_tema'] ?>]"
                      min="0"
                      max="<?= (int)$t['disponibles'] ?>"
                      value="0"
                    >
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="alert alert-info mb-0">
            Tip: Marca el tema y pon la cantidad. El sistema valida que existan suficientes preguntas.
          </div>

        </form>
      </div>
    </div>

  </div>
</div>