<?php
require 'inc.php';
$gallery = db()->query("SELECT * FROM gallery ORDER BY sort,id")->fetchAll();
if (!$gallery) {
    $gallery[] = ['type'=>'video','file'=>'uploads/launch-clip.mp4','caption'=>'Launch highlights'];
    $gallery[] = ['type'=>'video','file'=>'uploads/okela-story.mp4','caption'=>'The Okela story'];
}
$galleryFiles = [];
foreach ($gallery as $item) {
    $galleryFiles[strtolower(str_replace('\\','/',$item['file']))] = true;
}
foreach (['jpg','jpeg','png','webp','gif'] as $extension) {
    foreach (glob(__DIR__.'/uploads/*.'.$extension) as $imagePath) {
        $image = 'uploads/'.basename($imagePath);
        $key = strtolower($image);
        if (isset($galleryFiles[$key])) {
            continue;
        }
        $gallery[] = ['type'=>'image','file'=>$image,'caption'=>'Okela STEM Center community moment'];
        $galleryFiles[$key] = true;
    }
}
head('Gallery', 'gal');
pagehero('Our gallery', 'A community in motion.', 'Explore moments from the people, partnerships and ideas shaping Okela STEM Center.', 'uploads/launch-5.jpg');
?>
<main>
  <section class="section-pad">
    <div class="w">
      <div class="section-heading"><span class="eyebrow">Moments from Okela</span><h2>Stories worth sharing.</h2><p>Photographs and films from the launch and the community around the centre.</p></div>
      <div class="program-filters" role="group" aria-label="Filter gallery">
        <button class="program-filter" type="button" data-gallery-filter="all" aria-pressed="true">Everything</button>
        <button class="program-filter" type="button" data-gallery-filter="image" aria-pressed="false">Photos</button>
        <button class="program-filter" type="button" data-gallery-filter="video" aria-pressed="false">Videos</button>
      </div>
      <div class="gallery-grid">
        <?php foreach ($gallery as $item): ?>
          <?php if ($item['type']==='video'): ?>
            <figure class="gallery-item" data-gallery-type="video"><video controls preload="metadata" src="<?=h($item['file'])?>"></video><figcaption class="gallery-caption"><?=h($item['caption'])?></figcaption></figure>
          <?php else: ?>
            <button class="gallery-item" type="button" data-gallery-type="image" data-lightbox-src="<?=h($item['file'])?>" data-lightbox-alt="<?=h($item['caption'])?>" aria-label="View photo: <?=h($item['caption'])?>">
              <img loading="lazy" src="<?=h($item['file'])?>" alt="<?=h($item['caption'])?>"><span class="gallery-caption"><?=h($item['caption'])?></span>
            </button>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<div id="lb" role="dialog" aria-modal="true" aria-label="Photo viewer"><button class="btn" type="button" aria-label="Close photo">Close ×</button><img id="lbi" alt=""></div>
<script>
document.querySelectorAll('[data-gallery-filter]').forEach((button)=>button.addEventListener('click',()=>{
  const filter=button.dataset.galleryFilter;
  document.querySelectorAll('[data-gallery-filter]').forEach((item)=>item.setAttribute('aria-pressed',String(item===button)));
  document.querySelectorAll('[data-gallery-type]').forEach((item)=>item.hidden=filter!=='all'&&item.dataset.galleryType!==filter);
}));
const lightbox=document.querySelector('#lb');
document.querySelectorAll('[data-lightbox-src]').forEach((photo)=>photo.addEventListener('click',()=>{
  document.querySelector('#lbi').src=photo.dataset.lightboxSrc;
  document.querySelector('#lbi').alt=photo.dataset.lightboxAlt;
  lightbox.style.display='flex';
}));
lightbox.addEventListener('click',(event)=>{if(event.target===lightbox||event.target.closest('button'))lightbox.style.display='none'});
document.addEventListener('keydown',(event)=>{if(event.key==='Escape')lightbox.style.display='none'});
</script>
<?php foot(); ?>
