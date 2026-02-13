<hr>
<footer>
    <p>Proiect Revista 2026 - Catbeats</p>
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <p><a href="adminPanel.php">Admin Panel</a></p>
    <?php endif; ?>
</footer>
