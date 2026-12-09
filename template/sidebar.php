
<nav>
    <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a>
    <a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>

    <?php if (isset($_SESSION['user'])): ?>
        <a href="/lab10_php_oop/module/dashboard/index.php">Dashboard</a>
        <a href="/lab10_php_oop/module/auth/logout.php">Logout</a>
    <?php else: ?>
        <a href="/lab10_php_oop/module/auth/login.php">Login</a>
        <a href="/lab10_php_oop/module/auth/register.php">Register</a>
    <?php endif; ?>
</nav>


