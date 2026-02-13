<?php
include 'header.php';

//incarcam feedul rss si il afisam mai jos
$rssUrl = "https://obscuresound.com/feed";
$rss = @simplexml_load_file($rssUrl);
?>

<section>
    <?php if (!$rss): ?>
        <p>Nu s-au putut incarca stirile</p>
    <?php else: ?>
        <?php foreach ($rss->channel->item as $item): ?>
            <div>
                <strong><?= html_entity_decode($item->title) ?></strong>
            </div>
            <div>
                <?= html_entity_decode(strip_tags($item->description)) ?>
            </div>
            <br>
        <?php endforeach; ?>
    <?php endif; ?>

</section>

<?php include 'footer.php'; ?>
