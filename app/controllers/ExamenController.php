<?php
require_once __DIR__ . '/../models/TemaModel.php';
require_once __DIR__ . '/../models/ExamenModel.php';

class ExamenController extends Controller {

  // GET: formulario
  public function crear() {
    $temas = TemaModel::allActivosConConteo();
    $this->view('examen/crear', ['temas' => $temas]);
  }

  // POST: guardar
  public function guardar() {
    $nombre = trim($_POST['nombre'] ?? '');
    $temasSel = $_POST['tema'] ?? [];       // checkbox: tema[id_tema]=1
    $cant = $_POST['cant'] ?? [];           // cant[id_tema]=N

    if ($nombre === '') {
      $temas = TemaModel::allActivosConConteo();
      $this->view('examen/crear', ['temas'=>$temas, 'error'=>'Escribe un nombre para la evaluación.']);
      return;
    }

    // Construir [id_tema => n]
    $temasCantidades = [];
    foreach ($temasSel as $idTema => $on) {
      $n = isset($cant[$idTema]) ? (int)$cant[$idTema] : 0;
      if ($n > 0) $temasCantidades[(int)$idTema] = $n;
    }

    $res = ExamenModel::crearExamen($nombre, $temasCantidades);

    if (!$res['ok']) {
      $temas = TemaModel::allActivosConConteo();
      $this->view('examen/crear', ['temas'=>$temas, 'error'=>$res['error']]);
      return;
    }

    // Por ahora redirigimos a la misma pantalla con éxito (luego haremos lista de folios)
    $this->redirect("index.php?c=Examen&a=crear&ok=1&folio=" . urlencode($res['folio']));
  }

  public function imprimir() {
    $folio = $_GET['folio'] ?? '';
    $examen = ExamenModel::getByFolio($folio);
    if (!$examen) exit('Folio no encontrado');

    $preguntas = ExamenModel::obtenerExamenParaMostrar((int)$examen['id_examen']);
    $this->view('examen/imprimir', ['examen'=>$examen, 'preguntas'=>$preguntas]);
  }

  public function calificar() {
    $folio = $_GET['folio'] ?? '';
    $examen = ExamenModel::getByFolio($folio);
    if (!$examen) exit('Folio no encontrado');

    $preguntas = ExamenModel::obtenerExamenParaMostrar((int)$examen['id_examen']);
    $this->view('examen/calificar', ['examen'=>$examen, 'preguntas'=>$preguntas]);
  }

  public function guardar_respuestas() {
    $folio = $_POST['folio'] ?? '';
    $examen = ExamenModel::getByFolio($folio);
    if (!$examen) exit('Folio no encontrado');

    $resp = $_POST['resp'] ?? []; // resp[id_pregunta]=id_opcion
    if (!$resp) exit('No se recibieron respuestas.');

    ExamenModel::guardarRespuestasAspirante((int)$examen['id_examen'], $resp);

    // recalcular y cerrar
    ExamenModel::cerrarCalificacion((int)$examen['id_examen']);

    $this->redirect("index.php?c=Examen&a=resultado&folio=" . urlencode($folio));
  }

  public function resultado() {
    $folio = $_GET['folio'] ?? '';
    $examen = ExamenModel::getByFolio($folio);
    if (!$examen) exit('Folio no encontrado');

    $resumen = ExamenModel::obtenerResultadoResumen($folio);
    $detalle = ExamenModel::obtenerResultadoDetalle($folio);

    $this->view('examen/resultado', [
      'examen'=>$examen,
      'resumen'=>$resumen,
      'detalle'=>$detalle
    ]);
  }

  public function lista() {
  $examenes = ExamenModel::listarExamenes();
  $this->view('examen/lista', ['examenes'=>$examenes]);
}

// exporta a word
  public function word() {
    $folio = $_GET['folio'] ?? '';
    $examen = ExamenModel::getByFolio($folio);
    if (!$examen) { http_response_code(404); exit('Folio no encontrado'); }

    $preguntas = ExamenModel::obtenerExamenParaMostrar((int)$examen['id_examen']);

    while (ob_get_level() > 0) { ob_end_clean(); }

    $templatePath = __DIR__ . '/../templates/examen_template.docx';
    if (!file_exists($templatePath)) {
      http_response_code(500);
      exit('No existe la plantilla: ' . $templatePath);
    }

    $tp = new \PhpOffice\PhpWord\TemplateProcessor($templatePath);

    // Variables simples
    $tp->setValue('folio', htmlspecialchars($examen['folio']));
    $tp->setValue('nombre_prueba', htmlspecialchars($examen['nombre'] ?? 'Evaluación'));

    // Clonar bloque de preguntas
    $tp->cloneBlock('bloque_preguntas', count($preguntas), true, true);

    // Llenar cada bloque clonado: bloque_preguntas#1, #2, #3...
    $i = 1;
    foreach ($preguntas as $p) {
      // num y pregunta
      $tp->setValue("num#{$i}", (string)$p['orden']);
      $tp->setValue("pregunta#{$i}", $p['enunciado']);

      // Opciones (ya vienen con letra A-D por examen)
      // Nos aseguramos de mapear por letra
      $map = ['A'=>'', 'B'=>'', 'C'=>'', 'D'=>''];
      foreach ($p['opciones'] as $op) {
        $map[$op['letra']] = $op['texto'];
      }

      $tp->setValue("opA#{$i}", $map['A']);
      $tp->setValue("opB#{$i}", $map['B']);
      $tp->setValue("opC#{$i}", $map['C']);
      $tp->setValue("opD#{$i}", $map['D']);

      $i++;
    }

    // Guardar a temporal y descargar
    $tmp = tempnam(sys_get_temp_dir(), 'cey_tpl_') . '.docx';
    $tp->saveAs($tmp);

    $filename = 'Examen_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $examen['folio']) . '.docx';

    header('Content-Description: File Transfer');
    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Transfer-Encoding: binary');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header('Pragma: public');
    header('Expires: 0');
    header('Content-Length: ' . filesize($tmp));

    readfile($tmp);
    @unlink($tmp);
    exit;
  }
//termina exportar a word

}