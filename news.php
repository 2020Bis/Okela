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
            <?php if (stripos($article['title'], 'Okela STEM Centre') !== false && stripos($article['title'], 'launch') !== false): ?>
              <section class="launch-report-detail">
                <span class="eyebrow">What the launch set in motion</span>
                <h2>Practical science, shared opportunity.</h2>
                <p>Public launch coverage described plans for Chemistry, Biology, Physics and information technology laboratories, with access intended for learners from neighbouring schools. Speakers also emphasized teachers’ role in building learners’ interest, confidence and abilities in science.</p>
                <p>At the time of the launch, three learners at Okela Primary School were studying Physics. The speakers connected stronger STEM learning with future opportunities in science, engineering, research and technology, including—but not limited to—healthcare innovation.</p>
                <div class="grid launch-report-detail-photos">
                  <figure class="image-card"><img src="uploads/launch-7.jpg" alt="A speaker addresses guests at the centre launch" loading="lazy"><figcaption class="image-card-content"><h3>Teachers inspire discovery</h3></figcaption></figure>
                  <figure class="image-card"><img src="uploads/launch-4.jpg" alt="Learners celebrating at the Okela STEM Center launch" loading="lazy"><figcaption class="image-card-content"><h3>Learning opportunities for more schools</h3></figcaption></figure>
                  <figure class="image-card"><img src="uploads/launch-13.jpg" alt="Community and government representatives seated together at the launch" loading="lazy"><figcaption class="image-card-content"><h3>Built with community</h3></figcaption></figure>
                </div>
                <p class="launch-story-sources">Sources: <a href="https://www.the-star.co.ke/counties/nyanza/2026-11-21-okela-stem-centre-to-boost-access-to-science-education" target="_blank" rel="noopener noreferrer">The Star’s launch report</a> and public updates from the <a href="https://www.facebook.com/profile.php?id=61550765693035" target="_blank" rel="noopener noreferrer">State Department for Medical Services - Kenya</a>.</p>
              </section>
            <?php endif; ?>
            <a class="btn btn-secondary" href="news.php">All news</a>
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
          <div class="news-feature-copy"><span class="eyebrow"><?=date('j M Y',strtotime($featured['created']))?></span><h2><?=h($featured['title'])?></h2><p><?=h(mb_substr($featured['body'],0,260))?>…</p><span class="text-link">Read the story</span></div>
        </a>
        <?php if ($news): ?>
          <div class="grid" style="margin-top:24px">
            <?php foreach ($news as $item): ?>
              <a class="card news" href="news.php?id=<?=$item['id']?>">
                <img src="<?=h($item['image'] ?: 'uploads/launch-5.jpg')?>" alt="" loading="lazy">
                <div class="card-body"><span class="news-meta"><?=date('j M Y',strtotime($item['created']))?></span><h3><?=h($item['title'])?></h3><p><?=h(mb_substr($item['body'],0,150))?>…</p><span class="text-link">Read story</span></div>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <article class="news-feature">
          <img src="uploads/launch-11.jpg" alt="Okela representative speaking at the centre launch" loading="lazy">
          <div class="news-feature-copy">
            <span class="eyebrow">Launch report · 21 November 2026</span>
            <h2>Okela STEM Centre opens a new chapter in practical learning.</h2>
            <p>Launched at Okela Primary School in Rarieda, the centre is intended to serve learners from neighbouring schools with practical access to Chemistry, Biology, Physics and information technology labs.</p>
            <p>Launch coverage noted that three learners were studying Physics at the school at the time. Speakers called for wider participation in science, highlighted teachers’ influence, and connected hands-on learning with future opportunities in science, engineering, research and technology.</p>
            <p class="launch-story-sources">Read the reports: <a href="https://www.the-star.co.ke/counties/nyanza/2026-11-21-okela-stem-centre-to-boost-access-to-science-education" target="_blank" rel="noopener noreferrer">The Star</a> and public updates from the <a href="https://www.facebook.com/profile.php?id=61550765693035" target="_blank" rel="noopener noreferrer">State Department for Medical Services - Kenya</a>.</p>
            <a class="text-link" href="gallery.php">See launch photographs</a>
          </div>
        </article>
        <section class="launch-report-photos" aria-label="Photographs from the Okela STEM Center launch">
          <div class="section-heading"><span class="eyebrow">People make progress possible</span><h2>A community gathered around learning.</h2><p>Teachers, learners, partners and community members were part of the launch story.</p></div>
          <div class="grid">
            <article class="image-card"><img src="uploads/launch-7.jpg" alt="A speaker addresses guests at the centre launch" loading="lazy"><div class="image-card-content"><h3>Teachers inspire discovery</h3><p>Educators were recognized as vital to building learners’ interest in science.</p></div></article>
            <article class="image-card"><img src="uploads/launch-4.jpg" alt="Learners celebrating at the Okela STEM Center launch" loading="lazy"><div class="image-card-content"><h3>More access to practical science</h3><p>The centre is intended to serve learners from neighbouring schools.</p></div></article>
            <article class="image-card"><img src="uploads/launch-13.jpg" alt="Community and government representatives seated together at the launch" loading="lazy"><div class="image-card-content"><h3>Rooted in community</h3><p>Local participation supports a lasting learning opportunity.</p></div></article>
          </div>
        </section>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php foot(); ?>
