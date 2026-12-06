<section class="profile-section projects-page-list"><div class="profile-column">
  <div class="simple-project-list">
    <?php foreach ($projects as $project): ?>
      <a class="simple-project" href="/projects/<?= e(rawurlencode($project['slug'])) ?>/?from=projects">
        <span><strong><?= e($project['title']) ?></strong><?php if ($project['role']): ?> <small>· <?= e($project['role']) ?></small><?php endif ?></span>
        <span aria-hidden="true">↗</span>
      </a>
    <?php endforeach ?>
  </div>
</div></section>
