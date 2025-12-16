<?php
require_once 'src/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard - IAFinanceCRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#2563eb">
    <style>
        .pb-safe {
            padding-bottom: env(safe-area-inset-bottom);
        }
    </style>
</head>

<body class="bg-gray-50 pb-20">

    <!-- Header -->
    <header class="bg-blue-600 text-white p-6 rounded-b-3xl shadow-lg relative overflow-hidden">
        <div class="relative z-10">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <p class="text-blue-100 text-sm">Olá, <?php echo htmlspecialchars($_SESSION['user_nome']); ?></p>
                    <h1 class="text-2xl font-bold">Seu Balanço</h1>
                </div>
                <!-- Logout Button small -->
                <a href="?logout=true" class="bg-blue-500 p-2 rounded-full hover:bg-blue-400 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </a>
            </div>

            <div class="text-center mb-2">
                <span class="text-blue-100 text-sm">Saldo Atual</span>
                <h2 id="saldoTotal" class="text-4xl font-bold mt-1">R$ 0,00</h2>
            </div>

            <div id="badgeStatus"
                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white/20 text-white backdrop-blur-sm mx-auto table mb-4">
                Analizando...
            </div>

            <div class="grid grid-cols-2 gap-4 mt-6">
                <div class="bg-white/10 backdrop-blur-md rounded-xl p-3">
                    <div class="flex items-center space-x-2 text-green-300 mb-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 11l5-5m0 0l5 5m-5-5v12"></path>
                        </svg>
                        <span class="text-xs font-medium">Receitas</span>
                    </div>
                    <p id="totalReceitas" class="text-lg font-bold">R$ 0,00</p>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-xl p-3">
                    <div class="flex items-center space-x-2 text-red-300 mb-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 13l-5 5m0 0l-5-5m5 5V6"></path>
                        </svg>
                        <span class="text-xs font-medium">Despesas</span>
                    </div>
                    <p id="totalDespesas" class="text-lg font-bold">R$ 0,00</p>
                </div>
            </div>
        </div>

        <!-- Decorative Circle -->
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-500 rounded-full opacity-50 blur-2xl"></div>
        <div class="absolute top-20 -left-10 w-32 h-32 bg-blue-400 rounded-full opacity-30 blur-2xl"></div>
    </header>

    <main class="p-4 space-y-6">

        <!-- Shortcuts -->
        <section class="grid grid-cols-2 gap-4">
            <a href="receitas.php?new=true"
                class="flex items-center p-4 bg-white rounded-2xl shadow-sm hover:shadow-md transition active:scale-95">
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 mr-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <span class="text-sm font-semibold text-gray-700">Nova<br>Receita</span>
            </a>
            <a href="despesas.php?new=true"
                class="flex items-center p-4 bg-white rounded-2xl shadow-sm hover:shadow-md transition active:scale-95">
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center text-red-600 mr-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <span class="text-sm font-semibold text-gray-700">Nova<br>Despesa</span>
            </a>
        </section>

        <!-- Chart Section -->
        <section class="bg-white p-5 rounded-2xl shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Fluxo Mensal</h3>
            <canvas id="financeChart" height="200"></canvas>
        </section>

        <!-- Latest Transactions -->
        <section>
            <div class="flex justify-between items-center mb-3">
                <h3 class="text-lg font-bold text-gray-800">Últimos Lançamentos</h3>
                <!-- <a href="#" class="text-sm text-blue-600">Ver tudo</a> -->
            </div>
            <div id="recentTransactions" class="space-y-3">
                <!-- Transactions will be loaded here -->
                <div class="animate-pulse flex space-x-4 p-4 bg-white rounded-xl">
                    <div class="rounded-full bg-gray-200 h-10 w-10"></div>
                    <div class="flex-1 space-y-2 py-1">
                        <div class="h-4 bg-gray-200 rounded w-3/4"></div>
                        <div class="h-4 bg-gray-200 rounded w-1/4"></div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php include 'src/navbar.php'; ?>

    <script>
        // Check for logout param
        if (new URLSearchParams(window.location.search).get('logout')) {
            fetch('src/auth.php?logout=true').then(() => window.location.href = 'index.php');
        }

        async function loadDashboard() {
            try {
                // Fetch Receitas and Despesas
                const [resReceitas, resDespesas] = await Promise.all([
                    fetch('api/list_receitas.php'),
                    fetch('api/list_despesas.php')
                ]);

                const receitas = await resReceitas.json();
                const despesas = await resDespesas.json();

                if (receitas.error || despesas.error) {
                    console.error('Erro ao carregar dados');
                    return;
                }

                // Calculate Totals
                const totalR = receitas.reduce((acc, item) => acc + parseFloat(item.valor), 0);
                const totalD = despesas.reduce((acc, item) => acc + parseFloat(item.valor), 0);
                const saldo = totalR - totalD;

                // Update UI
                document.getElementById('totalReceitas').textContent = `R$ ${totalR.toFixed(2)}`;
                document.getElementById('totalDespesas').textContent = `R$ ${totalD.toFixed(2)}`;
                document.getElementById('saldoTotal').textContent = `R$ ${saldo.toFixed(2)}`;

                const badge = document.getElementById('badgeStatus');
                if (saldo >= 0) {
                    badge.innerHTML = `<span class="w-2 h-2 bg-green-400 rounded-full mr-2"></span> Empresa Positiva`;
                    badge.classList.add('text-green-50');
                } else {
                    badge.innerHTML = `<span class="w-2 h-2 bg-red-400 rounded-full mr-2"></span> Empresa no Vermelho`;
                    badge.classList.add('text-red-50');
                }

                // Mix and Sort Transactions for "Recent"
                const allTransactions = [
                    ...receitas.map(r => ({ ...r, type: 'receita' })),
                    ...despesas.map(d => ({ ...d, type: 'despesa' }))
                ].sort((a, b) => new Date(b.data) - new Date(a.data)).slice(0, 5);

                const recentList = document.getElementById('recentTransactions');
                recentList.innerHTML = '';

                allTransactions.forEach(t => {
                    const isReceita = t.type === 'receita';
                    const iconColor = isReceita ? 'text-green-500 bg-green-100' : 'text-red-500 bg-red-100';
                    const iconPath = isReceita
                        ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path>'
                        : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path>';
                    const sign = isReceita ? '+' : '-';
                    const valueColor = isReceita ? 'text-green-600' : 'text-red-600';

                    const item = document.createElement('div');
                    item.className = 'flex items-center justify-between p-4 bg-white rounded-xl shadow-sm border border-gray-50';
                    item.innerHTML = `
                        <div class="flex items-center">
                            <div class="w-10 h-10 ${iconColor} rounded-full flex items-center justify-center mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">${iconPath}</svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">${t.descricao}</p>
                                <p class="text-xs text-gray-500">${t.categoria} • ${new Date(t.data).toLocaleDateString('pt-BR')}</p>
                            </div>
                        </div>
                        <span class="font-bold ${valueColor}">${sign} R$ ${parseFloat(t.valor).toFixed(2)}</span>
                    `;
                    recentList.appendChild(item);
                });

                // Chart.js
                // Simple aggregates by last 6 months (mock logic for demo, or real aggregation)
                // For simplicity, let's just show Total Receitas vs Total Despesas for now, or group by category if we want fancier.
                // Requirement: "Gráfico simples de barras ou linhas". 
                // Let's do a simple line chart of balance over the last few transactions? Or just R vs D bar chart.
                // Let's do a grouped bar chart for R vs D.

                const ctx = document.getElementById('financeChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Total Geral'],
                        datasets: [
                            {
                                label: 'Receitas',
                                data: [totalR],
                                backgroundColor: '#4ade80',
                                borderRadius: 8
                            },
                            {
                                label: 'Despesas',
                                data: [totalD],
                                backgroundColor: '#f87171',
                                borderRadius: 8
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'bottom' }
                        },
                        scales: {
                            y: { beginAtZero: true, grid: { display: false } },
                            x: { grid: { display: false } }
                        }
                    }
                });

            } catch (error) {
                console.error(error);
            }
        }

        loadDashboard();
    </script>
</body>

</html>