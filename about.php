<?php
require 'inc.php';
$c = content();
head('About Us', 'about');
pagehero('Our story', 'A place for learning to take root.', 'Education, technology and human potential working together for rural Siaya.', 'uploads/launch-2.jpg');
?>
<main>
  <section class="about-intro">
    <div class="w about-intro-grid">
      <div class="about-intro-copy">
        <span class="eyebrow">About Okela</span>
        <h2>Who we are</h2>
        <p><?=nl2br(h($c['about']??''))?></p>
        <a class="btn" href="programs.php">Explore our programs</a>
      </div>
      <div class="about-intro-image">
        <img src="uploads/WhatsApp Image 2026-11-20 at 17.44.22.jpeg" alt="Okela community members sharing a moment at the centre" loading="lazy">
      </div>
    </div>
  </section>

  <section class="about-values">
    <div class="w about-values-grid">
      <article class="about-value-card reveal-from-left">
        <img src="uploads/launch-1.jpg" alt="" loading="lazy">
        <div class="about-value-content">
          <h2>Our vision</h2>
          <p><?=h($c['vision']??'A future where every learner can build confidence through science, technology and critical thinking.')?></p>
        </div>
      </article>
      <article class="about-value-card reveal-from-right">
        <img src="uploads/WhatsApp Image 2026-11-20 at 19.56.329.jpeg" alt="" loading="lazy">
        <div class="about-value-content">
          <h2>Our mission</h2>
          <p>To make practical STEM learning accessible, nurture curiosity and help rural learners discover pathways into health, science and innovation.</p>
        </div>
      </article>
    </div>
  </section>

  <section class="section-pad dark" id="why">
    <div class="w feature-grid">
      <div>
        <span class="eyebrow">Why STEM matters</span>
        <h2>Building the future health workforce.</h2>
        <p><?=h($c['pathways']??'')?></p>
        <p><?=h($c['innovation']??'')?></p>
        <a class="btn" href="impact.php">See our impact</a>
      </div>
      <div class="feature-image">
        <img src="uploads/launch-3.jpg" alt="A community member planting a tree at the Okela launch" loading="lazy">
        <div class="feature-note"><b>Growing a better tomorrow</b><span>Investing in people, place and possibility.</span></div>
      </div>
    </div>
  </section>

  <section class="section-pad">
    <div class="w">
      <div class="section-heading"><span class="eyebrow">Our values</span><h2>What guides the work.</h2></div>
      <div class="grid">
        <?php foreach (items('values') as $value): ?>
          <article class="card"><div class="card-body"><h3><?=h($value['title'])?></h3><p><?=h($value['body'])?></p></div></article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php $timeline=items('timeline'); if ($timeline): ?>
    <section class="section-pad">
      <div class="w feature-grid">
        <div>
          <span class="eyebrow">Our journey</span>
          <h2>Small beginnings. A growing vision.</h2>
          <div class="tl">
            <?php foreach ($timeline as $milestone): ?>
              <div><em><?=h($milestone['subtitle'])?></em><h3><?=h($milestone['title'])?></h3><p><?=h($milestone['body'])?></p></div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="feature-image"><img src="uploads/launch-6.jpg" alt="Learners sharing a moment at the Okela STEM Center launch" loading="lazy"></div>
      </div>
    </section>
  <?php endif; ?>

  <section class="section-pad">
    <div class="w">
      <div class="section-heading"><span class="eyebrow">Meet the people</span><h2>One mission, many contributors.</h2></div>
      <div class="grid">
        <a class="image-card" href="leadership.php"><img src="uploads/launch-11.jpg" alt="Okela representative speaking at the centre launch" loading="lazy"><div class="image-card-content"><h3>Our leadership</h3><p>Meet the team behind the vision.</p></div></a>
        <a class="image-card" href="impact.php"><img src="uploads/launch-12.jpg" alt="Partners and community members at the centre launch" loading="lazy"><div class="image-card-content"><h3>Our impact</h3><p>See how the community is coming together.</p></div></a>
      </div>
    </div>
  </section>
</main>
<?php foot(); ?>
