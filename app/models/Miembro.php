<?php
declare(strict_types=1);

class Miembro
{
    public function __construct(private PDO $db) {}

    public function todos(): array
    {
        return $this->db->query('SELECT * FROM Miembros ORDER BY miembro_id DESC')->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM Miembros WHERE miembro_id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function crear(array $d): void
    {
        $st = $this->db->prepare('INSERT INTO Miembros (nombre, apellido, fecha_nacimiento, tipo_membresia) VALUES (?, ?, ?, ?)');
        $st->execute([$d['nombre'], $d['apellido'], $d['fecha_nacimiento'], $d['tipo_membresia']]);
    }

    public function actualizar(int $id, array $d): void
    {
        $st = $this->db->prepare('UPDATE Miembros SET nombre=?, apellido=?, fecha_nacimiento=?, tipo_membresia=? WHERE miembro_id=?');
        $st->execute([$d['nombre'], $d['apellido'], $d['fecha_nacimiento'], $d['tipo_membresia'], $id]);
    }

    public function eliminar(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM Miembros WHERE miembro_id=?');
        $st->execute([$id]);
    }

    public function tieneSesiones(int $id): bool
    {
        $st = $this->db->prepare('SELECT COUNT(*) FROM Sesiones WHERE miembro_id=?');
        $st->execute([$id]);
        return (int)$st->fetchColumn() > 0;
    }
}
