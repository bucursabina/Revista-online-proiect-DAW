<?php
require_once 'Database/functii.php';
require_once 'auth.php';
include 'header.php';

require_login();
require_role(['admin']);

$mesaj = '';
$eroare = '';

//schimbare rol
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_role'])) {
    $username = trim($_POST['username'] ?? '');
    $role_id  = (int)($_POST['role_id'] ?? 0);

    if ($username === '' || $role_id <= 0) {
        $eroare = "Completeaza username si rol";
    } else {
        $role_exists = db_select_one("SELECT id FROM roles WHERE id = ?", [$role_id]);
        $user_exists = db_select_one("SELECT id FROM users WHERE username = ?", [$username]);

        if (!$role_exists) {
            $eroare = "Rol invalid.";
        } elseif (!$user_exists) {
            $eroare = "Username inexistent";
        } else {
            db_execute("UPDATE users SET role_id = ? WHERE username = ?", [$role_id, $username]);
            header("Location: adminPanel.php");
            exit;
        }
    }
}


$users = db_select("
    SELECT u.id, u.username, r.name AS role
    FROM users u
    JOIN roles r ON u.role_id = r.id
    ORDER BY u.id ASC
");

$roles = db_select("SELECT id, name FROM roles ORDER BY id ASC");
?>

<h1>Admin Panel</h1>

<?php if ($eroare): ?>
    <p style="color:red"><?= htmlspecialchars($eroare) ?></p>
<?php endif; ?>

<?php if ($mesaj): ?>
    <p style="color:green"><?= htmlspecialchars($mesaj) ?></p>
<?php endif; ?>

<section>
    <h2>Lista useri</h2>

    <?php if (empty($users)): ?>
        <p>Nu exista useri</p>
    <?php else: ?>
        <ul>
            <?php foreach ($users as $u): ?>
                <div>
                    <?= htmlspecialchars($u['username']) ?>
                    (rol curent: <?= htmlspecialchars($u['role']) ?>)
                </div>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<section>
    <h2>Schimba rolul unui user</h2>

    <form method="post">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Rol:</label><br>
        <select name="role_id" required>
            <?php foreach ($roles as $role): ?>
                <option value="<?= (int)$role['id'] ?>">
                    <?= htmlspecialchars($role['name']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit" name="change_role">Schimba rolul</button>
    </form>
</section>

<?php include 'footer.php'; ?>
