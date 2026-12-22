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
$primary = $resume['primary_color'] ?? '#1a1a2e';
$accent = $resume['accent_color'] ?? '#00d4ff';
$font = $resume['font_family'] ?? 'Inter';
$fontSize = $resume['font_size'] ?? '12pt';
$margins = $resume['margins'] ?? '20mm';
$spacing = $resume['spacing'] ?? '1.6';
$headerStyle = $resume['header_style'] ?? 'classic';
$sectionOrder = $resumeData['section_order'] ?? getDefaultSectionOrder();
$hiddenSections = $resumeData['show_sections'] ?? [];
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
.resume-page { font-family: '<?= $font ?>', sans-serif; font-size: <?= $fontSize ?>; line-height: <?= $spacing ?>; color: #e0e0e0; max-width: 210mm; margin: 0 auto; background: <?= $primary ?>; padding: <?= $margins ?>; }
.resume-header { margin-bottom: 24px; }
.resume-header.classic { border-bottom: 2px solid <?= $accent ?>; padding-bottom: 16px; }
.resume-header.centered { text-align: center; border-bottom: 2px solid <?= $accent ?>; padding-bottom: 16px; }
.resume-header.modern { background: linear-gradient(135deg, <?= $primary ?>, #16213e); padding: 28px <?= $margins ?>; margin: -<?= $margins ?> -<?= $margins ?> 24px -<?= $margins ?>; border-bottom: 2px solid <?= $accent ?>; }
.resume-header.minimal { border-bottom: 1px solid #333; padding-bottom: 12px; }
.resume-header h1 { font-size: 2em; font-weight: 700; margin: 0 0 4px; color: #fff; }
.resume-header .job-title { font-size: 1.05em; font-weight: 500; color: <?= $accent ?>; margin-bottom: 10px; }
.resume-header .contact-info { display: flex; flex-wrap: wrap; gap: 6px 16px; font-size: 0.85em; color: #aaa; }
.resume-header .contact-info a { color: inherit; text-decoration: none; }
.resume-photo { width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 3px solid <?= $accent ?>; margin-bottom: 12px; }
.photo-header { text-align: <?= $headerStyle === 'centered' ? 'center' : 'left' ?>; margin-bottom: 16px; }
.photo-header img { width: 110px; height: 110px; object-fit: cover; border-radius: 50%; border: 3px solid <?= $accent ?>; box-shadow: 0 0 20px <?= $accent ?>40; }
.resume-section { margin-bottom: 22px; }
.resume-section-title { font-size: 1.05em; font-weight: 700; color: #fff; border-bottom: 1px solid #333; padding-bottom: 6px; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 1px; display: flex; align-items: center; gap: 10px; }
.resume-section-title::after { content: ''; flex: 1; height: 1px; background: linear-gradient(90deg, <?= $accent ?>, transparent); }
.resume-item { margin-bottom: 16px; padding-left: 4px; border-left: 2px solid transparent; transition: border-color 0.2s; }
.resume-item:hover { border-left-color: <?= $accent ?>40; }
.resume-item-header { display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; }
.resume-item-title { font-weight: 600; color: #fff; }
.resume-item-subtitle { font-weight: 500; color: <?= $accent ?>; }
.resume-item-date { font-size: 0.82em; color: #888; white-space: nowrap; background: #ffffff08; padding: 2px 10px; border-radius: 8px; border: 1px solid #ffffff10; }
.resume-item-description { margin-top: 6px; font-size: 0.93em; color: #b0b0b0; line-height: <?= $spacing ?>; }
.summary-text { font-size: 0.95em; color: #c0c0c0; line-height: <?= $spacing ?>; padding: 12px 16px; background: #ffffff08; border-radius: 8px; border: 1px solid #ffffff10; }
.skills-grid { display: flex; flex-wrap: wrap; gap: 8px; }
.skill-badge { display: inline-block; padding: 4px 14px; border-radius: 16px; font-size: 0.85em; font-weight: 500; background: <?= $accent ?>18; color: <?= $accent ?>; border: 1px solid <?= $accent ?>40; }
.skill-bar { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
.skill-bar-name { min-width: 130px; font-size: 0.88em; color: #ccc; }
.skill-bar-track { flex: 1; height: 6px; background: #ffffff15; border-radius: 3px; overflow: hidden; }
.skill-bar-fill { height: 100%; background: linear-gradient(90deg, <?= $accent ?>, #0ff); border-radius: 3px; box-shadow: 0 0 8px <?= $accent ?>60; }
.skill-bar-level { font-size: 0.78em; color: #888; min-width: 28px; text-align: right; }
.lang-item { display: inline-flex; align-items: center; gap: 6px; margin: 4px 16px 4px 0; }
.lang-dot { width: 10px; height: 10px; border-radius: 50%; background: <?= $accent ?>; box-shadow: 0 0 4px <?= $accent ?>60; }
.lang-dot.muted { background: #333; box-shadow: none; }
.interest-tag { display: inline-block; background: #ffffff10; padding: 4px 14px; border-radius: 16px; font-size: 0.82em; margin: 3px 4px; color: #bbb; border: 1px solid #ffffff15; }
.resume-item-tech { font-size: 0.82em; color: <?= $accent ?>; margin: 4px 0; }
.ref-item { font-size: 0.9em; color: #aaa; padding: 6px 0; }
a { color: <?= $accent ?>; text-decoration: none; }
a:hover { text-decoration: underline; color: #0ff; }
</style>
<div class="resume-page">
<?php if (!empty($pi['photo'])): ?>
<div class="photo-header"><img src="<?= htmlspecialchars($pi['photo']) ?>" alt="Photo"></div>
<?php endif; ?>
<div class="resume-header <?= $headerStyle ?>">
<h1><?= htmlspecialchars($pi['full_name'] ?? 'Your Name') ?></h1>
<div class="job-title"><?= htmlspecialchars($pi['job_title'] ?? '') ?></div>
<div class="contact-info">
<?php if (!empty($pi['email'])): ?><span>&#9993; <?= htmlspecialchars($pi['email']) ?></span><?php endif; ?>
<?php if (!empty($pi['phone'])): ?><span>&#9742; <?= htmlspecialchars($pi['phone']) ?></span><?php endif; ?>
<?php if (!empty($pi['address'])): ?><span>&#9873; <?= htmlspecialchars($pi['address']) ?></span><?php endif; ?>
<?php if (!empty($pi['date_of_birth'])): ?><span>&#127874; <?= date('M j, Y', strtotime($pi['date_of_birth'])) ?></span><?php endif; ?>
<?php if (!empty($pi['website'])): ?><span><a href="<?= htmlspecialchars($pi['website']) ?>">&#127760; Website</a></span><?php endif; ?>
<?php if (!empty($pi['linkedin'])): ?><span><a href="<?= htmlspecialchars($pi['linkedin']) ?>">&#xf0e1; LinkedIn</a></span><?php endif; ?>
<?php if (!empty($pi['github'])): ?><span><a href="<?= htmlspecialchars($pi['github']) ?>">&#xf09b; GitHub</a></span><?php endif; ?>
<?php if (!empty($pi['portfolio'])): ?><span><a href="<?= htmlspecialchars($pi['portfolio']) ?>">&#128640; Portfolio</a></span><?php endif; ?>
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
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($exp['position']) ?></span><?php if (!empty($exp['company'])): ?> <span style="color:#666">&#183;</span> <span class="resume-item-subtitle"><?= htmlspecialchars($exp['company']) ?></span><?php endif; ?></span><span class="resume-item-date"><?= formatDate($exp['start_date']) ?> - <?= $exp['is_current'] ? 'Present' : formatDate($exp['end_date']) ?></span></div>
<?php if (!empty($exp['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($exp['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'education': if (empty($edu)) break; ?>
<div class="resume-section"><div class="resume-section-title">Education</div>
<?php foreach ($edu as $e): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($e['degree'] ?? '') ?></span><?php if (!empty($e['field_of_study'])): ?> in <?= htmlspecialchars($e['field_of_study']) ?><?php endif; ?><?php if (!empty($e['institution'])): ?> <span style="color:#666">&#183;</span> <span class="resume-item-subtitle"><?= htmlspecialchars($e['institution']) ?></span><?php endif; ?></span><span class="resume-item-date"><?= formatDate($e['start_date']) ?> - <?= formatDate($e['end_date']) ?></span></div>
<?php if (!empty($e['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($e['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'skills': if (empty($skills)) break; ?>
<div class="resume-section"><div class="resume-section-title">Skills</div>
<?php $techSkills = array_filter($skills, fn($s) => ($s['category'] ?? 'technical') === 'technical');
$softSkills = array_filter($skills, fn($s) => ($s['category'] ?? '') === 'soft'); ?>
<?php if (!empty($techSkills)): ?>
<?php foreach ($techSkills as $sk): ?>
<div class="skill-bar"><span class="skill-bar-name"><?= htmlspecialchars($sk['name']) ?></span><div class="skill-bar-track"><div class="skill-bar-fill" style="width:<?= $sk['level'] ?>%"></div></div><span class="skill-bar-level"><?= $sk['level'] ?>%</span></div>
<?php endforeach; ?><?php endif; ?>
<?php if (!empty($softSkills)): ?><div style="margin:14px 0 8px;font-weight:600;color:<?= $accent ?>;font-size:0.9em;text-transform:uppercase;letter-spacing:0.5px">Soft Skills</div><div class="skills-grid">
<?php foreach ($softSkills as $sk): ?><span class="skill-badge"><?= htmlspecialchars($sk['name']) ?></span><?php endforeach; ?></div><?php endif; ?></div>
<?php break;
case 'languages': if (empty($langs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Languages</div>
<?php $profLevels = ['beginner'=>1,'intermediate'=>2,'advanced'=>3,'native'=>4]; ?>
<?php foreach ($langs as $lang): ?>
<div class="lang-item"><span style="font-weight:500;color:#fff"><?= htmlspecialchars($lang['name']) ?></span> <span style="color:#888;font-size:0.85em"><?= ucfirst($lang['proficiency']) ?></span>
<?php for ($i=0;$i<4;$i++): ?><span class="lang-dot <?= $i < ($profLevels[$lang['proficiency']] ?? 1) ? '' : 'muted' ?>"></span><?php endfor; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'certifications': if (empty($certs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Certifications</div>
<?php foreach ($certs as $cert): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($cert['name']) ?></span><?php if (!empty($cert['issuer'])): ?> <span style="color:#666">&#183;</span> <span class="resume-item-subtitle"><?= htmlspecialchars($cert['issuer']) ?></span><?php endif; ?></span><?php if (!empty($cert['date'])): ?><span class="resume-item-date"><?= formatDate($cert['date'],'M Y') ?></span><?php endif; ?></div>
<?php if (!empty($cert['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($cert['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'projects': if (empty($projs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Projects</div>
<?php foreach ($projs as $proj): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($proj['name']) ?></span><?php if (!empty($proj['url'])): ?> <a href="<?= htmlspecialchars($proj['url']) ?>" style="color:<?= $accent ?>;font-size:0.85em;text-decoration:none;font-weight:500">&#128279; Link</a><?php endif; ?></span><span class="resume-item-date"><?= formatDate($proj['start_date']) ?> - <?= formatDate($proj['end_date']) ?></span></div>
<?php if (!empty($proj['technologies'])): ?><div class="resume-item-tech">&#9881; <?= htmlspecialchars($proj['technologies']) ?></div><?php endif; ?>
<?php if (!empty($proj['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($proj['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'awards': if (empty($awds)) break; ?>
<div class="resume-section"><div class="resume-section-title">Awards</div>
<?php foreach ($awds as $aw): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($aw['name']) ?></span><?php if (!empty($aw['issuer'])): ?> <span style="color:#666">&#183;</span> <span class="resume-item-subtitle"><?= htmlspecialchars($aw['issuer']) ?></span><?php endif; ?></span><?php if (!empty($aw['date'])): ?><span class="resume-item-date"><?= formatDate($aw['date'],'M Y') ?></span><?php endif; ?></div>
<?php if (!empty($aw['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($aw['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'references': if (empty($refs)) break; ?>
<div class="resume-section"><div class="resume-section-title">References</div>
<?php foreach ($refs as $ref): ?>
<div class="resume-item"><div class="resume-item-header"><span class="resume-item-title"><?= htmlspecialchars($ref['name']) ?></span></div>
<div class="ref-item"><?php if (!empty($ref['position'])): ?><?= htmlspecialchars($ref['position']) ?><?php endif; ?><?php if (!empty($ref['company'])): ?> at <?= htmlspecialchars($ref['company']) ?><?php endif; ?><?php if (!empty($ref['email']) || !empty($ref['phone'])): ?><br><?php if (!empty($ref['email'])): ?><?= htmlspecialchars($ref['email']) ?><?php endif; ?><?php if (!empty($ref['phone'])): ?> &#9742; <?= htmlspecialchars($ref['phone']) ?><?php endif; ?><?php endif; ?></div></div>
<?php endforeach; ?></div>
<?php break;
case 'interests': if (empty($ints)) break; ?>
<div class="resume-section"><div class="resume-section-title">Interests</div>
<div><?php foreach ($ints as $int): ?><span class="interest-tag"><?= htmlspecialchars($int['name']) ?></span><?php endforeach; ?></div></div>
<?php break;
}
endforeach; ?>
</div>
