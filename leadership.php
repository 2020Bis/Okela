<?php
require 'inc.php';
$c = content();
$team = items('team');
head('Leadership', 'leadership');
pagehero('Our leadership', 'People who believe in what learners can become.', 'Meet the team working to move practical STEM education forward in Rarieda.', 'uploads/launch-11.jpg');
?>
<main>
  <?php if (!empty($c['leader_quote'])): ?>
    <section class="section-pad">
      <div class="w"><blockquote class="q">“<?=h($c['leader_quote'])?>”<br><small><?=h($c['leader_by']??'')?></small></blockquote></div>
    </section>
  <?php endif; ?>

  <section class="section-pad">
    <div class="w">
      <div class="section-heading"><span class="eyebrow">The people behind the mission</span><h2>Leadership at Okela.</h2><p>Our team brings together a shared commitment to education, community and possibility.</p></div>
      <?php if ($team): ?>
        <div class="team">
          <?php foreach ($team as $member): ?>
            <article class="tm">
              <?=avatar($member)?>
              <div class="tm-info"><h3><?=h($member['title'])?></h3><small><?=h($member['subtitle'])?></small><p><?=h($member['body'])?></p></div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="empty-state">Leadership profiles are being updated. Please check back soon.</div>
      <?php endif; ?>
    </div>
  </section>

  <section class="section-pad">
    <div class="w">
      <div class="feature-grid">
        <div class="feature-image"><img src="uploads/launch-12.jpg" alt="Community leaders and partners at the centre launch" loading="lazy"></div>
        <div class="join"><div><h3>Be part of the work.</h3><p>We welcome people and organisations who share our vision for STEM education.</p></div><a class="btn" href="contact.php">Get in touch <span aria-hidden="true">→</span></a></div>
      </div>
    </div>
  </section>
</main>
<?php foot(); ?>
