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
$font = $resume['font_family'] ?? 'Arial, Helvetica, sans-serif';
$fontSize = $resume['font_size'] ?? '12pt';
$margins = $resume['margins'] ?? '15mm';
$spacing = $resume['spacing'] ?? '1.15';
$headerStyle = $resume['header_style'] ?? 'standard';
$sectionOrder = $resumeData['section_order'] ?? getDefaultSectionOrder();
$hiddenSections = $resumeData['show_sections'] ?? [];
?>
<style>
.resume-page { font-family: <?= $font ?>; font-size: <?= $fontSize ?>; line-height: <?= $spacing ?>; color: #000; max-width: 210mm; margin: 0 auto; background: #fff; padding: <?= $margins ?>; }
.resume-header { margin-bottom: 15px; }
.resume-header h1 { font-size: 1.6em; font-weight: 700; margin: 0 0 2px; color: #000; }
.resume-header .job-title { font-size: 1.1em; font-weight: 600; color: <?= $primary ?>; margin-bottom: 6px; }
.resume-header .contact-info { font-size: 0.85em; color: #333; line-height: 1.4; }
.resume-header .contact-info a { color: #333; text-decoration: none; }
.resume-section { margin-bottom: 14px; page-break-inside: avoid; }
.resume-section-title { font-size: 1em; font-weight: 700; color: #000; text-transform: uppercase; border-bottom: 1px solid #000; padding-bottom: 3px; margin-bottom: 8px; }
.resume-item { margin-bottom: 10px; }
.resume-item-header { display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; }
.resume-item-title { font-weight: 700; color: #000; }
.resume-item-subtitle { font-weight: 600; color: <?= $primary ?>; }
.resume-item-date { font-size: 0.85em; color: #555; white-space: nowrap; }
.resume-item-description { margin-top: 3px; font-size: 0.95em; color: #222; }
.resume-item-description ul { margin: 3px 0; padding-left: 18px; }
.skills-grid { display: flex; flex-wrap: wrap; gap: 4px 10px; }
.skill-keyword { display: inline; font-size: 0.9em; color: #222; }
.skill-bar { display: flex; align-items: center; gap: 6px; margin-bottom: 3px; }
.skill-bar-name { min-width: 100px; font-size: 0.85em; }
.skill-bar-track { flex: 1; height: 5px; background: #e0e0e0; }
.skill-bar-fill { height: 100%; background: <?= $primary ?>; }
.lang-item { display: inline; margin-right: 12px; font-size: 0.9em; }
.interest-tag { display: inline; margin-right: 8px; font-size: 0.9em; }
.photo-header img { width: 80px; height: 80px; object-fit: cover; border: 2px solid #333; }
.summary-text { font-size: 0.95em; color: #222; }
.ats-note { font-size: 0.8em; color: #888; margin-top: 20px; border-top: 1px solid #ccc; padding-top: 8px; text-align: center; }
</style>
<div class="resume-page">
<div class="resume-header">
<h1><?= htmlspecialchars($pi['full_name'] ?? 'Your Name') ?></h1>
<div class="job-title"><?= htmlspecialchars($pi['job_title'] ?? '') ?></div>
<div class="contact-info">
<?php $contacts = []; if (!empty($pi['email'])) $contacts[] = htmlspecialchars($pi['email']); if (!empty($pi['phone'])) $contacts[] = htmlspecialchars($pi['phone']); if (!empty($pi['address'])) $contacts[] = htmlspecialchars($pi['address']); if (!empty($pi['date_of_birth'])) $contacts[] = 'Born: '.date('M j, Y', strtotime($pi['date_of_birth'])); if (!empty($pi['website'])) $contacts[] = htmlspecialchars($pi['website']); echo implode(' | ', $contacts); ?>
</div>
<?php if (!empty($pi['linkedin']) || !empty($pi['github'])): ?>
<div class="contact-info"><?php if (!empty($pi['linkedin'])): ?><a href="<?= htmlspecialchars($pi['linkedin']) ?>">LinkedIn</a><?php endif; ?><?php if (!empty($pi['linkedin']) && !empty($pi['github'])): ?> | <?php endif; ?><?php if (!empty($pi['github'])): ?><a href="<?= htmlspecialchars($pi['github']) ?>">GitHub</a><?php endif; ?></div>
<?php endif; ?>
</div>
<?php foreach ($sectionOrder as $section):
if (in_array($section, $hiddenSections)) continue;
switch ($section) {
case 'summary': if (empty($pi['summary'])) break; ?>
<div class="resume-section"><div class="resume-section-title">Professional Summary</div><div class="summary-text"><?= nl2br(htmlspecialchars($pi['summary'])) ?></div></div>
<?php break;
case 'experience': if (empty($exps)) break; ?>
<div class="resume-section"><div class="resume-section-title">Work Experience</div>
<?php foreach ($exps as $exp): ?>
<div class="resume-item"><div class="resume-item-header"><span class="resume-item-title"><?= htmlspecialchars($exp['position']) ?></span> <span class="resume-item-subtitle"><?= htmlspecialchars($exp['company']) ?></span><span class="resume-item-date"><?= formatDate($exp['start_date']) ?> - <?= $exp['is_current'] ? 'Present' : formatDate($exp['end_date']) ?></span></div>
<?php if (!empty($exp['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($exp['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'education': if (empty($edu)) break; ?>
<div class="resume-section"><div class="resume-section-title">Education</div>
<?php foreach ($edu as $e): ?>
<div class="resume-item"><div class="resume-item-header"><span class="resume-item-title"><?= htmlspecialchars($e['degree'] ?? '') ?></span> <span class="resume-item-subtitle"><?= htmlspecialchars($e['institution'] ?? '') ?></span><span class="resume-item-date"><?= formatDate($e['start_date']) ?> - <?= formatDate($e['end_date']) ?></span></div></div>
<?php endforeach; ?></div>
<?php break;
case 'skills': if (empty($skills)) break; ?>
<div class="resume-section"><div class="resume-section-title">Skills</div>
<?php $techSkills = array_filter($skills, fn($s) => $s['category'] === 'technical');
$softSkills = array_filter($skills, fn($s) => $s['category'] === 'soft'); ?>
<?php if (!empty($techSkills)): ?><strong>Technical:</strong> <span class="skills-grid"><?php foreach ($techSkills as $sk): ?><span class="skill-keyword"><?= htmlspecialchars($sk['name']) ?></span><?php endforeach; ?></span><br><?php endif; ?>
<?php if (!empty($softSkills)): ?><strong>Soft Skills:</strong> <span class="skills-grid"><?php foreach ($softSkills as $sk): ?><span class="skill-keyword"><?= htmlspecialchars($sk['name']) ?></span><?php endforeach; ?></span><?php endif; ?></div>
<?php break;
case 'languages': if (empty($langs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Languages</div><?php foreach ($langs as $lang): ?><span class="lang-item"><?= htmlspecialchars($lang['name']) ?> (<?= ucfirst($lang['proficiency']) ?>)</span><?php endforeach; ?></div>
<?php break;
case 'certifications': if (empty($certs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Certifications</div>
<?php foreach ($certs as $cert): ?>
<div class="resume-item"><div class="resume-item-header"><span class="resume-item-title"><?= htmlspecialchars($cert['name']) ?></span><span class="resume-item-date"><?= formatDate($cert['date'],'Y') ?></span></div></div>
<?php endforeach; ?></div>
<?php break;
case 'projects': if (empty($projs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Projects</div>
<?php foreach ($projs as $proj): ?>
<div class="resume-item"><div class="resume-item-header"><span class="resume-item-title"><?= htmlspecialchars($proj['name']) ?></span><span class="resume-item-date"><?= formatDate($proj['start_date']) ?> - <?= formatDate($proj['end_date']) ?></span></div>
<?php if (!empty($proj['technologies'])): ?><div style="font-size:0.85em;color:#555"><?= htmlspecialchars($proj['technologies']) ?></div><?php endif; ?>
<?php if (!empty($proj['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($proj['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'references': if (empty($refs)) break; ?>
<div class="resume-section"><div class="resume-section-title">References</div><?php foreach ($refs as $ref): ?><div style="margin-bottom:6px"><strong><?= htmlspecialchars($ref['name']) ?></strong><?php if (!empty($ref['company'])): ?> - <?= htmlspecialchars($ref['company']) ?><?php endif; ?><?php if (!empty($ref['email']) || !empty($ref['phone'])): ?> (<?php if (!empty($ref['email'])): ?><?= htmlspecialchars($ref['email']) ?><?php endif; ?><?php if (!empty($ref['phone'])): ?> | <?= htmlspecialchars($ref['phone']) ?><?php endif; ?>)<?php endif; ?></div><?php endforeach; ?></div>
<?php break;
case 'interests': if (empty($ints)) break; ?>
<div class="resume-section"><div class="resume-section-title">Interests</div><?php foreach ($ints as $int): ?><span class="interest-tag"><?= htmlspecialchars($int['name']) ?></span><?php endforeach; ?></div>
<?php break;
default: break;
}
endforeach; ?>
<div class="ats-note">ATS-Optimized Resume</div>
</div>
