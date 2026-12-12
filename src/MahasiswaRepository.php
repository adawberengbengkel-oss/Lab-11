<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';

class MahasiswaRepository
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getConnection();
    }

    /** @return array<int, array<string, mixed>> */
    public function all(): array
    {
        $stmt = $this->db->query('SELECT id, nim, nama, prodi, ipk FROM mahasiswa ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nim, nama, prodi, ipk FROM mahasiswa WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $nim, string $nama, string $prodi, float $ipk): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO mahasiswa (nim, nama, prodi, ipk) VALUES (:nim, :nama, :prodi, :ipk)'
        );

        return $stmt->execute([
            ':nim' => trim($nim),
            ':nama' => trim($nama),
            ':prodi' => trim($prodi),
            ':ipk' => $ipk,
        ]);
    }

    public function update(int $id, string $nim, string $nama, string $prodi, float $ipk): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE mahasiswa SET nim = :nim, nama = :nama, prodi = :prodi, ipk = :ipk WHERE id = :id'
        );

        return $stmt->execute([
            ':id' => $id,
            ':nim' => trim($nim),
            ':nama' => trim($nama),
            ':prodi' => trim($prodi),
            ':ipk' => $ipk,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM mahasiswa WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
