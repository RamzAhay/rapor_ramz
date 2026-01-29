<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ramdan Siswa</title>
    <style>
        body {

            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        }

        table,
        td,
        th {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 10px;
        }

        table {
            margin-left: 24%;
        }

        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
        }

        .sidenav {
            position: fixed;
            left: 0;
            top: 0;
            height: 100%;
            width: 220px;
            background: linear-gradient(180deg, #4e73df, #224abe);
            padding-top: 20px;
        }

        .sidenav ul {
            list-style: none;
        }

        .sidenav a {
            display: block;
            padding: 15px 20px;
            text-decoration: none;
            color: white;
            font-weight: 500;
            transition: 0.2s;
        }

        .sidenav a:hover {
            background: rgba(255, 255, 255, 0.15);
            padding-left: 25px;
        }

        #Logout {
            background: #e74a3b;
            margin-top: 20px;
        }

        .main {
            margin-left: 100px;
            padding: 0px 10px;
        }

        th {
            background: #3767af;
        }

        h2 {
            text-align: center;
        }
.filter-box {
    background: #f8f9fc;
    padding: 15px 20px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    width: fit-content;
    margin: 0 auto 20px auto;
    font-size: 14px;
}

.filter-box label {
    margin-right: 8px;
    font-weight: 600;
}

.filter-box input,
.filter-box select {
    padding: 6px 8px;
    border-radius: 4px;
    border: 1px solid #ccc;
    margin-right: 15px;
    font-size: 14px;
}

.filter-box button {
    padding: 6px 14px;
    border: none;
    border-radius: 4px;
    background: #4e73df;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}

.filter-box button:hover {
    background: #2e59d9;
}

    </style>
</head>

<body>
    <div class="sidenav" id="mySidenav">
        <ul>
            <li><a href="dashboard_ramdan.php" id="Dashboard"> Dashboard</a></li>
            <li><a href="siswa_ramdan.php" id="Produk">Siswa</a></li>
            <li><a href="nilai_ramdan.php" id="Kategori">Nilai</a></li>
        </ul>
    </div>

    <div class="main">
        <h2>Daftar Siswa</h2> <br>

        <form method="GET" class="filter-box">
    <label>Nama Siswa</label>
    <input type="text" name="nama" value="<?php echo $_GET['nama'] ?? ''; ?>">

    <label>Tahun Ajaran</label>
    <input type="text" name="tahun" placeholder="2025/2026" value="<?php echo $_GET['tahun'] ?? ''; ?>">

    <label>Semester</label>
    <select name="semester">
        <option value="">Semua</option>
        <option value="ganjil" <?php if (($_GET['semester'] ?? '') == 'ganjil') echo 'selected'; ?>>Ganjil</option>
        <option value="genap" <?php if (($_GET['semester'] ?? '') == 'genap') echo 'selected'; ?>>Genap</option>
    </select>

    <button type="submit">Filter</button>
</form>
        <table>
            <tr>
                <th>NIS</th>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Tgl Lahir</th>
                <th>Alamat</th>
                <th>ID kelas</th>
                <th>Cetak Rapor</th>
            </tr>
            <?php
            include "koneksi_ramdan.php";

            $nama = $_GET['nama'] ?? '';
            $tahun = $_GET['tahun'] ?? '';
            $semester = $_GET['semester'] ?? '';

            $sql = "SELECT DISTINCT siswa_ramdan.*
        FROM siswa_ramdan
        LEFT JOIN nilai_ramdan ON siswa_ramdan.nis = nilai_ramdan.nis
        WHERE 1=1";

            if ($nama != '') {
                $nama = mysqli_real_escape_string($koneksi, $nama);
                $sql .= " AND siswa_ramdan.nama LIKE '%$nama%'";
            }

            if ($tahun != '') {
                $tahun = mysqli_real_escape_string($koneksi, $tahun);
                $sql .= " AND nilai_ramdan.tahun_ajaran = '$tahun'";
            }

            if ($semester != '') {
                $semester = mysqli_real_escape_string($koneksi, $semester);
                $sql .= " AND nilai_ramdan.semester = '$semester'";
            }

            $queryRamdan = mysqli_query($koneksi, $sql);



            while ($data = mysqli_fetch_array($queryRamdan)) {
                ?>
                <tr>
                    <td><?php echo $data['nis']; ?></td>
                    <td><?php echo $data['nama']; ?></td>
                    <td><?php echo $data['tempat_lahir']; ?></td>
                    <td><?php echo $data['tgl_lahir']; ?></td>
                    <td><?php echo $data['alamat']; ?></td>
                    <td><?php echo $data['id_kelas']; ?></td>
                    <td>
                        <form action="cetak.php" method="GET" target="_blank" style="margin:0;">
                            <input type="hidden" name="nis" value="<?php echo $data['nis']; ?>">

                            <select name="semester" required>
                                <option value="">Pilih Semester</option>
                                <option value="ganjil">Semester Ganjil</option>
                                <option value="genap">Semester Genap</option>
                            </select>
                            <button type="submit">Cetak</button>
                        </form>
                    </td>
                </tr>
                <?php
            }
            ?>
        </table>
        <br>
</body>

</html>