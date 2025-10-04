<?php
session_start();

require 'db_connect.php';

// Получаем данные из GET
$discipline = $_GET['discipline'] ?? '';
$subsection = $_GET['subsection'] ?? '';

if (!$discipline || !$subsection) {
    die('Discipline and subsection required');
}

// Получаем имя пользователя из куки
$username = $_COOKIE['username'] ?? null;
if (!$username) {
    die('User not logged in');
}

$testFile = __DIR__ . "/tests/{$subsection}.json";
if (!file_exists($testFile)) {
    die('Test file not found');
}

$testData = json_decode(file_get_contents($testFile), true);
if (!$testData) {
    die('Invalid test data');
}

// Обработка результата теста после отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userAnswers = $_POST['answers'] ?? [];
    $totalQuestions = count($testData['questions']);
    $correctCount = 0;

    // Проверяем, что все вопросы отвечены
    if (count($userAnswers) < $totalQuestions) {
        $error = 'Please answer all questions before submitting.';
    } else {
        foreach ($testData['questions'] as $index => $q) {
            $correctOptionIndex = null;
            foreach ($q['options'] as $i => $option) {
                if (!empty($option['correct'])) {
                    $correctOptionIndex = $i;
                    break;
                }
            }
            if (isset($userAnswers[$index]) && intval($userAnswers[$index]) === $correctOptionIndex) {
                $correctCount++;
            }
        }

        // Сохраняем результат в БД
        // Сохраняем результат в БД
        $stmt = $conn->prepare("INSERT INTO tests (login, name, result) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssi", $username, $subsection, $correctCount);
            if (!$stmt->execute()) {
                $error = "Ошибка при сохранении результата: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Ошибка подготовки запроса: " . $conn->error;
        }


        $showResult = true;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Тест - <?php echo htmlspecialchars($subsection); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<script>
let totalSeconds = <?php echo ($testData['time_minutes'] ?? 20) * 60; ?>;
function startTimer() {
    const timerEl = document.getElementById('timer');
    const interval = setInterval(() => {
        let minutes = Math.floor(totalSeconds / 60);
        let seconds = totalSeconds % 60;
        timerEl.textContent = `Осталось времени: ${minutes}м ${seconds}с`;
        totalSeconds--;
        if (totalSeconds < 0) {
            clearInterval(interval);
            alert('Время вышло! Тест будет автоматически отправлен.');
            document.getElementById('testForm').submit();
        }
    }, 1000);
}
window.onload = startTimer;

function validateForm() {
    const totalQuestions = <?php echo count($testData['questions']); ?>;
    for (let i = 0; i < totalQuestions; i++) {
        const options = document.getElementsByName('answers[' + i + ']');
        let answered = false;
        for (const opt of options) {
            if (opt.checked) {
                answered = true;
                break;
            }
        }
        if (!answered) {
            alert(`Пожалуйста, ответьте на вопрос №${i + 1}`);
            return false;
        }
    }
    return confirm('Отправить тест?');
}
</script>
</head>
<body class="container my-4">

<h1>Тест: <?php echo htmlspecialchars($subsection); ?></h1>
<p>Лимит времени: <?php echo $testData['time_minutes'] ?? 20; ?> минут</p>
<div id="timer" class="mb-3 fw-bold"></div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if (!empty($showResult)): ?>
    <div class="alert alert-success">
        Тест завершён! Ваш результат: <?php echo $correctCount; ?> из <?php echo count($testData['questions']); ?>.
    </div>
    <a href="test.php?discipline=<?php echo urlencode($discipline); ?>&subsection=<?php echo urlencode($subsection); ?>" class="btn btn-primary">Вернуться к теме</a>
<?php else: ?>

<form id="testForm" method="post" onsubmit="return validateForm();">
<?php foreach ($testData['questions'] as $qIndex => $question): ?>
    <div class="mb-4">
        <h5>Вопрос <?php echo $qIndex + 1; ?>: <?php echo htmlspecialchars($question['question']); ?></h5>
        <?php foreach ($question['options'] as $oIndex => $option): ?>
            <div class="form-check">
                <input
                    class="form-check-input"
                    type="radio"
                    name="answers[<?php echo $qIndex; ?>]"
                    id="q<?php echo $qIndex; ?>o<?php echo $oIndex; ?>"
                    value="<?php echo $oIndex; ?>"
                    >
                <label class="form-check-label" for="q<?php echo $qIndex; ?>o<?php echo $oIndex; ?>">
                    <?php echo htmlspecialchars($option['answer']); ?>
                </label>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>

<button type="submit" class="btn btn-success">Отправить тест</button>
<button type="button" class="btn btn-danger" onclick="if(confirm('Вы уверены, что хотите завершить тест досрочно?')) document.getElementById('testForm').submit();">Завершить досрочно</button>
</form>

<?php endif; ?>

</body>
</html>
