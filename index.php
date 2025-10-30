<?php
require_once 'db.php';
require_once 'crud/read.php';
require_once 'crud/update.php';
require_once 'crud/delete.php';

$tarefas = lerTarefas();
$tarefas_array = [];
while ($row = $tarefas->fetch_assoc()) {
    $tarefas_array[] = $row;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update_status'])) {
        atualizarStatusTarefa($_POST['id'], $_POST['status']);
        header("Location: index.php");
        exit;
    } elseif (isset($_POST['delete'])) {
        deletarTarefa($_POST['id']);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kanban - Gerenciamento de Tarefas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Kanban - Gerenciamento de Tarefas</h1>
    
    <div class="nav">
        <a href="telas_carregamento/tela_tarefas.php">Gerenciar Tarefas</a>
        <a href="telas_carregamento/tela_usuarios.php">Gerenciar Usuários</a>
    </div>
    
    <div class="filtros">
        <select id="filtro-prioridade">
            <option value="">Todas as Prioridades</option>
            <option value="baixa">Baixa</option>
            <option value="media">Média</option>
            <option value="alta">Alta</option>
        </select>
        <select id="filtro-setor">
            <option value="">Todos os Setores</option>
            <?php
            $setores = array_unique(array_column($tarefas_array, 'setor'));
            foreach ($setores as $setor) {
                echo "<option value='$setor'>$setor</option>";
            }
            ?>
        </select>
    </div>
    
    <div class="kanban">
        <div class="coluna" data-status="a_fazer">
            <h2>A Fazer</h2>
            <?php foreach ($tarefas_array as $t) { if ($t['status'] == 'a_fazer') { ?>
                <div class="tarefa" data-prioridade="<?php echo $t['prioridade']; ?>" data-setor="<?php echo $t['setor']; ?>">
                    <p><strong><?php echo htmlspecialchars($t['descricao']); ?></strong></p>
                    <p>Setor: <?php echo htmlspecialchars($t['setor']); ?> | Prioridade: <?php echo htmlspecialchars($t['prioridade']); ?> | Usuário: <?php echo htmlspecialchars($t['usuario_nome']); ?></p>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                        <select name="status">
                            <option value="a_fazer" selected>A Fazer</option>
                            <option value="fazendo">Fazendo</option>
                            <option value="pronto">Pronto</option>
                        </select>
                        <button type="submit" name="update_status">Atualizar Status</button>
                    </form>
                    <a href="telas_carregamento/tela_tarefas.php?edit=<?php echo $t['id']; ?>"><button name="editar">Editar</button></a>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                        <button type="submit" name="delete" onclick="return confirm('Confirmar exclusão?')">Deletar</button>
                    </form>
                </div>
            <?php } } ?>
        </div>
        
        <div class="coluna" data-status="fazendo">
            <h2>Fazendo</h2>
            <?php foreach ($tarefas_array as $t) { if ($t['status'] == 'fazendo') { ?>
                <div class="tarefa" data-prioridade="<?php echo $t['prioridade']; ?>" data-setor="<?php echo $t['setor']; ?>">
                    <p><strong><?php echo htmlspecialchars($t['descricao']); ?></strong></p>
                    <p>Setor: <?php echo htmlspecialchars($t['setor']); ?> | Prioridade: <?php echo htmlspecialchars($t['prioridade']); ?> | Usuário: <?php echo htmlspecialchars($t['usuario_nome']); ?></p>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                        <select name="status">
                            <option value="a_fazer">A Fazer</option>
                            <option value="fazendo" selected>Fazendo</option>
                            <option value="pronto">Pronto</option>
                        </select>
                        <button type="submit" name="update_status">Atualizar Status</button>
                    </form>
                    <a href="telas_carregamento/tela_tarefas.php?edit=<?php echo $t['id']; ?>"><button name="editar">Editar</button></a>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                        <button type="submit" name="delete" onclick="return confirm('Confirmar exclusão?')">Deletar</button>
                    </form>
                </div>
            <?php } } ?>
        </div>
        
        <div class="coluna" data-status="pronto">
            <h2>Pronto</h2>
            <?php foreach ($tarefas_array as $t) { if ($t['status'] == 'pronto') { ?>
                <div class="tarefa" data-prioridade="<?php echo $t['prioridade']; ?>" data-setor="<?php echo $t['setor']; ?>">
                    <p><strong><?php echo htmlspecialchars($t['descricao']); ?></strong></p>
                    <p>Setor: <?php echo htmlspecialchars($t['setor']); ?> | Prioridade: <?php echo htmlspecialchars($t['prioridade']); ?> | Usuário: <?php echo htmlspecialchars($t['usuario_nome']); ?></p>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                        <select name="status">
                            <option value="a_fazer">A Fazer</option>
                            <option value="fazendo">Fazendo</option>
                            <option value="pronto" selected>Pronto</option>
                        </select>
                        <button type="submit" name="update_status">Atualizar Status</button>
                    </form>
                    <a href="telas_carregamento/tela_tarefas.php?edit=<?php echo $t['id']; ?>"><button name="editar">Editar</button></a>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                        <button type="submit" name="delete" onclick="return confirm('Confirmar exclusão?')">Deletar</button>
                    </form>
                </div>
            <?php } } ?>
        </div>
    </div>
    
    <script>
  
        document.getElementById('filtro-prioridade').addEventListener('change', filtrarTarefas);
        document.getElementById('filtro-setor').addEventListener('change', filtrarTarefas);
        
        function filtrarTarefas() {
            const prioridade = document.getElementById('filtro-prioridade').value;
            const setor = document.getElementById('filtro-setor').value;
            const tarefas = document.querySelectorAll('.tarefa');
            
            tarefas.forEach(tarefa => {
                const tarefaPrioridade = tarefa.getAttribute('data-prioridade');
                const tarefaSetor = tarefa.getAttribute('data-setor');
                
                const mostrarPrioridade = !prioridade || tarefaPrioridade === prioridade;
                const mostrarSetor = !setor || tarefaSetor === setor;
                
                tarefa.style.display = (mostrarPrioridade && mostrarSetor) ? 'block' : 'none';
            });
        }
    </script>
</body>
</html>