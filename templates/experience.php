<?php
$experienceGroups = [
  'Professional Experience' => [],
  'Academic Experience' => [],
  'Volunteer Experience' => [],
];
$academicCertificates = [];
$volunteerCertificates = [];
foreach ($certificateItems as $item) {
    $certificateText = strtolower((string) ($item['title'] ?? '') . ' ' . (string) ($item['category'] ?? '') . ' ' . (string) ($item['relevance'] ?? ''));
    if (str_contains($certificateText, 'volunteer')) {
        $volunteerCertificates[] = $item;
    } else {
        $academicCertificates[] = $item;
    }
}
foreach ($experienceEntries as $entry) {
    $type = strtolower((string) ($entry['experience_type'] ?? ''));
    $group = str_contains($type, 'volunteer') || str_contains($type, 'community')
        ? 'Volunteer Experience'
        : (str_contains($type, 'academic') || str_contains($type, 'research') || str_contains($type, 'education') || str_contains($type, 'clinical')
            ? 'Academic Experience'
            : 'Professional Experience');
    $experienceGroups[$group][] = $entry;
}
?>
<?php foreach ($experienceGroups as $groupName => $entries): ?>
<section class="profile-section experience-section">
  <div class="profile-column">
    <h2><?= e($groupName) ?></h2>
    <?php $groupCertificates = $groupName === 'Volunteer Experience' ? $volunteerCertificates : ($groupName === 'Academic Experience' ? $academicCertificates : []); ?>
    <?php if ($groupName === 'Volunteer Experience' && ($entries || $groupCertificates)): ?>
      <div class="simple-project-list volunteer-project-list">
        <?php foreach ($groupCertificates as $item): ?>
          <a class="simple-project" href="/experience/detail/certificate-<?= e((string) $item['id']) ?>/"><span><strong><?= e($item['title']) ?></strong></span><span aria-hidden="true">↗</span></a>
        <?php endforeach ?>
        <?php foreach ($entries as $entry): ?>
          <a class="simple-project" href="/experience/detail/<?= e((string) $entry['id']) ?>/"><span><strong><?= e($entry['position']) ?></strong></span><span aria-hidden="true">↗</span></a>
        <?php endforeach ?>
      </div>
    <?php elseif ($entries || $groupCertificates): ?>
      <div class="simple-project-list experience-detail-list">
        <?php foreach ($entries as $entry): ?>
          <a class="simple-project" href="/experience/detail/<?= e((string) $entry['id']) ?>/"><span><strong><?= e($entry['position']) ?></strong></span><span aria-hidden="true">↗</span></a>
        <?php endforeach ?>
      </div>
      <?php if ($groupCertificates): ?>
        <div class="simple-project-list experience-detail-list">
          <?php foreach ($groupCertificates as $item): ?>
            <a class="simple-project" href="/experience/detail/certificate-<?= e((string) $item['id']) ?>/"><span><strong><?= e($item['title']) ?></strong></span><span aria-hidden="true">↗</span></a>
          <?php endforeach ?>
        </div>
      <?php endif ?>
    <?php else: ?>
      <p class="muted">More experience in this area will be added soon.</p>
    <?php endif ?>
  </div>
</section>
<?php if ($groupName === 'Professional Experience'): ?>
<section class="profile-section experience-section">
  <div class="profile-column">
    <h2>Project Experience</h2>
    <?php if ($projectExperienceEntries): ?>
      <div class="simple-project-list">
        <?php foreach ($projectExperienceEntries as $project): ?>
          <a class="simple-project" href="/projects/<?= e(rawurlencode($project['slug'])) ?>/?from=experience">
            <span><strong><?= e($project['title']) ?></strong></span>
            <span aria-hidden="true">↗</span>
          </a>
        <?php endforeach ?>
      </div>
    <?php else: ?>
      <p class="muted">Project experience will be added soon.</p>
    <?php endif ?>
  </div>
</section>
<?php endif ?>
<?php endforeach ?>

