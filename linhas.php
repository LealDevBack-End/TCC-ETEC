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
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Linhas - PasseJá</title>

<!-- FONT / ICONS / TAILWIND -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<style>
    /* Estilos do layout base (Tailwind) */
    * { font-family: "Inter", sans-serif; }
    body.dark { background: #0f0f0f !important; color: #fff !important; }

    .sidebar.dark { background: #1b1b1b !important; border-color: #333 !important; }
    .card.dark { background: #1c1c1c !important; }
    .box.dark { background: #1c1c1c !important; }

    /* Estilos adaptados do linhas.html */
    .search-card {
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      margin-bottom: 30px;
    }

    .results-card {
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      overflow: hidden;
    }

    .results-header {
      background: #eff6ff; /* blue-50 */
      padding: 16px 24px;
      border-bottom: 2px solid #dbeafe; /* blue-100 */
    }

    .linha-item {
      border-bottom: 1px solid #dbeafe; /* blue-100 */
      background 0.2s;
    }

    .linha-item:last-child {
      border-bottom: none;
    }

    .linha-item:hover {
      background: #eff6ff; /* blue-50 */
    }

    .linha-header {
      padding: 20px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      cursor: pointer;
      user-select: none;
    }

    .linha-numero {
      display: inline-block;
      background: #1f2937; /* gray-800 */
      color: white;
      padding: 6px 16px;
      border-radius: 6px;
      font-weight: 700;
      font-size: 18px;
      margin-bottom: 8px;
    }

    .linha-rota {
      font-size: 13px;
      color: #4b5563; /* gray-600 */
      margin-top: 4px;
    }

    .btn-toggle {
      padding: 10px 24px;
      background: #2563eb; /* blue-600 */
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      font-size: 13px;
      cursor: pointer;
      transition: all 0.2s;
      font-family: 'Inter', sans-serif;
    }

    .btn-toggle:hover {
      background: #1d4ed8; /* blue-700 */
    }

    .btn-toggle.active {
      background: #4b5563; /* gray-600 */
    }

    .linha-details {
      display: none;
      padding: 0 24px 24px 24px;
      background: #fafafa;
    }

    .linha-details.show {
      display: block;
    }

    .details-section {
      margin-bottom: 20px;
    }

    .details-value {
      font-size: 14px;
      color: #4b5563; /* gray-600 */
      padding: 8px 12px;
      background: white;
      border-radius: 4px;
      border-left: 3px solid #2563eb; /* blue-600 */
    }

    .horarios-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
      gap: 10px;
      margin-top: 10px;
    }

    .horario-item {
      padding: 10px;
      background: white;
      border: 1px solid #dbeafe; /* blue-100 */
      border-radius: 4px;
      text-align: center;
      font-weight: 600;
      font-size: 14px;
      color: #1f2937; /* gray-800 */
    }

    /* Responsivo */
    @media (max-width: 768px) {
      .linha-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
      }

      .btn-toggle {
        width: 100%;
      }

      .search-form {
        flex-direction: column;
      }

      .search-input {
        width: 100%;
      }

      .btn-search {
        width: 100%;
      }

      .horarios-grid {
        grid-template-columns: repeat(auto-fill, minmax(60px, 1fr));
      }
    }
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
        <a href="extrato.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-file-list-3-line text-lg"></i> Extrato
        </a>
        <a href="recarga.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-bank-card-line text-lg"></i> Recarga
        </a>
        <a href="linhas.php" class="flex items-center gap-3 px-4 py-2 bg-blue-100 text-blue-700 rounded font-semibold">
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

<!-- MAIN CONTENT -->
<main class="flex-1 p-10 overflow-y-auto">

    <h1 class="text-3xl font-bold mb-6 flex items-center gap-3">
        <i class="ri-bus-line text-4xl text-blue-600"></i>
        Itinerários e Tarifas
    </h1>

    <!-- Card de busca -->
    <div class="search-card box">
      <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-white">Pelo número da linha</h2>
      <div class="search-form flex gap-3 flex-wrap">
        <input 
          type="text" 
          id="searchInput" 
          class="search-input flex-1 min-w-[250px] p-3 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" 
          placeholder="Informe o número da linha (sem pontos, traços ou letras)"
        />
        <button class="btn-search bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold text-sm transition" onclick="buscarLinha()">Enviar</button>
      </div>
    </div>

    <!-- Card de resultados -->
    <div class="results-card box mt-6">
      <div class="results-header">
        <div class="results-count text-sm text-gray-600 font-medium" id="resultsCount">Exibindo todas as linhas disponíveis</div>
      </div>

      <div id="linhasList">
        <!-- As linhas serão inseridas aqui pelo JavaScript -->
      </div>

      <div id="emptyMessage" class="empty-message text-center p-16 text-gray-500" style="display: none;">
        <div class="text-4xl mb-4">🔍</div>
        <div class="text-base font-medium">Nenhuma linha encontrada para esta busca.</div>
      </div>
    </div>

</main>

<script>
    // Tema escuro
    const tema = "<?= $_SESSION['tema'] ?? 'claro' ?>";
    if (tema === "escuro") {
        document.body.classList.add("dark");
        document.querySelector(".sidebar").classList.add("dark");
        document.querySelectorAll(".box").forEach(c => c.classList.add("dark"));
    }
</script>

<script>
    // Dados das linhas
    const linhas = [
      {
        numero: "691",
        nome: "Monte Mor ↔ Campinas",
        origem: "Terminal Monte Mor",
        destino: "Terminal Metropolitano Campinas",
        empresa: "Viação Monte Mor",
        tarifa: "R$ 8,50",
        horarios: ["05:00", "05:30", "06:00", "06:30", "07:00", "08:00", "09:30", "11:00", "12:30", "14:00", "16:00", "17:30", "19:00", "20:30"],
        lotacao: [60, 75, 90, 95, 85, 60, 40, 30, 45, 65, 80, 95, 70, 50],
        tempoViagemMinutos: 75
      },
      {
        numero: "644",
        nome: "Monte Mor ↔ Hortolândia",
        origem: "Terminal Central Monte Mor",
        destino: "Terminal Hortolândia",
        empresa: "Viação Monte Mor",
        tarifa: "R$ 7,20",
        horarios: ["04:45", "05:15", "05:45", "06:15", "07:00", "08:30", "10:00", "11:30", "13:00", "14:30", "16:00", "17:00", "18:00", "19:30"],
        lotacao: [55, 70, 85, 90, 80, 55, 35, 25, 40, 60, 75, 90, 85, 65],
        tempoViagemMinutos: 60
      },
      {
        numero: "722",
        nome: "Campinas ↔ Hortolândia",
        origem: "Terminal Metropolitano Campinas",
        destino: "Terminal Hortolândia",
        empresa: "Viação Campinas",
        tarifa: "R$ 6,80",
        horarios: ["05:15", "05:45", "06:15", "06:45", "07:30", "09:00", "11:00", "13:00", "15:00", "17:00", "18:30", "20:00", "21:30"],
        lotacao: [65, 80, 95, 90, 75, 50, 30, 40, 55, 85, 95, 70, 45],
        tempoViagemMinutos: 45
      },
      {
        numero: "331",
        nome: "Monte Mor ↔ Paulínia",
        origem: "Terminal Monte Mor",
        destino: "Terminal Paulínia",
        empresa: "Viação Monte Mor",
        tarifa: "R$ 9,00",
        horarios: ["05:20", "06:00", "06:40", "07:20", "09:00", "11:00", "13:00", "15:00", "17:00", "18:30", "20:00"],
        lotacao: [70, 85, 90, 80, 55, 35, 45, 60, 90, 80, 50],
        tempoViagemMinutos: 90
      },
      {
        numero: "709",
        nome: "Monte Mor ↔ Campinas (Via Terminal)",
        origem: "Terminal Rodoviário de Monte Mor",
        destino: "Terminal Metropolitano Campinas",
        empresa: "Bus +",
        tarifa: "R$ 6,90",
        horarios: ["05:30", "06:00", "06:30", "07:00", "08:30", "10:00", "12:00", "14:00", "16:00", "17:30", "19:00", "20:30"],
        lotacao: [60, 75, 90, 85, 60, 40, 50, 65, 80, 95, 70, 50],
        tempoViagemMinutos: 80
      },
      {
        numero: "708",
        nome: "Monte Mor ↔ Campinas (Via Sumaré)",
        origem: "Terminal Rodoviário Monte Mor",
        destino: "Terminal Metropolitano Campinas",
        empresa: "Bus +",
        tarifa: "R$ 6,40",
        horarios: ["05:10", "05:40", "06:10", "06:40", "07:40", "09:40", "11:40", "13:40", "15:40", "17:10", "18:40", "20:10"],
        lotacao: [55, 70, 85, 90, 75, 50, 35, 45, 60, 90, 85, 65],
        tempoViagemMinutos: 70
      },
      {
        numero: "674",
        nome: "Vinhedo ↔ Campinas",
        origem: "Vinhedo (Capela)",
        destino: "Terminal Metropolitano Campinas",
        empresa: "Rápido Luxo Campinas",
        tarifa: "R$ 4,90",
        horarios: ["06:00", "06:30", "07:00", "07:30", "09:00", "11:00", "13:00", "15:00", "17:00", "18:30", "20:00"],
        lotacao: [65, 80, 95, 90, 70, 45, 30, 40, 75, 95, 60],
        tempoViagemMinutos: 55
      },
      {
        numero: "642",
        nome: "Americana ↔ Campinas (Via Unicamp)",
        origem: "Terminal Rodoviário Americana",
        destino: "Campinas (Unicamp)",
        empresa: "Viação Americana",
        tarifa: "R$ 15,20",
        horarios: ["05:45", "06:15", "06:45", "07:15", "08:45", "10:15", "12:15", "14:15", "16:15", "17:45", "19:15", "20:45"],
        lotacao: [70, 85, 90, 80, 55, 35, 45, 60, 90, 80, 50, 30],
        tempoViagemMinutos: 100
      }
    ];

    let linhasFiltradas = [...linhas];

    // Função para calcular a diferença em minutos entre dois horários (HH:MM)
    function timeDiffInMinutes(time1, time2) {
      const [h1, m1] = time1.split(':').map(Number);
      const [h2, m2] = time2.split(':').map(Number);
      return Math.abs((h1 * 60 + m1) - (h2 * 60 + m2));
    }

    // Função para calcular o tempo restante para o próximo ônibus
    function getTimeUntilNextBus(horarios) {
      const now = new Date();
      const currentMinutes = now.getHours() * 60 + now.getMinutes();
      
      let nextDepartureMinutes = Infinity;
      let nextDepartureTime = null;

      for (const horario of horarios) {
        const [h, m] = horario.split(':').map(Number);
        const departureMinutes = h * 60 + m;

        if (departureMinutes > currentMinutes) {
          if (departureMinutes < nextDepartureMinutes) {
            nextDepartureMinutes = departureMinutes;
            nextDepartureTime = horario;
          }
        }
      }

      if (nextDepartureTime) {
        const diffMinutes = nextDepartureMinutes - currentMinutes;
        
        if (diffMinutes < 60) {
          return `<span class="text-green-600 font-bold">Próximo em ${diffMinutes} min</span>`;
        } else {
          const hours = Math.floor(diffMinutes / 60);
          const minutes = diffMinutes % 60;
          return `<span class="text-green-600 font-bold">Próximo em ${hours}h ${minutes}min</span>`;
        }
      } else {
        // Se não houver mais horários hoje, retorna o primeiro horário de amanhã
        if (horarios.length > 0) {
            const [h, m] = horarios[0].split(':').map(Number);
            const firstDepartureMinutes = h * 60 + m;
            // Diferença até o final do dia + o primeiro horário de amanhã
            const diffMinutes = (24 * 60 - currentMinutes) + firstDepartureMinutes;
            const hours = Math.floor(diffMinutes / 60);
            const minutes = diffMinutes % 60;
            return `<span class="text-yellow-600 font-bold">Próximo amanhã às ${horarios[0]}</span>`;
        }
        return '<span class="text-gray-500">Sem mais horários hoje</span>';
      }
    }

    // Função para sugerir linhas alternativas
    function getSugestoes(linhaAtual) {
      const sugestoes = [];
      const lotacaoMaxima = 75; // Limite para considerar lotado
      const lotacaoMinima = 40; // Limite para considerar baixa lotação
      const intervaloMinutos = 30; // Intervalo de tempo para buscar alternativas

      // 1. Identificar horários de pico na linha atual
      linhaAtual.horarios.forEach((horarioPico, index) => {
        if (linhaAtual.lotacao[index] > lotacaoMaxima) {
          // 2. Buscar alternativas nas outras linhas
          linhas.forEach(linhaAlternativa => {
            if (linhaAlternativa.numero !== linhaAtual.numero) {
              linhaAlternativa.horarios.forEach((horarioAlternativo, altIndex) => {
                const lotacaoAlt = linhaAlternativa.lotacao[altIndex];
                const diff = timeDiffInMinutes(horarioPico, horarioAlternativo);

                // Critérios: Lotação baixa E horário próximo E mesma origem/destino
                if (lotacaoAlt < lotacaoMinima && diff <= intervaloMinutos) {
                  // Verifica se a linha alternativa compartilha origem ou destino
                  const mesmaOrigem = linhaAlternativa.origem === linhaAtual.origem;
                  const mesmoDestino = linhaAlternativa.destino === linhaAtual.destino;

                  if (mesmaOrigem || mesmoDestino) {
                    sugestoes.push({
                      linha: linhaAlternativa.numero,
                      nome: linhaAlternativa.nome,
                      horarioPico: horarioPico,
                      horarioAlternativo: horarioAlternativo,
                      lotacaoAlt: lotacaoAlt,
                      origem: linhaAlternativa.origem,
                      destino: linhaAlternativa.destino,
                      tempoViagemMinutos: linhaAlternativa.tempoViagemMinutos // Adiciona o tempo de viagem
                    });
                  }
                }
              });
            }
          });
        }
      });

      // Remove duplicatas e agrupa por horário de pico
      const sugestoesAgrupadas = sugestoes.reduce((acc, sug) => {
        if (!acc[sug.horarioPico]) {
          acc[sug.horarioPico] = [];
        }
        // Evita sugestões duplicadas para a mesma linha no mesmo horário de pico
        if (!acc[sug.horarioPico].some(item => item.linha === sug.linha)) {
          acc[sug.horarioPico].push(sug);
        }
        return acc;
      }, {});

      // Ordenar as sugestões dentro de cada grupo pelo menor tempo de viagem
      Object.keys(sugestoesAgrupadas).forEach(horarioPico => {
        sugestoesAgrupadas[horarioPico].sort((a, b) => a.tempoViagemMinutos - b.tempoViagemMinutos);
      });

      return sugestoesAgrupadas;
    }

    // Renderizar linhas
    function renderLinhas(lista) {
      const container = document.getElementById('linhasList');
      const emptyMessage = document.getElementById('emptyMessage');
      const resultsCount = document.getElementById('resultsCount');

      container.innerHTML = '';

      if (lista.length === 0) {
        emptyMessage.style.display = 'block';
        resultsCount.textContent = 'Nenhuma linha encontrada';
        return;
      }

      emptyMessage.style.display = 'none';
      resultsCount.textContent = `Exibindo ${lista.length} linha${lista.length > 1 ? 's' : ''} disponível${lista.length > 1 ? 'is' : ''}`;

      lista.forEach((linha, index) => {
        const sugestoes = getSugestoes(linha);
        let sugestoesHTML = '';

        if (Object.keys(sugestoes).length > 0) {
          sugestoesHTML = `
            <div class="details-section">
              <div class="details-label text-sm font-semibold text-blue-600 uppercase tracking-wider mb-2">Sugestões de Linhas Alternativas (Horários de Pico)</div>
              <div class="sugestoes-container bg-red-50 border border-red-300 p-4 rounded-lg">
                <p class="text-sm text-red-700 font-semibold mb-3">Para evitar a lotação, considere as seguintes alternativas:</p>
                ${Object.keys(sugestoes).map(horarioPico => `
                  <div class="mb-3 pb-2 border-b border-red-200 last:border-b-0">
                    <p class="font-bold text-gray-800 dark:text-white">Horário de Pico (${horarioPico}):</p>
                    <ul class="list-none p-0 mt-1 space-y-1">
                      ${sugestoes[horarioPico].map(sug => `
                        <li class="text-sm text-gray-700 dark:text-gray-300">
                          <span class="font-semibold text-gray-800 dark:text-white">Linha ${sug.linha}</span> (${sug.nome})
                          às <span class="text-green-600 font-bold">${sug.horarioAlternativo}</span> (Lotação: ${sug.lotacaoAlt}%)
                          - <span class="font-bold text-blue-600">${sug.tempoViagemMinutos} min</span>
                        </li>
                      `).join('')}
                    </ul>
                  </div>
                `).join('')}
              </div>
            </div>
          `;
        }

        const linhaDiv = document.createElement('div');
        linhaDiv.className = 'linha-item';
        linhaDiv.innerHTML = `
          <div class="linha-header" onclick="toggleDetails(${index})">
            <div class="linha-info">
              <div class="linha-numero">${linha.numero}</div>
              <div class="text-base text-gray-700 font-medium mt-1">${linha.nome}</div>
              <div class="linha-rota">${linha.origem} → ${linha.destino}</div>
              <div class="mt-2">${getTimeUntilNextBus(linha.horarios)}</div>
            </div>
            <button class="btn-toggle" id="btn-${index}">Ver detalhes</button>
          </div>
          <div class="linha-details" id="details-${index}">
            ${sugestoesHTML}
            <div class="details-section">
              <div class="details-label text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Origem</div>
              <div class="details-value">${linha.origem}</div>
            </div>
            <div class="details-section">
              <div class="details-label text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Destino</div>
              <div class="details-value">${linha.destino}</div>
            </div>
            <div class="details-section">
              <div class="details-label text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Empresa Operadora</div>
              <div class="details-value">${linha.empresa}</div>
            </div>
            <div class="details-section">
              <div class="details-label text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Tarifa</div>
              <div class="details-value">${linha.tarifa}</div>
            </div>
            <div class="details-section">
              <div class="details-label text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Tempo de Viagem Estimado</div>
              <div class="details-value">${linha.tempoViagemMinutos} minutos</div>
            </div>
            <div class="details-section">
              <div class="details-label text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Horários de Partida</div>
              <div class="horarios-grid">
                ${linha.horarios.map(h => `<div class="horario-item">${h}</div>`).join('')}
              </div>
            </div>
            
            <div class="details-section">
              <div class="details-label text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">Lotação Estimada por Horário (%)</div>
              <div class="chart-container w-full h-64 mt-2 p-4 bg-white rounded-lg shadow-sm">
                <canvas id="chart-${linha.numero}"></canvas>
              </div>
            </div>
          </div>
        `;
        container.appendChild(linhaDiv);
        
        // Renderiza o gráfico Chart.js
        renderChart(linha);
      });
    }

    // Função para determinar a cor da barra (verde para baixa, vermelho para alta)
    function getBarColor(value) {
      const r = Math.min(255, Math.floor(255 * (value / 100)));
      const g = Math.min(255, Math.floor(255 * (1 - (value / 100))));
      return `rgb(${r}, ${g}, 0)`;
    }

    // Função para renderizar o gráfico Chart.js
    function renderChart(linha) {
      const ctx = document.getElementById(`chart-${linha.numero}`).getContext('2d');
      
      const backgroundColors = linha.lotacao.map(l => {
        if (l < 40) return 'rgba(75, 192, 192, 0.8)'; // Verde (Baixa)
        if (l < 75) return 'rgba(255, 206, 86, 0.8)'; // Amarelo (Média)
        return 'rgba(255, 99, 132, 0.8)'; // Vermelho (Alta)
      });

      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: linha.horarios,
          datasets: [{
            label: 'Lotação Estimada (%)',
            data: linha.lotacao,
            backgroundColor: backgroundColors,
            borderColor: backgroundColors.map(c => c.replace('0.8', '1')),
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            },
            title: {
              display: true,
              text: 'Lotação Estimada por Horário',
              font: {
                size: 14,
                family: 'Inter'
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              max: 100,
              title: {
                display: true,
                text: 'Lotação (%)'
              }
            },
            x: {
              title: {
                display: true,
                text: 'Horário de Partida'
              }
            }
          }
        }
      });
    }
    

    // Toggle detalhes
    function toggleDetails(index) {
      const details = document.getElementById(`details-${index}`);
      const btn = document.getElementById(`btn-${index}`);
      
      if (details.classList.contains('show')) {
        details.classList.remove('show');
        btn.textContent = 'Ver detalhes';
        btn.classList.remove('active');
      } else {
        details.classList.add('show');
        btn.textContent = 'Ocultar detalhes';
        btn.classList.add('active');
      }
    }

    // Buscar linha
    function buscarLinha() {
      const termo = document.getElementById('searchInput').value.toLowerCase().trim();
      
      if (termo === '') {
        linhasFiltradas = [...linhas];
      } else {
        linhasFiltradas = linhas.filter(l =>
          l.numero.toLowerCase().includes(termo) ||
          l.nome.toLowerCase().includes(termo) ||
          l.origem.toLowerCase().includes(termo) ||
          l.destino.toLowerCase().includes(termo)
        );
      }
      
      renderLinhas(linhasFiltradas);
    }

    // Busca em tempo real
    document.getElementById('searchInput').addEventListener('input', buscarLinha);

    // Enter para buscar
    document.getElementById('searchInput').addEventListener('keyup', function(e) {
      if (e.key === 'Enter') {
        buscarLinha();
      }
    });

    // Renderizar inicial
    renderLinhas(linhas);
</script>

</body>
</html>
