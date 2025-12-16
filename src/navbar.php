<?php
// src/navbar.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="fixed bottom-0 left-0 w-full bg-white border-t border-gray-200 pb-safe z-50">
    <div class="flex justify-around items-center h-16 max-w-lg mx-auto">
        <a href="dashboard.php"
            class="flex flex-col items-center justify-center w-full h-full space-y-1 <?php echo $current_page == 'dashboard.php' ? 'text-blue-600' : 'text-gray-500 hover:text-gray-900'; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="text-xs font-medium">Início</span>
        </a>

        <a href="receitas.php"
            class="flex flex-col items-center justify-center w-full h-full space-y-1 <?php echo $current_page == 'receitas.php' ? 'text-blue-600' : 'text-gray-500 hover:text-gray-900'; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12" />
            </svg>
            <span class="text-xs font-medium">Receitas</span>
        </a>

        <a href="despesas.php"
            class="flex flex-col items-center justify-center w-full h-full space-y-1 <?php echo $current_page == 'despesas.php' ? 'text-blue-600' : 'text-gray-500 hover:text-gray-900'; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6" />
            </svg>
            <span class="text-xs font-medium">Despesas</span>
        </a>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="usuarios.php"
                class="flex flex-col items-center justify-center w-full h-full space-y-1 <?php echo $current_page == 'usuarios.php' ? 'text-blue-600' : 'text-gray-500 hover:text-gray-900'; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span class="text-xs font-medium">Usuários</span>
            </a>
        <?php endif; ?>
    </div>
</nav>

<script>
    // Logout function globally available
    function logout() {
        window.location.href = 'src/auth.php?action=logout'; // We need to handle this in auth.php or just link to a logout script
    }
</script>