<?php
require_once '../../config/database.php';

/* SEARCH */
$search = isset($_GET['search']) ? $_GET['search'] : '';

/* PAGINATION */
$limit = 10;

$page = isset($_GET['page']) ? $_GET['page'] : 1;

$start = ($page - 1) * $limit;

/* QUERY DATA */
$query = mysqli_query($conn,
"SELECT * FROM anggota
WHERE nama LIKE '%$search%'
OR email LIKE '%$search%'
OR telepon LIKE '%$search%'
LIMIT $start, $limit
");

/* TOTAL DATA PAGINATION */
$total_data = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM anggota
    WHERE nama LIKE '%$search%'
    OR email LIKE '%$search%'
    OR telepon LIKE '%$search%'")
);

$total_page = ceil($total_data / $limit);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Data Anggota</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <div class="d-flex justify-content-between align-items-center">

                <h3>Data Anggota Perpustakaan</h3>

                <a href="create.php" class="btn btn-light">
                    + Tambah Anggota
                </a>

            </div>

        </div>

        <div class="card-body">

            <!-- SEARCH -->
            <form method="GET" class="mb-4">

                <div class="row">

                    <div class="col-md-10">

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari nama, email, telepon..."
                               value="<?= $search; ?>">

                    </div>

                    <div class="col-md-2">

                        <button type="submit"
                                class="btn btn-primary w-100">

                            Cari

                        </button>

                    </div>

                </div>

            </form>

            <!-- TABLE -->
            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>No</th>
                            <th>Foto</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Jenis Kelamin</th>
                            <th>Status</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php
                    $no = $start + 1;

                    while($data = mysqli_fetch_assoc($query)) {
                    ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>

                                <?php if($data['foto']) { ?>

                                    <img src="uploads/<?= $data['foto']; ?>"
                                         width="70"
                                         height="70"
                                         style="object-fit:cover; border-radius:10px;">

                                <?php } else { ?>

                                    <span class="text-muted">
                                        Tidak ada foto
                                    </span>

                                <?php } ?>

                            </td>

                            <td>
                                <?= $data['kode_anggota']; ?>
                            </td>

                            <td>
                                <?= $data['nama']; ?>
                            </td>

                            <td>
                                <?= $data['email']; ?>
                            </td>

                            <td>
                                <?= $data['telepon']; ?>
                            </td>

                            <td>

                                <?php
                                if($data['jenis_kelamin'] == 'Laki-laki') {
                                    echo "<span class='badge bg-primary'>Laki-laki</span>";
                                } else {
                                    echo "<span class='badge bg-warning text-dark'>Perempuan</span>";
                                }
                                ?>

                            </td>

                            <td>

                                <?php
                                if($data['status'] == 'Aktif') {
                                    echo "<span class='badge bg-success'>Aktif</span>";
                                } else {
                                    echo "<span class='badge bg-danger'>Nonaktif</span>";
                                }
                                ?>

                            </td>

                            <td>

                                <a href="edit.php?id=<?= $data['id_anggota']; ?>"
                                   class="btn btn-warning btn-sm">

                                    Edit

                                </a>

                                <a href="delete.php?id=<?= $data['id_anggota']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus data ini?')">

                                    Hapus

                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <nav>

                <ul class="pagination justify-content-center">

                    <?php for($i = 1; $i <= $total_page; $i++) { ?>

                        <li class="page-item <?= ($page == $i) ? 'active' : ''; ?>">

                            <a class="page-link"
                               href="?page=<?= $i; ?>&search=<?= $search; ?>">

                                <?= $i; ?>

                            </a>

                        </li>

                    <?php } ?>

                </ul>

            </nav>

        </div>

    </div>

</div>

</body>
</html>