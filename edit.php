<?php
require_once '../../config/database.php';

/* AMBIL ID */
$id = $_GET['id'];

/* AMBIL DATA LAMA */
$query = mysqli_query($conn,
"SELECT * FROM anggota
WHERE id_anggota='$id'");

$data = mysqli_fetch_assoc($query);

/* UPDATE DATA */
if(isset($_POST['submit'])) {

    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $pekerjaan = $_POST['pekerjaan'];
    $status = $_POST['status'];

    /* VALIDASI EMAIL */
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        echo "<script>alert('Email tidak valid');</script>";
    }

    /* VALIDASI TELEPON */
    else if(!preg_match('/^08[0-9]{8,11}$/', $telepon)) {

        echo "<script>alert('Nomor telepon tidak valid');</script>";
    }

    else {

        /* FOTO LAMA */
        $foto_lama = $data['foto'];

        /* CEK FOTO BARU */
        if($_FILES['foto']['name'] != '') {

            /* HAPUS FOTO LAMA */
            if($foto_lama != '') {

                unlink("uploads/" . $foto_lama);
            }

            /* UPLOAD FOTO BARU */
            $foto_baru = time() . '_' . $_FILES['foto']['name'];

            $tmp = $_FILES['foto']['tmp_name'];

            move_uploaded_file($tmp, "uploads/" . $foto_baru);

        } else {

            $foto_baru = $foto_lama;
        }

        /* UPDATE DATABASE */
        mysqli_query($conn,
        "UPDATE anggota SET

            kode_anggota = '$kode',
            nama = '$nama',
            email = '$email',
            telepon = '$telepon',
            alamat = '$alamat',
            tanggal_lahir = '$tanggal_lahir',
            jenis_kelamin = '$jenis_kelamin',
            pekerjaan = '$pekerjaan',
            status = '$status',
            foto = '$foto_baru'

        WHERE id_anggota = '$id'
        ");

        echo "
        <script>

            alert('Data berhasil diupdate');

            window.location='index.php';

        </script>
        ";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Anggota</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="card shadow">

        <div class="card-header bg-warning">

            <h3>Edit Anggota</h3>

        </div>

        <div class="card-body">

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">

                    <label class="form-label">
                        Kode Anggota
                    </label>

                    <input type="text"
                           name="kode"
                           class="form-control"
                           value="<?= $data['kode_anggota']; ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Nama
                    </label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="<?= $data['nama']; ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="<?= $data['email']; ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Telepon
                    </label>

                    <input type="text"
                           name="telepon"
                           class="form-control"
                           value="<?= $data['telepon']; ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Alamat
                    </label>

                    <textarea name="alamat"
                              class="form-control"
                              rows="3"
                              required><?= $data['alamat']; ?></textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Tanggal Lahir
                    </label>

                    <input type="date"
                           name="tanggal_lahir"
                           class="form-control"
                           value="<?= $data['tanggal_lahir']; ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Jenis Kelamin
                    </label>

                    <select name="jenis_kelamin"
                            class="form-select"
                            required>

                        <option value="Laki-laki"
                        <?= ($data['jenis_kelamin'] == 'Laki-laki') ? 'selected' : ''; ?>>
                            Laki-laki
                        </option>

                        <option value="Perempuan"
                        <?= ($data['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>
                            Perempuan
                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Pekerjaan
                    </label>

                    <input type="text"
                           name="pekerjaan"
                           class="form-control"
                           value="<?= $data['pekerjaan']; ?>">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Status
                    </label>

                    <select name="status"
                            class="form-select">

                        <option value="Aktif"
                        <?= ($data['status'] == 'Aktif') ? 'selected' : ''; ?>>
                            Aktif
                        </option>

                        <option value="Nonaktif"
                        <?= ($data['status'] == 'Nonaktif') ? 'selected' : ''; ?>>
                            Nonaktif
                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Foto Lama
                    </label>

                    <br>

                    <?php if($data['foto']) { ?>

                        <img src="uploads/<?= $data['foto']; ?>"
                             width="120"
                             class="mb-3 rounded">

                    <?php } else { ?>

                        <p>Tidak ada foto</p>

                    <?php } ?>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Upload Foto Baru
                    </label>

                    <input type="file"
                           name="foto"
                           class="form-control">

                </div>

                <button type="submit"
                        name="submit"
                        class="btn btn-warning">

                    Update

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