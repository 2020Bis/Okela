<?php
require 'inc.php';
$c = content();
head('Our Impact', 'impact');
pagehero('Our impact', 'A community moving forward together.', $c['impact_intro']??'Measuring what practical learning can make possible for learners, families and schools.', 'uploads/launch-9.jpg');
?>
<main>
  <section class="stats-bar">
    <div class="w grid">
      <?php for ($i=1;$i<=3;$i++): ?>
        <div class="stat-item"><b class="stat-number"><?=h($c["stat{$i}_n"]??'')?></b><span><?=h($c["stat{$i}_l"]??'')?></span></div>
      <?php endfor; ?>
    </div>
  </section>

  <section class="section-pad">
    <div class="w feature-grid">
      <div>
        <span class="eyebrow">Locally rooted</span>
        <h2>Impact grows when opportunity is shared.</h2>
        <p>Okela STEM Center is creating a place where neighbouring schools, learners and educators can meet practical science and new possibilities.</p>
        <a class="btn btn-secondary" href="programs.php">Explore our programs <span aria-hidden="true">→</span></a>
      </div>
      <div class="impact-photo-grid">
        <img src="uploads/launch-8.jpg" alt="Families and community members at the centre launch" loading="lazy">
        <img src="uploads/launch-12.jpg" alt="Partners and community leaders gathered at the launch" loading="lazy">
        <img src="uploads/launch-3.jpg" alt="Community members planting a tree at the launch" loading="lazy">
      </div>
    </div>
  </section>

  <?php schools_block(); stories_block(); partners_block(); ?>
</main>
<?php foot(); ?>
