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
$primary = $resume['primary_color'] ?? '#2c3e50';
$accent = $resume['accent_color'] ?? '#3498db';
$font = $resume['font_family'] ?? 'Inter';
$fontSize = $resume['font_size'] ?? '11pt';
$margins = $resume['margins'] ?? '0';
$spacing = $resume['spacing'] ?? '1.5';
$headerStyle = $resume['header_style'] ?? 'classic';
$sectionOrder = $resumeData['section_order'] ?? getDefaultSectionOrder();
$hiddenSections = $resumeData['show_sections'] ?? [];
$sidebarSections = ['personal', 'summary', 'skills', 'languages', 'interests'];
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
.resume-page { font-family: '<?= $font ?>', sans-serif; font-size: <?= $fontSize ?>; line-height: <?= $spacing ?>; color: #333; max-width: 210mm; margin: 0 auto; background: #fff; display: flex; min-height: 297mm; }
.sidebar { width: 32%; background: <?= $primary ?>; color: #e0e0e0; padding: 24px 18px; flex-shrink: 0; }
.main-content { width: 68%; padding: 24px 22px; flex-shrink: 0; }
.photo-wrap { text-align: center; margin-bottom: 20px; }
.photo-wrap img { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 3px solid rgba(255,255,255,0.3); margin-bottom: 10px; }
.sidebar-name { font-size: 1.5em; font-weight: 700; color: #fff; text-align: center; margin-bottom: 4px; }
.sidebar-title { font-size: 0.95em; color: <?= $accent ?>; text-align: center; margin-bottom: 16px; font-weight: 500; }
.sidebar-contact { font-size: 0.82em; color: #ccc; margin-bottom: 20px; }
.sidebar-contact-item { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; word-break: break-all; }
.sidebar-contact-item a { color: <?= $accent ?>; text-decoration: none; }
.sidebar-section { margin-bottom: 18px; }
.sidebar-section-title { font-size: 0.9em; font-weight: 700; color: #fff; text-transform: uppercase; letter-spacing: 1px; padding-bottom: 5px; margin-bottom: 10px; border-bottom: 1px solid rgba(255,255,255,0.15); }
.main-header { margin-bottom: 20px; }
.main-header h1 { font-size: 2em; font-weight: 700; color: <?= $primary ?>; margin: 0 0 4px; }
.main-header .job-title { font-size: 1.05em; font-weight: 500; color: <?= $accent ?>; margin-bottom: 8px; }
.sidebar-summary { font-size: 0.85em; color: #ccc; line-height: 1.6; margin-bottom: 16px; }
.skill-sidebar-item { margin-bottom: 10px; }
.skill-sidebar-name { font-size: 0.82em; color: #ddd; margin-bottom: 3px; }
.skill-sidebar-track { height: 5px; background: rgba(255,255,255,0.12); border-radius: 3px; overflow: hidden; }
.skill-sidebar-fill { height: 100%; background: <?= $accent ?>; border-radius: 3px; }
.lang-sidebar-item { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; font-size: 0.82em; }
.lang-sidebar-name { color: #ddd; }
.lang-sidebar-level { color: <?= $accent ?>; font-size: 0.78em; text-transform: uppercase; }
.interest-sidebar-tag { display: inline-block; background: rgba(255,255,255,0.1); padding: 2px 10px; border-radius: 10px; font-size: 0.78em; margin: 2px; color: #ccc; }
.resume-section { margin-bottom: 20px; }
.resume-section-title { font-size: 1em; font-weight: 700; color: <?= $primary ?>; border-bottom: 2px solid <?= $primary ?>; padding-bottom: 5px; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
.resume-item { margin-bottom: 14px; }
.resume-item-header { display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; }
.resume-item-title { font-weight: 600; color: #222; }
.resume-item-subtitle { font-weight: 500; color: <?= $accent ?>; }
.resume-item-date { font-size: 0.82em; color: #999; white-space: nowrap; }
.resume-item-description { margin-top: 4px; font-size: 0.9em; color: #666; line-height: <?= $spacing ?>; }
.resume-item-tech { font-size: 0.82em; color: <?= $accent ?>; margin: 3px 0; font-weight: 500; }
.ref-item { font-size: 0.9em; color: #666; padding: 4px 0; }
a { color: <?= $accent ?>; text-decoration: none; }
a:hover { text-decoration: underline; }
</style>
<div class="resume-page">
<div class="sidebar">
<?php if (!empty($pi['photo'])): ?>
<div class="photo-wrap"><img src="<?= htmlspecialchars($pi['photo']) ?>" alt="Photo"></div>
<?php else: ?>
<div class="sidebar-name"><?= htmlspecialchars($pi['full_name'] ?? 'Your Name') ?></div>
<div class="sidebar-title"><?= htmlspecialchars($pi['job_title'] ?? '') ?></div>
<?php endif; ?>
<?php if (!empty($pi['photo'])): ?>
<div class="sidebar-name"><?= htmlspecialchars($pi['full_name'] ?? 'Your Name') ?></div>
<div class="sidebar-title"><?= htmlspecialchars($pi['job_title'] ?? '') ?></div>
<?php endif; ?>
<div class="sidebar-contact">
<?php if (!empty($pi['email'])): ?><div class="sidebar-contact-item">&#9993; <?= htmlspecialchars($pi['email']) ?></div><?php endif; ?>
<?php if (!empty($pi['phone'])): ?><div class="sidebar-contact-item">&#9742; <?= htmlspecialchars($pi['phone']) ?></div><?php endif; ?>
<?php if (!empty($pi['address'])): ?><div class="sidebar-contact-item">&#9873; <?= htmlspecialchars($pi['address']) ?></div><?php endif; ?>
<?php if (!empty($pi['date_of_birth'])): ?><div class="sidebar-contact-item">&#127874; <?= date('M j, Y', strtotime($pi['date_of_birth'])) ?></div><?php endif; ?>
<?php if (!empty($pi['website'])): ?><div class="sidebar-contact-item"><a href="<?= htmlspecialchars($pi['website']) ?>">&#127760; Website</a></div><?php endif; ?>
<?php if (!empty($pi['linkedin'])): ?><div class="sidebar-contact-item"><a href="<?= htmlspecialchars($pi['linkedin']) ?>">&#xf0e1; LinkedIn</a></div><?php endif; ?>
<?php if (!empty($pi['github'])): ?><div class="sidebar-contact-item"><a href="<?= htmlspecialchars($pi['github']) ?>">&#xf09b; GitHub</a></div><?php endif; ?>
<?php if (!empty($pi['portfolio'])): ?><div class="sidebar-contact-item"><a href="<?= htmlspecialchars($pi['portfolio']) ?>">&#128640; Portfolio</a></div><?php endif; ?>
</div>
<?php if (!empty($pi['summary']) && in_array('summary', $sectionOrder) && !in_array('summary', $hiddenSections)): ?>
<div class="sidebar-section"><div class="sidebar-section-title">About</div><div class="sidebar-summary"><?= nl2br(htmlspecialchars($pi['summary'])) ?></div></div>
<?php endif; ?>
<?php if (!empty($skills) && in_array('skills', $sectionOrder) && !in_array('skills', $hiddenSections)): ?>
<div class="sidebar-section"><div class="sidebar-section-title">Skills</div>
<?php $techSkills = array_filter($skills, fn($s) => ($s['category'] ?? 'technical') === 'technical');
$softSkills = array_filter($skills, fn($s) => ($s['category'] ?? '') === 'soft'); ?>
<?php foreach ($techSkills as $sk): ?>
<div class="skill-sidebar-item"><div class="skill-sidebar-name"><?= htmlspecialchars($sk['name']) ?></div><div class="skill-sidebar-track"><div class="skill-sidebar-fill" style="width:<?= $sk['level'] ?>%"></div></div></div>
<?php endforeach; ?>
<?php if (!empty($softSkills)): ?><div style="margin:10px 0 4px;font-size:0.8em;color:<?= $accent ?>;text-transform:uppercase;letter-spacing:0.5px">Soft Skills</div>
<?php foreach ($softSkills as $sk): ?><span style="font-size:0.78em;color:#ccc;margin-right:6px"><?= htmlspecialchars($sk['name']) ?></span><?php endforeach; ?><?php endif; ?></div>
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
case 'experience': if (empty($exps)) break; ?>
<div class="resume-section"><div class="resume-section-title">Experience</div>
<?php foreach ($exps as $exp): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($exp['position']) ?></span><?php if (!empty($exp['company'])): ?> at <span class="resume-item-subtitle"><?= htmlspecialchars($exp['company']) ?></span><?php endif; ?></span><span class="resume-item-date"><?= formatDate($exp['start_date']) ?> - <?= $exp['is_current'] ? 'Present' : formatDate($exp['end_date']) ?></span></div>
<?php if (!empty($exp['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($exp['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'education': if (empty($edu)) break; ?>
<div class="resume-section"><div class="resume-section-title">Education</div>
<?php foreach ($edu as $e): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($e['degree'] ?? '') ?></span><?php if (!empty($e['field_of_study'])): ?> in <?= htmlspecialchars($e['field_of_study']) ?><?php endif; ?><?php if (!empty($e['institution'])): ?> at <span class="resume-item-subtitle"><?= htmlspecialchars($e['institution']) ?></span><?php endif; ?></span><span class="resume-item-date"><?= formatDate($e['start_date']) ?> - <?= formatDate($e['end_date']) ?></span></div>
<?php if (!empty($e['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($e['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'certifications': if (empty($certs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Certifications</div>
<?php foreach ($certs as $cert): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($cert['name']) ?></span><?php if (!empty($cert['issuer'])): ?> - <span class="resume-item-subtitle"><?= htmlspecialchars($cert['issuer']) ?></span><?php endif; ?></span><?php if (!empty($cert['date'])): ?><span class="resume-item-date"><?= formatDate($cert['date'],'M Y') ?></span><?php endif; ?></div>
<?php if (!empty($cert['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($cert['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'projects': if (empty($projs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Projects</div>
<?php foreach ($projs as $proj): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($proj['name']) ?></span><?php if (!empty($proj['url'])): ?> - <a href="<?= htmlspecialchars($proj['url']) ?>" style="font-size:0.85em">Link</a><?php endif; ?></span><span class="resume-item-date"><?= formatDate($proj['start_date']) ?> - <?= formatDate($proj['end_date']) ?></span></div>
<?php if (!empty($proj['technologies'])): ?><div class="resume-item-tech">&#9881; <?= htmlspecialchars($proj['technologies']) ?></div><?php endif; ?>
<?php if (!empty($proj['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($proj['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'awards': if (empty($awds)) break; ?>
<div class="resume-section"><div class="resume-section-title">Awards</div>
<?php foreach ($awds as $aw): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($aw['name']) ?></span><?php if (!empty($aw['issuer'])): ?> - <span class="resume-item-subtitle"><?= htmlspecialchars($aw['issuer']) ?></span><?php endif; ?></span><?php if (!empty($aw['date'])): ?><span class="resume-item-date"><?= formatDate($aw['date'],'M Y') ?></span><?php endif; ?></div>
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
