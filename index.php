<?php

/**
 * Inclui o arquivo de conexão com o banco de dados.
 *
 * __DIR__ retorna o diretório atual do arquivo,
 * o que evita problemas de caminho relativo.
 */
require __DIR__ . "/connect.php";

/**
 * Obtém a instância da conexão com o banco.
 * Esse método foi definido na classe Connect.
 */
$pdo = Connect::getInstance();

/**
 * Executa uma consulta SQL para buscar todos os usuários
 * da tabela "users", ordenando pelo campo "id" em ordem crescente.
 *
 * query() é usado quando não há parâmetros dinâmicos.
 */
$stmt = $pdo->query("SELECT * FROM users ORDER BY id ASC");

/**
 * fetchAll() busca todos os registros retornados pela consulta
 * e os armazena em um array.
 */
$users = $stmt->fetchAll();

date_default_timezone_set('America/Sao_Paulo');

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGA | Aero Glass Edition</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<!-- THREE.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>

<!-- VANTA FOG -->
<script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.fog.min.js"></script>

<script>
window.addEventListener("DOMContentLoaded", () => {
    VANTA.FOG({
        el: "#vanta-bg",
        mouseControls: true,
        touchControls: true,
        gyroControls: false,
        minHeight: 200.00,
        minWidth: 200.00,
        highlightColor: 0xc1e3e8,
        midtoneColor: 0x98ff,
        lowlightColor: 0x2d00ff,
        baseColor: 0xffebeb,
        blurFactor: 0.89,
        speed: 1,
        zoom: 1
    });
});
</script>
<body class="aero-theme">

    <div id="vanta-bg"></div>

    <div class="background-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
    </div>

    <main class="aero-wrapper">
        <header class="aero-header">
            <div class="brand">
                <i class="fas fa-layer-group"></i>
                <h1>Cadastro <span>Colaboradores</span></h1>
            </div>
            <div class="clock-display"><?= date("H:i") ?></div>
        </header>

        <div class="aero-grid">
            <section class="glass-card form-section">
                <div class="card-header">
                    <h2>Registrar Aluno</h2>
                </div>

                <form action="store.php" method="post" class="aero-form">
                    <div class="input-container">
                        <label>Nome Completo:</label>
                        <input type="text" name="name" placeholder="Digite o nome..." required>
                    </div>

                    <div class="input-container">
                        <label>E-mail:</label>
                        <input type="email" name="email" placeholder="email@exemplo.com" required>
                    </div>

                    <div class="input-container">
                        <label>Função:</label>
                        <input type="text" name="document" placeholder="Ex: Professor(a)" required>
                    </div>

                    <button type="submit" class="btn-aero-primary">
                        Confirmar Cadastro <i class="fas fa-arrow-right"></i>
                    </button>
                </form>
            </section>

            <section class="glass-card table-section">
                <div class="card-header">
                    <h2>Base de Dados</h2>
                </div>

                <div class="table-scroll">
                    <table class="aero-table">
                        <thead>
                            <tr>
                                <th>#ID</th>
                                <th>Identificação</th>
                                <th>Contato</th>
                                <th>Função</th>
                                <th>Status</th>
                                <th>Opções</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($users as $user) : ?>
                            <tr>
                                <td><span class="aero-id"><?= $user["id"] ?></span></td>
                                <td class="strong"><?= $user["name"] ?></td>
                                <td><?= $user["email"] ?></td>
                                <td><?= $user["document"] ?></td>
                                <td>
                                    <div class="aero-date">
                                        <i class="far fa-calendar-alt"></i>
                                        <?= date("d/m/Y", strtotime($user["created_at"])) ?>
                                    </div>
                                </td>
                                <td class="actions">
                                    <a href="edit.php?id=<?= $user["id"] ?>" class="aero-action edit" title="Editar">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a href="delete.php?id=<?= $user["id"] ?>" 
                                       onclick="return confirm('Excluir este registro?')" 
                                       class="aero-action delete" title="Excluir">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="aero-footer">
                    <p>Sincronizados: <strong><?= count($users) ?></strong> entradas</p>
                </div>
            </section>
        </div>
    </main>
</body>
</html>