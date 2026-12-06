<section class="section case-hero case-hero-long"><div class="container">
  <?php $backToExperience = ($_GET['from'] ?? '') === 'experience'; ?>
  <p class="reveal"><a class="back-link" href="<?= $backToExperience ? '/experience/' : '/projects/' ?>"><?= $backToExperience ? '← Experience' : '← All projects' ?></a></p>
  <div class="case-hero-grid">
    <div class="reveal"><p class="eyebrow">Case study</p><h1><?= e($project['title']) ?></h1></div>
    <div class="reveal case-summary"><p><?= e($project['description']) ?></p><?php foreach (array_filter(array_map('trim', explode(',', (string) $project['tech_stack']))) as $tech): ?><span class="tag"><?= e($tech) ?></span><?php endforeach ?></div>
  </div>
  <div class="card-actions reveal">
    <?php if ($project['source_code_url']): ?><a class="button" href="<?= e($project['source_code_url']) ?>" target="_blank" rel="noopener">GitHub</a><?php endif ?>
    <?php if ($project['live_demo_url']): ?><a class="button" href="<?= e($project['live_demo_url']) ?>" target="_blank" rel="noopener">Live Demo</a><?php endif ?>
    <?php if (!empty($project['documentation_url'])): ?><a class="button" href="<?= e($project['documentation_url']) ?>" target="_blank" rel="noopener">Documentation</a><?php endif ?>
  </div>
  <?php if (!empty($project['image'])): ?><figure class="case-cover reveal"><img src="<?= e(media_url($project['image'])) ?>" alt="<?= e($project['title']) ?> project preview" loading="eager"></figure><?php endif ?>
</div></section>
<section class="section case-content"><div class="container case-content-grid">
  <aside class="case-index reveal"><p>Project notes</p><nav><a href="#overview">Overview</a><?php if (!empty($project['role'])): ?><a href="#role">My role</a><?php endif ?><?php if (!empty($project['challenges'])): ?><a href="#challenges">Challenges</a><?php endif ?><?php if (!empty($project['outcome'])): ?><a href="#outcome">Outcome</a><?php endif ?></nav></aside>
  <div class="case-sections">
  <div id="overview" class="reveal">
  <?php foreach ([['Problem', 'problem_statement'], ['Objective', 'objective'], ['Solution', 'long_description'], ['Healthcare Context', 'health_concepts']] as $section): ?>
    <?php if (!empty($project[$section[1]])): ?><section class="case-section"><p class="eyebrow"><?= e($section[0]) ?></p><p><?= nl2br(e($project[$section[1]])) ?></p></section><?php endif ?>
  <?php endforeach ?>
  </div>
  <?php if (!empty($project['role'])): ?><section id="role" class="case-section reveal"><p class="eyebrow">My role</p><p><?= e($project['role']) ?></p></section><?php endif ?>
  <?php if (!empty($project['key_features'])): ?><section class="case-section reveal"><p class="eyebrow">Key features</p><ul><?php foreach (preg_split('/\r\n|\r|\n/', (string) $project['key_features']) as $feature): ?><?php if (trim($feature)): ?><li><?= e(trim($feature)) ?></li><?php endif ?><?php endforeach ?></ul></section><?php endif ?>
  <?php if (!empty($project['architecture_note'])): ?><section class="case-section reveal"><p class="eyebrow">Architecture</p><div class="architecture" aria-label="Project architecture flow"><?php foreach (array_filter(array_map('trim', explode('->', (string) $project['architecture_note']))) as $stage): ?><div class="architecture-node"><span class="stage"><?= e($stage) ?></span></div><?php endforeach ?></div></section><?php endif ?>
  <?php foreach ([['Challenges', 'challenges'], ['Solving the challenges', 'challenges_solution'], ['Outcome', 'outcome'], ['Lessons learned', 'lessons_learned']] as $section): ?>
    <?php if (!empty($project[$section[1]])): ?><section id="<?= $section[1] === 'outcome' ? 'outcome' : ($section[1] === 'challenges' ? 'challenges' : '') ?>" class="case-section reveal"><p class="eyebrow"><?= e($section[0]) ?></p><p><?= nl2br(e($project[$section[1]])) ?></p></section><?php endif ?>
  <?php endforeach ?>
  </div>
</div></section>
