<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST['confirmar'])) {
    $sql = "DELETE FROM tarefas WHERE id=$id";
    if ($conn->query($sql)) {
      header("Location: index.php");
      exit;
    } else {
      echo "Erro: " . $conn->error;
    }
  } else {
    header("Location: index.php");
    exit;
  }
}

$sql = "SELECT titulo FROM tarefas WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Excluir Tarefa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="delete">
  <h1>⚠️ Excluir Tarefa</h1>

  <p>Tem certeza que deseja excluir a tarefa <strong>"<?php echo $row['titulo']; ?>"</strong>?</p>

  <form method="POST">
    <button type="submit" name="confirmar" class="btn btn-danger">Sim, excluir</button>
    <a href="index.php" class="btn btn-primary">Cancelar</a>
  </form>

  <footer>
    <p>© 2025 — Sistema de Tarefas. Todos os direitos reservados.</p>
  </footer>
</body>
</html>
