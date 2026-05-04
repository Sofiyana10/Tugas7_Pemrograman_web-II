<?php
require_once '../../config/database.php';

// header excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=data_anggota.xls");

echo "<table border='1'>";
echo "<tr>
<th>No</th>
<th>Nama</th>
<th>Email</th>
<th>Telepon</th>
<th>Status</th>
</tr>";

$no = 1;
$data = $conn->query("SELECT * FROM anggota");

while ($d = $data->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $no++ . "</td>";
    echo "<td>" . $d['nama'] . "</td>";
    echo "<td>" . $d['email'] . "</td>";
    echo "<td>" . $d['telepon'] . "</td>";
    echo "<td>" . $d['status'] . "</td>";
    echo "</tr>";
}

echo "</table>";
?>