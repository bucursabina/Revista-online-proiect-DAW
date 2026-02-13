<?php
require_once 'Database/functii.php';
require_once 'auth.php';
include 'header.php';

//daca nu este autentificat userul reste trimis la pagina de login
require_login();

//query pentru a afla de cate ori a fost accesata o pagina
$pages = db_select("
    SELECT page, COUNT(*) AS total
    FROM visits
    GROUP BY page
    ORDER BY total DESC
");

//query sa aflam cate vizite au fost in fiecare zi
$days = db_select("
    SELECT DATE(visited_at) AS zi, COUNT(*) AS total
    FROM visits
    GROUP BY zi
    ORDER BY zi DESC
");

//query sa aflam vizitele unice
$unique = db_select_one("
    SELECT COUNT(DISTINCT ip_address) AS total
    FROM visits
");
?>

<section>
    
    <h3>Melodia zilei</h3>
    <audio controls>
  	<source src="ZambolinoWayBack.mp3" type="audio/mpeg">
	</audio>
    
    <h3>Cele mai accesate pagini</h3>

    <?php if (empty($pages)): ?>
        <p>Nu exista date disponibile</p>
    <?php else: ?>
        <ul>
            <?php foreach ($pages as $p): ?>
                <div>
                    <strong><?= htmlspecialchars($p['page'], ENT_QUOTES, 'UTF-8') ?></strong> –
                    <?= (int)$p['total'] ?> accesari
                </div>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<section>
    <h3>Vizite pe zile</h3>

    <?php if (empty($days)): ?>
        <p>Nu exista date disponibile</p>
    <?php else: ?>
        <ul>
            <?php foreach ($days as $d): ?>
               <div>
                    <?= htmlspecialchars($d['zi'], ENT_QUOTES, 'UTF-8') ?> –
                    <?= (int)$d['total'] ?> vizite
                </div>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<section>
    <h3>Vizitatori unici</h3>
    <p>
        Numar total: <strong><?= isset($unique['total']) ? (int)$unique['total'] : 0 ?></strong>
    </p>
</section>

<?php include 'footer.php'; ?>
