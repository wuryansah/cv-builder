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
$primary = $resume['primary_color'] ?? '#1e3a5f';
$accent = $resume['accent_color'] ?? '#3178c6';
$font = $resume['font_family'] ?? 'Inter';
$fontSize = $resume['font_size'] ?? '11pt';
$margins = $resume['margins'] ?? '18mm';
$spacing = $resume['spacing'] ?? '1.4';
$headerStyle = $resume['header_style'] ?? 'classic';
$sectionOrder = $resumeData['section_order'] ?? getDefaultSectionOrder();
$hiddenSections = $resumeData['show_sections'] ?? [];
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
.resume-page { font-family: '<?= $font ?>', sans-serif; font-size: <?= $fontSize ?>; line-height: <?= $spacing ?>; color: #2d2d2d; max-width: 210mm; margin: 0 auto; background: #fff; padding: <?= $margins ?>; }
.photo-wrap { text-align: center; margin-bottom: 18px; }
.photo-wrap img { width: 110px; height: 110px; object-fit: cover; border-radius: 50%; border: 3px solid <?= $primary ?>; }
.header-section { text-align: center; margin-bottom: 22px; border-bottom: 2px solid <?= $primary ?>; padding-bottom: 16px; }
.header-section h1 { font-size: 1.8em; font-weight: 700; color: <?= $primary ?>; margin: 0 0 4px; letter-spacing: 0.5px; }
.header-section .job-title { font-size: 1em; font-weight: 500; color: <?= $accent ?>; margin-bottom: 10px; }
.contact-line { display: flex; flex-wrap: wrap; justify-content: center; gap: 6px 18px; font-size: 0.82em; color: #555; }
.contact-line a { color: <?= $accent ?>; text-decoration: none; }
.contact-line a:hover { text-decoration: underline; }
.summary-text { font-size: 0.9em; color: #555; line-height: <?= $spacing ?>; margin-bottom: 6px; }
.resume-section { margin-bottom: 18px; }
.resume-section-title { font-size: 1em; font-weight: 700; color: <?= $primary ?>; border-bottom: 1.5px solid <?= $primary ?>; padding-bottom: 4px; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.8px; }
.resume-item { margin-bottom: 12px; }
.resume-item-header { display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 4px; }
.resume-item-title { font-weight: 600; color: #1a1a1a; font-size: 0.98em; }
.resume-item-subtitle { font-weight: 500; color: <?= $accent ?>; }
.resume-item-date { font-size: 0.8em; color: #888; white-space: nowrap; font-weight: 400; }
.resume-item-description { margin-top: 3px; font-size: 0.88em; color: #555; line-height: <?= $spacing ?>; }
.resume-item-tech { font-size: 0.8em; color: <?= $accent ?>; margin: 2px 0; font-weight: 500; }
.skill-group { margin-bottom: 6px; }
.skill-group-label { font-weight: 600; color: #333; font-size: 0.85em; margin-bottom: 3px; }
.skill-item { display: inline-block; background: #f0f4f8; color: #333; padding: 2px 10px; border-radius: 3px; font-size: 0.85em; margin: 2px 3px 2px 0; border-left: 3px solid <?= $accent ?>; }
.lang-item { display: inline-block; margin-right: 16px; font-size: 0.88em; color: #444; }
.lang-item strong { color: <?= $primary ?>; }
.interest-tag { display: inline-block; background: #f0f4f8; padding: 2px 10px; border-radius: 3px; font-size: 0.82em; margin: 2px; color: #444; }
.ref-item { font-size: 0.88em; color: #555; padding: 3px 0; line-height: 1.5; }
.ref-item strong { color: #222; }
a { color: <?= $accent ?>; text-decoration: none; }
a:hover { text-decoration: underline; }
</style>
<div class="resume-page">
<div class="header-section">
<?php if (!empty($pi['photo'])): ?>
<div class="photo-wrap"><img src="<?= htmlspecialchars($pi['photo']) ?>" alt="Photo"></div>
<?php endif; ?>
<h1><?= htmlspecialchars($pi['full_name'] ?? 'Your Name') ?></h1>
<div class="job-title"><?= htmlspecialchars($pi['job_title'] ?? '') ?></div>
<div class="contact-line">
<?php if (!empty($pi['email'])): ?><span>&#9993; <?= htmlspecialchars($pi['email']) ?></span><?php endif; ?>
<?php if (!empty($pi['phone'])): ?><span>&#9742; <?= htmlspecialchars($pi['phone']) ?></span><?php endif; ?>
<?php if (!empty($pi['address'])): ?><span>&#9873; <?= htmlspecialchars($pi['address']) ?></span><?php endif; ?>
<?php if (!empty($pi['date_of_birth'])): ?><span>&#127874; <?= date('M j, Y', strtotime($pi['date_of_birth'])) ?></span><?php endif; ?>
<?php if (!empty($pi['website'])): ?><span><a href="<?= htmlspecialchars($pi['website']) ?>">&#127760; Website</a></span><?php endif; ?>
<?php if (!empty($pi['linkedin'])): ?><span><a href="<?= htmlspecialchars($pi['linkedin']) ?>">LinkedIn</a></span><?php endif; ?>
<?php if (!empty($pi['github'])): ?><span><a href="<?= htmlspecialchars($pi['github']) ?>">GitHub</a></span><?php endif; ?>
<?php if (!empty($pi['portfolio'])): ?><span><a href="<?= htmlspecialchars($pi['portfolio']) ?>">Portfolio</a></span><?php endif; ?>
</div>
</div>
<?php foreach ($sectionOrder as $section):
if (in_array($section, $hiddenSections)) continue;
switch ($section) {
case 'personal': break;
case 'summary': if (empty($pi['summary'])) break; ?>
<div class="resume-section"><div class="resume-section-title">Professional Summary</div><div class="summary-text"><?= nl2br(htmlspecialchars($pi['summary'])) ?></div></div>
<?php break;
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
case 'skills': if (empty($skills)) break; ?>
<div class="resume-section"><div class="resume-section-title">Skills</div>
<?php $techSkills = array_filter($skills, fn($s) => ($s['category'] ?? 'technical') === 'technical');
$softSkills = array_filter($skills, fn($s) => ($s['category'] ?? '') === 'soft'); ?>
<?php if (!empty($techSkills)): ?><div class="skill-group"><div class="skill-group-label">Technical Skills</div><?php foreach ($techSkills as $sk): ?><span class="skill-item"><?= htmlspecialchars($sk['name']) ?></span><?php endforeach; ?></div><?php endif; ?>
<?php if (!empty($softSkills)): ?><div class="skill-group"><div class="skill-group-label">Soft Skills</div><?php foreach ($softSkills as $sk): ?><span class="skill-item"><?= htmlspecialchars($sk['name']) ?></span><?php endforeach; ?></div><?php endif; ?></div>
<?php break;
case 'languages': if (empty($langs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Languages</div>
<div><?php foreach ($langs as $lang): ?><span class="lang-item"><strong><?= htmlspecialchars($lang['name']) ?></strong> (<?= ucfirst($lang['proficiency']) ?>)</span><?php endforeach; ?></div></div>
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
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($proj['name']) ?></span><?php if (!empty($proj['url'])): ?> - <a href="<?= htmlspecialchars($proj['url']) ?>">Link</a><?php endif; ?></span><span class="resume-item-date"><?= formatDate($proj['start_date']) ?> - <?= formatDate($proj['end_date']) ?></span></div>
<?php if (!empty($proj['technologies'])): ?><div class="resume-item-tech"><?= htmlspecialchars($proj['technologies']) ?></div><?php endif; ?>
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
case 'interests': if (empty($ints)) break; ?>
<div class="resume-section"><div class="resume-section-title">Interests</div>
<div><?php foreach ($ints as $int): ?><span class="interest-tag"><?= htmlspecialchars($int['name']) ?></span><?php endforeach; ?></div></div>
<?php break;
}
endforeach; ?>
</div>
