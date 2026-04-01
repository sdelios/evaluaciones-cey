<?php
require_once __DIR__ . '/TemaModel.php';

class ExamenModel {

  public static function crearExamen(string $nombre, array $temasCantidades): array {
    // $temasCantidades: [id_tema => n, ...] (solo los seleccionados)
    $pdo = db();
    $pdo->beginTransaction();

    try {
      $folio = self::nuevoFolio();

      // Guardar config (opcional)
      $config = [
        'temas' => array_map('intval', $temasCantidades),
      ];
      $configJson = json_encode($config, JSON_UNESCAPED_UNICODE);

      // Insert examen
      $st = $pdo->prepare("
        INSERT INTO examenes (folio, nombre, total_preguntas, fecha_creacion, estatus, notas, config_json)
        VALUES (?, ?, 0, NOW(), 'generado', NULL, ?)
      ");
      $st->execute([$folio, $nombre, $configJson]);
      $idExamen = (int)$pdo->lastInsertId();

      // Seleccionar preguntas por tema
      $preguntas = self::seleccionarPreguntasPorTemas($temasCantidades);

      // Orden global aleatorio
      shuffle($preguntas);

      // Guardar examen_preguntas + barajeo examen_opciones
      self::guardarPreguntasYBarajear($idExamen, $preguntas);

      // Actualizar total
      $st2 = $pdo->prepare("UPDATE examenes SET total_preguntas=? WHERE id_examen=?");
      $st2->execute([count($preguntas), $idExamen]);

      $pdo->commit();
      return ['ok' => true, 'id_examen' => $idExamen, 'folio' => $folio, 'total' => count($preguntas)];

    } catch (Throwable $e) {
      $pdo->rollBack();
      return ['ok' => false, 'error' => $e->getMessage()];
    }
  }

  private static function nuevoFolio(): string {
    $date = date('Ymd');
    $rand = strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
    return "CEY-$date-$rand";
  }

  private static function seleccionarPreguntasPorTemas(array $temasCantidades): array {
    $pdo = db();
    $seleccion = [];

    foreach ($temasCantidades as $idTema => $n) {
      $idTema = (int)$idTema;
      $n = (int)$n;
      if ($n <= 0) continue;

      // Validar disponibilidad
      $st = $pdo->prepare("SELECT COUNT(*) FROM preguntas WHERE id_tema=? AND activo=1");
      $st->execute([$idTema]);
      $disp = (int)$st->fetchColumn();

      if ($disp < $n) {
        throw new Exception("El tema $idTema no tiene suficientes preguntas. Disponibles: $disp, solicitadas: $n");
      }

      // Selección aleatoria
      // Nota: RAND() es suficiente para este caso (banco pequeño/mediano)
      $sql = "SELECT id_pregunta, id_tema
              FROM preguntas
              WHERE id_tema=? AND activo=1
              ORDER BY RAND()
              LIMIT $n";
      $st2 = $pdo->prepare($sql);
      $st2->execute([$idTema]);
      $rows = $st2->fetchAll();

      foreach ($rows as $r) {
        $seleccion[] = [
          'id_pregunta' => (int)$r['id_pregunta'],
          'id_tema'     => (int)$r['id_tema'],
        ];
      }
    }

    if (!$seleccion) {
      throw new Exception("No seleccionaste preguntas. Marca al menos un tema y cantidad > 0.");
    }

    return $seleccion;
  }

  private static function guardarPreguntasYBarajear(int $idExamen, array $preguntas): void {
    $pdo = db();

    $insEP = $pdo->prepare("INSERT INTO examen_preguntas (id_examen, id_pregunta, orden) VALUES (?,?,?)");

    // examen_opciones: (id_examen, id_pregunta, letra, id_opcion, orden)
    $insEO = $pdo->prepare("
      INSERT INTO examen_opciones (id_examen, id_pregunta, letra, id_opcion, orden)
      VALUES (?,?,?,?,?)
    ");

    $letras = ['A','B','C','D'];

    $ordenPregunta = 1;
    foreach ($preguntas as $p) {
      $idPregunta = (int)$p['id_pregunta'];

      // Guardar pregunta en examen
      $insEP->execute([$idExamen, $idPregunta, $ordenPregunta]);
      $ordenPregunta++;

      // Traer opciones base (4)
      $stOps = $pdo->prepare("
        SELECT id_opcion, texto, es_correcta
        FROM opciones
        WHERE id_pregunta=?
        ORDER BY orden ASC
      ");
      $stOps->execute([$idPregunta]);
      $ops = $stOps->fetchAll();

      if (count($ops) !== 4) {
        throw new Exception("La pregunta $idPregunta no tiene 4 opciones (tiene " . count($ops) . ").");
      }

      // Barajear
      shuffle($ops);

      // Guardar barajeo por examen
      $pos = 1;
      foreach ($ops as $i => $op) {
        $insEO->execute([$idExamen, $idPregunta, $letras[$i], (int)$op['id_opcion'], $pos]);
        $pos++;
      }
    }
  }
    public static function getByFolio(string $folio): ?array {
    $st = db()->prepare("SELECT * FROM examenes WHERE folio=? LIMIT 1");
    $st->execute([$folio]);
    $r = $st->fetch();
    return $r ?: null;
    }

    public static function obtenerExamenParaMostrar(int $idExamen): array {
    // Devuelve preguntas + opciones ya barajeadas por examen (A/B/C/D)
    $pdo = db();

    $st = $pdo->prepare("
        SELECT ep.orden, p.id_pregunta, p.enunciado, t.nombre AS tema
        FROM examen_preguntas ep
        JOIN preguntas p ON p.id_pregunta = ep.id_pregunta
        JOIN temas t ON t.id_tema = p.id_tema
        WHERE ep.id_examen=?
        ORDER BY ep.orden ASC
    ");
    $st->execute([$idExamen]);
    $pregs = $st->fetchAll();

    foreach ($pregs as &$pr) {
        $st2 = $pdo->prepare("
        SELECT eo.letra, eo.id_opcion, o.texto
        FROM examen_opciones eo
        JOIN opciones o ON o.id_opcion = eo.id_opcion
        WHERE eo.id_examen=? AND eo.id_pregunta=?
        ORDER BY eo.orden ASC
        ");
        $st2->execute([$idExamen, $pr['id_pregunta']]);
        $pr['opciones'] = $st2->fetchAll();
    }

    return $pregs;
    }

    public static function guardarRespuestasAspirante(int $idExamen, array $respuestas): void {
    // $respuestas: [id_pregunta => id_opcion_elegida]
    $pdo = db();
    $pdo->beginTransaction();

    // si ya había respuestas, las reemplazamos (recalificar)
    $pdo->prepare("DELETE FROM respuestas_aspirante WHERE id_examen=?")->execute([$idExamen]);

    $ins = $pdo->prepare("
        INSERT INTO respuestas_aspirante (id_examen, id_pregunta, id_opcion_elegida)
        VALUES (?,?,?)
    ");

    foreach ($respuestas as $idPregunta => $idOpcion) {
        $ins->execute([(int)$idExamen, (int)$idPregunta, (int)$idOpcion]);
    }

    // marcar aplicado
    $pdo->prepare("UPDATE examenes SET estatus='aplicado', aplicado_en=NOW() WHERE id_examen=?")
        ->execute([$idExamen]);

    $pdo->commit();
    }

    public static function obtenerResultadoResumen(string $folio): ?array {
    $st = db()->prepare("SELECT * FROM vw_calificacion_resumen WHERE folio=? LIMIT 1");
    $st->execute([$folio]);
    $r = $st->fetch();
    return $r ?: null;
    }

    public static function obtenerResultadoDetalle(string $folio): array {
    $st = db()->prepare("
        SELECT orden, tema, enunciado, opcion_marcada, texto_marcado, opcion_correcta, texto_correcto, es_acierto
        FROM vw_calificacion_detalle
        WHERE folio=?
        ORDER BY orden ASC
    ");
    $st->execute([$folio]);
    return $st->fetchAll();
    }

    public static function cerrarCalificacion(int $idExamen): void {
    // guarda puntaje y porcentaje en examenes usando la vista resumen
    $st = db()->prepare("SELECT aciertos, porcentaje FROM vw_calificacion_resumen WHERE id_examen=? LIMIT 1");
    $st->execute([$idExamen]);
    $r = $st->fetch();
    if (!$r) return;

    db()->prepare("UPDATE examenes SET estatus='calificado', puntaje=?, porcentaje=?, calificado_en=NOW() WHERE id_examen=?")
        ->execute([(int)$r['aciertos'], (float)$r['porcentaje'], $idExamen]);
    }

    public static function listarExamenes(): array {
    $sql = "SELECT id_examen, folio, nombre, total_preguntas, fecha_creacion, estatus, puntaje, porcentaje
            FROM examenes
            ORDER BY id_examen DESC";
    return db()->query($sql)->fetchAll();
    }
}