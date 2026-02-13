<?php
require_once __DIR__ . '/Database/functii.php';
include 'header.php';

$eroare = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $parola   = $_POST['password'] ?? '';

    if ($username === '' || $email === '' || $parola === '') {
        $eroare = "Toate campurile sunt obligatorii";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $eroare = "Email invalid";
    } else {

        $exista = db_select_one(
            "SELECT id FROM users WHERE username = ? OR email = ?",
            [$username, $email]
        );

        if ($exista) {
            $eroare = "Utilizator sau email deja folosit";
        } else {
            $hash = password_hash($parola, PASSWORD_DEFAULT);

            db_execute(
                "INSERT INTO users (username, email, password, role_id, created_at)
                 VALUES (?, ?, ?, 3, NOW())",
                [$username, $email, $hash]
            );

            header("Location: login.php");
            exit;
        }
    }
}
?>

<h2>Inregistrare</h2>

<?php if ($eroare): ?>
    <p style="color:red"><?= htmlspecialchars($eroare) ?></p>
<?php endif; ?>

<form method="post">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Parola:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Inregistrare</button>
</form>

<?php include 'footer.php'; ?>
