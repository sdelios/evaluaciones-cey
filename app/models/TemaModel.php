<?php
class TemaModel {
  public static function allActivosConConteo(): array {
    $sql = "
      SELECT t.id_tema, t.nombre, COUNT(p.id_pregunta) AS disponibles
      FROM temas t
      LEFT JOIN preguntas p ON p.id_tema = t.id_tema AND p.activo=1
      WHERE t.activo=1
      GROUP BY t.id_tema, t.nombre
      ORDER BY t.nombre
    ";
    return db()->query($sql)->fetchAll();
  }
}