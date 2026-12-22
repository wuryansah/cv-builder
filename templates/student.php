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
$primary = $resume['primary_color'] ?? '#0d9488';
$accent = $resume['accent_color'] ?? '#14b8a6';
$font = $resume['font_family'] ?? 'Inter';
$fontSize = $resume['font_size'] ?? '11pt';
$margins = $resume['margins'] ?? '0';
$spacing = $resume['spacing'] ?? '1.45';
$headerStyle = $resume['header_style'] ?? 'classic';
$sectionOrder = $resumeData['section_order'] ?? getDefaultSectionOrder();
$hiddenSections = $resumeData['show_sections'] ?? [];
$sidebarSections = ['personal', 'summary', 'skills', 'languages', 'interests'];
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
.resume-page { font-family: '<?= $font ?>', sans-serif; font-size: <?= $fontSize ?>; line-height: <?= $spacing ?>; color: #333; max-width: 210mm; margin: 0 auto; background: #fff; display: flex; min-height: 297mm; }
.sidebar { width: 30%; background: linear-gradient(135deg, <?= $primary ?> 0%, #0f766e 100%); color: #e0f2f1; padding: 28px 18px; flex-shrink: 0; display: flex; flex-direction: column; }
.main-content { width: 70%; padding: 28px 24px; flex-shrink: 0; }
.photo-wrap { text-align: center; margin-bottom: 16px; }
.photo-wrap img { width: 110px; height: 110px; object-fit: cover; border-radius: 50%; border: 3px solid rgba(255,255,255,0.3); margin-bottom: 8px; }
.sidebar-name { font-size: 1.35em; font-weight: 700; color: #fff; text-align: center; margin-bottom: 2px; }
.sidebar-title { font-size: 0.9em; color: #a7f3d0; text-align: center; margin-bottom: 14px; font-weight: 500; }
.sidebar-contact { font-size: 0.8em; color: #ccfbf1; margin-bottom: 18px; }
.sidebar-contact-item { display: flex; align-items: center; gap: 7px; margin-bottom: 5px; word-break: break-all; }
.sidebar-contact-item a { color: #a7f3d0; text-decoration: none; }
.sidebar-contact-item a:hover { text-decoration: underline; }
.sidebar-section { margin-bottom: 16px; }
.sidebar-section-title { font-size: 0.85em; font-weight: 700; color: #fff; text-transform: uppercase; letter-spacing: 1.2px; padding-bottom: 4px; margin-bottom: 8px; border-bottom: 1.5px solid rgba(255,255,255,0.2); }
.sidebar-summary { font-size: 0.82em; color: #ccfbf1; line-height: 1.6; margin-bottom: 14px; }
.skill-sidebar-item { margin-bottom: 8px; }
.skill-sidebar-name { font-size: 0.8em; color: #e0f2f1; margin-bottom: 2px; }
.skill-sidebar-track { height: 5px; background: rgba(255,255,255,0.15); border-radius: 4px; overflow: hidden; }
.skill-sidebar-fill { height: 100%; background: linear-gradient(90deg, #5eead4, #2dd4bf); border-radius: 4px; }
.skill-sidebar-pct { font-size: 0.7em; color: #99f6e4; float: right; }
.lang-sidebar-item { display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px; font-size: 0.8em; }
.lang-sidebar-name { color: #e0f2f1; }
.lang-sidebar-level { color: #a7f3d0; font-size: 0.75em; text-transform: uppercase; letter-spacing: 0.3px; }
.interest-sidebar-tag { display: inline-block; background: rgba(255,255,255,0.12); padding: 2px 10px; border-radius: 12px; font-size: 0.75em; margin: 2px; color: #ccfbf1; }
.main-header { margin-bottom: 20px; }
.main-header h1 { font-size: 1.9em; font-weight: 800; color: <?= $primary ?>; margin: 0 0 2px; letter-spacing: -0.5px; }
.main-header .job-title { font-size: 1em; font-weight: 500; color: <?= $accent ?>; margin-bottom: 6px; }
.resume-section { margin-bottom: 18px; }
.resume-section-title { font-size: 1em; font-weight: 700; color: <?= $primary ?>; border-bottom: 2.5px solid <?= $accent ?>; padding-bottom: 4px; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
.resume-item { margin-bottom: 12px; }
.resume-item-header { display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 4px; }
.resume-item-title { font-weight: 600; color: #1a1a1a; font-size: 0.97em; }
.resume-item-subtitle { font-weight: 500; color: <?= $accent ?>; }
.resume-item-date { font-size: 0.8em; color: #999; white-space: nowrap; }
.resume-item-description { margin-top: 3px; font-size: 0.88em; color: #555; line-height: <?= $spacing ?>; }
.resume-item-tech { font-size: 0.8em; color: <?= $accent ?>; margin: 2px 0; font-weight: 500; }
.resume-item-tech span { display: inline-block; background: <?= $primary ?>0d; color: <?= $primary ?>; padding: 1px 8px; border-radius: 4px; margin: 1px 2px; font-size: 0.95em; }
.ref-item { font-size: 0.88em; color: #555; padding: 3px 0; line-height: 1.5; }
.ref-item strong { color: #222; }
a { color: <?= $accent ?>; text-decoration: none; }
a:hover { text-decoration: underline; }
.edu-highlight { background: <?= $primary ?>06; border-left: 3px solid <?= $accent ?>; padding: 6px 12px; margin-bottom: 10px; border-radius: 0 4px 4px 0; }
.edu-highlight .resume-item-header { margin-bottom: 2px; }
.project-card { background: #fafafa; border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px 12px; margin-bottom: 10px; border-top: 3px solid <?= $accent ?>; }
.project-card .resume-item-header { margin-bottom: 3px; }
.project-card .resume-item-description { font-size: 0.85em; }
.cert-badge { display: inline-block; background: <?= $accent ?>0d; color: <?= $primary ?>; padding: 2px 10px; border-radius: 4px; font-size: 0.82em; margin-right: 4px; }
.award-star { color: #f59e0b; }
</style>
<div class="resume-page">
<div class="sidebar">
<?php if (!empty($pi['photo'])): ?>
<div class="photo-wrap"><img src="<?= htmlspecialchars($pi['photo']) ?>" alt="Photo"></div>
<?php endif; ?>
<div class="sidebar-name"><?= htmlspecialchars($pi['full_name'] ?? 'Your Name') ?></div>
<div class="sidebar-title"><?= htmlspecialchars($pi['job_title'] ?? '') ?></div>
<div class="sidebar-contact">
<?php if (!empty($pi['email'])): ?><div class="sidebar-contact-item">&#9993; <?= htmlspecialchars($pi['email']) ?></div><?php endif; ?>
<?php if (!empty($pi['phone'])): ?><div class="sidebar-contact-item">&#9742; <?= htmlspecialchars($pi['phone']) ?></div><?php endif; ?>
<?php if (!empty($pi['address'])): ?><div class="sidebar-contact-item">&#9873; <?= htmlspecialchars($pi['address']) ?></div><?php endif; ?>
<?php if (!empty($pi['date_of_birth'])): ?><div class="sidebar-contact-item">&#127874; <?= date('M j, Y', strtotime($pi['date_of_birth'])) ?></div><?php endif; ?>
<?php if (!empty($pi['website'])): ?><div class="sidebar-contact-item"><a href="<?= htmlspecialchars($pi['website']) ?>">&#127760; Website</a></div><?php endif; ?>
<?php if (!empty($pi['linkedin'])): ?><div class="sidebar-contact-item"><a href="<?= htmlspecialchars($pi['linkedin']) ?>">LinkedIn</a></div><?php endif; ?>
<?php if (!empty($pi['github'])): ?><div class="sidebar-contact-item"><a href="<?= htmlspecialchars($pi['github']) ?>">GitHub</a></div><?php endif; ?>
<?php if (!empty($pi['portfolio'])): ?><div class="sidebar-contact-item"><a href="<?= htmlspecialchars($pi['portfolio']) ?>">Portfolio</a></div><?php endif; ?>
</div>
<?php if (!empty($pi['summary']) && in_array('summary', $sectionOrder) && !in_array('summary', $hiddenSections)): ?>
<div class="sidebar-section"><div class="sidebar-section-title">About Me</div><div class="sidebar-summary"><?= nl2br(htmlspecialchars($pi['summary'])) ?></div></div>
<?php endif; ?>
<?php if (!empty($skills) && in_array('skills', $sectionOrder) && !in_array('skills', $hiddenSections)): ?>
<div class="sidebar-section"><div class="sidebar-section-title">Skills</div>
<?php $techSkills = array_filter($skills, fn($s) => ($s['category'] ?? 'technical') === 'technical');
$softSkills = array_filter($skills, fn($s) => ($s['category'] ?? '') === 'soft'); ?>
<?php foreach ($techSkills as $sk): ?>
<div class="skill-sidebar-item"><div class="skill-sidebar-name"><?= htmlspecialchars($sk['name']) ?> <span class="skill-sidebar-pct"><?= $sk['level'] ?>%</span></div><div class="skill-sidebar-track"><div class="skill-sidebar-fill" style="width:<?= $sk['level'] ?>%"></div></div></div>
<?php endforeach; ?>
<?php if (!empty($softSkills)): ?><div style="margin:10px 0 4px;font-size:0.75em;color:#a7f3d0;text-transform:uppercase;letter-spacing:0.5px">Soft Skills</div>
<?php foreach ($softSkills as $sk): ?><span style="font-size:0.75em;color:#ccfbf1;margin-right:5px"><?= htmlspecialchars($sk['name']) ?></span><?php endforeach; ?><?php endif; ?></div>
<?php endif; ?>
<?php if (!empty($langs) && in_array('languages', $sectionOrder) && !in_array('languages', $hiddenSections)): ?>
<div class="sidebar-section"><div class="sidebar-section-title">Languages</div>
<?php foreach ($langs as $lang): ?>
<div class="lang-sidebar-item"><span class="lang-sidebar-name"><?= htmlspecialchars($lang['name']) ?></span><span class="lang-sidebar-level"><?= ucfirst($lang['proficiency']) ?></span></div>
<?php endforeach; ?></div>
<?php endif; ?>
<?php if (!empty($ints) && in_array('interests', $sectionOrder) && !in_array('interests', $hiddenSections)): ?>
<div class="sidebar-section"><div class="sidebar-section-title">Interests</div>
<div><?php foreach ($ints as $int): ?><span class="interest-sidebar-tag"><?= htmlspecialchars($int['name']) ?></span><?php endforeach; ?></div></div>
<?php endif; ?>
</div>
<div class="main-content">
<div class="main-header">
<h1><?= htmlspecialchars($pi['full_name'] ?? 'Your Name') ?></h1>
<div class="job-title"><?= htmlspecialchars($pi['job_title'] ?? '') ?></div>
</div>
<?php foreach ($sectionOrder as $section):
if ($section === 'personal' || $section === 'summary' || $section === 'skills' || $section === 'languages' || $section === 'interests') continue;
if (in_array($section, $hiddenSections)) continue;
switch ($section) {
case 'education': if (empty($edu)) break; ?>
<div class="resume-section"><div class="resume-section-title">Education</div>
<?php foreach ($edu as $e): ?>
<div class="edu-highlight"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($e['degree'] ?? '') ?></span><?php if (!empty($e['field_of_study'])): ?> in <?= htmlspecialchars($e['field_of_study']) ?><?php endif; ?><?php if (!empty($e['institution'])): ?> at <span class="resume-item-subtitle"><?= htmlspecialchars($e['institution']) ?></span><?php endif; ?></span><span class="resume-item-date"><?= formatDate($e['start_date']) ?> - <?= formatDate($e['end_date']) ?></span></div>
<?php if (!empty($e['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($e['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'experience': if (empty($exps)) break; ?>
<div class="resume-section"><div class="resume-section-title">Experience</div>
<?php foreach ($exps as $exp): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($exp['position']) ?></span><?php if (!empty($exp['company'])): ?> at <span class="resume-item-subtitle"><?= htmlspecialchars($exp['company']) ?></span><?php endif; ?></span><span class="resume-item-date"><?= formatDate($exp['start_date']) ?> - <?= $exp['is_current'] ? 'Present' : formatDate($exp['end_date']) ?></span></div>
<?php if (!empty($exp['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($exp['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'projects': if (empty($projs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Projects</div>
<?php foreach ($projs as $proj): ?>
<div class="project-card"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($proj['name']) ?></span><?php if (!empty($proj['url'])): ?> - <a href="<?= htmlspecialchars($proj['url']) ?>">Link</a><?php endif; ?></span><span class="resume-item-date"><?= formatDate($proj['start_date']) ?> - <?= formatDate($proj['end_date']) ?></span></div>
<?php if (!empty($proj['technologies'])): ?><div class="resume-item-tech"><?php foreach (explode(',', $proj['technologies']) as $t): ?><span><?= htmlspecialchars(trim($t)) ?></span><?php endforeach; ?></div><?php endif; ?>
<?php if (!empty($proj['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($proj['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'certifications': if (empty($certs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Certifications</div>
<?php foreach ($certs as $cert): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($cert['name']) ?></span><?php if (!empty($cert['issuer'])): ?> <span class="cert-badge"><?= htmlspecialchars($cert['issuer']) ?></span><?php endif; ?></span><?php if (!empty($cert['date'])): ?><span class="resume-item-date"><?= formatDate($cert['date'],'M Y') ?></span><?php endif; ?></div>
<?php if (!empty($cert['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($cert['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'awards': if (empty($awds)) break; ?>
<div class="resume-section"><div class="resume-section-title">Awards</div>
<?php foreach ($awds as $aw): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><span class="award-star">&#9733;</span> <?= htmlspecialchars($aw['name']) ?></span><?php if (!empty($aw['issuer'])): ?> - <span class="resume-item-subtitle"><?= htmlspecialchars($aw['issuer']) ?></span><?php endif; ?></span><?php if (!empty($aw['date'])): ?><span class="resume-item-date"><?= formatDate($aw['date'],'M Y') ?></span><?php endif; ?></div>
<?php if (!empty($aw['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($aw['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'references': if (empty($refs)) break; ?>
<div class="resume-section"><div class="resume-section-title">References</div>
<?php foreach ($refs as $ref): ?>
<div class="resume-item"><div class="resume-item-header"><span class="resume-item-title"><?= htmlspecialchars($ref['name']) ?></span></div>
<div class="ref-item"><?php if (!empty($ref['position'])): ?><?= htmlspecialchars($ref['position']) ?><?php endif; ?><?php if (!empty($ref['company'])): ?> at <?= htmlspecialchars($ref['company']) ?><?php endif; ?><?php if (!empty($ref['email']) || !empty($ref['phone'])): ?><br><?php if (!empty($ref['email'])): ?><?= htmlspecialchars($ref['email']) ?><?php endif; ?><?php if (!empty($ref['phone'])): ?> | <?= htmlspecialchars($ref['phone']) ?><?php endif; ?><?php endif; ?></div></div>
<?php endforeach; ?></div>
<?php break;
}
endforeach; ?>
</div>
</div>
