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
$primary = $resume['primary_color'] ?? '#2563eb';
$accent = $resume['accent_color'] ?? '#3b82f6';
$font = $resume['font_family'] ?? 'Inter';
$fontSize = $resume['font_size'] ?? '12pt';
$margins = $resume['margins'] ?? '20mm';
$spacing = $resume['spacing'] ?? '1.15';
$headerStyle = $resume['header_style'] ?? 'classic';
$sectionOrder = $resumeData['section_order'] ?? getDefaultSectionOrder();
$hiddenSections = $resumeData['show_sections'] ?? [];
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
.resume-page { font-family: '<?= $font ?>', sans-serif; font-size: <?= $fontSize ?>; line-height: <?= $spacing ?>; color: #333; max-width: 210mm; margin: 0 auto; background: #fff; padding: <?= $margins ?>; }
.resume-header { margin-bottom: 20px; }
.resume-header.classic { border-bottom: 3px solid <?= $primary ?>; padding-bottom: 15px; }
.resume-header.centered { text-align: center; border-bottom: 3px solid <?= $primary ?>; padding-bottom: 15px; }
.resume-header.modern { background: <?= $primary ?>; color: #fff; padding: 25px <?= $margins ?>; margin: -<?= $margins ?> -<?= $margins ?> 20px -<?= $margins ?>; }
.resume-header.minimal { border-bottom: 1px solid #ddd; padding-bottom: 10px; }
.resume-header h1 { font-size: 2em; font-weight: 700; margin: 0 0 5px; color: <?= $headerStyle === 'modern' ? '#fff' : $primary ?>; }
.resume-header .job-title { font-size: 1.1em; font-weight: 500; color: <?= $headerStyle === 'modern' ? 'rgba(255,255,255,0.9)' : '#666' ?>; margin-bottom: 10px; }
.resume-header .contact-info { display: flex; flex-wrap: wrap; gap: 8px 15px; font-size: 0.85em; color: <?= $headerStyle === 'modern' ? 'rgba(255,255,255,0.8)' : '#555' ?>; }
.resume-header .contact-info a { color: inherit; text-decoration: none; }
.resume-photo { width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 3px solid <?= $primary ?>; margin-bottom: 10px; }
.resume-section { margin-bottom: 18px; }
.resume-section-title { font-size: 1.1em; font-weight: 700; color: <?= $primary ?>; border-bottom: 2px solid <?= $primary ?>; padding-bottom: 5px; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
.resume-item { margin-bottom: 12px; }
.resume-item-header { display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; }
.resume-item-title { font-weight: 600; color: #222; }
.resume-item-subtitle { font-weight: 500; color: <?= $accent ?>; }
.resume-item-date { font-size: 0.85em; color: #888; white-space: nowrap; }
.resume-item-description { margin-top: 4px; font-size: 0.95em; color: #555; }
.skills-grid { display: flex; flex-wrap: wrap; gap: 6px 12px; }
.skill-badge { background: <?= $primary ?>15; color: <?= $primary ?>; padding: 3px 10px; border-radius: 12px; font-size: 0.9em; }
.skill-bar { display: flex; align-items: center; gap: 8px; margin-bottom: 5px; }
.skill-bar-name { min-width: 120px; font-size: 0.9em; }
.skill-bar-track { flex: 1; height: 6px; background: #e5e7eb; border-radius: 3px; overflow: hidden; }
.skill-bar-fill { height: 100%; background: <?= $primary ?>; border-radius: 3px; }
.skill-bar-level { font-size: 0.8em; color: #888; min-width: 30px; text-align: right; }
.lang-item { display: inline-flex; align-items: center; gap: 6px; margin-right: 15px; }
.lang-dot { width: 8px; height: 8px; border-radius: 50%; background: <?= $primary ?>; }
.lang-dot.muted { background: #ddd; }
.interest-tag { display: inline-block; background: #f3f4f6; padding: 3px 10px; border-radius: 12px; font-size: 0.85em; margin: 2px; color: #555; }
.photo-header { text-align: center; margin-bottom: 15px; }
.photo-header img { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 4px solid <?= $primary ?>; margin-bottom: 10px; }
.summary-text { font-size: 0.95em; color: #555; line-height: 1.6; }
</style>
<div class="resume-page">
<?php if (!empty($pi['photo'])): ?>
<div class="photo-header"><img src="<?= htmlspecialchars($pi['photo']) ?>" alt="Photo"></div>
<?php endif; ?>
<div class="resume-header <?= $headerStyle ?>">
<h1><?= htmlspecialchars($pi['full_name'] ?? 'Your Name') ?></h1>
<div class="job-title"><?= htmlspecialchars($pi['job_title'] ?? '') ?></div>
<div class="contact-info">
<?php if (!empty($pi['email'])): ?><span><i class="fas fa-envelope"></i> <?= htmlspecialchars($pi['email']) ?></span><?php endif; ?>
<?php if (!empty($pi['phone'])): ?><span><i class="fas fa-phone"></i> <?= htmlspecialchars($pi['phone']) ?></span><?php endif; ?>
<?php if (!empty($pi['address'])): ?><span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($pi['address']) ?></span><?php endif; ?>
<?php if (!empty($pi['date_of_birth'])): ?><span><i class="fas fa-cake-candles"></i> <?= date('M j, Y', strtotime($pi['date_of_birth'])) ?></span><?php endif; ?>
<?php if (!empty($pi['website'])): ?><span><a href="<?= htmlspecialchars($pi['website']) ?>"><i class="fas fa-globe"></i> Website</a></span><?php endif; ?>
<?php if (!empty($pi['linkedin'])): ?><span><a href="<?= htmlspecialchars($pi['linkedin']) ?>"><i class="fab fa-linkedin"></i> LinkedIn</a></span><?php endif; ?>
<?php if (!empty($pi['github'])): ?><span><a href="<?= htmlspecialchars($pi['github']) ?>"><i class="fab fa-github"></i> GitHub</a></span><?php endif; ?>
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
<div class="resume-section"><div class="resume-section-title">Work Experience</div>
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
<?php $techSkills = array_filter($skills, fn($s) => $s['category'] === 'technical');
$softSkills = array_filter($skills, fn($s) => $s['category'] === 'soft'); ?>
<?php if (!empty($techSkills)): ?>
<?php foreach ($techSkills as $sk): ?>
<div class="skill-bar"><span class="skill-bar-name"><?= htmlspecialchars($sk['name']) ?></span><div class="skill-bar-track"><div class="skill-bar-fill" style="width:<?= $sk['level'] ?>%"></div></div><span class="skill-bar-level"><?= $sk['level'] ?>%</span></div>
<?php endforeach; ?><?php endif; ?>
<?php if (!empty($softSkills)): ?><div style="margin:8px 0 4px"><strong>Soft Skills</strong></div><div class="skills-grid">
<?php foreach ($softSkills as $sk): ?><span class="skill-badge"><?= htmlspecialchars($sk['name']) ?></span><?php endforeach; ?></div><?php endif; ?></div>
<?php break;
case 'languages': if (empty($langs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Languages</div>
<?php $profLevels = ['beginner'=>1,'intermediate'=>2,'advanced'=>3,'native'=>4]; ?>
<?php foreach ($langs as $lang): ?>
<div class="lang-item"><span><?= htmlspecialchars($lang['name']) ?> (<?= ucfirst($lang['proficiency']) ?>)</span>
<?php for ($i=0;$i<4;$i++): ?><span class="lang-dot <?= $i < ($profLevels[$lang['proficiency']] ?? 1) ? '' : 'muted' ?>"></span><?php endfor; ?></div>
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
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($proj['name']) ?></span><?php if (!empty($proj['url'])): ?> - <a href="<?= htmlspecialchars($proj['url']) ?>" style="color:<?= $accent ?>">Link</a><?php endif; ?></span><span class="resume-item-date"><?= formatDate($proj['start_date']) ?> - <?= formatDate($proj['end_date']) ?></span></div>
<?php if (!empty($proj['technologies'])): ?><div style="font-size:0.85em;color:<?= $accent ?>;margin:2px 0"><?= htmlspecialchars($proj['technologies']) ?></div><?php endif; ?>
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
<div style="font-size:0.9em;color:#666"><?php if (!empty($ref['position'])): ?><?= htmlspecialchars($ref['position']) ?><?php endif; ?><?php if (!empty($ref['company'])): ?> at <?= htmlspecialchars($ref['company']) ?><?php endif; ?><?php if (!empty($ref['email']) || !empty($ref['phone'])): ?><br><?php if (!empty($ref['email'])): ?><?= htmlspecialchars($ref['email']) ?><?php endif; ?><?php if (!empty($ref['phone'])): ?> | <?= htmlspecialchars($ref['phone']) ?><?php endif; ?><?php endif; ?></div></div>
<?php endforeach; ?></div>
<?php break;
case 'interests': if (empty($ints)) break; ?>
<div class="resume-section"><div class="resume-section-title">Interests</div>
<div><?php foreach ($ints as $int): ?><span class="interest-tag"><?= htmlspecialchars($int['name']) ?></span><?php endforeach; ?></div></div>
<?php break;
}
endforeach; ?>
</div>
