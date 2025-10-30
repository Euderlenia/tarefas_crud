<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lista de Tarefas</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>📋 Lista de Tarefas</h1>
  <a href="create.php" class="btn btn-primary">➕ Nova Tarefa</a>

  <table>
    <tr>
      <th>ID</th>
      <th>Título</th>
      <th>Descrição</th>
      <th>Data Criação</th>
      <th>Data Vencimento</th>
      <th>Prioridade</th>
      <th>Status</th>
      <th>Ações</th>
    </tr>

    <?php
      $sql = "SELECT * FROM tarefas ORDER BY id DESC";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<td>" . $row["id"] . "</td>";
          echo "<td>" . $row["titulo"] . "</td>";
          echo "<td>" . $row["descricao"] . "</td>";
          echo "<td>" . $row["data_criacao"] . "</td>";
          echo "<td>" . $row["data_vencimento"] . "</td>";
          echo "<td class='" . $row["prioridade"] . "'>" . ucfirst($row["prioridade"]) . "</td>";
          echo "<td>" . ucfirst($row["status"]) . "</td>";
          echo "<td>
                  <a href='edit.php?id=" . $row["id"] . "' class='btn btn-warning'>Editar</a>
                  <a href='delete.php?id=" . $row["id"] . "' class='btn btn-danger'>Excluir</a>
                </td>";
          echo "</tr>";
        }
      } else {
        echo "<tr><td colspan='8'>Nenhuma tarefa cadastrada.</td></tr>";
      }
    ?>
  </table>

  <footer>
    <p>© 2025 — Sistema de Tarefas. Todos os direitos reservados.</p>
  </footer>
</body>
</html>
