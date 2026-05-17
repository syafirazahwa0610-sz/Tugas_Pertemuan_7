<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=data_anggota.xls");

include 'config/koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM anggota");

echo "<table border='1'>";

while($data = mysqli_fetch_assoc($query)) {

    echo "<tr>";
    echo "<td>".$data['nama']."</td>";
    echo "<td>".$data['email']."</td>";
    echo "</tr>";
}

echo "</table>";
?>