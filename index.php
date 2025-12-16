<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login - IAFinanceCRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#2563eb">
</head>

<body class="bg-gray-50 flex items-center justify-center h-screen px-4">

    <div class="w-full max-w-sm bg-white p-8 rounded-2xl shadow-xl animate-fade-in-up">
        <div class="flex justify-center mb-6">
            <!-- Inline SVG Logo -->
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Bem-vindo</h2>
        <p class="text-center text-gray-500 mb-8">Faça login para gerenciar suas finanças</p>

        <form id="loginForm" class="space-y-5">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" required
                    class="mt-1 block w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 outline-none transition-colors"
                    placeholder="seu@email.com">
            </div>

            <div>
                <label for="senha" class="block text-sm font-medium text-gray-700">Senha</label>
                <input type="password" id="senha" required
                    class="mt-1 block w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 outline-none transition-colors"
                    placeholder="••••••••">
            </div>

            <button type="submit"
                class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                Entrar
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                Não tem uma conta?
                <a href="register.php" class="font-medium text-blue-600 hover:text-blue-500">Crie agora</a>
            </p>
        </div>
    </div>

    <!-- PWA Install Prompt (Optional/Hidden by default) -->
    <div id="pwa-install"
        class="hidden fixed bottom-4 left-4 right-4 bg-white p-4 rounded-xl shadow-lg border border-gray-100 flex justify-between items-center z-50">
        <div>
            <p class="font-semibold text-gray-800">Instalar App</p>
            <p class="text-xs text-gray-500">Adicione à tela inicial para acesso rápido</p>
        </div>
        <button id="installBtn"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium">Instalar</button>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const senha = document.getElementById('senha').value;

            try {
                const res = await fetch('api/login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, senha })
                });
                const data = await res.json();

                if (res.ok) {
                    window.location.href = 'dashboard.php';
                } else {
                    alert(data.error);
                }
            } catch (error) {
                alert('Erro na conexão com o servidor.');
            }
        });

        // Service Worker Reg
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('service-worker.js')
                .then(() => console.log('Service Worker Registrado'));
        }
    </script>
</body>

</html>