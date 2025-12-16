<?php
require_once 'src/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Receitas - IAFinanceCRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#2563eb">
</head>

<body class="bg-gray-50 pb-20">

    <header class="bg-blue-600 text-white p-6 rounded-b-3xl shadow-lg mb-6 sticky top-0 z-40">
        <h1 class="text-2xl font-bold">Receitas</h1>
        <p class="text-blue-100 text-sm">Gerencie seus ganhos</p>
    </header>

    <main class="px-4 space-y-6">

        <!-- Add New Toggle -->
        <button onclick="toggleForm()"
            class="w-full py-3 bg-green-500 hover:bg-green-600 text-white rounded-xl shadow-md font-medium transition flex items-center justify-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                </path>
            </svg>
            Nova Receita
        </button>

        <!-- Form (Hidden by default) -->
        <div id="formContainer"
            class="hidden bg-white p-5 rounded-2xl shadow-sm border border-gray-100 animate-fade-in-down">
            <h3 class="font-bold text-gray-800 mb-4">Adicionar Receita</h3>
            <form id="receitaForm" class="space-y-4">
                <input type="text" id="descricao" placeholder="Descrição (ex: Salário)" required
                    class="w-full px-4 py-2 bg-gray-50 border rounded-lg focus:ring-green-500 focus:border-green-500 outline-none">

                <div class="flex space-x-2">
                    <input type="number" step="0.01" id="valor" placeholder="Valor (R$)" required
                        class="w-1/2 px-4 py-2 bg-gray-50 border rounded-lg focus:ring-green-500 focus:border-green-500 outline-none">
                    <input type="date" id="data" required
                        class="w-1/2 px-4 py-2 bg-gray-50 border rounded-lg focus:ring-green-500 focus:border-green-500 outline-none">
                </div>

                <select id="categoria"
                    class="w-full px-4 py-2 bg-gray-50 border rounded-lg focus:ring-green-500 focus:border-green-500 outline-none">
                    <option value="Salário">Salário</option>
                    <option value="Freelance">Freelance</option>
                    <option value="Investimento">Investimento</option>
                    <option value="Venda">Venda</option>
                    <option value="Outros">Outros</option>
                </select>

                <button type="submit"
                    class="w-full py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition">Salvar</button>
            </form>
        </div>

        <!-- Filters -->
        <div class="flex space-x-2 overflow-x-auto pb-2 scrollbar-hide">
            <button onclick="filter('todos')"
                class="px-4 py-1 bg-white border rounded-full text-sm whitespace-nowrap active:bg-blue-50">Todos</button>
            <button onclick="filter('Salário')"
                class="px-4 py-1 bg-white border rounded-full text-sm whitespace-nowrap active:bg-blue-50">Salário</button>
            <button onclick="filter('Freelance')"
                class="px-4 py-1 bg-white border rounded-full text-sm whitespace-nowrap active:bg-blue-50">Freelance</button>
            <button onclick="filter('Investimento')"
                class="px-4 py-1 bg-white border rounded-full text-sm whitespace-nowrap active:bg-blue-50">Inv.</button>
        </div>

        <!-- List -->
        <div id="listaReceitas" class="space-y-3">
            <!-- Items loaded via JS -->
            <div class="text-center text-gray-500 py-10">Carregando...</div>
        </div>

    </main>

    <?php include 'src/navbar.php'; ?>

    <script>
        const formContainer = document.getElementById('formContainer');
        const lista = document.getElementById('listaReceitas');
        let currentFilter = '';

        function toggleForm() {
            formContainer.classList.toggle('hidden');
        }

        async function loadReceitas(category = '') {
            lista.innerHTML = '<div class="text-center text-gray-500 py-4">Atualizando...</div>';
            try {
                let url = 'api/list_receitas.php';
                if (category && category !== 'todos') {
                    url += `?categoria=${category}`;
                }

                const res = await fetch(url);
                const data = await res.json();

                lista.innerHTML = '';

                if (data.length === 0) {
                    lista.innerHTML = '<div class="text-center text-gray-400 py-8">Nenhuma receita encontrada.</div>';
                    return;
                }

                data.forEach(item => {
                    const el = document.createElement('div');
                    el.className = 'flex justify-between items-center p-4 bg-white rounded-xl shadow-sm border-l-4 border-green-500';
                    el.innerHTML = `
                        <div>
                            <p class="font-bold text-gray-800">${item.descricao}</p>
                            <p class="text-xs text-gray-500">${item.categoria} • ${new Date(item.data).toLocaleDateString('pt-BR')}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-green-600">+ R$ ${parseFloat(item.valor).toFixed(2)}</p>
                            <button onclick="deleteItem(${item.id})" class="text-xs text-red-400 hover:text-red-600 mt-1">Excluir</button>
                        </div>
                    `;
                    lista.appendChild(el);
                });
            } catch (error) {
                console.error(error);
                lista.innerHTML = '<div class="text-center text-red-500">Erro ao carregar.</div>';
            }
        }

        async function deleteItem(id) {
            if (!confirm('Tem certeza que deseja excluir?')) return;
            try {
                const res = await fetch('api/delete_receita.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                if (res.ok) loadReceitas(currentFilter);
                else alert('Erro ao excluir');
            } catch (e) { alert('Erro de conexão'); }
        }

        function filter(cat) {
            currentFilter = cat;
            loadReceitas(cat);
        }

        document.getElementById('receitaForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const descricao = document.getElementById('descricao').value;
            const valor = document.getElementById('valor').value;
            const data = document.getElementById('data').value;
            const categoria = document.getElementById('categoria').value;

            try {
                const res = await fetch('api/create_receita.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ descricao, valor, data, categoria })
                });

                if (res.ok) {
                    toggleForm();
                    e.target.reset();
                    loadReceitas(currentFilter);
                } else {
                    const d = await res.json();
                    alert(d.error || 'Erro ao salvar');
                }
            } catch (e) { alert('Erro de conexão'); }
        });

        // Init
        // Check if opened with ?new=true
        if (new URLSearchParams(window.location.search).get('new')) {
            toggleForm();
        }
        // Set default date to today
        document.getElementById('data').valueAsDate = new Date();
        loadReceitas();
    </script>
</body>

</html>