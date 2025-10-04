<?php
session_start();

if (isset($_COOKIE['username'])) {
    if ($_COOKIE['username'] == "admin") {
        $username = "admin";
    } else {
        $username = $_COOKIE['username']; 
    }
} else {
    $username = null; 
}

//$username = isset($_COOKIE['username']) ? $_COOKIE['username'] : $_COOKIE['username'] == "admin" ? "admin" : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EnglishMath</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="index.php" class="logo"><h1>EnglishMath</h1></a> 
        <div class="user-info">
            <?php if ($username == "admin"): ?>
                <a href="admin.php">
                    <img src="photos/icon.png" class="user-icon" width="24" height="24">
                </a>
            <?php elseif ($username): ?>
                <a href="profile.php">
                    <img src="photos/icon.png" class="user-icon" width="24" height="24">
                </a>
            <?php else: ?>
                <a href="loginpage.html">
                    <img src="photos/icon.png" class="user-icon" width="24" height="24">
                </a>
            <?php endif; ?>

            <span><?php echo $username ? 'Привет, ' . htmlspecialchars($username) : 'Привет, Гость'; ?></span>
        </div>
    </header>

    <main>
        <div class="main-content">
            <p style="font-family: 'Garamond'; color: black;"><strong>Знания — это ключ к вашему успеху, и мы поможем вам открыть все двери.</strong></p>
        </div>
        <div class="search-bar">
            <input type="text" id="search-input" placeholder="Поиск...">
            <ul id="search-results" style="display: none;"></ul>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <div class="center-section-wrapper">
            <div class="section-wrapper">

                <div class="section-title"><p style="font-family: 'MS Serif'; font-size: 30px;">Разделы</p></div>

                <div class="section-container">
                    <a href="termin.php?discipline=Math%20Analysis" style="text-decoration: none; color: inherit;">
                        <div class="section-item">
                            <img src="photos/analiz.png" width="40" height="40">
                            <div>Math Analysis</div>
                        </div>
                    </a>

                    <a href="termin.php?discipline=Linear%20algebra" style="text-decoration: none; color: inherit;">
                        <div class="section-item">
                            <img src="photos/algebra.png" width="40" height="40">
                            <div>Linear algebra</div>
                        </div>
                    </a>
                    <a href="termin.php?discipline=Analytical%20geometry" style="text-decoration: none; color: inherit;">
                        <div class="section-item">
                            <img src="photos/geom.png" width="40" height="40">
                            <div>Analytical geometry</div>
                        </div>
                    </a>
                    <a href="termin.php?discipline=Discrete%20mathematics" style="text-decoration: none; color: inherit;">
                        <div class="section-item">
                            <img src="photos/ver.png" width="40" height="40">
                            <div>Discrete mathematics</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="center-mater-wrapper">
            <div class="mater-wrapper">
                <div class="section-title">
                    <p style="font-family: 'MS Serif'; ">Полезные статьи</p>
                </div>
                <div class="mater-conteiner">
                    <a class="mater" href="https://www.storyofmathematics.com/20th.html">The Story of Mathematics — 20th Century Mathematics</a>
                    <a class="mater" href="https://www.livescience.com/38936-mathematics.html">What is mathematics? | Live Science</a>
                    <a class="mater" href="https://www.whitman.edu/mathematics/higher_math_online/">Introduction to Higher Mathematics</a>
                    <a class="mater" href="https://mathvault.ca/hub/higher-math/">Foundation of Higher Mathematics</a>
                    <a class="mater" href="https://engblog.ru/mathematics-and-english">Говорим о математике на английском</a>
                    <a class="mater" href="https://mksegment.ru/d/kak-izuchit-matematiku-na-anglijskom-yazyke">Как изучить математику на английском языке</a>
                </div>
            </div>
        </div>
        
        
    </main>
</body>
<script>
    $(document).ready(function () {
        $('#search-input').on('input', function () {
            let query = $(this).val().trim();
            if (query.length > 0) {
                $.get('search.php', { query: query }, function (data) {
                    $('#search-results').html(data).show();
                });
            } else {
                $('#search-results').hide();
            }
        });

        $(document).on('click', '#search-results li', function () {
            let path = $(this).data('path');
            if (path) {
                const urlParams = new URLSearchParams(path.split('?')[1]);

                const discipline = urlParams.get('discipline');
                const subsection = urlParams.get('subsection');
                const term = urlParams.get('term');

                window.location.href = `termin.php?discipline=${encodeURIComponent(discipline)}&subsection=${encodeURIComponent(subsection)}&term=${encodeURIComponent(term)}`;
            }
        });

        $(document).on('click', function (e) {
            if (!$(e.target).closest('.search-bar').length) {
                $('#search-results').hide();
            }
        });
    });
</script>

</html>
