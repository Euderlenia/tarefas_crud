<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];
$sql = "SELECT * FROM tarefas WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $titulo = $_POST['titulo'];
  $descricao = $_POST['descricao'];
  $data_vencimento = $_POST['data_vencimento'];
  $prioridade = $_POST['prioridade'];
  $status = $_POST['status'];

  $sql = "UPDATE tarefas SET 
            titulo='$titulo',
            descricao='$descricao',
            data_vencimento='$data_vencimento',
            prioridade='$prioridade',
            status='$status'
          WHERE id=$id";

  if ($conn->query($sql)) {
    header("Location: index.php");
    exit;
  } else {
    echo "Erro: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Tarefa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="edit">
  <h1>✏️ Editar Tarefa</h1>

  <form method="POST">
    <label>Título:</label>
    <input type="text" name="titulo" value="<?php echo $row['titulo']; ?>" required>

    <label>Descrição:</label>
    <textarea name="descricao" rows="3"><?php echo $row['descricao']; ?></textarea>

    <label>Data de Vencimento:</label>
    <input type="date" name="data_vencimento" value="<?php echo $row['data_vencimento']; ?>" required>

    <label>Prioridade:</label>
    <select name="prioridade">
      <option value="baixa" <?php if ($row['prioridade']=='baixa') echo 'selected'; ?>>Baixa</option>
      <option value="media" <?php if ($row['prioridade']=='media') echo 'selected'; ?>>Média</option>
      <option value="alta" <?php if ($row['prioridade']=='alta') echo 'selected'; ?>>Alta</option>
    </select>

    <label>Status:</label>
    <select name="status">
      <option value="pendente" <?php if ($row['status']=='pendente') echo 'selected'; ?>>Pendente</option>
      <option value="em andamento" <?php if ($row['status']=='em andamento') echo 'selected'; ?>>Em andamento</option>
      <option value="concluida" <?php if ($row['status']=='concluida') echo 'selected'; ?>>Concluída</option>
    </select>

    <button type="submit" class="btn btn-warning">Atualizar</button>
  </form>

  <a href="index.php" class="voltar">⬅ Voltar</a>

  <footer>
    <p>© 2025 — Sistema de Tarefas. Todos os direitos reservados.</p>
  </footer>
</body>
</html>
