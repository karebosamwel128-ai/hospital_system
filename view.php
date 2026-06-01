<?php include "connect.php"; ?>

<h2>Orodha ya Wagonjwa</h2>
<table border="1" cellpadding="10">
<tr>
<th>Jina</th><th>Jinsia</th><th>Umri</th>
<th>Simu</th><th>Huduma</th><th>Tarehe</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM patients ORDER BY id DESC");

while($row = $result->fetch_assoc()){
    echo "<tr>
    <td>{$row['full_name']}</td>
    <td>{$row['gender']}</td>
    <td>{$row['age']}</td>
    <td>{$row['phone']}</td>
    <td>{$row['service']}</td>
    <td>{$row['appointment_date']}</td>
    </tr>";
}
?>
</table>