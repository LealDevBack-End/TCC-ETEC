<?php
include "auth.php";
include "db.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$id = (int) $_SESSION["usuario_id"];

// Dados do usuário
$stmt = $conn->prepare("SELECT nome, saldo, tipo_passe FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($nome, $saldo, $tipo_passe);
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

// Últimas 5 transações
$stmt3 = $conn->prepare("SELECT * FROM transacoes WHERE id_usuario=? ORDER BY data_transacao DESC LIMIT 5");
$stmt3->bind_param("i", $id);
$stmt3->execute();
$transacoes = $stmt3->get_result();
$stmt3->close();

// Dados para gráfico (últimas 7 transações)
$graficoDatas = [];
$graficoValores = [];
$stmtG = $conn->prepare("SELECT data_transacao, tipo, valor FROM transacoes WHERE id_usuario=? ORDER BY data_transacao DESC LIMIT 7");
$stmtG->bind_param("i", $id);
$stmtG->execute();
$resG = $stmtG->get_result();
while ($row = $resG->fetch_assoc()) {
    $graficoDatas[] = date("d/m", strtotime($row['data_transacao']));
    $graficoValores[] = $row['tipo']=='recarga' ? (float)$row['valor'] : -(float)$row['valor'];
}
$stmtG->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard • PasseJá</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
* { font-family: "Inter", sans-serif; }
body.dark { background: #0f0f0f !important; color: #fff !important; }

.sidebar, .card, .box { transition: all 0.3s; }
.sidebar.dark { background: #1b1b1b !important; border-color: #333 !important; }
.card.dark, .box.dark { background: #1c1c1c !important; }

.card, .box {
    background: #fff;
    border-radius: 1rem;
    padding: 1.5rem;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
}
.card h3, .box h2 { margin-bottom: 0.5rem; }

.grid > .card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
</style>
</head>

<body class="flex bg-gray-100 transition">

<!-- SIDEBAR -->
<aside class="sidebar w-64 bg-white border-r border-gray-200 h-screen p-6 flex flex-col transition">
    <h1 class="text-2xl font-bold text-blue-600 mb-6">PasseJá</h1>
    <nav class="flex flex-col gap-2 text-[15px]">
        <a href="index.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50"><i class="ri-home-5-line text-lg"></i> Início</a>
        <a href="qrcode.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50"><i class="ri-qr-code-line text-lg"></i> QR Code</a>
        <a href="extrato.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50"><i class="ri-file-list-3-line text-lg"></i> Extrato</a>
        <a href="recarga.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50"><i class="ri-bank-card-line text-lg"></i> Recarga</a>
        <a href="linhas.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50"><i class="ri-bus-line text-lg"></i> Linhas</a>
        <a href="perfil.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50"><i class="ri-user-3-line text-lg"></i> Perfil</a>
        <a href="notificacoes.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50"><i class="ri-notification-3-line text-lg"></i> Notificações</a>
        <a href="configuracao.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50"><i class="ri-settings-3-line text-lg"></i> Configurações</a>
    </nav>
    <div class="mt-auto bg-blue-50 rounded-xl p-4 text-blue-700 text-sm font-medium">
        <?= htmlspecialchars($nome) ?><br>
        <strong>Saldo: R$ <?= number_format($saldo, 2, ',', '.') ?></strong>
    </div>
</aside>

<!-- MAIN -->
<main class="flex-1 p-10 overflow-y-auto">
  
    <p class="text-3xl font-bold mb-2">Olá, <?= htmlspecialchars($nome) ?> 👋</p>

    <!-- CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="card">
            <h3 class="text-gray-500 text-sm">Saldo Atual</h3>
            <p class="text-2xl text-blue-600 font-bold">R$ <?= number_format($saldo, 2, ',', '.') ?></p>
            <p class="text-gray-400 text-sm mt-1">Passe: <?= htmlspecialchars($tipo_passe) ?></p>
        </div>
        <div class="card">
            <h3 class="text-gray-500 text-sm">Total Recargas</h3>
            <p class="text-2xl text-green-600 font-bold">R$ <?= number_format($totalRecargas, 2, ',', '.') ?></p>
        </div>
        <div class="card">
            <h3 class="text-gray-500 text-sm">Total Viagens</h3>
            <p class="text-2xl text-red-600 font-bold">R$ <?= number_format($totalViagens, 2, ',', '.') ?></p>
        </div>
        <div class="card">
            <h3 class="text-gray-500 text-sm">Alerta Saldo</h3>
            <p class="text-2xl <?= $saldo < 10 ? 'text-red-600' : 'text-green-600' ?> font-bold">
                <?= $saldo < 10 ? 'Saldo baixo!' : 'Saldo OK' ?>
            </p>
        </div>
    </div>

    <!-- BOTAO MOSTRAR/ESCONDER GRÁFICO -->
    <div class="mb-6">
        <button id="toggleGrafico" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
            Mostrar/Esconder Gráfico
        </button>
    </div>

    <!-- GRÁFICO PROFISSIONAL -->
    <div id="graficoContainer" class="card mb-10">
        <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
            <i class="ri-bar-chart-horizontal-line text-2xl text-blue-600"></i> Evolução de Transações
        </h2>
      <canvas id="graficoTransacoes" style="width:100%; height:400px;"></canvas>
    </div>

    <!-- ATALHOS -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <a href="qrcode.php" class="card flex flex-col items-center justify-center hover:scale-105 transition">
            <i class="ri-qr-scan-2-line text-4xl text-blue-600"></i>
            <span class="mt-2 font-semibold">QR Code</span>
        </a>
        <a href="recarga.php" class="card flex flex-col items-center justify-center hover:scale-105 transition">
            <i class="ri-money-dollar-circle-line text-4xl text-green-600"></i>
            <span class="mt-2 font-semibold">Recarga</span>
        </a>
        <a href="extrato.php" class="card flex flex-col items-center justify-center hover:scale-105 transition">
            <i class="ri-file-chart-line text-4xl text-purple-600"></i>
            <span class="mt-2 font-semibold">Extrato</span>
        </a>
        <a href="linhas.php" class="card flex flex-col items-center justify-center hover:scale-105 transition">
            <i class="ri-route-line text-4xl text-orange-600"></i>
            <span class="mt-2 font-semibold">Linhas</span>
        </a>
    </div>

    <!-- TRANSACOES RECENTES -->
    <div class="box p-6 rounded-xl shadow">
        <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
            <i class="ri-history-line text-2xl text-blue-600"></i> Transações Recentes
        </h2>
        <div class="flex flex-col divide-y divide-gray-200">
            <?php if ($transacoes->num_rows > 0): ?>
                <?php while ($t = $transacoes->fetch_assoc()): ?>
                    <div class="py-4 flex justify-between">
                        <div>
                            <span class="font-medium text-gray-700"><?= htmlspecialchars($t["descricao"]) ?></span><br>
                            <small class="text-gray-500"><?= date("d/m/Y H:i", strtotime($t["data_transacao"])) ?></small>
                        </div>
                        <div class="text-right">
                            <span class="font-bold <?= $t['tipo']=='viagem'?'text-red-600':'text-green-600' ?>">
                                <?= $t['tipo']=='recarga'?'+':'-' ?> R$ <?= number_format($t['valor'],2,',','.') ?>
                            </span><br>
                            <span class="text-xs bg-gray-800 text-white px-3 py-1 rounded-full"><?= strtoupper($t["tipo"]) ?></span>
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
    document.querySelectorAll(".card, .box").forEach(c => c.classList.add("dark"));
}

// Mostrar/Esconder gráfico
const graficoContainer = document.getElementById("graficoContainer");
document.getElementById("toggleGrafico").addEventListener("click", () => {
    graficoContainer.classList.toggle("hidden");
});

// Dados do gráfico
const ctx = document.getElementById('graficoTransacoes').getContext('2d');
const graficoDatas = <?= json_encode(array_reverse($graficoDatas)) ?>;
const graficoValores = <?= json_encode(array_reverse($graficoValores)) ?>;

// Gráfico Profissional
new Chart(ctx, {
    type: 'line',
    data: {
        labels: graficoDatas,
        datasets: [{
            label: 'R$',
            data: graficoValores,
            tension: 0.4,
            fill: true,
            backgroundColor: graficoValores.map(v => v >=0 ? 'rgba(22,163,74,0.2)' : 'rgba(220,38,38,0.2)'),
            borderColor: graficoValores.map(v => v >=0 ? '#16a34a' : '#dc2626'),
            borderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7,
            pointBackgroundColor: graficoValores.map(v => v >=0 ? '#16a34a' : '#dc2626'),
            pointHoverBackgroundColor: '#fff',
            pointHoverBorderWidth: 2
        }]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: { color: tema === "escuro" ? '#fff' : '#333', font: { size: 14, weight: '500' } }
            },
            tooltip: {
                enabled: true,
                backgroundColor: '#1e40af',
                titleColor: '#fff',
                bodyColor: '#fff',
                padding: 10,
                cornerRadius: 6,
                callbacks: {
                    label: function(context) {
                        let valor = context.raw;
                        return (valor >= 0 ? '+ ' : '- ') + 'R$ ' + Math.abs(valor).toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                    }
                }
            }
        },
        scales: {
            x: { grid: { display: false }, ticks: { color: tema === "escuro" ? '#fff' : '#555' } },
            y: {
                grid: { color: tema === "escuro" ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.05)' },
                ticks: {
                    color: tema === "escuro" ? '#fff' : '#555',
                    callback: function(value) { return 'R$ ' + value.toLocaleString('pt-BR', { minimumFractionDigits: 2 }); }
                }
            }
        }
    }
});
</script>

</body>
</html>
