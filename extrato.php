<?php
include "auth.php";
include "db.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$id = (int) $_SESSION["usuario_id"];

// Dados do usuário
$stmt = $conn->prepare("SELECT nome, saldo FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($nome, $saldo);
$stmt->fetch();
$stmt->close();

// Totais
$totalRecargas = 0;
$totalViagens = 0;
$stmt2 = $conn->prepare("SELECT tipo, SUM(valor) AS total FROM transacoes WHERE id_usuario=? GROUP BY tipo");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$res = $stmt2->get_result();
while ($row = $res->fetch_assoc()) {
    if ($row['tipo'] == 'recarga') $totalRecargas = $row['total'];
    if ($row['tipo'] == 'viagem')  $totalViagens = $row['total'];
}
$stmt2->close();

// Lista de transações
$stmt3 = $conn->prepare("SELECT * FROM transacoes WHERE id_usuario=? ORDER BY data_transacao DESC");
$stmt3->bind_param("i", $id);
$stmt3->execute();
$transacoes = $stmt3->get_result();
$stmt3->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Extrato - PasseJá</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    * { font-family: "Inter", sans-serif; }
    body.dark { background: #0f0f0f !important; color: #fff !important; }

    .sidebar.dark { background: #1b1b1b !important; border-color: #333 !important; }
    .card.dark { background: #1c1c1c !important; }
    .box.dark { background: #1c1c1c !important; }
</style>
</head>

<body class="flex bg-gray-100 transition">

<!-- SIDEBAR -->
<aside class="sidebar w-64 bg-white border-r border-gray-200 h-screen p-6 flex flex-col transition">
    <h1 class="text-2xl font-bold text-blue-600 mb-6">PasseJá</h1>

    <nav class="flex flex-col gap-2 text-[15px]">
        <a href="index.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-home-5-line text-lg"></i> Início
        </a>
        <a href="qrcode.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-qr-code-line text-lg"></i> QR Code
        </a>
        <a href="extrato.php" class="flex items-center gap-3 px-4 py-2 bg-blue-100 text-blue-700 rounded font-semibold">
            <i class="ri-file-list-3-line text-lg"></i> Extrato
        </a>
        <a href="recarga.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-bank-card-line text-lg"></i> Recarga
        </a>
        <a href="linhas.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-bus-line text-lg"></i> Linhas
        </a>
        <a href="perfil.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-user-3-line text-lg"></i> Perfil
        </a>
        <a href="notificacoes.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-notification-3-line text-lg"></i> Notificações
        </a>
        <a href="configuracao.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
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

    <h1 class="text-3xl font-bold mb-6">📄 Extrato</h1>

    <!-- CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="card bg-white p-6 rounded-xl shadow transition">
            <h3 class="text-gray-500 text-sm">Total em Recargas</h3>
            <p class="text-2xl text-green-600 font-bold">
                R$ <?= number_format($totalRecargas, 2, ',', '.'); ?>
            </p>
        </div>

        <div class="card bg-white p-6 rounded-xl shadow transition">
            <h3 class="text-gray-500 text-sm">Total em Viagens</h3>
            <p class="text-2xl text-red-600 font-bold">
                R$ <?= number_format($totalViagens, 2, ',', '.'); ?>
            </p>
        </div>

        <div class="card bg-white p-6 rounded-xl shadow transition">
            <h3 class="text-gray-500 text-sm">Saldo Atual</h3>
            <p class="text-2xl text-blue-600 font-bold">
                R$ <?= number_format($saldo, 2, ',', '.'); ?>
            </p>
        </div>

    </div>

    <!-- LISTA DE TRANSAÇÕES -->
    <div class="box bg-white mt-10 p-6 rounded-xl shadow transition">

        <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
            <i class="ri-bar-chart-horizontal-line text-2xl text-blue-600"></i> Transações
        </h2>

        <div class="flex flex-col divide-y divide-gray-200">

            <?php if ($transacoes->num_rows > 0): ?>
                <?php while ($t = $transacoes->fetch_assoc()): ?>
                    
                    <div class="py-4 flex justify-between">
                        
                        <div>
                            <span class="font-medium text-gray-700"><?= htmlspecialchars($t["descricao"]) ?></span><br>
                            <small class="text-gray-500">
                                <?= date("d/m/Y H:i", strtotime($t["data_transacao"])) ?>
                            </small>
                        </div>

                        <div class="text-right">
                            <span class="font-bold 
                                <?= $t['tipo'] == 'viagem' ? 'text-red-600' : 'text-green-600' ?>">
                                <?= $t['tipo'] == 'recarga' ? "+" : "-" ?> 
                                R$ <?= number_format($t['valor'], 2, ',', '.'); ?>
                            </span><br>

                            <span class="text-xs bg-gray-800 text-white px-3 py-1 rounded-full">
                                <?= strtoupper($t["tipo"]) ?>
                            </span>
                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>
                <p class="text-gray-500 py-4 text-center">Nenhuma transação encontrada.</p>
            <?php endif; ?>

        </div>
    </div>

</main>

<script>
    // Tema escuro
    const tema = "<?= $_SESSION['tema'] ?? 'claro' ?>";
    if (tema === "escuro") {
        document.body.classList.add("dark");
        document.querySelector(".sidebar").classList.add("dark");
        document.querySelectorAll(".card").forEach(c => c.classList.add("dark"));
        document.querySelector(".box").classList.add("dark");
    }
</script>

</body>
</html>
