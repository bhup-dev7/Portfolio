<section class="profile-intro research-detail-page">
  <div class="profile-column">
    <p class="profile-label"><a href="/research/">← Research</a></p>
    <p class="eyebrow"><?= e($researchDetail['category']) ?></p>
    <h1><?= e($researchDetail['title']) ?></h1>
    <p class="research-detail-meta"><?= e($researchDetail['status']) ?></p>
    <section class="profile-section detail-copy">
      <p><?= nl2br(e($researchDetail['description'])) ?></p>
      <?php if ($researchDetail['methodology']): ?><h2>Approach</h2><p><?= nl2br(e($researchDetail['methodology'])) ?></p><?php endif ?>
      <?php if ($researchDetail['tools_used']): ?><h2>Tools</h2><div class="tag-row"><?php foreach (array_filter(array_map('trim', explode(',', (string) $researchDetail['tools_used']))) as $tool): ?><span class="tag"><?= e($tool) ?></span><?php endforeach ?></div><?php endif ?>
    </section>
  </div>
</section>
