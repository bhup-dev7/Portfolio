<section class="section page-hero contact-hero"><div class="container">
  <div class="page-hero-grid"><div class="reveal"><p class="eyebrow">Contact</p><h1>Have a meaningful problem <em>worth solving?</em></h1></div><div class="page-hero-copy reveal"><p>I’m open to collaborations, research, internships, and roles at the meeting point of health, data, and technology.</p></div></div>
  <div class="contact-grid reveal">
    <div class="contact-info"><a href="mailto:bhupendra9864@gmail.com">bhupendra9864@gmail.com</a><a href="tel:+9779864606078">+977 9864606078</a><a href="https://www.linkedin.com/in/bhupendraneupane" target="_blank" rel="noopener">LinkedIn</a><a href="https://github.com/bhup-dev7" target="_blank" rel="noopener">GitHub</a></div>
    <form method="post" novalidate>
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <?php if ($contactSuccess): ?><p class="status-message" role="status">Thank you. Your message has been received.</p><?php endif ?>
      <?php if (!empty($contactError)): ?><p role="alert"><?= e($contactError) ?></p><?php endif ?>
      <div class="field" hidden><label>Website</label><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
      <div class="field"><label for="name">Name *</label><input id="name" name="name" autocomplete="name" required maxlength="120"></div>
      <div class="field"><label for="email">Email *</label><input id="email" name="email" type="email" autocomplete="email" required maxlength="254"></div>
      <div class="field"><label for="subject">Subject *</label><input id="subject" name="subject" required maxlength="200"></div>
      <div class="field"><label for="message">Message *</label><textarea id="message" name="message" required maxlength="5000" rows="6"></textarea></div>
      <button class="button primary" type="submit">Send message</button>
    </form>
  </div>
</div></section>
