<?php
require_once 'Database/functii.php';
require_once 'auth.php';
include 'header.php';

//doar utilizatori logati au voie pe pagina
require_login();

//dintre cei logati doar utilizatori cu rolul de editor si de admin au voie altfel ii trimitem inapoi la pagina de inceput
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'editor' && $_SESSION['role'] !== 'admin')) {
    header("Location: index.php");
    exit;
}

//obtinem categoriile din baza de date
$categories = db_select("SELECT id, name FROM categories ORDER BY name ASC");
$message = '';

//daca a fost apasat buton de daugare articol trimitem un insert la baza de date
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_article'])) {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $category_id = (int)($_POST['category_id'] ?? 0);
    $image_link = $_POST['image_link'] ?? '';
    $author_id = (int)($_SESSION['user_id'] ?? 0);

    if ($title === '' || $content === '' || $category_id <= 0 || $author_id <= 0) {
        $message = "Te rog completeaza toate campurile obligatorii";
    } else {
        if ($image_link === '') {
            $image_link = null;
        }
		
        db_execute(
            "INSERT INTO articles (title, image, content, category_id, author_id, created_at)
             VALUES (?, ?, ?, ?, ?, NOW())",
            [$title, $image_link, $content, $category_id, $author_id]
        );

        $message = "Articolul a fost adaugat";
    }
}
?>

<section style="width: 600px; margin: 20px auto;">
    <h2>Adauga articol nou</h2>
	
    <?php if ($message): ?>
        <p><strong><?= htmlspecialchars($message) ?></strong></p>
    <?php endif; ?>

    <form method="post">
        <label>Titlu:</label><br>
        <input type="text" name="title" required style="width: 100%;"><br><br>

            <label>Continut:</label><br>
        <textarea name="content" rows="20" required style="width: 100%; overflow: auto; resize: none;"></textarea><br><br>

        <label>Categorie:</label><br>
        <select name="category_id" required style="width: 100%;">
            <option value="">Selecteaza o categorie</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Link imagine (optional):</label><br>
        <input type="url" name="image_link" style="width: 100%;"><br><br>

        <button type="submit" name="add_article">Adauga articol</button>
    </form>
</section>

<?php include 'footer.php'; ?>
