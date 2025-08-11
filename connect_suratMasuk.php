<?php
require 'db_connect.php';
// Koneksi database

// Cek dan buat folder uploads jika belum ada
$upload_dir = 'uploads/';
if (!is_dir($upload_dir)) {
    if (!mkdir($upload_dir, 0755, true)) {
        die("Gagal membuat folder uploads.");
    }
}

// Ambil data form
$tanggal = $_POST['tanggal'] ?? '';
$nomor_surat = $_POST['nomor_surat'] ?? '';
$pengirim = $_POST['pengirim'] ?? '';
$tujuan_surat = $_POST['tujuan_surat'] ?? '';
$perihal = $_POST['perihal'] ?? '';

// Validasi sederhana
if (!$tanggal || !$nomor_surat || !$pengirim || !$tujuan_surat || !$perihal) {
    die("Data tidak lengkap, mohon isi semua field!");
}

// Proses upload gambar jika ada
$nama_gambar = null;
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $file_tmp = $_FILES['gambar']['tmp_name'];
    $file_name = basename($_FILES['gambar']['name']);
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($file_ext, $allowed)) {
        die("Hanya file gambar JPG, JPEG, PNG, GIF yang diperbolehkan.");
    }

    $nama_gambar = uniqid('img_') . '.' . $file_ext;
    if (!move_uploaded_file($file_tmp, $upload_dir . $nama_gambar)) {
        die("Gagal meng-upload gambar.");
    }
}

// Simpan data ke database
$sql = "INSERT INTO surat_masuk (tanggal, nomor_surat, pengirim, tujuan_surat, gambar_surat, perihal) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss", $tanggal, $nomor_surat, $pengirim, $tujuan_surat, $nama_gambar, $perihal);

if ($stmt->execute()) {
    // Pesan sukses dalam div dengan class khusus
    echo '
    <div class="alert alert-success" style="
        padding: 15px; 
        background-color: #4CAF50; 
        color: white; 
        margin-bottom: 15px; 
        border-radius: 5px;
        font-weight: bold;
    ">
        Data berhasil disimpan! Anda akan dialihkan dalam 3 detik...
    </div>
    ';
    // Script redirect 3 detik ke halaman inMail
    echo '
    <script>
        setTimeout(function() {
            window.location.href = "index.php?page=inMail"; 
        }, 3000);
    </script>
    ';
} else {
    echo '
    <div class="alert alert-error" style="
        padding: 15px; 
        background-color: #f44336; 
        color: white; 
        margin-bottom: 15px; 
        border-radius: 5px;
        font-weight: bold;
    ">
        Error: ' . htmlspecialchars($stmt->error) . '
    </div>
    ';
}

$stmt->close();
$conn->close();
