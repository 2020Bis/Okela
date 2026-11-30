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

function programIconSvg($audience) {
    if ($audience === 'teachers') {
        return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/><path d="M4 5.5v16M8 7h8M8 11h7"/></svg>';
    }
    if ($audience === 'careers') {
        return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2"/></svg>';
    }
    return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 3h6M10 3v6l-5.2 9.1A2 2 0 0 0 6.5 21h11a2 2 0 0 0 1.7-2.9L14 9V3"/><path d="M7.5 16h9M9 13h6"/></svg>';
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
              $fallbackImages=['learners'=>'uploads/launch-4.jpg','teachers'=>'uploads/launch-10.jpg','careers'=>'uploads/launch-13.jpg'];
              $image=$program['image'] ?: ($fallbackImages[$audience['key']] ?? 'uploads/launch-1.jpg');
            ?>
            <img class="program-card-image" src="<?=h($image)?>" alt="Okela STEM Center community at the launch" loading="lazy">
            <div class="program-card-content">
              <span class="program-icon"><?=programIconSvg($audience['key'])?></span>
              <span class="program-tag"><?=h($audience['label'])?></span>
              <h3><?=h($program['title'])?></h3>
              <?php if (!empty($program['duration'])): ?>
                <span class="program-duration">Duration: <?=h($program['duration'])?></span>
              <?php endif; ?>
              <p><?=h($program['body'])?></p>
              <a class="program-link" href="<?=h($program['link'] ?: 'contact.php')?>"><?= $program['link'] ? 'Learn more' : 'Ask about this program' ?> <span aria-hidden="true">→</span></a>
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
