<section class="section page-hero"><div class="container">
  <div class="page-hero-grid">
    <div class="reveal"><p class="eyebrow">Skills</p><h1>A practical <em>toolkit.</em></h1></div>
    <div class="page-hero-copy reveal"><p>My strongest work happens when clinical context and technical execution are considered together—not as separate disciplines.</p></div>
  </div>
</div></section>
<section class="section section-alt"><div class="container">
  <div class="skills-list reveal">
  <?php foreach ($skillGroups as $group): ?>
    <?php if ($group[1]): ?>
      <article class="skill-row"><h2><?= e($group[0]) ?></h2><div class="skill-pills"><?php foreach ($group[1] as $skill): ?><span class="skill-pill"><?= e($skill['name']) ?></span><?php endforeach ?></div></article>
    <?php endif ?>
  <?php endforeach ?>
  </div>
</div></section>
