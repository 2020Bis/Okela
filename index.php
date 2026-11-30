<?php
require 'inc.php';
$c = content();
$fac = db()->query("SELECT * FROM facilities ORDER BY sort")->fetchAll();
$news = db()->query("SELECT * FROM news WHERE published=1 ORDER BY created DESC LIMIT 3")->fetchAll();
$heroImage = !empty($c['hero_image']) ? $c['hero_image'] : 'uploads/launch-1.jpg';
$heroTitle = trim((string)($c['hero_title']??''));
$useRefreshHeadline = $heroTitle==='' || strcasecmp($heroTitle,'Innovate. Create. Transform.')===0 || strcasecmp($heroTitle,'Innovate · Create · Transform')===0;
head('Home', 'home');
?>
<main>
  <section class="hero">
    <div class="hero-bg">
      <img src="<?=h($heroImage)?>" alt="">
      <?php if (!empty($c['video_file'])): ?>
        <video class="hero-video" autoplay muted loop playsinline preload="metadata" poster="<?=h($heroImage)?>" aria-hidden="true" tabindex="-1">
          <source src="<?=h($c['video_file'])?>">
        </video>
      <?php endif; ?>
    </div>
    <div class="hero-gradient"></div>
    <div class="w hero-content">
      <div class="hero-badge"><span class="pulse-dot"></span> Okela STEM Center · Rarieda, Siaya</div>
      <?php if ($useRefreshHeadline): ?>
        <h1><span>Innovate</span><b>·</b> <span>Create</span><b>·</b> <span class="gradient-text">Transform</span></h1>
      <?php else: ?>
        <h1><?=h($heroTitle)?></h1>
      <?php endif; ?>
      <p class="hero-sub"><?=h($c['hero_sub']??'Practical science, technology, engineering and mathematics — bringing real laboratories and hands-on discovery to the schools that need them most.')?></p>
      <div class="hero-ctas">
        <a class="btn" href="facilities.php">Explore facilities <span aria-hidden="true">→</span></a>
        <a class="btn btn-ghost" href="about.php"><span aria-hidden="true">▶</span> Our story</a>
      </div>
      <div class="hero-stats">
        <div><strong><?=h($c['stat1_n']??'4')?></strong><span><?=h($c['stat1_l']??'Learning laboratories')?></span></div>
        <div><strong><?=h($c['stat2_n']??'3')?></strong><span><?=h($c['stat2_l']??'Partner schools')?></span></div>
        <div><strong><?=date('Y')?></strong><span>Year launched</span></div>
      </div>
    </div>
    <?php if ($fac): ?>
      <div class="quick">
        <?php $icons=['flask','book','computer','microscope']; foreach (array_slice($fac,0,4) as $i=>$facility): ?>
          <a href="facilities.php">
            <span class="icon"><?=site_icon($icons[$i%count($icons)])?></span>
            <span><b><?=h($facility['name'])?></b><small>Explore this facility →</small></span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <section class="section-pad">
    <div class="w feature-grid">
      <div class="feature-copy">
        <span class="eyebrow">Learning without limits</span>
        <h2>Science belongs in every classroom.</h2>
        <p><?=nl2br(h($c['about']??'Okela STEM Center is bringing practical science, technology, engineering and mathematics to learners in rural Siaya.'))?></p>
        <a class="btn btn-secondary" href="about.php">Discover our story <span aria-hidden="true">→</span></a>
      </div>
      <div class="feature-image">
        <img src="uploads/launch-3.jpg" alt="Community members planting a tree at the Okela STEM Center launch" loading="lazy">
        <div class="feature-note"><b>Rooted in Rarieda</b><span>Building opportunity through learning and community.</span></div>
      </div>
    </div>
  </section>

  <section class="stats-bar">
    <div class="w grid">
      <?php for ($i=1;$i<=3;$i++): ?>
        <div class="stat-item"><b class="stat-number"><?=h($c["stat{$i}_n"]??'')?></b><span><?=h($c["stat{$i}_l"]??'')?></span></div>
      <?php endfor; ?>
    </div>
  </section>

  <section class="section-pad dark">
    <div class="w">
      <div class="section-heading">
        <span class="eyebrow">How it works</span>
        <h2>From curiosity to career.</h2>
        <p><?=h($c['vision']??'A practical pathway that helps learners explore, build confidence and imagine new futures.')?></p>
      </div>
      <div class="steps-grid">
        <article class="step-card"><span class="step-number">01</span><h3>Explore</h3><p>Learn by experimenting in biology, chemistry, physics and information technology.</p></article>
        <article class="step-card"><span class="step-number">02</span><h3>Discover</h3><p><?=h($c['pathways']??'Meet the many careers that grow from science and technology.')?></p></article>
        <article class="step-card"><span class="step-number">03</span><h3>Create</h3><p><?=h($c['innovation']??'Turn big questions into ideas, projects and solutions for the community.')?></p></article>
      </div>
    </div>
  </section>

  <section class="section-pad">
    <div class="w">
      <div class="section-heading">
        <span class="eyebrow">Our facilities</span>
        <h2>Space to experiment. Room to grow.</h2>
        <p>Purposeful learning spaces invite learners to move beyond theory and try things for themselves.</p>
      </div>
      <div class="grid">
        <?php $icons=['flask','microscope','computer','book']; foreach ($fac as $i=>$facility): ?>
          <article class="card"><div class="card-body"><span class="i"><?=site_icon($icons[$i%count($icons)])?></span><h3><?=h($facility['name'])?></h3><p><?=h($facility['description'])?></p><a class="text-link" href="facilities.php">Explore <span aria-hidden="true">→</span></a></div></article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section-pad">
    <div class="w">
      <div class="section-heading">
        <span class="eyebrow">Our community</span>
        <h2>Progress starts when we learn together.</h2>
      </div>
      <div class="grid">
        <a class="image-card" href="impact.php"><img src="uploads/launch-4.jpg" alt="Students celebrating at the centre launch" loading="lazy"><div class="image-card-content"><h3>For the next generation</h3><p>Opening more doors for curious learners.</p></div></a>
        <a class="image-card" href="impact.php"><img src="uploads/launch-9.jpg" alt="Community members gathered for the centre launch" loading="lazy"><div class="image-card-content"><h3>Rooted in community</h3><p>Growing opportunity together in Siaya.</p></div></a>
        <a class="image-card" href="leadership.php"><img src="uploads/launch-12.jpg" alt="Community leaders and partners at the launch" loading="lazy"><div class="image-card-content"><h3>Many hands, one vision</h3><p>Meet the people moving the work forward.</p></div></a>
      </div>
    </div>
  </section>

  <?php if ($news): ?>
    <section class="section-pad">
      <div class="w">
        <div class="section-heading"><span class="eyebrow">From Okela</span><h2>News &amp; updates.</h2></div>
        <div class="grid">
          <?php foreach ($news as $item): ?>
            <a class="card news" href="news.php?id=<?=$item['id']?>">
              <?php if ($item['image']): ?><img src="<?=h($item['image'])?>" alt="" loading="lazy"><?php endif; ?>
              <div class="card-body"><span class="news-meta"><?=date('j M Y',strtotime($item['created']))?></span><h3><?=h($item['title'])?></h3><p><?=h(mb_substr($item['body'],0,130))?>…</p><span class="text-link">Read story →</span></div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php programs_block(); schools_block(); stories_block(); partners_block(); ?>
</main>
<?php foot(); ?>
