<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Database.php';

// Simulasi ilustrasi kerentanan vs perlindungan PDO prepared statement
$inputNimBerbahaya = "24.24.032999' OR '1'='1";

// 1. Versi RENTAN (concatenation langsung -> struktur query bisa berubah)
$queryRentan = "SELECT id, nim, nama FROM mahasiswa WHERE nim = '{$inputNimBerbahaya}'";
echo "Query Rentan: " . $queryRentan . PHP_EOL;

// 2. Versi AMAN (PDO prepared statement -> input diperlakukan murni sebagai nilai parameter)
$pdo = Database::getConnection();
$stmtAman = $pdo->prepare('SELECT id, nim, nama FROM mahasiswa WHERE nim = :nim');
$stmtAman->execute([':nim' => $inputNimBerbahaya]);
$hasilAman = $stmtAman->fetchAll();

echo "Query Aman (Prepared Statement): SELECT id, nim, nama FROM mahasiswa WHERE nim = :nim" . PHP_EOL;
echo "Jumlah baris cocok dengan input literal: " . count($hasilAman) . PHP_EOL;
