<?php
require_once '../crud/db.php';
require_once '../crud/create.php';
require_once '../crud/read.php';
require_once '../crud/update.php';
require_once '../crud/delete.php';

$mensagem = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['criar'])) {
        $mensagem = criarTarefa($_POST['id_usuario'], $_POST['descricao'], $_POST['setor'], $_POST['prioridade']);
    } elseif (isset($_POST['atualizar'])) {
        $mensagem = atualizarTarefa($_POST['id'], $_POST['id_usuario'], $_POST['descricao'], $_POST['setor'], $_POST['prioridade'], $_POST['status']);
    } elseif (isset($_POST['deletar'])) {
        $mensagem = deletarTarefa($_POST['id']);
    }
}
$tarefas = lerTarefas();
$usuarios = lerUsuarios();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Tela Tarefas</title>
    <style> body { font-family: Arial; margin: 20px; } form { max-width: 400px; } select, input, textarea { display: block; margin: 10px 0; padding: 8px; width: 100%; } button { padding: 10px; background: #4CAF50; color: white; border: none; cursor: pointer; } table { width: 100%; border-collapse: collapse; } th, td { border: 1px solid #ccc; padding: 8px; } </style>
</head>
<body>
    <h1>Gerenciamento de Tarefas</h1>
    <p><?php echo $mensagem; ?></p>
    <form method="POST">
        <input type="hidden" name="id" value="">
        <label>Usuário:</label>
        <select name="id_usuario" required>
            <?php while ($u = $usuarios->fetch_assoc()) { echo "<option value='{$u['id']}'>{$u['nome']}</option>"; } ?>
        </select>
        <label>Descrição:</label>
        <textarea name="descricao" required></textarea>
        <label>Setor:</label>
        <input type="text" name="setor" required>
        <label>Prioridade:</label>
        <select name="prioridade" required>
            <option value="baixa">Baixa</option>
            <option value="media">Média</option>
            <option value="alta">Alta</option>
        </select>
        <label>Status:</label>
        <select name="status">
            <option value="a_fazer">A Fazer</option>
            <option value="fazendo">Fazendo</option>
            <option value="pronto">Pronto</option>
        </select>
        <button type="submit" name="criar">Cadastrar</button>
    </form>
    <h2>Tarefas Cadastradas</h2>
    <table>
        <tr><th>ID</th><th>Descrição</th><th>Setor</th><th>Prioridade</th><th>Status</th><th>Usuário</th><th>Ações</th></tr>
        <?php while ($t = $tarefas->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $t['id']; ?></td>
                <td><?php echo $t['descricao']; ?></td>
                <td><?php echo $t['setor']; ?></td>
                <td><?php echo $t['prioridade']; ?></td>
                <td><?php echo $t['status']; ?></td>
                <td><?php echo $t['usuario_nome']; ?></td>
                <td>
                    <button onclick="editar(<?php echo $t['id']; ?>, <?php echo $t['id_usuario']; ?>, '<?php echo $t['descricao']; ?>', '<?php echo $t['setor']; ?>', '<?php echo $t['prioridade']; ?>', '<?php echo $t['status']; ?>')">Editar</button>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                        <button type="submit" name="deletar" onclick="return confirm('Confirmar exclusão?')">Deletar</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
    <a href="../index.php">Voltar ao Kanban</a>
    <script>
        function editar(id, id_usuario, descricao, setor, prioridade, status) {
            document.querySelector('input[name="id"]').value = id;
            document.querySelector('select[name="id_usuario"]').value = id_usuario;
            document.querySelector('textarea[name="descricao"]').value = descricao;
            document.querySelector('input[name="setor"]').value = setor;
            document.querySelector('select[name="prioridade"]').value = prioridade;
            document.querySelector('select[name="status"]').value = status;
            document.querySelector('button[name="criar"]').innerText = 'Atualizar';
            document.querySelector('button[name="criar"]').name = 'atualizar';
        }
    </script>
</body>
</html>