<?php
declare(strict_types=1);

class Entrenador
{
    public function __construct(private PDO $db) {}

    public function todos(): array
    {
        return $this->db->query('SELECT * FROM Entrenadores ORDER BY entrenador_id DESC')->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM Entrenadores WHERE entrenador_id=?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function crear(array $d): void
    {
        $st = $this->db->prepare('INSERT INTO Entrenadores (nombre, especialidad, telefono, email) VALUES (?, ?, ?, ?)');
        $st->execute([$d['nombre'], $d['especialidad'], $d['telefono'], $d['email']]);
    }

    public function actualizar(int $id, array $d): void
    {
        $st = $this->db->prepare('UPDATE Entrenadores SET nombre=?, especialidad=?, telefono=?, email=? WHERE entrenador_id=?');
        $st->execute([$d['nombre'], $d['especialidad'], $d['telefono'], $d['email'], $id]);
    }

    public function eliminar(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM Entrenadores WHERE entrenador_id=?');
        $st->execute([$id]);
    }

    public function tieneSesiones(int $id): bool
    {
        $st = $this->db->prepare('SELECT COUNT(*) FROM Sesiones WHERE entrenador_id=?');
        $st->execute([$id]);
        return (int)$st->fetchColumn() > 0;
    }
}
