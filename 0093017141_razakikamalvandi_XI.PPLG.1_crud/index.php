<?php
include 'config.php';

$search = '';
if (isset($_POST['search'])) {
    $search = $_POST['search'];
}

$sql = "SELECT * FROM siswa 
        WHERE nama LIKE '%$search%' 
        OR sekolah LIKE '%$search%' 
        OR jurusan LIKE '%$search%'";
$result = $conn->query($sql);

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM siswa WHERE id=$id");
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daftar Siswa</title>
    <style>
        /* Reset some default styles */
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #001f4d, #000000);
            color: #e0e0e0;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            transition: background-color 0.5s ease;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            background-color: rgba(0, 0, 0, 0.75);
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.7);
            animation: fadeIn 1s ease forwards;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
            font-size: 2.5rem;
            color: #00aaff;
            text-shadow: 0 0 8px #00aaff;
            animation: colorPulse 3s infinite alternate;
        }
        form {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
        }
        input[type="text"] {
            width: 300px;
            padding: 12px 15px;
            border: none;
            border-radius: 30px 0 0 30px;
            font-size: 1rem;
            outline: none;
            transition: box-shadow 0.3s ease;
        }
        input[type="text"]:focus {
            box-shadow: 0 0 8px #00aaff;
            background-color: #001a33;
            color: #e0e0e0;
        }
        input[type="submit"] {
            padding: 12px 25px;
            border: none;
            border-radius: 0 30px 30px 0;
            background: linear-gradient(45deg, #007acc, #004080);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.4s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 122, 255, 0.6);
        }
        input[type="submit"]:hover {
            background: linear-gradient(45deg, #004080, #001f4d);
            box-shadow: 0 6px 15px rgba(0, 170, 255, 0.9);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #0a1a33;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0, 170, 255, 0.3);
            animation: fadeIn 1.2s ease forwards;
        }
        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #003366;
            color: #cce6ff;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }
        th {
            background: linear-gradient(90deg, #0059b3, #003366);
            color: #e0f0ff;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        tr:hover td {
            background-color: #004080;
            color: #ffffff;
            cursor: default;
        }
        /* Buttons inside table */
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background-color 0.4s ease, box-shadow 0.3s ease;
            box-shadow: 0 3px 8px rgba(0, 122, 255, 0.5);
            user-select: none;
        }
        .btn-edit {
            background: linear-gradient(45deg, #3399ff, #0066cc);
            color: #fff;
            margin-right: 8px;
        }
        .btn-edit:hover {
            background: linear-gradient(45deg, #0066cc, #003366);
            box-shadow: 0 5px 15px rgba(51, 153, 255, 0.8);
        }
        .btn-delete {
            background: linear-gradient(45deg, #ff4d4d, #cc0000);
            color: #fff;
        }
        .btn-delete:hover {
            background: linear-gradient(45deg, #cc0000, #800000);
            box-shadow: 0 5px 15px rgba(255, 77, 77, 0.8);
        }
        /* Add Data button */
        .btn-add {
            display: inline-block;
            margin-top: 25px;
            padding: 14px 30px;
            background: linear-gradient(45deg, #00aaff, #004080);
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
            border-radius: 30px;
            text-decoration: none;
            text-align: center;
            box-shadow: 0 6px 20px rgba(0, 170, 255, 0.7);
            transition: background 0.5s ease, box-shadow 0.4s ease;
            user-select: none;
        }
        .btn-add:hover {
            background: linear-gradient(45deg, #004080, #001f4d);
            box-shadow: 0 8px 25px rgba(0, 255, 255, 0.9);
        }
        /* Animations */
        @keyframes colorPulse {
            0% { color: #00aaff; text-shadow: 0 0 8px #00aaff; }
            100% { color: #001f4d; text-shadow: 0 0 15px #001f4d; }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Responsive */
        @media (max-width: 768px) {
            input[type="text"] {
                width: 60%;
            }
            th, td {
                font-size: 0.9rem;
                padding: 12px 10px;
            }
            .btn {
                padding: 6px 12px;
                font-size: 0.85rem;
            }
            .btn-add {
                font-size: 1rem;
                padding: 12px 25px;
            }
        }
        @media (max-width: 480px) {
            form {
                flex-direction: column;
                align-items: center;
            }
            input[type="text"], input[type="submit"] {
                width: 100%;
                border-radius: 30px;
                margin: 5px 0;
            }
            table, thead, tbody, th, td, tr {
                display: block;
            }
            thead tr {
                display: none;
            }
            tr {
                margin-bottom: 15px;
                background-color: #00264d;
                border-radius: 10px;
                padding: 15px;
            }
            td {
                padding-left: 50%;
                position: relative;
                text-align: right;
                border: none;
                border-bottom: 1px solid #003366;
            }
            td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                padding-left: 15px;
                font-weight: 700;
                text-align: left;
                color: #00aaff;
            }
            .btn {
                width: 48%;
                margin: 5px 1%;
                display: inline-block;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Daftar Siswa</h2>

        <form method="POST" action="">
            <input type="text" name="search" 
                   value="<?php echo htmlspecialchars($search); ?>" 
                   placeholder="Cari siswa..." required />
            <input type="submit" value="Cari" />
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Sekolah</th>
                    <th>Jurusan</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td data-label='ID'>" . $row["id"] . "</td>";
                    echo "<td data-label='Nama'>" . htmlspecialchars($row["nama"]) . "</td>";
                    echo "<td data-label='Sekolah'>" . htmlspecialchars($row["sekolah"]) . "</td>";
                    echo "<td data-label='Jurusan'>" . htmlspecialchars($row["jurusan"]) . "</td>";
                    echo "<td data-label='No HP'>" . htmlspecialchars($row["no_hp"]) . "</td>";
                    echo "<td data-label='Alamat'>" . htmlspecialchars($row["alamat"]) . "</td>";
                    echo "<td data-label='Aksi'>
                            <a href='update.php?id=" . $row["id"] . "'>
                                <button type='button' class='btn btn-edit'>Edit</button>
                            </a>
                            <a href='index.php?delete=" . $row["id"] . "' 
                               onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\");'>
                                <button type='button' class='btn btn-delete'>Hapus</button>
                            </a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center; color:#99ccff;'>Tidak ada data</td></tr>";
            }
            ?>
            </tbody>
        </table>

        <a href="create.php" class="btn-add">Tambah Data Siswa</a>
    </div>
</body>
</html>
