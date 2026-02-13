<?php
require_once 'Database/functii.php';
require_once 'auth.php';
include 'header.php';

//verificam daca userul este conectat si daca are rol de admin sau editor pentru a putea sterge articolul
$is_editor = isset($_SESSION['role']) &&
            ($_SESSION['role'] === 'editor' || $_SESSION['role'] === 'admin');

//daca userul este editor sau admin stergem articolul si reicarcam pagina de articole
if ($is_editor && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = (int)$_POST['delete_id'];

    if ($delete_id > 0) {
        db_execute("DELETE FROM articles WHERE id = ?", [$delete_id]);
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

//selectam fiecare articol si facem join pentru a afla categoria de articol si userul care la creat
$articles = db_select("
    SELECT a.id, a.title, a.content, a.image,
           c.name AS category_name,
           u.username AS author_name
    FROM articles a
    JOIN categories c ON a.category_id = c.id
    JOIN users u ON a.author_id = u.id
    ORDER BY a.created_at DESC
");
?>

<section style="max-width:700px; margin:20px auto; text-align:center;">
    <h2>Articole</h2>

    <?php if ($is_editor): ?>
        <p><a href="addArticol.php" class="article-link">Adauga articol</a></p>
    <?php endif; ?>

    <?php if (empty($articles)): ?>
        <p>Nu exista articole</p>
    <?php else: ?>
        <?php foreach ($articles as $art): ?>
            <div style="margin-bottom:25px;">
                <h3><?= htmlspecialchars($art['title']) ?></h3>

                <?php if (!empty($art['image'])): ?>
                    <img src="<?= htmlspecialchars($art['image']) ?>"
                         style="max-width:100%; margin:10px auto; display:block;">
                <?php endif; ?>

                <p><?= nl2br(htmlspecialchars($art['content'])) ?></p>

                <p style="font-size:0.9em;">
                    Autor: <?= htmlspecialchars($art['author_name']) ?> |
                    Categorie: <?= htmlspecialchars($art['category_name']) ?>
                </p>

                <?php if ($is_editor): ?>
                    <form method="post" style="margin-top:8px;">
                        <input type="hidden" name="delete_id" value="<?= (int)$art['id'] ?>">
                        <button type="submit" class="delete-btn">Sterge</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<?php include 'footer.php'; ?>
