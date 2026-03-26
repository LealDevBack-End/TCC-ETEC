<?php
include "auth.php";
include "db.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$id = (int) $_SESSION["usuario_id"];

// Dados
$stmt = $conn->prepare("SELECT nome, email, cpf, saldo FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($nome, $email, $cpf, $saldo);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Perfil - PasseJá</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- FONT / ICONS / TAILWIND -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    * { font-family: "Inter", sans-serif; }
    body.dark { background: #0f0f0f; color: #fff; }

    .sidebar.dark { background: #1b1b1b; border-color: #333; }
    .card.dark, .box.dark { background: #1c1c1c !important; }
</style>
</head>

<body class="flex bg-gray-100 transition">

<!-- SIDEBAR -->
<aside class="sidebar w-64 bg-white border-r border-gray-200 h-screen p-6 flex flex-col transition">

    <h1 class="text-2xl font-bold text-blue-600 mb-6">PasseJá</h1>

    <nav class="flex flex-col gap-2 text-[15px]">
        <a href="index.php" class="flex items-center gap-3 px-4 py-2 hover:bg-blue-50 rounded">
            <i class="ri-home-5-line text-lg"></i> Início
        </a>
        <a href="qrcode.php" class="flex items-center gap-3 px-4 py-2 hover:bg-blue-50 rounded">
            <i class="ri-qr-code-line text-lg"></i> QR Code
        </a>
        <a href="extrato.php" class="flex items-center gap-3 px-4 py-2 hover:bg-blue-50 rounded">
            <i class="ri-file-list-3-line text-lg"></i> Extrato
        </a>
        <a href="recarga.php" class="flex items-center gap-3 px-4 py-2 hover:bg-blue-50 rounded">
            <i class="ri-bank-card-line text-lg"></i> Recarga
        </a>
        <a href="linhas.php" class="flex items-center gap-3 px-4 py-2 hover:bg-blue-50 rounded">
            <i class="ri-bus-line text-lg"></i> Linhas
        </a>
        <a href="perfil.php" class="flex items-center gap-3 px-4 py-2 bg-blue-100 text-blue-700 rounded font-semibold">
            <i class="ri-user-3-line text-lg"></i> Perfil
        </a>
        <a href="notificacoes.php" class="flex items-center gap-3 px-4 py-2 hover:bg-blue-50 rounded">
            <i class="ri-notification-3-line text-lg"></i> Notificações
        </a>
        <a href="configuracao.php" class="flex items-center gap-3 px-4 py-2 hover:bg-blue-50 rounded">
            <i class="ri-settings-3-line text-lg"></i> Configurações
        </a>
    </nav>

    <div class="mt-auto bg-blue-50 rounded-xl p-4 text-blue-700 text-sm font-medium">
        <?= htmlspecialchars($nome); ?><br>
        <strong>Saldo: R$ <?= number_format($saldo, 2, ',', '.'); ?></strong>
    </div>
</aside>

<!-- MAIN -->
<main class="flex-1 p-10 overflow-y-auto">

    <h1 class="text-3xl font-bold mb-6 flex items-center gap-3">
        <i class="ri-user-settings-line text-4xl text-blue-600"></i>
        Seu Perfil
    </h1>

    <!-- CARD PRINCIPAL -->
    <div class="card bg-white p-8 rounded-xl shadow transition max-w-2xl">

        <h2 class="text-2xl font-semibold mb-6 flex items-center gap-2">
            <i class="ri-id-card-line text-3xl text-blue-600"></i>
            Informações da Conta
        </h2>

        <div class="space-y-5 text-[16px]">

            <div>
                <p class="text-gray-500 font-medium">Nome</p>
                <p class="font-semibold text-gray-800 dark:text-white"><?= htmlspecialchars($nome) ?></p>
            </div>

            <div>
                <p class="text-gray-500 font-medium">E-mail</p>
                <p class="font-semibold text-gray-800 dark:text-white"><?= htmlspecialchars($email) ?></p>
            </div>

            <div>
                <p class="text-gray-500 font-medium">CPF</p>
                <p class="font-semibold text-gray-800 dark:text-white"><?= htmlspecialchars($cpf) ?></p>
            </div>

            <div>
                <p class="text-gray-500 font-medium">Saldo Atual</p>
                <p class="font-bold text-blue-600 text-xl">
                    R$ <?= number_format($saldo, 2, ',', '.') ?>
                </p>
            </div>

        </div>

        <!-- BOTÕES -->
        <div class="mt-8 flex flex-col gap-3">
            <a href="configuracao.php" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg text-center font-semibold flex items-center justify-center gap-2">
                <i class="ri-edit-box-line text-xl"></i> Editar Perfil
            </a>

            <a href="logout.php" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-3 rounded-lg text-center font-semibold flex items-center justify-center gap-2">
                <i class="ri-logout-box-r-line text-xl"></i> Sair da Conta
            </a>
        </div>

    </div>

</main>

<script>
    // Tema Escuro
    const tema = "<?= $_SESSION['tema'] ?? 'claro' ?>";
    if (tema === "escuro") {
        document.body.classList.add("dark");
        document.querySelector(".sidebar").classList.add("dark");
        document.querySelectorAll(".card").forEach(c => c.classList.add("dark"));
        document.querySelectorAll(".box").forEach(c => c.classList.add("dark"));
    }
</script>

</body>
</html>
.