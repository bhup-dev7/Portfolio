<section class="profile-intro experience-detail-page">
  <div class="profile-column">
    <p class="profile-label"><a href="/experience/">← Experience</a></p>
    <?php if ($experienceDetailType === 'certificate'): ?>
      <h1><?= e($experienceDetail['title']) ?></h1>
      <p class="experience-detail-meta"><?= e($experienceDetail['date']) ?></p>
      <section class="profile-section detail-copy"><p><strong><?= e($experienceDetail['issuer']) ?></strong></p><p><?= nl2br(e($experienceDetail['relevance'])) ?></p><?php if ($experienceDetail['credential_url']): ?><p><a href="<?= e($experienceDetail['credential_url']) ?>" target="_blank" rel="noopener">View credential →</a></p><?php endif ?></section>
    <?php else: ?>
      <p class="eyebrow"><?= e($experienceDetail['experience_type']) ?></p>
      <h1><?= e($experienceDetail['position']) ?></h1>
      <p class="experience-detail-meta"><?= e(trim($experienceDetail['start_date'] . ' — ' . $experienceDetail['end_date'], " —")) ?></p>
      <section class="profile-section detail-copy"><p><strong><?= e($experienceDetail['organization']) ?></strong></p><p><?= e($experienceDetail['location']) ?></p><p><?= nl2br(e($experienceDetail['summary'])) ?></p></section>
    <?php endif ?>
  </div>
</section>
