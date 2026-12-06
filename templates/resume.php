<section class="resume-page">
  <div class="resume-download-row"><a class="resume-download-button" href="https://drive.google.com/file/d/1bmPPTZ9a0IhVWi8DamgjLCFns-AcXrvI/view?usp=sharing" target="_blank" rel="noopener">Download</a></div>
  <div class="resume-layout">
    <aside class="resume-sidebar" aria-label="Resume sections">
      <a href="#education">Education</a>
      <a href="#skills-summary">Skills Summary</a>
      <a href="#experience">Experience</a>
      <a href="#research">Research</a>
      <a href="#references">References</a>
    </aside>
    <div class="resume-content">
      <section id="education" class="resume-block"><h1>Education</h1><?php foreach ($educationEntries as $entry): ?><article class="resume-entry"><div><h2><?= e($entry['institution']) ?></h2><p><em><?= e($entry['degree']) ?></em></p></div><div class="resume-entry-meta"><strong><?= e($entry['location']) ?></strong><span><?= e($entry['status']) ?></span></div></article><?php endforeach ?></section>
      <section id="skills-summary" class="resume-block"><h1>Skills Summary</h1><?php foreach ($skillGroups as $group): ?><?php if ($group[1]): ?><div class="resume-skill-row"><h2><?= e($group[0]) ?></h2><p><?php foreach ($group[1] as $skillIndex => $skill): ?><?= $skillIndex ? ' · ' : '' ?><?= e($skill['name']) ?><?php endforeach ?></p></div><?php endif ?><?php endforeach ?></section>
      <section id="experience" class="resume-block"><h1>Experience</h1>
        <?php $resumeExperienceGroups = ['Professional Experience' => [], 'Academic Experience' => [], 'Volunteer Experience' => []]; foreach ($resumeExperienceEntries as $entry): $type = strtolower((string) ($entry['experience_type'] ?? '')); $group = str_contains($type, 'volunteer') || str_contains($type, 'community') ? 'Volunteer Experience' : ((str_contains($type, 'academic') || str_contains($type, 'research') || str_contains($type, 'education') || str_contains($type, 'clinical')) ? 'Academic Experience' : 'Professional Experience'); $resumeExperienceGroups[$group][] = $entry; endforeach; ?>
        <?php foreach ($resumeExperienceGroups as $groupName => $entries): ?>
          <?php if ($entries): ?><h2 class="resume-subheading"><?= e($groupName) ?></h2><?php foreach ($entries as $entry): ?><article class="resume-entry resume-entry-single"><div><h2><?= e($entry['position']) ?></h2><p><em><?= e($entry['organization']) ?></em></p><p><?= nl2br(e($entry['summary'])) ?></p></div><div class="resume-entry-meta"><span><?= e(trim($entry['start_date'] . ' — ' . $entry['end_date'], ' —')) ?></span></div></article><?php endforeach ?><?php endif ?>
        <?php endforeach ?>
        <?php $resumeVolunteerCertificates = array_filter($resumeCertificateItems, static fn (array $item): bool => str_contains(strtolower((string) ($item['title'] ?? '') . ' ' . (string) ($item['relevance'] ?? '')), 'volunteer')); ?>
        <?php if ($resumeVolunteerCertificates): ?><h2 class="resume-subheading">Volunteer Experience</h2><?php foreach ($resumeVolunteerCertificates as $item): ?><article class="resume-entry resume-entry-single"><div><h2><?= e($item['title']) ?></h2><p><em><?= e($item['issuer']) ?></em></p><p><?= nl2br(e($item['relevance'])) ?></p></div><div class="resume-entry-meta"><span><?= e($item['date']) ?></span></div></article><?php endforeach ?><?php endif ?>
        <?php if ($resumeProjectEntries): ?><h2 class="resume-subheading">Project Experience</h2><?php foreach ($resumeProjectEntries as $project): ?><article class="resume-entry resume-entry-single"><div><h2><?= e($project['title']) ?></h2><p><em><?= e($project['role']) ?></em></p><p><?= e(text_excerpt((string) $project['description'], 260)) ?></p></div></article><?php endforeach ?><?php endif ?>
      </section>
      <section id="research" class="resume-block"><h1>Research</h1><?php foreach ($resumeResearchItems as $item): ?><article class="resume-entry resume-entry-single"><div><h2><?= e($item['title']) ?></h2><p><?= nl2br(e($item['description'])) ?></p></div><div class="resume-entry-meta"><span><?= e($item['status']) ?></span></div></article><?php endforeach ?></section>
      <section id="references" class="resume-block"><h1>References</h1><p>References are available on request.</p></section>
    </div>
  </div>
</section>
