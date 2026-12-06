<?php
$researchGroups = ['Publication' => [], 'Ongoing' => []];
foreach ($researchItems as $item) {
    $group = str_contains(strtolower((string) ($item['status'] ?? '')), 'ongoing') ? 'Ongoing' : 'Publication';
    $researchGroups[$group][] = $item;
}
foreach ($researchGroups as $groupName => $items):
?>
<section class="profile-section research-section">
  <div class="profile-column">
    <h2><?= e($groupName) ?></h2>
    <?php if ($items): ?>
      <div class="content-list">
        <?php foreach ($items as $item): ?>
          <a class="simple-project" href="/research/detail/<?= e((string) $item['id']) ?>/"><span><strong><?= e($item['title']) ?></strong></span><span aria-hidden="true">↗</span></a>
        <?php endforeach ?>
      </div>
    <?php else: ?>
      <p class="muted">No <?= strtolower(e($groupName)) ?> research listed yet.</p>
    <?php endif ?>
  </div>
</section>
<?php endforeach ?>
