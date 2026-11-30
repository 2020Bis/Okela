<?php
require 'inc.php';
if (isset($_GET['id'])) {
    $query = db()->prepare("SELECT * FROM news WHERE id=? AND published=1");
    $query->execute([(int)$_GET['id']]);
    $article = $query->fetch();
    if ($article) {
        head($article['title'], 'news');
        pagehero('From Okela', $article['title'], date('j F Y',strtotime($article['created'])), $article['image'] ?: 'uploads/launch-11.jpg');
        ?>
        <main>
          <section class="section-pad"><article class="w article-copy">
            <?php if ($article['image']): ?><img src="<?=h($article['image'])?>" alt="" loading="lazy"><?php endif; ?>
            <div class="article-body"><?=nl2br(h($article['body']))?></div>
            <a class="btn btn-secondary" href="news.php">← All news</a>
          </article></section>
        </main>
        <?php foot(); exit;
    }
}
$news = db()->query("SELECT * FROM news WHERE published=1 ORDER BY created DESC")->fetchAll();
head('News', 'news');
pagehero('News & updates', 'The latest from Okela.', 'Stories of learning, community and progress from Rarieda.', 'uploads/launch-14.jpg');
?>
<main>
  <section class="section-pad">
    <div class="w">
      <?php if ($news): ?>
        <?php $featured=array_shift($news); ?>
        <a class="news-feature" href="news.php?id=<?=$featured['id']?>">
          <img src="<?=h($featured['image'] ?: 'uploads/launch-11.jpg')?>" alt="" loading="lazy">
          <div class="news-feature-copy"><span class="eyebrow"><?=date('j M Y',strtotime($featured['created']))?></span><h2><?=h($featured['title'])?></h2><p><?=h(mb_substr($featured['body'],0,260))?>…</p><span class="text-link">Read the story →</span></div>
        </a>
        <?php if ($news): ?>
          <div class="grid" style="margin-top:24px">
            <?php foreach ($news as $item): ?>
              <a class="card news" href="news.php?id=<?=$item['id']?>">
                <img src="<?=h($item['image'] ?: 'uploads/launch-5.jpg')?>" alt="" loading="lazy">
                <div class="card-body"><span class="news-meta"><?=date('j M Y',strtotime($item['created']))?></span><h3><?=h($item['title'])?></h3><p><?=h(mb_substr($item['body'],0,150))?>…</p><span class="text-link">Read story →</span></div>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <div class="news-feature"><img src="uploads/launch-11.jpg" alt="Okela STEM Center representative speaking at the launch" loading="lazy"><div class="news-feature-copy"><span class="eyebrow">Updates coming soon</span><h2>Good things are growing in Rarieda.</h2><p>Check back for stories from learners, teachers and the wider Okela community.</p><a class="text-link" href="gallery.php">Explore the gallery →</a></div></div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php foot(); ?>
