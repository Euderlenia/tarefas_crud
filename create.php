<?php include 'db.php'; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $titulo = $_POST['titulo'];
  $descricao = $_POST['descricao'];
  $data_vencimento = $_POST['data_vencimento'];
  $prioridade = $_POST['prioridade'];

  $sql = "INSERT INTO tarefas (titulo, descricao, data_vencimento, prioridade)
          VALUES ('$titulo', '$descricao', '$data_vencimento', '$prioridade')";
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
  <title>Nova Tarefa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="create">
  <h1>➕ Adicionar Nova Tarefa</h1>

  <form method="POST">
    <label>Título:</label>
    <input type="text" name="titulo" required>

    <label>Descrição:</label>
    <textarea name="descricao" rows="3"></textarea>

    <label>Data de Vencimento:</label>
    <input type="date" name="data_vencimento" required>

    <label>Prioridade:</label>
    <select name="prioridade" required>
      <option value="baixa">Baixa</option>
      <option value="media">Média</option>
      <option value="alta">Alta</option>
    </select>

    <button type="submit" class="btn btn-success">Salvar</button>
  </form>

  <a href="index.php" class="voltar">⬅ Voltar</a>

  <footer>
    <p>© 2025 — Sistema de Tarefas. Todos os direitos reservados.</p>
  </footer>
</body>
</html>
