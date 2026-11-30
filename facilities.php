<?php
require 'inc.php';
$c = content();
$facilities = db()->query("SELECT * FROM facilities ORDER BY sort")->fetchAll();
head('Facilities', 'fac');
pagehero('Our facilities', 'Space to explore. Room to grow.', 'Hands-on learning spaces connecting learners to the tools and confidence to ask bigger questions.', 'uploads/launch-4.jpg');
?>
<main>
  <section class="section-pad">
    <div class="w">
      <div class="section-heading"><span class="eyebrow">Learning spaces</span><h2>Explore the centre.</h2><p>Each space supports practical learning and discovery across science, technology, engineering and mathematics.</p></div>
      <?php if ($facilities): ?>
        <div class="grid">
          <?php $icons=['flask','microscope','computer','book']; foreach ($facilities as $i=>$facility): ?>
            <article class="card"><div class="card-body"><span class="i"><?=site_icon($icons[$i%count($icons)])?></span><h3><?=h($facility['name'])?></h3><p><?=h($facility['description'])?></p></div></article>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="empty-state">Facility information is being updated. Please check back soon.</div>
      <?php endif; ?>
    </div>
  </section>

  <section class="section-pad dark" id="teachers">
    <div class="w feature-grid">
      <div>
        <span class="eyebrow">Teacher development</span>
        <h2>Equip the people who inspire.</h2>
        <p><?=h($c['teachers']??'We support teachers with practical approaches that bring science to life in the classroom.')?></p>
        <a class="btn" href="programs.php">View teacher programs <span aria-hidden="true">→</span></a>
      </div>
      <div class="feature-image"><img src="uploads/launch-10.jpg" alt="Teachers and community members attending the centre launch" loading="lazy"><div class="feature-note"><b>Learning grows through people</b><span>Supporting educators to make curiosity contagious.</span></div></div>
    </div>
  </section>

  <section class="section-pad">
    <div class="w">
      <div class="section-heading"><span class="eyebrow">Built with community</span><h2>A centre shaped by its people.</h2></div>
      <div class="facility-highlight">
        <img src="uploads/launch-5.jpg" alt="Community members gathered under a tent at the launch" loading="lazy">
        <img src="uploads/launch-7.jpg" alt="Community leaders attending the Okela STEM Center launch" loading="lazy">
        <img src="uploads/launch-14.jpg" alt="Guests and partners sharing a moment at the launch" loading="lazy">
      </div>
    </div>
  </section>
</main>
<?php foot(); ?>
