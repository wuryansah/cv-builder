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
$primary = $resume['primary_color'] ?? '#b8860b';
$accent = $resume['accent_color'] ?? '#d4a847';
$font = $resume['font_family'] ?? 'Playfair Display';
$fontSize = $resume['font_size'] ?? '11pt';
$margins = $resume['margins'] ?? '22mm';
$spacing = $resume['spacing'] ?? '1.6';
$headerStyle = $resume['header_style'] ?? 'classic';
$sectionOrder = $resumeData['section_order'] ?? getDefaultSectionOrder();
$hiddenSections = $resumeData['show_sections'] ?? [];
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Raleway:wght@300;400;500;600&display=swap');
.resume-page { font-family: '<?= $font ?>', Georgia, serif; font-size: <?= $fontSize ?>; line-height: <?= $spacing ?>; color: #3d3d3d; max-width: 210mm; margin: 0 auto; background: #fff; padding: <?= $margins ?>; }
.resume-header { margin-bottom: 28px; }
.resume-header.classic { text-align: center; padding-bottom: 20px; border-bottom: 1px solid <?= $accent ?>60; margin-bottom: 24px; position: relative; }
.resume-header.classic::after { content: '\2726'; display: block; color: <?= $accent ?>; font-size: 14px; position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); background: #fff; padding: 0 10px; }
.resume-header.centered { text-align: center; padding-bottom: 20px; border-bottom: 1px solid <?= $accent ?>60; margin-bottom: 24px; position: relative; }
.resume-header.centered::after { content: '\2726'; display: block; color: <?= $accent ?>; font-size: 14px; position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); background: #fff; padding: 0 10px; }
.resume-header.modern { text-align: center; padding-bottom: 20px; border-bottom: 2px solid <?= $accent ?>; margin-bottom: 24px; }
.resume-header.minimal { text-align: center; padding-bottom: 15px; border-bottom: 1px solid #ddd; margin-bottom: 24px; }
.resume-header h1 { font-size: 2.2em; font-weight: 700; margin: 0 0 6px; color: #2a2a2a; letter-spacing: 1px; }
.resume-header .job-title { font-family: 'Raleway', sans-serif; font-size: 0.9em; font-weight: 500; color: <?= $accent ?>; text-transform: uppercase; letter-spacing: 3px; margin-bottom: 12px; }
.resume-header .contact-info { display: flex; flex-wrap: wrap; justify-content: center; gap: 6px 16px; font-family: 'Raleway', sans-serif; font-size: 0.8em; color: #888; }
.resume-header .contact-info a { color: inherit; text-decoration: none; }
.resume-header .contact-info a:hover { color: <?= $accent ?>; }
.resume-photo { width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 3px solid <?= $accent ?>60; margin-bottom: 12px; }
.photo-header { text-align: center; margin-bottom: 18px; }
.photo-header img { width: 110px; height: 110px; object-fit: cover; border-radius: 50%; border: 3px solid <?= $accent ?>60; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
.resume-section { margin-bottom: 22px; }
.resume-section-title { font-size: 0.85em; font-weight: 600; color: <?= $accent ?>; text-transform: uppercase; letter-spacing: 2.5px; text-align: center; margin-bottom: 14px; position: relative; font-family: 'Raleway', sans-serif; }
.resume-section-title::before, .resume-section-title::after { content: ''; display: inline-block; width: 40px; height: 1px; background: <?= $accent ?>60; vertical-align: middle; margin: 0 10px; }
.resume-item { margin-bottom: 16px; }
.resume-item-header { display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; }
.resume-item-title { font-weight: 600; color: #2a2a2a; font-size: 1.05em; }
.resume-item-subtitle { font-weight: 400; color: <?= $accent ?>; font-style: italic; }
.resume-item-date { font-family: 'Raleway', sans-serif; font-size: 0.78em; color: #aaa; white-space: nowrap; letter-spacing: 0.5px; }
.resume-item-description { margin-top: 5px; font-size: 0.92em; color: #666; line-height: 1.7; }
.skills-grid { display: flex; flex-wrap: wrap; gap: 6px 12px; justify-content: center; }
.skill-badge { font-family: 'Raleway', sans-serif; background: #faf8f0; color: <?= $primary ?>; padding: 4px 14px; border-radius: 2px; font-size: 0.8em; border: 1px solid <?= $accent ?>40; letter-spacing: 0.5px; }
.skill-bar { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
.skill-bar-name { min-width: 130px; font-size: 0.88em; font-family: 'Raleway', sans-serif; font-weight: 500; color: #555; }
.skill-bar-track { flex: 1; height: 4px; background: #f0ede4; border-radius: 2px; overflow: hidden; }
.skill-bar-fill { height: 100%; background: <?= $accent ?>; border-radius: 2px; }
.skill-bar-level { font-family: 'Raleway', sans-serif; font-size: 0.75em; color: #bbb; min-width: 24px; text-align: right; }
.lang-item { display: inline-flex; align-items: center; gap: 4px; margin: 3px 16px 3px 0; }
.lang-item span:first-child { font-weight: 500; }
.lang-item .proficiency { font-family: 'Raleway', sans-serif; font-size: 0.78em; color: <?= $accent ?>; font-style: italic; }
.interest-tag { display: inline-block; font-family: 'Raleway', sans-serif; color: #888; padding: 2px 12px; font-size: 0.82em; letter-spacing: 0.5px; }
.interest-tag:not(:last-child)::after { content: '\00B7'; margin-left: 12px; color: <?= $accent ?>; }
.summary-text { font-size: 0.93em; color: #666; line-height: 1.8; text-align: center; font-style: italic; padding: 0 10px; }
.resume-item-tech { font-family: 'Raleway', sans-serif; font-size: 0.78em; color: <?= $accent ?>; margin: 3px 0; letter-spacing: 0.3px; }
.ref-item { font-family: 'Raleway', sans-serif; font-size: 0.85em; color: #666; padding: 4px 0; }
.section-divider { text-align: center; font-size: 12px; color: <?= $accent ?>80; margin: 4px 0 12px; letter-spacing: 6px; }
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
<div class="resume-section"><div class="resume-section-title">Summary</div><div class="summary-text"><?= nl2br(htmlspecialchars($pi['summary'])) ?></div></div>
<?php break;
case 'experience': if (empty($exps)) break; ?>
<div class="resume-section"><div class="resume-section-title">Experience</div>
<?php foreach ($exps as $exp): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($exp['position']) ?></span><?php if (!empty($exp['company'])): ?>, <span class="resume-item-subtitle"><?= htmlspecialchars($exp['company']) ?></span><?php endif; ?></span><span class="resume-item-date"><?= formatDate($exp['start_date']) ?> - <?= $exp['is_current'] ? 'Present' : formatDate($exp['end_date']) ?></span></div>
<?php if (!empty($exp['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($exp['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'education': if (empty($edu)) break; ?>
<div class="resume-section"><div class="resume-section-title">Education</div>
<?php foreach ($edu as $e): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($e['degree'] ?? '') ?></span><?php if (!empty($e['field_of_study'])): ?> in <?= htmlspecialchars($e['field_of_study']) ?><?php endif; ?><?php if (!empty($e['institution'])): ?>, <span class="resume-item-subtitle"><?= htmlspecialchars($e['institution']) ?></span><?php endif; ?></span><span class="resume-item-date"><?= formatDate($e['start_date']) ?> - <?= formatDate($e['end_date']) ?></span></div>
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
<?php if (!empty($softSkills)): ?><div style="margin:14px 0 8px;font-family:'Raleway',sans-serif;font-size:0.78em;color:<?= $accent ?>;text-transform:uppercase;letter-spacing:2px;text-align:center">Soft Skills</div><div class="skills-grid">
<?php foreach ($softSkills as $sk): ?><span class="skill-badge"><?= htmlspecialchars($sk['name']) ?></span><?php endforeach; ?></div><?php endif; ?></div>
<?php break;
case 'languages': if (empty($langs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Languages</div>
<div style="text-align:center">
<?php foreach ($langs as $lang): ?>
<div class="lang-item"><span><?= htmlspecialchars($lang['name']) ?></span> <span class="proficiency">(<?= ucfirst($lang['proficiency']) ?>)</span></div>
<?php endforeach; ?></div></div>
<?php break;
case 'certifications': if (empty($certs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Certifications</div>
<?php foreach ($certs as $cert): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($cert['name']) ?></span><?php if (!empty($cert['issuer'])): ?> <span class="resume-item-subtitle">&#8212; <?= htmlspecialchars($cert['issuer']) ?></span><?php endif; ?></span><?php if (!empty($cert['date'])): ?><span class="resume-item-date"><?= formatDate($cert['date'],'M Y') ?></span><?php endif; ?></div>
<?php if (!empty($cert['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($cert['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'projects': if (empty($projs)) break; ?>
<div class="resume-section"><div class="resume-section-title">Projects</div>
<?php foreach ($projs as $proj): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($proj['name']) ?></span><?php if (!empty($proj['url'])): ?> <a href="<?= htmlspecialchars($proj['url']) ?>" style="color:<?= $accent ?>;font-size:0.82em;text-decoration:none">&#8599;</a><?php endif; ?></span><span class="resume-item-date"><?= formatDate($proj['start_date']) ?> - <?= formatDate($proj['end_date']) ?></span></div>
<?php if (!empty($proj['technologies'])): ?><div class="resume-item-tech"><?= htmlspecialchars($proj['technologies']) ?></div><?php endif; ?>
<?php if (!empty($proj['description'])): ?><div class="resume-item-description"><?= nl2br(htmlspecialchars($proj['description'])) ?></div><?php endif; ?></div>
<?php endforeach; ?></div>
<?php break;
case 'awards': if (empty($awds)) break; ?>
<div class="resume-section"><div class="resume-section-title">Awards</div>
<?php foreach ($awds as $aw): ?>
<div class="resume-item"><div class="resume-item-header"><span><span class="resume-item-title"><?= htmlspecialchars($aw['name']) ?></span><?php if (!empty($aw['issuer'])): ?> <span class="resume-item-subtitle">&#8212; <?= htmlspecialchars($aw['issuer']) ?></span><?php endif; ?></span><?php if (!empty($aw['date'])): ?><span class="resume-item-date"><?= formatDate($aw['date'],'M Y') ?></span><?php endif; ?></div>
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
<div style="text-align:center"><?php foreach ($ints as $int): ?><span class="interest-tag"><?= htmlspecialchars($int['name']) ?></span><?php endforeach; ?></div></div>
<?php break;
}
endforeach; ?>
</div>
