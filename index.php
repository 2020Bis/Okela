<?php
require 'inc.php';
$c = content();
$fac = db()->query("SELECT * FROM facilities ORDER BY sort")->fetchAll();
$news = db()->query("SELECT * FROM news WHERE published=1 ORDER BY created DESC LIMIT 3")->fetchAll();
$heroImage = !empty($c['hero_image']) ? $c['hero_image'] : 'uploads/launch-1.jpg';
$heroTitle = trim((string)($c['hero_title']??''));
$useRefreshHeadline = $heroTitle==='' || strcasecmp($heroTitle,'Innovate. Create. Transform.')===0 || strcasecmp($heroTitle,'Innovate · Create · Transform')===0;
$heroTitleParts = preg_split('/(\b(?:Innovate|Create|Transform)\b)/i', $heroTitle, -1, PREG_SPLIT_DELIM_CAPTURE);
$heroWordStyles = ['innovate'=>'hero-word-innovate','create'=>'hero-word-create','transform'=>'hero-word-transform'];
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
        <h1 class="hero-manifesto"><span class="hero-word hero-word-innovate">Innovate</span><b>·</b> <span class="hero-word hero-word-create">Create</span><b>·</b> <span class="hero-word hero-word-transform">Transform</span></h1>
      <?php else: ?>
        <h1 class="hero-manifesto"><?php foreach ($heroTitleParts as $part): $wordStyle=$heroWordStyles[strtolower($part)]??''; ?><?php if($wordStyle): ?><span class="hero-word <?=h($wordStyle)?>"><?=h($part)?></span><?php else: ?><?=h($part)?><?php endif; ?><?php endforeach; ?></h1>
      <?php endif; ?>
      <p class="hero-sub"><?=h($c['hero_sub']??'Practical science, technology, engineering and mathematics — bringing real laboratories and hands-on discovery to the schools that need them most.')?></p>
      <div class="hero-ctas">
        <a class="btn" href="facilities.php">Explore facilities</a>
        <a class="btn btn-ghost" href="about.php">Our story</a>
      </div>
      <div class="hero-stats">
        <div><strong><?=h($c['stat1_n']??'4')?></strong><span><?=h($c['stat1_l']??'Planned learning laboratories')?></span></div>
        <div><strong><?=h($c['stat2_n']??'Many')?></strong><span><?=h($c['stat2_l']??'Neighbouring schools to serve')?></span></div>
        <div><strong>2026</strong><span>Year launched</span></div>
      </div>
    </div>
    <?php if ($fac): ?>
      <div class="quick">
        <?php foreach (array_slice($fac,0,4) as $facility): ?>
          <a href="facilities.php">
            <span><b><?=h($facility['name'])?></b><small>Explore this facility</small></span>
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
        <a class="btn btn-secondary" href="about.php">Discover our story</a>
      </div>
      <div class="feature-image">
        <img src="uploads/WhatsApp Image 2026-11-20 at 19.51.51.jpeg" alt="Government and community representatives attending the Okela launch" loading="lazy">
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

  <section class="section-pad launch-story">
    <div class="w feature-grid">
      <div>
        <span class="eyebrow">A new chapter · November 2026</span>
        <h2>More room for every learner to do science.</h2>
        <p>Okela STEM Centre was launched at Okela Primary School in Rarieda on 20 November 2026. At the launch, speakers described a centre intended to widen access to practical science learning for neighbouring schools.</p>
        <p>The plan includes Chemistry, Biology, Physics and information technology laboratories. Speakers also emphasized the role of teachers, hands-on experimentation and stronger participation in science as foundations for future careers and community innovation.</p>
        <a class="btn btn-secondary" href="impact.php">Explore the impact</a>
        <a class="text-link" href="news.php">Read the launch story</a>
        <p class="launch-story-sources">Based on <a href="https://www.the-star.co.ke/counties/nyanza/2026-11-21-okela-stem-centre-to-boost-access-to-science-education" target="_blank" rel="noopener noreferrer">The Star’s launch report</a> and public updates from the <a href="https://www.facebook.com/profile.php?id=61550765693035" target="_blank" rel="noopener noreferrer">State Department for Medical Services - Kenya</a>.</p>
      </div>
      <div class="impact-photo-grid">
        <img src="uploads/launch-10.jpg" alt="A speaker sharing remarks at the Okela STEM Center launch" loading="lazy">
        <img src="uploads/WhatsApp Image 2026-11-20 at 19.56.32.jpeg" alt="Community leaders in conversation at the Okela launch" loading="lazy">
        <img src="uploads/launch-3.jpg" alt="Community tree planting at the Okela launch" loading="lazy">
      </div>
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
        <article class="step-card">
          <figure class="section-card-photo"><img src="uploads/launch-4.jpg" alt="Okela learners sharing a performance at the centre launch" loading="lazy"><figcaption>Launch day at Okela</figcaption></figure>
          <div class="step-card-content"><span class="step-number">01</span><h3>Explore</h3><p>Learn by experimenting in biology, chemistry, physics and information technology.</p></div>
        </article>
        <article class="step-card">
          <figure class="section-card-photo"><img src="uploads/launch-8.jpg" alt="Learners, families and community members gathered at the launch" loading="lazy"><figcaption>A vision for hands-on learning</figcaption></figure>
          <div class="step-card-content"><span class="step-number">02</span><h3>Discover</h3><p><?=h($c['pathways']??'Meet the many careers that grow from science and technology.')?></p></div>
        </article>
        <article class="step-card">
          <figure class="section-card-photo"><img src="uploads/WhatsApp Image 2026-11-20 at 17.44.22.jpeg" alt="Okela community members sharing a joyful moment at the launch" loading="lazy"><figcaption>Ideas grow through action</figcaption></figure>
          <div class="step-card-content"><span class="step-number">03</span><h3>Create</h3><p><?=h($c['innovation']??'Turn big questions into ideas, projects and solutions for the community.')?></p></div>
        </article>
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
        <?php
          $facilityPhotos=[
            'chemistry'=>'uploads/launch-5.jpg',
            'biology'=>'uploads/launch-9.jpg',
            'physics'=>'uploads/launch-6.jpg',
            'it'=>'uploads/launch-12.jpg',
          ];
          foreach ($fac as $facility):
            $facilityName=(string)$facility['name'];
            $facilityKey=strtolower($facilityName);
            $facilityPhoto='uploads/launch-5.jpg';
            foreach ($facilityPhotos as $subject=>$photo) {
              if (strpos($facilityKey,$subject)!==false) {
                $facilityPhoto=$photo;
                break;
              }
            }
        ?>
          <article class="card home-facility-card">
            <figure class="section-card-photo"><img src="<?=h($facilityPhoto)?>" alt="Okela community at the STEM Center launch" loading="lazy"><figcaption>From the Okela launch</figcaption></figure>
            <div class="card-body"><h3><?=h($facility['name'])?></h3><p><?=h($facility['description'])?></p><a class="text-link" href="facilities.php">Explore</a></div>
          </article>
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
        <a class="image-card" href="impact.php"><img src="uploads/launch-4.jpg" alt="Okela learners performing at the centre launch" loading="lazy"><div class="image-card-content"><h3>For the next generation</h3><p>Opening more doors for curious learners.</p></div></a>
        <a class="image-card" href="impact.php"><img src="uploads/WhatsApp Image 2026-11-20 at 19.56.329.jpeg" alt="Okela Centre leaders and guests interacting at the launch" loading="lazy"><div class="image-card-content"><h3>Rooted in community</h3><p>Growing opportunity together in Siaya.</p></div></a>
        <a class="image-card" href="leadership.php"><img src="uploads/WhatsApp Image 2026-11-20 at 17.44.31.jpeg" alt="Okela representatives greeting a partner at the launch" loading="lazy"><div class="image-card-content"><h3>Many hands, one vision</h3><p>Meet the people moving the work forward.</p></div></a>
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
              <div class="card-body"><span class="news-meta"><?=date('j M Y',strtotime($item['created']))?></span><h3><?=h($item['title'])?></h3><p><?=h(mb_substr($item['body'],0,130))?>…</p><span class="text-link">Read story</span></div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php programs_block(); schools_block(); stories_block(); partners_block(); ?>
</main>
<?php foot(); ?>
