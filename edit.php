<?php
/**
 * Inclui o arquivo de conexão com o banco de dados.
 */
require __DIR__ . "/connect.php";

/**
 * Captura o parâmetro "id" enviado pela URL
 */
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) { die("Erro: ID Ausente."); }

$pdo = Connect::getInstance();
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
$stmt->execute([":id" => $id]);
$user = $stmt->fetch();

if (!$user) { die("Registro inexistente."); }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar | SGA Aero</title>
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
    <main class="aero-wrapper" style=" max-width: 500px; display: flex; align-items: center; min-height: 80vh;">
        <section class="glass-card edit-container" style="width: 400px;>
            <div class="card-header">
                <h2>Atualizar Perfil</h2>
            </div>
            <form action="update.php" method="post" class="aero-form">
                <input type="hidden" name="id" value="<?= $user["id"] ?>">

                <div class="input-container">
                    <label>Nome</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($user["name"]) ?>" required>
                </div>

                <div class="input-container">
                    <label>E-mail</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user["email"]) ?>" required>
                </div>

                <div class="input-container">
                    <label>Curso</label>
                    <input type="text" name="document" value="<?= htmlspecialchars($user["document"]) ?>" required>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn-aero-primary">Salvar</button>
                    <a href="index.php" class="btn-aero-outline">Voltar</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>