<?php
session_start();
$_SESSION['questions'] = [
    // Skills (1–5)
    ['id' => 'q1', 'text' => 'Do you find it easy to understand new concepts or lessons?', 'options' => ['Yes', 'Sometimes', 'No']],
    ['id' => 'q2', 'text' => 'Are you good at analyzing problems and thinking of solutions?', 'options' => ['Yes', 'Sometimes', 'No']],
    ['id' => 'q3', 'text' => 'Do you consider yourself skilled in using computers or gadgets?', 'options' => ['Yes', 'Somewhat', 'Not really']],
    ['id' => 'q4', 'text' => 'Are you confident in doing hands-on tasks like fixing or building things?', 'options' => ['Yes', 'Sometimes', 'No']],
    ['id' => 'q5', 'text' => 'Are you comfortable communicating your ideas clearly to others?', 'options' => ['Yes', 'Somewhat', 'No']],

    // Personality (6–10)
    ['id' => 'q6', 'text' => 'Do you enjoy working with a group or being part of a team?', 'options' => ['Yes', 'Sometimes', 'No']],
    ['id' => 'q7', 'text' => 'Do you prefer planning and organizing tasks ahead of time?', 'options' => ['Yes', 'Somewhat', 'No']],
    ['id' => 'q8', 'text' => 'Do you stay calm and focused when facing challenges?', 'options' => ['Yes', 'Sometimes', 'No']],
    ['id' => 'q9', 'text' => 'Do you see yourself as a leader who guides others?', 'options' => ['Yes', 'Sometimes', 'No']],
    ['id' => 'q10', 'text' => 'Do you enjoy interacting and communicating with different types of people?', 'options' => ['Yes', 'Sometimes', 'No']],

    // Hobbies (11–15)
    ['id' => 'q11', 'text' => 'Do you like doing creative activities such as drawing, designing, or crafting?', 'options' => ['Yes', 'Sometimes', 'No']],
    ['id' => 'q12', 'text' => 'Do you enjoy exploring technology, apps, or new gadgets?', 'options' => ['Yes', 'Sometimes', 'No']],
    ['id' => 'q13', 'text' => 'Do you like activities that involve numbers, puzzles, or strategy games?', 'options' => ['Yes', 'Sometimes', 'No']],
    ['id' => 'q14', 'text' => 'Do you enjoy writing, reading, or expressing yourself through stories or posts?', 'options' => ['Yes', 'Sometimes', 'No']],
    ['id' => 'q15', 'text' => 'Do you enjoy helping or teaching others in your free time?', 'options' => ['Yes', 'Sometimes', 'No']],

    // Goals (16–20)
    ['id' => 'q16', 'text' => 'Do you want a career where you can innovate or create new ideas or products?', 'options' => ['Yes', 'Somewhat', 'No']],
    ['id' => 'q17', 'text' => 'Is having a stable and financially rewarding career important to you?', 'options' => ['Yes', 'Somewhat', 'No']],
    ['id' => 'q18', 'text' => 'Do you want a career that lets you make a positive impact on society?', 'options' => ['Yes', 'Neutral', 'No']],
    ['id' => 'q19', 'text' => 'Do you aim to work in a highly technical or science-related field in the future?', 'options' => ['Yes', 'Somewhat', 'No']],
    ['id' => 'q20', 'text' => 'Do you want a career that allows you to work independently or remotely?', 'options' => ['Yes', 'Sometimes', 'No']]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <title>Career Test</title>
  <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" name="viewport" />
  <meta name="viewport" content="width=device-width" />

  <!-- Stylesheets -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <link href="http://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css" rel="stylesheet">
  <link href="http://fonts.googleapis.com/css?family=Grand+Hotel" rel="stylesheet" type="text/css">
  
  <!-- Custom styles -->
  <link href="assets/css/test_results.css?v=1" rel="stylesheet">
</head>
<body>
  <!-- QUIZ FORM -->
  <div class="container my-5">
      <div class="card p-4 shadow">
          <form id="quizForm" method="POST" action="results.php">
              <progress value="1" max="<?php echo count($_SESSION['questions']); ?>" id="progressBar" class="w-100 mb-3"></progress>
              <div id="questionContainer"></div>
              <div class="d-flex justify-content-between align-items-center">
                  <button type="button" id="prevBtn" class="btn btn-secondary">Previous</button>
                  <span id="progressText">1 of <?php echo count($_SESSION['questions']); ?></span>
                  <button type="button" id="nextBtn" class="btn btn-primary">Next</button>
              </div>
          </form>
      </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  <script>
    const questions = <?php echo json_encode($_SESSION["questions"]); ?>;
let currentQuestionIndex = 0;
const answers = {};

const questionContainer = document.getElementById('questionContainer');
const progressBar = document.getElementById('progressBar');
const progressText = document.getElementById('progressText');

function renderQuestion(index) {
    const question = questions[index];
    const stageLabel = getStageLabel(index);

    let html = `
        <h5 class="text-muted">${stageLabel}</h5>
        <h3>${index + 1}. ${question.text}</h3>
    `
    question.options.forEach(option => {
        html += `
        <button type="button" class="btn btn-outline-primary" onclick="selectOption('${question.id}', '${option}', this)">
            ${option}
        </button>`;
    });
    questionContainer.innerHTML = html;
    updateProgress();
    updateButtonVisibility();
}

function updateProgress() {
    progressBar.value = currentQuestionIndex + 1;
    progressText.textContent = `Question ${currentQuestionIndex + 1} of ${questions.length}`;
}

function updateButtonVisibility() {
    document.getElementById('prevBtn').style.display = currentQuestionIndex > 0 ? 'inline-block' : 'none';
    const nextBtn = document.getElementById('nextBtn');
    nextBtn.textContent = currentQuestionIndex === questions.length - 1 ? 'Submit' : 'Next';
}

function selectOption(questionId, optionValue, button) {
    answers[questionId] = optionValue;

    const buttons = questionContainer.querySelectorAll('button');
    buttons.forEach(btn => btn.classList.remove('selected'));
    button.classList.add('selected');
}

function getStageLabel(index) {
    if (index < 5) return "Stage 1: Skills";
    if (index < 10) return "Stage 2: Personality";
    if (index < 15) return "Stage 3: Hobbies";
    return "Stage 4: Goals";
}


document.getElementById('nextBtn').addEventListener('click', () => {
    if (!answers[questions[currentQuestionIndex].id]) {
        return alert("Please select an answer.");
    }

    if (currentQuestionIndex === questions.length - 1) {
        const form = document.getElementById('quizForm');
        for (const [key, value] of Object.entries(answers)) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            form.appendChild(input);
        }
        form.submit();
    } else {
        currentQuestionIndex++;
        renderQuestion(currentQuestionIndex);
    }
});

document.getElementById('prevBtn').addEventListener('click', () => {
    if (currentQuestionIndex > 0) {
        currentQuestionIndex--;
        renderQuestion(currentQuestionIndex);
    }
});

window.onload = () => renderQuestion(0);
  </script>
</body>
</html>

