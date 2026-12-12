<?php

declare(strict_types=1);

require_once __DIR__ . '/src/MahasiswaRepository.php';

$repo = new MahasiswaRepository();
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? 'tambah';

    try {
        if ($aksi === 'tambah') {
            $repo->create(
                (string) ($_POST['nim'] ?? ''),
                (string) ($_POST['nama'] ?? ''),
                (string) ($_POST['prodi'] ?? 'Pendidikan Teknologi Informasi'),
                (float) ($_POST['ipk'] ?? 0)
            );
            $pesan = 'Data mahasiswa berhasil ditambahkan.';
        } elseif ($aksi === 'hapus') {
            $repo->delete((int) ($_POST['id'] ?? 0));
            $pesan = 'Data mahasiswa berhasil dihapus.';
        }
    } catch (Throwable $e) {
        $pesan = 'Terjadi kesalahan: ' . $e->getMessage();
    }
}

$dataMahasiswa = $repo->all();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lab 11 - PDO CRUD Mahasiswa</title>
</head>
<body>
    <h2>Data Mahasiswa (PDO) - Rabiatul Adawiyah (24.24.032999)</h2>
    <?php if ($pesan !== ''): ?>
        <p><strong><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></strong></p>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="aksi" value="tambah">
        <label>NIM: <input type="text" name="nim" required></label><br>
        <label>Nama: <input type="text" name="nama" required></label><br>
        <label>Prodi: <input type="text" name="prodi" value="Pendidikan Teknologi Informasi" required></label><br>
        <label>IPK: <input type="number" step="0.01" min="0" max="4" name="ipk" value="3.50" required></label><br>
        <button type="submit">Simpan</button>
    </form>

    <hr>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>IPK</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dataMahasiswa as $row): ?>
                <tr>
                    <td><?= htmlspecialchars((string) $row['id'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $row['nim'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $row['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $row['prodi'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $row['ipk'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $row['id'], ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
