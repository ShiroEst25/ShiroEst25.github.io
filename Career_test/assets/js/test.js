const questions = <?php echo json_encode($_SESSION["questions"]); ?>;
let currentQuestionIndex = 0;
const answers = {};

const questionContainer = document.getElementById('questionContainer');
const progressBar = document.getElementById('progressBar');
const progressText = document.getElementById('progressText');

function renderQuestion(index) {
    const question = questions[index];
    let html = `<h3>${index + 1}. ${question.text}</h3>`;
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