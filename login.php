<?php
require_once __DIR__ . '/Database/functii.php';
include 'header.php';

$eroare = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $eroare = "Completeaza toate campurile";
    } else {

        $user = db_select_one(
            "SELECT u.id, u.username, u.password, r.name AS role_name
             FROM users u
             JOIN roles r ON u.role_id = r.id
             WHERE u.username = ?",
            [$username]
        );

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user_id']  = (int)$user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role_name'];

            session_regenerate_id(true);

            header("Location: index.php");
            exit;

        } else {
            $eroare = "Cont sau parola incorecte";
        }
    }
}
?>

<h2>Login</h2>

<?php if ($eroare): ?>
    <p style="color:red"><?= htmlspecialchars($eroare) ?></p>
<?php endif; ?>

<form method="post">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Parola:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

<?php include 'footer.php'; ?>
