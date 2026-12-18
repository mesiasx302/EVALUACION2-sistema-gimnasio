<?php

declare(strict_types=1);

class Sesion
{
    public function __construct(private PDO $db) {}

    public function todos(): array
    {
        $sql = 'SELECT s.*, CONCAT(m.nombre, " ", m.apellido) AS miembro,e.nombre AS entrenador
                FROM Sesiones s
                INNER JOIN Miembros m ON m.miembro_id=s.miembro_id
                INNER JOIN Entrenadores e ON e.entrenador_id=s.entrenador_id
                ORDER BY s.fecha_sesion DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM Sesiones WHERE sesion_id=?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function crear(array $d): void
    {
        $st = $this->db->prepare('INSERT INTO Sesiones (miembro_id, entrenador_id, fecha_sesion, descripcion) VALUES (?, ?, ?, ?)');
        $st->execute([$d['miembro_id'], $d['entrenador_id'], $d['fecha_sesion'], $d['descripcion']]);
    }

    public function actualizar(int $id, array $d): void
    {
        $st = $this->db->prepare('UPDATE Sesiones SET miembro_id=?, entrenador_id=?, fecha_sesion=?, descripcion=? WHERE sesion_id=?');
        $st->execute([$d['miembro_id'], $d['entrenador_id'], $d['fecha_sesion'], $d['descripcion'], $id]);
    }

    public function eliminar(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM Sesiones WHERE sesion_id=?');
        $st->execute([$id]);
    }
}
