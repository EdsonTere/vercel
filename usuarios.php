<?php
require_once 'src/auth.php';
requireAdmin(); // Proteção: só Admin acessa
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Usuários - IAFinanceCRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="manifest" href="manifest.json">
</head>

<body class="bg-gray-50 pb-20">

    <header class="bg-purple-600 text-white p-6 rounded-b-3xl shadow-lg mb-6 sticky top-0 z-40">
        <h1 class="text-2xl font-bold">Gestão de Usuários</h1>
        <p class="text-purple-100 text-sm">Área Administrativa</p>
    </header>

    <main class="px-4 space-y-6">

        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded shadow-sm" role="alert">
            <p class="font-bold">Atenção Admin</p>
            <p class="text-sm">Você está visualizando todos os usuários cadastrados no sistema.</p>
        </div>

        <div id="listaUsuarios" class="space-y-3">
            <div class="text-center text-gray-500 py-10">Carregando usuários...</div>
        </div>

    </main>

    <?php include 'src/navbar.php'; ?>

    <script>
        async function loadUsuarios() {
            try {
                const res = await fetch('api/list_usuarios.php');
                const data = await res.json();

                const lista = document.getElementById('listaUsuarios');
                lista.innerHTML = '';

                if (data.length === 0) {
                    lista.innerHTML = '<div class="text-center text-gray-400 py-8">Nenhum usuário encontrado.</div>';
                    return;
                }

                data.forEach(user => {
                    const el = document.createElement('div');
                    el.className = 'flex justify-between items-center p-4 bg-white rounded-xl shadow-sm border border-gray-100';
                    el.innerHTML = `
                        <div class="flex items-center">
                             <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 mr-3 font-bold text-lg">
                                ${user.nome.charAt(0).toUpperCase()}
                            </div>
                            <div>
                                <p class="font-bold text-gray-800">${user.nome} ${user.role === 'admin' ? '<span class="text-xs bg-purple-200 text-purple-800 px-1 rounded ml-1">Admin</span>' : ''}</p>
                                <p class="text-xs text-gray-500">${user.email}</p>
                                <p class="text-xs text-gray-400">Criado em: ${new Date(user.created_at).toLocaleDateString('pt-BR')}</p>
                            </div>
                        </div>
                    `;
                    // Botão de deletar poderia ser adicionado se houvesse API de deletar usuário
                    lista.appendChild(el);
                });
            } catch (error) {
                console.error(error);
                document.getElementById('listaUsuarios').innerHTML = '<div class="text-center text-red-500">Erro ao carregar (Acesso Negado?).</div>';
            }
        }

        loadUsuarios();
    </script>
</body>

</html>