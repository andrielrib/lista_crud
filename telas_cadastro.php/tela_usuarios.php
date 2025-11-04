<?php
require_once '../crud/db.php';
require_once '../crud/create.php';
require_once '../crud/read.php';
require_once '../crud/update.php';
require_once '../crud/delete.php';

$mensagem = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['criar'])) {
        $mensagem = criarUsuario($_POST['nome'], $_POST['email']);
    } elseif (isset($_POST['atualizar'])) {
        $mensagem = atualizarUsuario($_POST['id'], $_POST['nome'], $_POST['email']);
    } elseif (isset($_POST['deletar'])) {
        $mensagem = deletarUsuario($_POST['id']);
    }
}
$usuarios = lerUsuarios();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Tela Usuários</title>
    <style> body { font-family: Arial; margin: 20px; } form { max-width: 400px; } input { display: block; margin: 10px 0; padding: 8px; width: 100%; } button { padding: 10px; background: #4CAF50; color: white; border: none; cursor: pointer; } table { width: 100%; border-collapse: collapse; } th, td { border: 1px solid #ccc; padding: 8px; } </style>
</head>
<body>
    <h1>Gerenciamento de Usuários</h1>
    <p><?php echo $mensagem; ?></p>
    <form method="POST">
        <input type="hidden" name="id" value="">
        <label>Nome:</label>
        <input type="text" name="nome" required>
        <label>E-mail:</label>
        <input type="email" name="email" required>
        <button type="submit" name="criar">Cadastrar</button>
    </form>
    <h2>Usuários Cadastrados</h2>
    <table>
        <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Ações</th></tr>
        <?php while ($u = $usuarios->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo $u['nome']; ?></td>
                <td><?php echo $u['email']; ?></td>
                <td>
                    <button onclick="editar(<?php echo $u['id']; ?>, '<?php echo $u['nome']; ?>', '<?php echo $u['email']; ?>')">Editar</button>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                        <button type="submit" name="deletar" onclick="return confirm('Confirmar exclusão?')">Deletar</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
    <a href="../index.php">Voltar ao Kanban</a>
    <script>
        function editar(id, nome, email) {
            document.querySelector('input[name="id"]').value = id;
            document.querySelector('input[name="nome"]').value = nome;
            document.querySelector('input[name="email"]').value = email;
            document.querySelector('button[name="criar"]').innerText = 'Atualizar';
            document.querySelector('button[name="criar"]').name = 'atualizar';
        }
    </script>
</body>
</html>