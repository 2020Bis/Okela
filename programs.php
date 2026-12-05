<?php
require 'inc.php';
head('Programs', 'prog');
pagehero('Our programs', 'Learn by doing. Grow by creating.', 'Practical STEM learning for learners, teachers and future health innovators in Rarieda.', 'uploads/launch-6.jpg');

$programs = items('programs');
$filters = [];
$programAudiences = [];

foreach ($programs as $program) {
    $tag = trim((string)$program['subtitle']);
    $tagKey = strtolower($tag);

    if (in_array($tagKey, ['education', 'learner', 'learners'], true)) {
        $audience = 'learners';
        $label = 'Learners';
    } elseif (in_array($tagKey, ['teacher', 'teachers'], true)) {
        $audience = 'teachers';
        $label = 'Teachers';
    } elseif (in_array($tagKey, ['career', 'careers'], true)) {
        $audience = 'careers';
        $label = 'Careers';
    } else {
        $audience = $tagKey !== '' ? preg_replace('/[^a-z0-9]+/', '-', $tagKey) : 'other';
        $label = $tag !== '' ? $tag : 'Other programs';
    }

    $programAudiences[] = ['key' => $audience, 'label' => $label];
    $filters[$audience] = $label;
}

?>
<main><section class="programs-section section-pad">
  <div class="w">
    <span class="pill">Explore pathways</span>
    <h2>Practical learning, real-world pathways</h2>
    <p class="programs-intro">Find the program that fits you. Each initiative connects hands-on STEM learning with the people and opportunities that help it grow.</p>

    <?php if ($programs): ?>
      <div class="program-filters" role="group" aria-label="Filter programs by audience">
        <button class="program-filter" type="button" data-program-filter="all" aria-pressed="true">All programs</button>
        <?php foreach ($filters as $key => $label): ?>
          <button class="program-filter" type="button" data-program-filter="<?=h($key)?>" aria-pressed="false"><?=h($label)?></button>
        <?php endforeach; ?>
      </div>

      <div class="program-grid">
        <?php foreach ($programs as $index => $program): ?>
          <?php $audience = $programAudiences[$index]; ?>
          <article class="program-card" data-program-audience="<?=h($audience['key'])?>">
            <?php
              $fallbackImages=['learners'=>'uploads/launch-4.jpg','teachers'=>'uploads/launch-7.jpg','careers'=>'uploads/launch-13.jpg'];
              $image=$program['image'] ?: ($fallbackImages[$audience['key']] ?? 'uploads/launch-1.jpg');
              $fallbackAltImages=['learners'=>'Okela learners sharing a performance at the launch','teachers'=>'A speaker addressing guests at the Okela launch','careers'=>'Community and government representatives at the centre launch'];
              $imageAlt=$program['image'] ? $program['title'] : ($fallbackAltImages[$audience['key']] ?? 'Okela community members at the centre launch');
            ?>
            <img class="program-card-image" src="<?=h($image)?>" alt="<?=h($imageAlt)?>" loading="lazy">
            <div class="program-card-content">
              <span class="program-tag"><?=h($audience['label'])?></span>
              <h3><?=h($program['title'])?></h3>
              <?php if (!empty($program['duration'])): ?>
                <span class="program-duration">Duration: <?=h($program['duration'])?></span>
              <?php endif; ?>
              <p><?=h($program['body'])?></p>
              <a class="program-link" href="<?=h($program['link'] ?: 'contact.php')?>"><?= $program['link'] ? 'Learn more' : 'Ask about this program' ?></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="program-empty">Program details are being updated. Please check back soon.</p>
    <?php endif; ?>
  </div>
</section>
<script>
document.querySelectorAll('[data-program-filter]').forEach((button) => {
  button.addEventListener('click', () => {
    const audience = button.dataset.programFilter;
    document.querySelectorAll('[data-program-filter]').forEach((filter) => {
      filter.setAttribute('aria-pressed', String(filter === button));
    });
    document.querySelectorAll('[data-program-audience]').forEach((card) => {
      card.hidden = audience !== 'all' && card.dataset.programAudience !== audience;
    });
  });
});
</script>
</main>
<?php foot(); ?>
