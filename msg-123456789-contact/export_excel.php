<?php
$conn = new mysqli("localhost", "root", "", "sitochafik");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=contatti.xls");
$sql = "SELECT nome, cognome, tel, email, oggetto, msg, data_invio FROM contact ORDER BY data_invio DESC";
$result = $conn->query($sql);
echo "<table border='1'><tr><th>Data</th><th>Nome</th><th>Cognome</th><th>Telefono</th><th>Email</th><th>Oggetto</th><th>Messaggio</th></tr>";
while ($row = $result->fetch_assoc()) {
  echo "<tr>
    <td>" . date("d/m/Y H:i", strtotime($row['data_invio'])) . "</td>
    <td>" . htmlspecialchars($row['nome']) . "</td>
    <td>" . htmlspecialchars($row['cognome']) . "</td>
    <td>" . htmlspecialchars($row['tel']) . "</td>
    <td>" . htmlspecialchars($row['email']) . "</td>
    <td>" . htmlspecialchars($row['oggetto']) . "</td>
    <td>" . htmlspecialchars($row['msg']) . "</td>
  </tr>";
}
echo "</table>";
