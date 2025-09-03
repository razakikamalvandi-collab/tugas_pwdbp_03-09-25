<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];

    $query = "INSERT INTO siswa (nama, email, alamat) VALUES ('$nama', '$email', '$alamat')";
    if ($koneksi->query($query)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='tampil_data.php';</script>";
    } else {
        echo "Error: " . $query . "<br>" . $koneksi->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data Siswa</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #1e3a8a, #2563eb, #059669); /* biru gelap → biru → hijau */
      min-height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #fff;
    }
    .form-container {
      background: #fff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.25);
      width: 400px;
      color: #333;
      animation: fadeIn 0.6s ease-in-out;
    }
    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #1e40af;
    }
    .form-group {
      margin-bottom: 15px;
    }
    .form-group label {
      display: block;
      margin-bottom: 6px;
      font-weight: 500;
      color: #1e3a8a;
    }
    .form-group input, .form-group textarea {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      transition: 0.3s;
    }
    .form-group input:focus, .form-group textarea:focus {
      border-color: #2563eb;
      box-shadow: 0 0 6px rgba(37,99,235,0.4);
      outline: none;
    }
    .btn {
      display: block;
      width: 100%;
      padding: 12px;
      background: linear-gradient(90deg, #2563eb, #059669);
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }
    .btn:hover {
      background: linear-gradient(90deg, #1e3a8a, #047857);
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>➕ Tambah Data Siswa</h2>
    <form method="POST">
      <div class="form-group">
        <label>Nama</label>
        <input type="text" name="nama" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required>
      </div>
      <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" rows="3" required></textarea>
      </div>
      <button type="submit" class="btn">Simpan Data</button>
    </form>
  </div>
</body>
</html>
