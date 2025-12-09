<?php
session_start();
require_once 'includes/db.php'; // Ensure database connection is included

// Retrieve submitted answers
$answers = $_POST;

if (empty($answers)) {
    die("No answers received. Please retake the test.");
}

// Save answers to the database (if logged in)
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    foreach ($answers as $question_id => $answer) {
        // Basic sanitation: only allow q1..q20
        if (!preg_match('/^q([1-9]|1[0-9]|20)$/', $question_id)) continue;
        $stmt = $pdo->prepare("INSERT INTO career_test_answers (user_id, question_id, answer) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $question_id, $answer]);
    }
}

// --- Fuzzy mapping for answer text to numeric score (0..1) ---
$fuzzy = [
    "Yes" => 1.0,
    "Yes, very much" => 1.0,
    "Somewhat" => 0.7,
    "Sometimes" => 0.6,
    "A little" => 0.4,
    "Neutral" => 0.5,
    "Not really" => 0.2,
    "No" => 0.0
];

// Helper to get numeric score for an answer string
function getFuzzyScore($ans, $map) {
    return $map[$ans] ?? 0.0;
}

// Stage groupings (q1..q20)
$skills_questions = ['q1','q2','q3','q4','q5'];
$personality_questions = ['q6','q7','q8','q9','q10'];
$hobbies_questions = ['q11','q12','q13','q14','q15'];
$goals_questions = ['q16','q17','q18','q19','q20'];

// Career definitions:
// For each career, list which questions from each stage are relevant + stage weights
$careers = [
    // Criminal Justice / Criminology
    "CCJ" => [
        'questions' => [
            'skills' => ['q2','q4'],       // problem solving, hands-on
            'personality' => ['q10','q9'], // communicate + leadership
            'hobbies' => ['q13'],          // analytical / puzzles
            'goals' => ['q18','q17']       // societal impact + stability
        ],
        'weights' => ['skills'=>0.30,'personality'=>0.30,'hobbies'=>0.10,'goals'=>0.30]
    ],

    // Computer Science (CITCS ComSci)
    "CITCS ComSci" => [
        'questions' => [
            'skills' => ['q1','q2','q3'],  // conceptual, problem solving, tech
            'personality' => ['q8','q9'],  // focused, leader/analysis
            'hobbies' => ['q12','q13'],    // tech, puzzles
            'goals' => ['q16','q19']       // innovate, technical field
        ],
        'weights' => ['skills'=>0.40,'personality'=>0.20,'hobbies'=>0.20,'goals'=>0.20]
    ],

    // Information Technology (CITCS IT)
    "CITCS IT" => [
        'questions' => [
            'skills' => ['q3','q12'],      // tech interest, exploring gadgets
            'personality' => ['q7','q8'],  // organized, calm
            'hobbies' => ['q13','q11'],    // puzzles, creative design (tools)
            'goals' => ['q19','q16']       // technical career, innovation
        ],
        'weights' => ['skills'=>0.35,'personality'=>0.25,'hobbies'=>0.15,'goals'=>0.25]
    ],

    // College of Business and Accountancy / Business Administration (CBA)
    "CBA" => [
        'questions' => [
            'skills' => ['q5','q2'],       // communication, problem analysis
            'personality' => ['q6','q7'],  // team, planning
            'hobbies' => ['q14'],          // writing/expressing (marketing)
            'goals' => ['q17','q16']       // stability, innovation/entrepreneurship
        ],
        'weights' => ['skills'=>0.25,'personality'=>0.30,'hobbies'=>0.10,'goals'=>0.35]
    ],

    // Engineering
    "Engineering" => [
        'questions' => [
            'skills' => ['q1','q2','q4'],  // concepts, problem solving, hands-on
            'personality' => ['q7','q8'],  // planning, calm
            'hobbies' => ['q12','q13'],    // tech/exploring, puzzles
            'goals' => ['q19','q16']       // technical, innovate
        ],
        'weights' => ['skills'=>0.45,'personality'=>0.20,'hobbies'=>0.15,'goals'=>0.20]
    ],

    // Medicine / Health sciences
    "Medicine" => [
        'questions' => [
            'skills' => ['q4','q1'],       // hands-on, learning concepts
            'personality' => ['q8','q6'],  // calm, team
            'hobbies' => ['q27' /* note: not in q1-20, skip if missing */],
            'goals' => ['q18','q17']       // societal impact, stability
        ],
        'weights' => ['skills'=>0.30,'personality'=>0.30,'hobbies'=>0.10,'goals'=>0.30]
    ],

    // Arts / Creative
    "Arts" => [
        'questions' => [
            'skills' => ['q5'],            // communication/creative expression
            'personality' => ['q9','q8'],  // leadership/engagement + calm
            'hobbies' => ['q11','q14','q29'/*skip if missing*/],
            'goals' => ['q16']             // innovate/create
        ],
        'weights' => ['skills'=>0.20,'personality'=>0.25,'hobbies'=>0.40,'goals'=>0.15]
    ],

    // Education
    "Education" => [
        'questions' => [
            'skills' => ['q5','q1'],       // communication, learning
            'personality' => ['q8','q6'],  // calm, team
            'hobbies' => ['q15','q14'],    // helping, writing/expressing
            'goals' => ['q18']             // societal impact
        ],
        'weights' => ['skills'=>0.30,'personality'=>0.30,'hobbies'=>0.20,'goals'=>0.20]
    ],

    // Business Administration (separate label)
    "Business Administration" => [
        'questions' => [
            'skills' => ['q5','q2'],
            'personality' => ['q6','q7'],
            'hobbies' => ['q13'],
            'goals' => ['q17','q16']
        ],
        'weights' => ['skills'=>0.25,'personality'=>0.30,'hobbies'=>0.10,'goals'=>0.35]
    ],

    // Psychology
    "Psychology" => [
        'questions' => [
            'skills' => ['q5','q1'],
            'personality' => ['q10','q8'],
            'hobbies' => ['q11'],
            'goals' => ['q18','q20']
        ],
        'weights' => ['skills'=>0.25,'personality'=>0.35,'hobbies'=>0.20,'goals'=>0.20]
    ]
];

// NOTE: Some career question lists above referred to q27/q29 in earlier drafts — we avoid non-existing q's by checking existence below.

// Helper to compute average fuzzy score for a list of questions (ignores missing q's)
function avg_stage_score_from_list($answers, $list, $fuzzy_map) {
    $sum = 0.0;
    $count = 0;
    foreach ($list as $qid) {
        if (!isset($answers[$qid])) continue; // skip if answer not provided
        $sum += ($fuzzy_map[$answers[$qid]] ?? 0.0);
        $count++;
    }
    return $count > 0 ? ($sum / $count) : 0.0;
}

// Compute final results
$results = [];
foreach ($careers as $careerName => $cfg) {
    // Build per-stage question lists (ensure we use only q1..q20)
    $skillsList = array_filter($cfg['questions']['skills'] ?? [], function($q){ return preg_match('/^q([1-9]|1[0-9]|20)$/', $q); });
    $personList = array_filter($cfg['questions']['personality'] ?? [], function($q){ return preg_match('/^q([1-9]|1[0-9]|20)$/', $q); });
    $hobbyList = array_filter($cfg['questions']['hobbies'] ?? [], function($q){ return preg_match('/^q([1-9]|1[0-9]|20)$/', $q); });
    $goalsList = array_filter($cfg['questions']['goals'] ?? [], function($q){ return preg_match('/^q([1-9]|1[0-9]|20)$/', $q); });

    // If any list is empty, fall back to the general stage group to avoid zero division and improve robustness
    if (empty($skillsList)) $skillsList = ['q1','q2','q3','q4','q5'];
    if (empty($personList)) $personList = ['q6','q7','q8','q9','q10'];
    if (empty($hobbyList)) $hobbyList = ['q11','q12','q13','q14','q15'];
    if (empty($goalsList)) $goalsList = ['q16','q17','q18','q19','q20'];

    // Compute averages for each stage
    $sSkills = avg_stage_score_from_list($answers, $skillsList, $fuzzy);
    $sPerson = avg_stage_score_from_list($answers, $personList, $fuzzy);
    $sHobby  = avg_stage_score_from_list($answers, $hobbyList, $fuzzy);
    $sGoals  = avg_stage_score_from_list($answers, $goalsList, $fuzzy);

    // Apply weights
    $w = $cfg['weights'];
    $combined = ($sSkills * $w['skills']) + ($sPerson * $w['personality']) + ($sHobby * $w['hobbies']) + ($sGoals * $w['goals']);

    // Convert to percentage (0-100)
    $results[$careerName] = round($combined * 100, 2);
}

// Sort results descending and pick top 3
arsort($results);
$topThree = array_slice($results, 0, 3, true);

// --- Job Recommendations (kept from your original file) ---
$jobRecommendations = [
    'CCJ' => [
        'Police Officer',
        'Forensic Specialist',
        'Criminologist',
        'Probation Officer'
    ],
    'CITCS ComSci' => [
        'Software Developer',
        'Data Scientist',
        'Machine Learning Engineer',
        'Systems Analyst'
    ],
    'CITCS IT' => [
        'Network Administrator',
        'IT Support Specialist',
        'Cybersecurity Analyst',
        'Web Developer'
    ],
    'CBA' => [
        'Marketing Specialist',
        'Business Analyst',
        'Sales Manager',
        'Entrepreneur'
    ],
    'Engineering' => [
        'Civil Engineer',
        'Mechanical Engineer',
        'Electrical Engineer',
        'Project Engineer'
    ],
    'Medicine' => [
        'Doctor',
        'Nurse',
        'Medical Technologist',
        'Health Researcher'
    ],
    'Arts' => [
        'Graphic Designer',
        'Writer',
        'Animator',
        'Multimedia Artist'
    ],
    'Education' => [
        'Teacher',
        'Curriculum Developer',
        'School Administrator',
        'Tutor'
    ],
    'Business Administration' => [
        'Account Manager',
        'Financial Analyst',
        'HR Specialist',
        'Operations Manager'
    ],
    'Psychology' => [
        'Guidance Counselor',
        'Psychometrician',
        'HR Recruiter',
        'Therapist (with further study)'
    ],
];

// --- HTML Output (kept structure similar to your original) ---
?>
<!DOCTYPE html>
<html>
<head>
    <title>Career Results</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/test_results.css?v=1">
</head>
<body>
    <div class="container">

        <!-- TOP 3 RESULTS -->
        <div class="card result-card">
            <h2 class="results-heading">CAREER PATH TEST RESULTS</h2>
            <h3 class="results-subheading">TOP 3 RECOMMENDED CAREER PATHS</h3>

            <?php foreach ($topThree as $course => $percent): ?>
                <div class="top-result-row">
                    <span class="course-name"><?= htmlspecialchars($course) ?></span>
                    <span class="percent-badge"><?= $percent ?>%</span>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- JOB RECOMMENDATIONS -->
        <div class="card recommendation-card">
            <h3 class="results-subheading">JOB/ROLE RECOMMENDATION</h3>

            <?php foreach ($topThree as $course => $percent): ?>
                <div class="job-card">
                    <h4 class="job-course-title"><?= htmlspecialchars($course) ?></h4>
                    <ul class="job-list">
                        <?php
                        // If we don't have recommendations for this label, try a fallback mapping
                        $list = $jobRecommendations[$course] ?? ($jobRecommendations[str_replace(' ', '', $course)] ?? []);
                        foreach ($list as $job): ?>
                            <li><?= htmlspecialchars($job) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="result-buttons">
            <a href="home.php" class="btn">Home</a>
            <a href="career_test.php" class="btn">Retake Test</a>
        </div>
    </div>
</body>
</html>
