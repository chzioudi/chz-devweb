<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit();
}
  
   include"../config/config.php";

$limit = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;
$sql = "SELECT SQL_CALC_FOUND_ROWS id, nome, cognome, tel, email, oggetto, msg, data_invio FROM contact ORDER BY data_invio DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
$total = $conn->query("SELECT FOUND_ROWS()")->fetch_row()[0];
$pages = ceil($total / $limit);
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <title>Contatti ricevuti</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script>
    function filtraContatti() {
      const filtro = document.getElementById("search").value.toLowerCase();
      document.querySelectorAll("tbody tr").forEach(r => {
        r.style.display = r.innerText.toLowerCase().includes(filtro) ? "" : "none";
      });
    }
    function eliminaContatto(id) {
      if (confirm("Eliminare questo contatto?")) {
        fetch("elimina_contact.php?id=" + id)
          .then(r => r.text())
          .then(alert)
          .then(() => location.reload());
      }
    }
  </script>
</head>
<body class="bg-light p-4">
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>📬 Contatti ricevuti</h2>
    <div>
      <a href="export_excel.php" class="btn btn-success btn-sm">📁 Excel</a>
      <a href="logout.php" class="btn btn-secondary btn-sm">🔒 Logout</a>
    </div>
  </div>

  <input type="text" id="search" onkeyup="filtraContatti()" class="form-control mb-3" placeholder="🔍 Cerca nome, email, oggetto...">

  <div class="table-responsive">
    <table class="table table-striped table-bordered">
      <thead class="table-primary">
        <tr>
          <th>Data</th><th>Nome</th><th>Cognome</th><th>Telefono</th><th>Email</th><th>Oggetto</th><th>visualizza /Azioni</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= date("d/m/Y H:i", strtotime($row['data_invio'])) ?></td>
          <td><?= htmlspecialchars($row['nome']) ?></td>
          <td><?= htmlspecialchars($row['cognome']) ?></td>
          <td><?= htmlspecialchars($row['tel']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($row['oggetto']) ?></td>
          <td><a target="_blank" href="visualizza.php?id=<?php echo $row['id']; ?>">visualizza</a><button onclick="eliminaContatto(<?= $row['id'] ?>)" class="btn btn-danger btn-sm">🗑️</button></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <nav>
    <ul class="pagination justify-content-center">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
          <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
</div>
</body>
</html>
