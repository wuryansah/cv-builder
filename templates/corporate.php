<?php
$pi = $resumeData['personal_info'] ?? [];
$exps = $resumeData['experiences'] ?? [];
$edu = $resumeData['education'] ?? [];
$skills = $resumeData['skills'] ?? [];
$langs = $resumeData['languages'] ?? [];
$certs = $resumeData['certifications'] ?? [];
$projs = $resumeData['projects'] ?? [];
$refs = $resumeData['references'] ?? [];
$awds = $resumeData['awards'] ?? [];
$ints = $resumeData['interests'] ?? [];
$primary = $resume['primary_color'] ?? '#1b2a4a';
$accent = $resume['accent_color'] ?? '#c9a84c';
$font = $resume['font_family'] ?? '"Times New Roman", Times, Georgia, serif';
$fontSize = $resume['font_size'] ?? '11.5pt';
$margins = $resume['margins'] ?? '0.6in';
$spacing = $resume['spacing'] ?? '1.35';
$headerStyle = $resume['header_style'] ?? 'standard';
$sectionOrder = $resumeData['section_order'] ?? getDefaultSectionOrder();
$hiddenSections = $resumeData['show_sections'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
  font-family: <?= $font ?>;
  font-size: <?= $fontSize ?>;
  color: #1e1e1e;
  background: #fff;
  line-height: <?= $spacing ?>;
  margin: 0;
  padding: 0;
}
.page {
  max-width: 8.5in;
  margin: 0 auto;
  padding: <?= $margins ?>;
}
.corp-header {
  text-align: center;
  margin-bottom: 22px;
  padding-bottom: 16px;
  border-bottom: 3px double #1b2a4a;
}
.corp-photo {
  width: 110px;
  height: 110px;
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid #1b2a4a;
  margin-bottom: 10px;
}
.corp-name {
  font-size: 24pt;
  font-weight: 700;
  color: #1b2a4a;
  letter-spacing: 2px;
  text-transform: uppercase;
  margin-bottom: 4px;
  line-height: 1.15;
}
.corp-job-title {
  font-size: 13pt;
  color: #5a5a5a;
  font-weight: 400;
  font-style: italic;
  margin-bottom: 10px;
}
.corp-contact-row {
  font-size: 10pt;
  color: #3a3a3a;
  line-height: 1.6;
}
.corp-contact-row a {
  color: #1b2a4a;
  text-decoration: none;
}
.corp-contact-row a:hover { text-decoration: underline; }
.corp-contact-divider { color: #999; margin: 0 6px; }
.corp-summary {
  margin-bottom: 18px;
  padding: 12px 0;
  border-bottom: 1px solid #d5d5d5;
  font-size: 10.5pt;
  line-height: 1.55;
  text-align: justify;
}
.section-title {
  font-size: 12pt;
  font-weight: 700;
  color: #1b2a4a;
  text-transform: uppercase;
  letter-spacing: 1.5px;
  border-bottom: 2px solid #1b2a4a;
  padding-bottom: 4px;
  margin-top: 18px;
  margin-bottom: 10px;
}
.exp-item, .edu-item {
  margin-bottom: 14px;
  page-break-inside: avoid;
}
.exp-header, .edu-header {
  display: flex;
  justify-content: space-between;
  align-items: baseline;
  flex-wrap: wrap;
}
.exp-title {
  font-weight: 700;
  font-size: 11pt;
  color: #1b2a4a;
}
.exp-subtitle {
  font-weight: 600;
  color: #3a3a3a;
  font-size: 10.5pt;
}
.exp-dates, .edu-dates {
  font-size: 10pt;
  color: #777;
  white-space: nowrap;
  font-style: italic;
}
.exp-desc {
  margin-top: 5px;
  font-size: 10.5pt;
  line-height: 1.5;
  color: #2a2a2a;
  text-align: justify;
}
.edu-title {
  font-weight: 700;
  font-size: 11pt;
  color: #1b2a4a;
}
.edu-subtitle {
  font-weight: 400;
  font-style: italic;
  color: #5a5a5a;
  font-size: 10.5pt;
}
ul { margin: 5px 0 5px 20px; }
li { margin-bottom: 3px; }
.skills-two-col {
  display: flex;
  flex-wrap: wrap;
}
.skill-col {
  width: 50%;
  padding-right: 20px;
  margin-bottom: 6px;
}
.skill-name {
  font-size: 10.5pt;
  font-weight: 600;
  color: #2a2a2a;
  margin-bottom: 3px;
}
.skill-bar-wrap {
  width: 100%;
  height: 7px;
  background: #e8e4df;
  border-radius: 0;
  overflow: hidden;
}
.skill-bar-fill {
  height: 100%;
  background: #1b2a4a;
  border-radius: 0;
}
.soft-badges {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  margin-top: 10px;
}
.soft-badge {
  display: inline-block;
  background: #f0ede8;
  color: #1b2a4a;
  padding: 4px 14px;
  font-size: 10pt;
  font-weight: 600;
  text-transform: lowercase;
  letter-spacing: 0.3px;
}
.lang-list {
  display: flex;
  flex-wrap: wrap;
  gap: 8px 30px;
}
.lang-item {
  font-size: 10.5pt;
}
.lang-name { font-weight: 700; color: #1b2a4a; }
.lang-level { color: #777; font-style: italic; font-size: 10pt; }
.cert-item, .proj-item, .award-item {
  margin-bottom: 8px;
  font-size: 10.5pt;
  padding-left: 14px;
  position: relative;
}
.cert-item::before, .proj-item::before, .award-item::before {
  content: "\2022";
  color: #c9a84c;
  position: absolute;
  left: 0;
}
.cert-item strong, .proj-item strong, .award-item strong { font-weight: 600; }
.ref-item {
  margin-bottom: 12px;
  font-size: 10.5pt;
  padding-left: 14px;
  position: relative;
}
.ref-item::before {
  content: "\2022";
  color: #c9a84c;
  position: absolute;
  left: 0;
}
.ref-name { font-weight: 700; color: #1b2a4a; }
.interests-list {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}
.interest-tag {
  display: inline-block;
  background: #f0ede8;
  color: #1b2a4a;
  padding: 4px 14px;
  font-size: 10pt;
  font-weight: 600;
}
.hidden { display: none; }
</style>
</head>
<body>
<div class="page">

<?php if (!in_array('photo', $hiddenSections) && !empty($pi['photo'])): ?>
<div class="corp-header">
  <img class="corp-photo" src="<?= htmlspecialchars($pi['photo']) ?>" alt="">
  <div class="corp-name"><?= htmlspecialchars($pi['full_name'] ?? '') ?></div>
  <div class="corp-job-title"><?= htmlspecialchars($pi['job_title'] ?? '') ?></div>
  <div class="corp-contact-row">
    <?php if (!empty($pi['address'])): ?><?= htmlspecialchars($pi['address']) ?><span class="corp-contact-divider">|</span><?php endif; ?>
    <?php if (!empty($pi['email'])): ?><a href="mailto:<?= htmlspecialchars($pi['email']) ?>"><?= htmlspecialchars($pi['email']) ?></a><span class="corp-contact-divider">|</span><?php endif; ?>
    <?php if (!empty($pi['phone'])): ?><?= htmlspecialchars($pi['phone']) ?><?php endif; ?>
    <?php if (!empty($pi['date_of_birth'])): ?><span class="corp-contact-divider">|</span>Born: <?= date('M j, Y', strtotime($pi['date_of_birth'])) ?><?php endif; ?>
  </div>
  <div class="corp-contact-row">
    <?php
    $links = [];
    if (!empty($pi['website'])) $links[] = '<a href="'.htmlspecialchars($pi['website']).'">'.htmlspecialchars($pi['website']).'</a>';
    if (!empty($pi['linkedin'])) $links[] = '<a href="'.htmlspecialchars($pi['linkedin']).'">LinkedIn</a>';
    if (!empty($pi['github'])) $links[] = '<a href="'.htmlspecialchars($pi['github']).'">GitHub</a>';
    if (!empty($pi['portfolio'])) $links[] = '<a href="'.htmlspecialchars($pi['portfolio']).'">Portfolio</a>';
    echo implode('<span class="corp-contact-divider">|</span>', $links);
    ?>
  </div>
</div>
<?php elseif (!in_array('photo', $hiddenSections)): ?>
<div class="corp-header">
  <div class="corp-name"><?= htmlspecialchars($pi['full_name'] ?? '') ?></div>
  <div class="corp-job-title"><?= htmlspecialchars($pi['job_title'] ?? '') ?></div>
  <div class="corp-contact-row">
    <?php if (!empty($pi['address'])): ?><?= htmlspecialchars($pi['address']) ?><span class="corp-contact-divider">|</span><?php endif; ?>
    <?php if (!empty($pi['email'])): ?><a href="mailto:<?= htmlspecialchars($pi['email']) ?>"><?= htmlspecialchars($pi['email']) ?></a><span class="corp-contact-divider">|</span><?php endif; ?>
    <?php if (!empty($pi['phone'])): ?><?= htmlspecialchars($pi['phone']) ?><?php endif; ?>
    <?php if (!empty($pi['date_of_birth'])): ?><span class="corp-contact-divider">|</span>Born: <?= date('M j, Y', strtotime($pi['date_of_birth'])) ?><?php endif; ?>
  </div>
  <div class="corp-contact-row">
    <?php
    $links = [];
    if (!empty($pi['website'])) $links[] = '<a href="'.htmlspecialchars($pi['website']).'">'.htmlspecialchars($pi['website']).'</a>';
    if (!empty($pi['linkedin'])) $links[] = '<a href="'.htmlspecialchars($pi['linkedin']).'">LinkedIn</a>';
    if (!empty($pi['github'])) $links[] = '<a href="'.htmlspecialchars($pi['github']).'">GitHub</a>';
    if (!empty($pi['portfolio'])) $links[] = '<a href="'.htmlspecialchars($pi['portfolio']).'">Portfolio</a>';
    echo implode('<span class="corp-contact-divider">|</span>', $links);
    ?>
  </div>
</div>
<?php endif; ?>

<?php if (!in_array('summary', $hiddenSections) && !empty($pi['summary'])): ?>
<div class="section-title">Professional Summary</div>
<div class="corp-summary"><?= nl2br(htmlspecialchars($pi['summary'])) ?></div>
<?php endif; ?>

<?php foreach ($sectionOrder as $section):
  if (in_array($section, $hiddenSections)) continue;
  switch ($section):
    case 'experiences': ?>
<?php if (!empty($exps)): ?>
<div class="section-title">Experience</div>
<?php foreach ($exps as $exp): ?>
<div class="exp-item">
  <div class="exp-header">
    <div>
      <span class="exp-title"><?= htmlspecialchars($exp['position'] ?? '') ?></span>
      <?php if (!empty($exp['company'])): ?> &mdash; <span class="exp-subtitle"><?= htmlspecialchars($exp['company']) ?></span><?php endif; ?>
    </div>
    <div class="exp-dates">
      <?= formatDate($exp['start_date'] ?? '') ?> &ndash; <?= !empty($exp['is_current']) ? 'Present' : formatDate($exp['end_date'] ?? '') ?>
    </div>
  </div>
  <?php if (!empty($exp['description'])): ?>
  <div class="exp-desc"><?= nl2br(htmlspecialchars($exp['description'])) ?></div>
  <?php endif; ?>
</div>
<?php endforeach; ?>
<?php endif; ?>
<?php break; case 'education': ?>
<?php if (!empty($edu)): ?>
<div class="section-title">Education</div>
<?php foreach ($edu as $e): ?>
<div class="edu-item">
  <div class="edu-header">
    <div>
      <span class="edu-title"><?= htmlspecialchars($e['degree'] ?? '') ?></span>
      <?php if (!empty($e['field_of_study'])): ?> in <?= htmlspecialchars($e['field_of_study']) ?><?php endif; ?>
      <?php if (!empty($e['institution'])): ?> &mdash; <span class="edu-subtitle"><?= htmlspecialchars($e['institution']) ?></span><?php endif; ?>
    </div>
    <div class="edu-dates">
      <?= formatDate($e['start_date'] ?? '') ?> &ndash; <?= formatDate($e['end_date'] ?? '') ?>
    </div>
  </div>
  <?php if (!empty($e['description'])): ?>
  <div class="exp-desc"><?= nl2br(htmlspecialchars($e['description'])) ?></div>
  <?php endif; ?>
</div>
<?php endforeach; ?>
<?php endif; ?>
<?php break; case 'skills': ?>
<?php if (!empty($skills)): ?>
<div class="section-title">Skills</div>
<?php
$techSkills = array_filter($skills, fn($s) => ($s['category'] ?? 'technical') === 'technical');
$softSkills = array_filter($skills, fn($s) => ($s['category'] ?? '') === 'soft');
?>
<?php if (!empty($techSkills)): ?>
<div class="skills-two-col">
<?php foreach ($techSkills as $s): ?>
  <div class="skill-col">
    <div class="skill-name"><?= htmlspecialchars($s['name']) ?></div>
    <div class="skill-bar-wrap"><div class="skill-bar-fill" style="width:<?= min(100, max(0, intval($s['level'] ?? 0))) ?>%"></div></div>
  </div>
<?php endforeach; ?>
</div>
<?php endif; ?>
<?php if (!empty($softSkills)): ?>
<div class="soft-badges">
<?php foreach ($softSkills as $s): ?>
  <span class="soft-badge"><?= htmlspecialchars($s['name']) ?></span>
<?php endforeach; ?>
</div>
<?php endif; ?>
<?php endif; ?>
<?php break; case 'languages': ?>
<?php if (!empty($langs)): ?>
<div class="section-title">Languages</div>
<div class="lang-list">
<?php foreach ($langs as $l): ?>
  <div class="lang-item"><span class="lang-name"><?= htmlspecialchars($l['name']) ?></span> <span class="lang-level">&mdash; <?= htmlspecialchars($l['proficiency'] ?? '') ?></span></div>
<?php endforeach; ?>
</div>
<?php endif; ?>
<?php break; case 'certifications': ?>
<?php if (!empty($certs)): ?>
<div class="section-title">Certifications</div>
<?php foreach ($certs as $c): ?>
<div class="cert-item"><?= htmlspecialchars(is_string($c) ? $c : ($c['name'] ?? '')) ?><?php if (is_array($c) && !empty($c['issuer'])): ?>, <?= htmlspecialchars($c['issuer']) ?><?php endif; ?><?php if (is_array($c) && !empty($c['date'])): ?> (<?= formatDate($c['date']) ?>)<?php endif; ?></div>
<?php endforeach; ?>
<?php endif; ?>
<?php break; case 'projects': ?>
<?php if (!empty($projs)): ?>
<div class="section-title">Projects</div>
<?php foreach ($projs as $p): ?>
<div class="proj-item"><strong><?= htmlspecialchars(is_string($p) ? $p : ($p['name'] ?? '')) ?></strong><?php if (is_array($p) && !empty($p['description'])): ?> &mdash; <?= htmlspecialchars($p['description']) ?><?php endif; ?></div>
<?php endforeach; ?>
<?php endif; ?>
<?php break; case 'awards': ?>
<?php if (!empty($awds)): ?>
<div class="section-title">Awards &amp; Honors</div>
<?php foreach ($awds as $a): ?>
<div class="award-item"><?= htmlspecialchars(is_string($a) ? $a : ($a['name'] ?? '')) ?><?php if (is_array($a) && !empty($a['date'])): ?> (<?= formatDate($a['date']) ?>)<?php endif; ?></div>
<?php endforeach; ?>
<?php endif; ?>
<?php break; case 'references': ?>
<?php if (!empty($refs)): ?>
<div class="section-title">References</div>
<?php foreach ($refs as $r): ?>
<div class="ref-item">
  <div class="ref-name"><?= htmlspecialchars(is_string($r) ? $r : ($r['name'] ?? '')) ?></div>
  <?php if (is_array($r)): ?>
    <?php if (!empty($r['title'])): ?><div><?= htmlspecialchars($r['title']) ?><?php if (!empty($r['company'])): ?>, <?= htmlspecialchars($r['company']) ?><?php endif; ?></div><?php endif; ?>
    <?php if (!empty($r['email'])): ?><div><?= htmlspecialchars($r['email']) ?></div><?php endif; ?>
    <?php if (!empty($r['phone'])): ?><div><?= htmlspecialchars($r['phone']) ?></div><?php endif; ?>
  <?php endif; ?>
</div>
<?php endforeach; ?>
<?php endif; ?>
<?php break; case 'interests': ?>
<?php if (!empty($ints)): ?>
<div class="section-title">Interests</div>
<div class="interests-list">
<?php foreach ($ints as $i): ?>
  <span class="interest-tag"><?= htmlspecialchars(is_string($i) ? $i : ($i['name'] ?? $i)) ?></span>
<?php endforeach; ?>
</div>
<?php endif; ?>
<?php break; endswitch; endforeach; ?>
</div>
</body>
</html>