<?php
require 'inc.php';
$c = content();
if ($_SERVER['REQUEST_METHOD']==='POST'&&!empty($_POST['message'])&&empty($_POST['website'])) {
    db()->prepare("INSERT INTO messages(name,email,message) VALUES(?,?,?)")->execute([
        mb_substr($_POST['name'],0,120),
        mb_substr($_POST['email'],0,160),
        mb_substr($_POST['message'],0,3000)
    ]);
    header('Location: contact.php?sent=1');
    exit;
}
head('Contact', 'contact');
pagehero('Contact us', 'Let’s make something possible.', 'Schools, parents, partners and well-wishers are all welcome.', 'uploads/launch-7.jpg');
?>
<main>
  <section class="section-pad">
    <div class="w">
      <div class="section-heading"><span class="eyebrow">Start a conversation</span><h2>We’d love to hear from you.</h2><p>Reach out about programs, partnerships, visits or ways to support STEM learning in Rarieda.</p></div>
      <div class="contact-layout">
        <div class="contact-panel">
          <img src="uploads/launch-14.jpg" alt="" loading="lazy">
          <div class="contact-panel-content">
            <h2>Visit or reach us.</h2>
            <p><?=h($c['address']??'')?> <br><a href="tel:<?=h(preg_replace('/[^0-9+]/','',$c['phone']??''))?>"><?=h($c['phone']??'')?></a><br><a href="mailto:<?=h($c['email']??'')?>"><?=h($c['email']??'')?></a></p>
          </div>
        </div>
        <form method="post" class="contact-form">
          <?php if (isset($_GET['sent'])): ?><p class="form-success" role="status"><b>Thank you. Your message has been received.</b></p><?php endif; ?>
          <label for="contact-name">Your name</label><input id="contact-name" name="name" autocomplete="name" placeholder="Your name" required>
          <label for="contact-email">Email address</label><input id="contact-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required>
          <label for="contact-message">How can we help?</label><textarea id="contact-message" name="message" rows="5" placeholder="Write your message..." required></textarea>
          <input name="website" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">
          <button class="btn" type="submit">Send message <span aria-hidden="true">→</span></button>
        </form>
      </div>
    </div>
  </section>
</main>
<?php foot(); ?>
