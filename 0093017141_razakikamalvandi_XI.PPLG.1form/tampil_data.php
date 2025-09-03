<?php
include 'koneksi.php';

$query = "SELECT * FROM siswa";
$result = $koneksi->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Siswa</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Inter', sans-serif; }
  body {
    background: linear-gradient(135deg, #e6f0fa, #d9e6f6);
    min-height: 100vh;
    padding: 40px 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    color: #333;
  }

  h2 {
    margin-bottom: 20px;
    font-size: 32px;
    font-weight: 600;
    background: linear-gradient(90deg,#1e3a8a,#1d4ed8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-align: center;
  }

  .btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border-radius: 12px;
    font-weight: 500;
    font-size: 14px;
    text-decoration: none;
    transition: 0.3s;
    cursor: pointer;
  }

  .btn-tambah {
    background: linear-gradient(90deg,#1e3a8a,#1d4ed8);
    color: #fff;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
  }
  .btn-tambah:hover {
    background: linear-gradient(90deg,#1b3280,#143a6e);
  }

  table {
    width: 100%;
    max-width: 1000px;
    border-collapse: separate;
    border-spacing: 0 12px;
  }

  table th, table td {
    padding: 14px 20px;
    text-align: left;
  }

  table th {
    background: linear-gradient(90deg,#1e3a8a,#1d4ed8);
    color: #fff;
    font-weight: 600;
    border-radius: 12px 12px 0 0;
  }

  table tr {
    background: linear-gradient(90deg,#ffffff,#f0f4f8);
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    transition: transform 0.2s, box-shadow 0.2s;
    border-radius: 12px;
  }

  table tr:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
  }

  .btn-edit, .btn-hapus {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 6px 10px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    color: #fff;
    text-decoration: none;
    transition: 0.3s;
  }
  .btn-edit {
    background: linear-gradient(90deg,#2563eb,#1e40af);
  }
  .btn-edit:hover { background: linear-gradient(90deg,#1d4ed8,#1e3a8a); }
  .btn-hapus {
    background: linear-gradient(90deg,#ef4444,#b91c1c);
  }
  .btn-hapus:hover { background: linear-gradient(90deg,#b91c1c,#991b1b); }

  footer {
    margin-top: 40px;
    font-size: 14px;
    color: #6b7280;
  }

  @media(max-width:768px){
    table th, table td { padding: 12px 10px; font-size: 13px; }
    .btn { font-size: 12px; padding: 6px 12px; }
  }
</style>
</head>
<body>

<h2>💀 Data Siswa</h2>
<a href="tambah_data.php" class="btn btn-tambah">➕ Tambah Data</a>

<?php if($result->num_rows > 0): ?>
  <table>
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>Email</th>
      <th>Alamat</th>
      <th>Aksi</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id']; ?></td>
      <td><?= $row['nama']; ?></td>
      <td><?= $row['email']; ?></td>
      <td><?= $row['alamat']; ?></td>
      <td>
        <a href="edit_data.php?id=<?= $row['id']; ?>" class="btn-edit">✏️ Edit</a>
        <a href="hapus_data.php?id=<?= $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin mau hapus data ini?');">🗑️ Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
<?php else: ?>
  <p>Tidak ada data siswa.</p>
<?php endif; ?>

<footer>© <?= date("Y"); ?> CRUD Rzki</footer>
</body>
</html>
