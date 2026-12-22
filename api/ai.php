<?php
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

$auth->requireLogin();
$db = Database::getInstance();

$action = $_POST['action'] ?? ($_GET['action'] ?? '');

switch ($action) {
    case 'improve_summary':
        $summary = $_POST['text'] ?? '';
        $jobTitle = $_POST['job_title'] ?? '';
        
        $improvements = [
            "Results-driven professional with extensive experience in delivering high-impact solutions. Proven track record of leading cross-functional teams and driving strategic initiatives that achieve measurable business outcomes. Committed to innovation and continuous improvement in fast-paced environments.",
            "Dedicated and innovative professional with a strong background in driving organizational success through strategic planning and execution. Adept at building relationships, managing complex projects, and delivering results that exceed expectations. Passionate about leveraging technology to solve business challenges.",
            "Highly accomplished professional with demonstrated expertise in " . ($jobTitle ?: "the field") . ". Known for exceptional problem-solving abilities, strong leadership skills, and a commitment to excellence. Consistently delivers results while fostering collaborative team environments."
        ];
        
        echo json_encode(['success' => true, 'suggestions' => $improvements]);
        break;

    case 'rewrite_experience':
        $text = $_POST['text'] ?? '';
        
        $rewrites = [
            "Led strategic initiatives that resulted in a 25% increase in operational efficiency and significant cost savings across departments.",
            "Managed end-to-end project lifecycle, coordinating cross-functional teams to deliver complex solutions on time and within budget.",
            "Spearheaded the development and implementation of innovative processes that improved team productivity by 30%."
        ];
        
        echo json_encode(['success' => true, 'suggestions' => $rewrites]);
        break;

    case 'suggest_skills':
        $jobTitle = $_POST['job_title'] ?? '';
        
        $techSkills = [
            'PHP', 'JavaScript', 'Python', 'SQL', 'React', 'Node.js', 'TypeScript', 'HTML/CSS',
            'Laravel', 'Docker', 'AWS', 'Git', 'REST APIs', 'MySQL', 'MongoDB', 'Redis',
            'Linux', 'CI/CD', 'Agile/Scrum', 'Test-Driven Development'
        ];
        
        $softSkills = [
            'Leadership', 'Communication', 'Problem Solving', 'Team Collaboration',
            'Project Management', 'Critical Thinking', 'Time Management', 'Adaptability',
            'Conflict Resolution', 'Presentation Skills', 'Mentoring', 'Decision Making'
        ];
        
        // Filter out skills already present
        $existingSkills = explode(',', $_POST['existing_skills'] ?? '');
        $existingNames = array_map('trim', $existingSkills);
        
        $suggested = [];
        foreach (array_merge($techSkills, $softSkills) as $skill) {
            if (!in_array(strtolower($skill), array_map('strtolower', $existingNames))) {
                $suggested[] = [
                    'name' => $skill,
                    'category' => in_array($skill, $softSkills) ? 'soft' : 'technical',
                    'level' => rand(60, 95)
                ];
            }
        }
        
        shuffle($suggested);
        echo json_encode(['success' => true, 'skills' => array_slice($suggested, 0, 8)]);
        break;

    case 'generate_achievements':
        $position = $_POST['position'] ?? '';
        
        $achievements = [
            "Increased team productivity by implementing automated workflows, resulting in 30% faster delivery times.",
            "Reduced operational costs by 20% through strategic vendor negotiations and process optimization.",
            "Successfully managed a budget of $500K+, delivering all projects under budget and ahead of schedule.",
            "Mentored 5 junior team members, with 3 receiving promotions within 18 months.",
            "Developed and deployed a new system that processed 1M+ transactions with 99.9% uptime."
        ];
        
        echo json_encode(['success' => true, 'achievements' => $achievements]);
        break;

    case 'ats_optimize':
        $text = $_POST['text'] ?? '';
        
        $keywords = ['achieved', 'managed', 'developed', 'implemented', 'led', 'created', 'improved', 'delivered'];
        $missing = [];
        foreach ($keywords as $kw) {
            if (stripos($text, $kw) === false) {
                $missing[] = $kw;
            }
        }
        
        $suggestions = [];
        if (!empty($missing)) {
            $suggestions[] = "Add action verbs: " . implode(', ', $missing);
        }
        if (str_word_count($text) < 50) {
            $suggestions[] = "Expand your description with more details and quantifiable results.";
        }
        if (preg_match_all('/\d+/', $text) < 3) {
            $suggestions[] = "Include more numbers and metrics to strengthen your achievements.";
        }
        
        echo json_encode([
            'success' => true,
            'score' => max(0, 100 - count($missing) * 10),
            'suggestions' => $suggestions
        ]);
        break;

    case 'grammar_check':
        $text = $_POST['text'] ?? '';
        
        $issues = [];
        if (preg_match('/\bi\b/', $text)) {
            $issues[] = "Capitalize 'I' in professional documents.";
        }
        if (preg_match('/[.!?][A-Za-z]/', $text)) {
            $issues[] = "Ensure proper spacing after periods.";
        }
        
        echo json_encode(['success' => true, 'issues' => $issues, 'text' => $text]);
        break;

    default:
        echo json_encode(['error' => 'Invalid AI action']);
}
