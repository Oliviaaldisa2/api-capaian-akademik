<?php
require_once "config.php";

$method = $_SERVER['REQUEST_METHOD'];
$baseCertUrl = "http://localhost/api-capaian-akademik/sertifikat/";

function getJsonInput() {
    $raw = file_get_contents("php://input");
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function buildDownloadUrl($baseCertUrl, $filename) {
    if (!$filename) {
        return null;
    }
    return $baseCertUrl . rawurlencode(basename($filename));
}

switch ($method) {
    case 'GET':
        if (isset($_GET['id']) && $_GET['id'] !== '') {
            $id = (int) $_GET['id'];
            $stmt = $conn->prepare("
                SELECT cp.*, m.npm, m.nama, m.prodi, m.kelas
                FROM capaian_prestasi cp
                JOIN mahasiswa m ON cp.mahasiswa_id = m.id
                WHERE cp.id = ?
            ");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();

            if (!$row) {
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "Data prestasi tidak ditemukan"]);
                exit;
            }

            $row['download_url'] = buildDownloadUrl($baseCertUrl, $row['file_sertifikat'] ?? null);
            echo json_encode(["status" => "success", "data" => $row]);
            exit;
        }

        $npm  = isset($_GET['npm']) ? trim($_GET['npm']) : '';
        $nama = isset($_GET['nama']) ? trim($_GET['nama']) : '';

        if ($npm !== '' || $nama !== '') {
            $sql = "SELECT id, npm, nama, prodi, kelas FROM mahasiswa WHERE 1=1";
            $types = "";
            $params = [];

            if ($npm !== '') {
                $sql .= " AND npm = ?";
                $types .= "s";
                $params[] = $npm;
            }
            if ($nama !== '') {
                $sql .= " AND nama LIKE ?";
                $types .= "s";
                $params[] = "%" . $nama . "%";
            }

            $stmt = $conn->prepare($sql);
            if ($types !== "") {
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            $mhsResult = $stmt->get_result();

            $students = [];
            while ($mhs = $mhsResult->fetch_assoc()) {
                $pStmt = $conn->prepare("SELECT * FROM capaian_prestasi WHERE mahasiswa_id = ? ORDER BY id DESC");
                $pStmt->bind_param("i", $mhs['id']);
                $pStmt->execute();
                $pRes = $pStmt->get_result();

                $prestasi = [];
                while ($p = $pRes->fetch_assoc()) {
                    $p['download_url'] = buildDownloadUrl($baseCertUrl, $p['file_sertifikat'] ?? null);
                    $prestasi[] = $p;
                }

                $mhs['prestasi'] = $prestasi;
                $students[] = $mhs;
            }

            echo json_encode([
                "status" => "success",
                "count"  => count($students),
                "data"   => $students
            ]);
            exit;
        }

        $sql = "
            SELECT cp.*, m.npm, m.nama, m.prodi, m.kelas
            FROM capaian_prestasi cp
            JOIN mahasiswa m ON cp.mahasiswa_id = m.id
            ORDER BY cp.id DESC
        ";
        $result = $conn->query($sql);
        $items = [];
        while ($row = $result->fetch_assoc()) {
            $row['download_url'] = buildDownloadUrl($baseCertUrl, $row['file_sertifikat'] ?? null);
            $items[] = $row;
        }

        echo json_encode([
            "status" => "success",
            "count"  => count($items),
            "data"   => $items
        ]);
        break;

    case 'POST':
        $input = getJsonInput();
        $mahasiswaId    = isset($input['mahasiswa_id']) ? (int) $input['mahasiswa_id'] : 0;
        $namaPrestasi   = trim($input['nama_prestasi'] ?? '');
        $tingkatJuara   = trim($input['tingkat_juara'] ?? '');
        $tahun          = trim($input['tahun'] ?? '');
        $fileSertifikat = trim($input['file_sertifikat'] ?? '');

        if ($mahasiswaId <= 0 || $namaPrestasi === '' || $tingkatJuara === '' || $tahun === '') {
            http_response_code(400);
            echo json_encode([
                "status"  => "error",
                "message" => "Field mahasiswa_id, nama_prestasi, tingkat_juara, dan tahun wajib diisi"
            ]);
            exit;
        }

        $stmt = $conn->prepare("
            INSERT INTO capaian_prestasi (mahasiswa_id, nama_prestasi, tingkat_juara, tahun, file_sertifikat)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("issss", $mahasiswaId, $namaPrestasi, $tingkatJuara, $tahun, $fileSertifikat);

        if ($stmt->execute()) {
            $newId = $stmt->insert_id;
            http_response_code(201);
            echo json_encode([
                "status"  => "success",
                "message" => "Data prestasi berhasil ditambahkan",
                "data"    => [
                    "id"              => $newId,
                    "mahasiswa_id"    => $mahasiswaId,
                    "nama_prestasi"   => $namaPrestasi,
                    "tingkat_juara"   => $tingkatJuara,
                    "tahun"           => $tahun,
                    "file_sertifikat" => $fileSertifikat,
                    "download_url"    => buildDownloadUrl($baseCertUrl, $fileSertifikat)
                ]
            ]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Gagal menambah data: " . $stmt->error]);
        }
        break;

    case 'PUT':
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $input = getJsonInput();
        if ($id <= 0 && isset($input['id'])) {
            $id = (int) $input['id'];
        }

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID prestasi wajib disertakan"]);
            exit;
        }

        $cek = $conn->prepare("SELECT * FROM capaian_prestasi WHERE id = ?");
        $cek->bind_param("i", $id);
        $cek->execute();
        $existing = $cek->get_result()->fetch_assoc();

        if (!$existing) {
            http_response_code(404);
            echo json_encode(["status" => "error", "message" => "Data prestasi tidak ditemukan"]);
            exit;
        }

        $namaPrestasi   = trim($input['nama_prestasi'] ?? $existing['nama_prestasi']);
        $tingkatJuara   = trim($input['tingkat_juara'] ?? $existing['tingkat_juara']);
        $tahun          = trim($input['tahun'] ?? $existing['tahun']);
        $fileSertifikat = trim($input['file_sertifikat'] ?? ($existing['file_sertifikat'] ?? ''));

        $stmt = $conn->prepare("
            UPDATE capaian_prestasi
            SET nama_prestasi = ?, tingkat_juara = ?, tahun = ?, file_sertifikat = ?
            WHERE id = ?
        ");
        $stmt->bind_param("ssssi", $namaPrestasi, $tingkatJuara, $tahun, $fileSertifikat, $id);

        if ($stmt->execute()) {
            echo json_encode([
                "status"  => "success",
                "message" => "Data prestasi berhasil diperbarui",
                "data"    => [
                    "id"              => $id,
                    "nama_prestasi"   => $namaPrestasi,
                    "tingkat_juara"   => $tingkatJuara,
                    "tahun"           => $tahun,
                    "file_sertifikat" => $fileSertifikat,
                    "download_url"    => buildDownloadUrl($baseCertUrl, $fileSertifikat)
                ]
            ]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Gagal mengubah data: " . $stmt->error]);
        }
        break;

    case 'DELETE':
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        if ($id <= 0) {
            $input = getJsonInput();
            $id = isset($input['id']) ? (int) $input['id'] : 0;
        }

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID prestasi wajib disertakan"]);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM capaian_prestasi WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo json_encode([
                "status"     => "success",
                "message"    => "Data prestasi berhasil dihapus",
                "deleted_id" => $id
            ]);
        } else {
            http_response_code(404);
            echo json_encode(["status" => "error", "message" => "Data prestasi tidak ditemukan"]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["status" => "error", "message" => "Metode request tidak diizinkan"]);
        break;
}