<?php
require_once '../../config/database.php';

if(isset($_POST['submit'])) {

    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $pekerjaan = $_POST['pekerjaan'];

    $tanggal_daftar = date('Y-m-d');
    $status = 'Aktif';

    // Validasi Email
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Email tidak valid');</script>";
    }

    // Validasi Telepon
    else if(!preg_match('/^08[0-9]{8,11}$/', $telepon)) {
        echo "<script>alert('Nomor telepon tidak valid');</script>";
    }

    else {

        // Upload Foto
        $foto = '';

        if($_FILES['foto']['name'] != '') {

            $foto = time() . '_' . $_FILES['foto']['name'];

            $tmp = $_FILES['foto']['tmp_name'];

            move_uploaded_file($tmp, "uploads/" . $foto);
        }

        mysqli_query($conn, "INSERT INTO anggota
        (
            kode_anggota,
            nama,
            email,
            telepon,
            alamat,
            tanggal_lahir,
            jenis_kelamin,
            pekerjaan,
            tanggal_daftar,
            status,
            foto
        )

        VALUES
        (
            '$kode',
            '$nama',
            '$email',
            '$telepon',
            '$alamat',
            '$tanggal_lahir',
            '$jenis_kelamin',
            '$pekerjaan',
            '$tanggal_daftar',
            '$status',
            '$foto'
        )");

        echo "
        <script>
            alert('Data berhasil ditambahkan');
            window.location='index.php';
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>Tambah Anggota</h3>
        </div>

        <div class="card-body">

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Kode Anggota</label>

                    <input type="text"
                           name="kode"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Telepon</label>

                    <input type="text"
                           name="telepon"
                           class="form-control"
                           placeholder="08xxxxxxxxxx"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>

                    <textarea name="alamat"
                              class="form-control"
                              rows="3"
                              required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Lahir</label>

                    <input type="date"
                           name="tanggal_lahir"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>

                    <select name="jenis_kelamin"
                            class="form-select"
                            required>

                        <option value="">-- Pilih --</option>

                        <option value="Laki-laki">
                            Laki-laki
                        </option>

                        <option value="Perempuan">
                            Perempuan
                        </option>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pekerjaan</label>

                    <input type="text"
                           name="pekerjaan"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto</label>

                    <input type="file"
                           name="foto"
                           class="form-control">
                </div>

                <button type="submit"
                        name="submit"
                        class="btn btn-primary">

                    Simpan
                </button>

                <a href="index.php"
                   class="btn btn-secondary">

                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>