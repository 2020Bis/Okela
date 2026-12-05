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

  <section class="launch-fact">
    <div class="w launch-fact-grid">
      <figure class="launch-fact-photo">
        <img src="uploads/launch-1.jpg" alt="Learners and community members at the Okela STEM Center launch" loading="lazy">
        <figcaption>Okela STEM Center launch at Okela Primary School</figcaption>
      </figure>
      <div class="launch-fact-copy">
        <span class="eyebrow">What the launch set in motion</span>
        <h2>Practical science can open more doors.</h2>
        <div class="launch-fact-stat">
          <strong>3</strong>
          <p>learners at Okela Primary School were studying Physics at the time of the centre’s launch.</p>
        </div>
        <p>The centre is intended to give learners from neighbouring schools practical access to Chemistry, Biology, Physics and information technology laboratories.</p>
        <p>Launch speakers highlighted more than healthcare: stronger science learning can nurture future scientists, engineers and technology innovators, while teachers help learners build curiosity and confidence.</p>
        <div class="launch-pathways">
          <strong>Future pathways highlighted at launch</strong>
          <div><span>Medicine, nursing and pharmacy</span><span>Medical laboratory science</span><span>Engineering and research</span><span>Biomedical engineering</span><span>Science and technology innovation</span><span>Health technology</span></div>
        </div>
        <p class="launch-future">These are possibilities described at launch, not services or guaranteed outcomes. Speakers also pointed to potential innovation in disease diagnosis, medical equipment and health information systems.</p>
        <small>Sources: <a href="https://www.the-star.co.ke/counties/nyanza/2026-11-21-okela-stem-centre-to-boost-access-to-science-education" target="_blank" rel="noopener noreferrer">The Star</a>, 21 November 2026; the <a href="https://www.facebook.com/profile.php?id=61550765693035" target="_blank" rel="noopener noreferrer">State Department for Medical Services - Kenya</a> and public launch updates.</small>
      </div>
    </div>
  </section>

  <section class="section-pad">
    <div class="w feature-grid">
      <div>
        <span class="eyebrow">Locally rooted</span>
        <h2>Impact grows when opportunity is shared.</h2>
        <p>Okela STEM Center is creating a place where neighbouring schools, learners and educators can meet practical science and new possibilities.</p>
        <a class="btn btn-secondary" href="programs.php">Explore our programs</a>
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
