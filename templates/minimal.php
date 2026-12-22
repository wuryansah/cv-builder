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
$primary = $resume['primary_color'] ?? '#374151';
$accent = $resume['accent_color'] ?? '#6b7280';
$font = $resume['font_family'] ?? 'Helvetica';
$fontSize = $resume['font_size'] ?? '11pt';
$margins = $resume['margins'] ?? '15mm';
$spacing = $resume['spacing'] ?? '1.4';
$headerStyle = $resume['header_style'] ?? 'minimal';
$sectionOrder = $resumeData['section_order'] ?? getDefaultSectionOrder();
$hiddenSections = $resumeData['show_sections'] ?? [];
?>
<style>
.resume-page { font-family: '<?= $font ?>', Arial, sans-serif; font-size: <?= $fontSize ?>; line-height: <?= $spacing ?>; color: #374151; max-width: 210mm; margin: 0 auto; background: #fff; padding: <?= $margins ?>; }
.resume-header { margin-bottom: 24px; }
.resume-header h1 { font-size: 1.8em; font-weight: 300; margin: 0 0 4px; color: #111827; letter-spacing: 1px; text-transform: uppercase; }
.resume-header .job-title { font-size: 1em; font-weight: 400; color: <?= $primary ?>; margin-bottom: 8px; }
.resume-header .contact-info { display: flex; flex-wrap: wrap; gap: 6px 16px; font-size: 0.8em; color: #6b7280; }
.resume-header .contact-info a { color: inherit; text-decoration: none; }
.resume-section { margin-bottom: 20px; page-break-inside: avoid; }
.resume-section-title { font-size: 0.95em; font-weight: 600; color: <?= $primary ?>; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 10px; padding-bottom: 4px; border-bottom: 1px solid #e5e7eb; }
.resume-item { margin-bottom: 14px; }
.resume-item-header { display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; }
.resume-item-title { font-weight: 600; color: #111827; }
.resume-item-subtitle { font-weight: 400; color: <?= $accent ?>; }
.resume-item-date { font-size: 0.85em; color: #9ca3af; white-space: nowrap; }
.resume-item-description { margin-top: 4px; font-size: 0.9em; color: #6b7280; }
.skill-bar { display: flex; align-items: center; gap: 6px; margin-bottom: 4px; }
.skill-bar-name { min-width: 100px; font-size: 0.85em; color: #4b5563; }
.skill-bar-track { flex: 1; height: 4px; background: #f3f4f6; border-radius: 2px; overflow: hidden; }
.skill-bar-fill { height: 100%; background: <?= $primary ?>; border-radius: 2px; }
.skill-bar-level { font-size: 0.75em; color: #9ca3af; min-width: 25px; text-align: right; }
.skills-grid { display: flex; flex-wrap: wrap; gap: 4px 8px; }
.skill-badge { color: #4b5563; padding: 2px 8px; font-size: 0.85em; border: 1px solid #e5e7eb; border-radius: 2px; }
.lang-item { display: inline-block; margin-right: 12px; font-size: 0.85em; color: #4b5563; }
.interest-tag { display: inline-block; padding: 2px 8px; font-size: 0.8em; margin: 2px; color: #6b7280; border: 1px solid #e5e7eb; border-radius: 2px; }
.photo-header { text-align: center; margin-bottom: 20px; }
.photo-header img { width: 90px; height: 90px; object-fit: cover; border-radius: 50%; border: 2px solid #e5e7eb; margin-bottom: 8px; }
.summary-text { font-size: 0.9em; color: #6b7280; line-height: 1.6; }
</style>
<div class="resume-page">
<?php if (!empty($pi['photo'])): ?><div class="photo-header"><img src="<?= htmlspecialchars($pi['photo']) ?>" alt="Photo"></div><?php endif; ?>
<div class="resume-header">
<h1><?= htmlspecialchars($pi['full_name'] ?? 'Your Name') ?></h1>
<div class="job-title"><?= htmlspecialchars($pi['job_title'] ?? '') ?></div>
<div class="contact-info">
<?php if (!empty($pi['email'])): ?><span><?= htmlspecialchars($pi['email']) ?></span><?php endif; ?>
<?php if (!empty($pi['phone'])): ?><span><?= htmlspecialchars($pi['phone']) ?></span><?php endif; ?>
<?php if (!empty($pi['address'])): ?><span><?= htmlspecialchars($pi['address']) ?></span><?php endif; ?>
<?php if (!empty($pi['date_of_birth'])): ?><span>&#127874; <?= date('M j, Y', strtotime($pi['date_of_birth'])) ?></span><?php endif; ?>
<?php if (!empty($pi['website'])): ?><span><?= htmlspecialchars($pi['website']) ?></span><?php endif; ?>
<?php if (!empty($pi['linkedin'])): ?><span><?= htmlspecialchars($pi['linkedin']) ?></span><?php endif; ?>
</div>
</div>
<?php foreach ($sectionOrder as $section):
if (in_array($section, $hiddenSections)) continue;
switch ($section) {
case 'summary': if (empty($pi['summary'])) break; ?>
<div class="resume-section"><div class="resume-section-title">Summary</div><div class="summary-text"><?= nl2br(htmlspecialchars($pi['summary'])) ?></div></div>
<?php break;
case 'experience': if (empty($exps)) break; ?>
<div class="resume-section"><div class="resume-section-title">Experience</div>
<?php foreach ($exps as $exp): ?>
<div class="resume-item"><div class="resume-item-header"><span class="resume-item-title"><?= htmlspecialchars($exp['position']) ?></span> <span class="resume-item-subtitle"><?= htmlspecialchars($exp['company']) ?></span><span class="resume-item-date"><?= formatDate($exp['start_date']) ?> - <?= $exp['is_current'] ? 'Present' : formatDate($exp['end_date']) ?></span></div>
<?php if (!empty($exp['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($exp['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'education': if (empty($edu)) break; ?>
<div class="resume-section"><div class="resume-section-title">Education</div>
<?php foreach ($edu as $e): ?>
<div class="resume-item"><div class="resume-item-header"><span class="resume-item-title"><?= htmlspecialchars($e['degree'] ?? '') ?></span> <span class="resume-item-subtitle"><?= htmlspecialchars($e['institution']) ?></span><span class="resume-item-date"><?= formatDate($e['start_date']) ?> - <?= formatDate($e['end_date']) ?></span></div>
<?php if (!empty($e['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($e['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'skills': if (empty($skills)) break; ?>
<div class="resume-section"><div class="resume-section-title">Skills</div>
<?php foreach ($skills as $sk): ?>
<div class="skill-bar"><span class="skill-bar-name"><?= htmlspecialchars($sk['name']) ?></span><div class="skill-bar-track"><div class="skill-bar-fill" style="width:<?= $sk['level'] ?>%"></div></div><span class="skill-bar-level"><?= $sk['level'] ?></span></div>
<?php endforeach; ?></div>
<?php break;
case 'languages': if (empty($langs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Languages</div>
<?php foreach ($langs as $lang): ?><span class="lang-item"><?= htmlspecialchars($lang['name']) ?> (<?= ucfirst($lang['proficiency']) ?>)</span><?php endforeach; ?></div>
<?php break;
case 'interests': if (empty($ints)) break; ?>
<div class="resume-section"><div class="resume-section-title">Interests</div><?php foreach ($ints as $int): ?><span class="interest-tag"><?= htmlspecialchars($int['name']) ?></span><?php endforeach; ?></div>
<?php break;
default: break;
}
endforeach; ?>
</div>
