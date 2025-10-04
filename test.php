<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

require 'db_connect.php';

// Проверяем, авторизован ли пользователь
if (!isset($_SESSION['username'])) {
    header("Location: loginpage.html");
    exit;
}

$username = $_SESSION['username'];

$terms_path = "terms/";

// Получаем параметры из URL
$discipline = $_GET['discipline'] ?? '';
$subsection = $_GET['subsection'] ?? '';

// Список дисциплин (папок)
$disciplines = array_filter(scandir($terms_path), function($item) use ($terms_path) {
    return $item !== '.' && $item !== '..' && is_dir($terms_path . $item);
});

// Список подразделов (тем) выбранной дисциплины
$subsections = [];
if ($discipline && in_array($discipline, $disciplines)) {
    $discipline_path = $terms_path . $discipline . '/';
    $subsections = array_filter(scandir($discipline_path), function($item) use ($discipline_path) {
        return $item !== '.' && $item !== '..' && is_dir($discipline_path . $item);
    });
} else {
    $discipline = '';
}

$user_results = [];
if ($username) {
    // Подготавливаем запрос (MySQLi)
    $stmt = $conn->prepare("SELECT name, MAX(result) as max_result FROM tests WHERE login = ? GROUP BY name");
    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $user_results[$row['name']] = (int)$row['max_result'];
        }
        $stmt->close();
    } else {
        // Ошибка подготовки запроса
        die("Ошибка подготовки запроса: " . $conn->error);
    }
}


$test_info = null;
if ($discipline && $subsection) {
    $test_info = [
        'questions_count' => 10,
        'time_minutes' => 20,
        'description' => "Тест по теме «{$subsection}» в разделе «{$discipline}». Проверка знаний по данной теме."
    ];
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Тесты — EnglishMath</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css" />
</head>
<body>
<header>
    <a class="termin_header" href="index.php"><h1>EnglishMath</h1></a>
    <div class="user-info">
        <a href="profile.php">
            <img src="photos/icon.png" class="user-icon" width="24" height="24" alt="Профиль" />
        </a>
        <span>Привет, <?php echo htmlspecialchars($username); ?></span>
    </div>
</header>

<main class="container-lg mt-4 termin-group">
    <div class="row">
        <aside class="col-md-3 bg-light rounded p-3 test-container">
            <?php if (!$discipline): ?>
                <h4>Дисциплины</h4>
                <ul class="list-group">
                    <?php foreach ($disciplines as $d): ?>
                        <li class="list-group-item">
                            <a href="?discipline=<?php echo urlencode($d); ?>">
                                <?php echo htmlspecialchars($d); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

            <?php elseif (!$subsection): ?>
                <h4><?php echo htmlspecialchars($discipline); ?> — темы</h4>
                <ul class="list-group">
                    <?php foreach ($subsections as $sub): 
                        // Проверяем есть ли результат и какой
                        $color_class = '';
                        if (isset($user_results[$sub])) {
                            if ($user_results[$sub] >= 9) {
                                $color_class = 'list-group-item-success';  // зелёный
                            } else {
                                $color_class = 'list-group-item-danger';   // красный
                            }
                        }
                    ?>
                        <li class="list-group-item <?php echo $color_class; ?>">
                            <a href="?discipline=<?php echo urlencode($discipline); ?>&subsection=<?php echo urlencode($sub); ?>">
                                <?php echo htmlspecialchars($sub); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p><a href="test.php">← Выбрать другую дисциплину</a></p>

            <?php endif; ?>
        </aside>

        <section class="col-md-9 bg-light rounded p-3 test-container">
            <?php if ($test_info): ?>
                <h3>Тест: <?php echo htmlspecialchars($subsection); ?></h3>
                <p><?php echo htmlspecialchars($test_info['description']); ?></p>
                <ul>
                    <li>Количество вопросов: <?php echo $test_info['questions_count']; ?></li>
                    <li>Время выполнения: <?php echo $test_info['time_minutes']; ?> минут</li>
                </ul>
                <a href="start_test.php?discipline=<?php echo urlencode($discipline); ?>&subsection=<?php echo urlencode($subsection); ?>" class="btn btn-primary">
                    Начать тест
                </a>
            <?php elseif ($discipline): ?>
                <h3>Выберите тему для теста</h3>
            <?php else: ?>
                <h3>Выберите дисциплину</h3>
            <?php endif; ?>
        </section>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
