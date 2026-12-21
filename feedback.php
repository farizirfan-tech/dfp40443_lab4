<?php 
require_once __DIR__ . '/security.php'; 
 
$errors = []; 
$success = false; 
$name = trim((string) filter_input(INPUT_POST, 'name'));
$email = trim((string) filter_input(INPUT_POST, 'email'));
$rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT, [ 
    'options' => ['min_range' => 1, 'max_range' => 5], 
]); 
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    if (!isValidToken((string) filter_input(INPUT_POST, 'token'))) { 
        http_response_code(403); 
        exit('Permintaan tidak sah.'); 
    } 
    if ($name === '' || mb_strlen($name) > 50) { 
        $errors[] = 'Isi nama (tidak melebihi 50 aksara).'; 
    } 
    if (!is_int($rating)) { 
        $errors[] = 'Beri penilaian dari 1 hingga 5.'; 
    } 
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Masukkan e-mel yang sah.';
    }
    if (!isCorrectCaptcha(trim((string) filter_input(INPUT_POST, 'captcha')))) { 
        $errors[] = 'Jawapan CAPTCHA salah.'; 
    } 
    $success = $errors === []; 
} 
?> 
<!DOCTYPE html> 
<html lang="ms"> 
    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">  //penambahbaikkan website
<head> 
    <meta charset="UTF-8"> 
    <title>Maklum Balas</title> 
</head> 
<body> 
<h1>Maklum Balas Kursus</h1> 
<body class="container py-5" style="max-width: 480px">
<?php if ($success): ?> 
   <div class="alert alert-success">Terima kasih, <?= escape($name) ?>. Penilaian anda: <?= $rating ?>.</div>
<?php else: ?> 
    <?php foreach ($errors as $error): ?> 
   <div class="alert alert-danger"><?= escape($error) ?></div>
    <?php endforeach; ?> 
    <form method="post"> 
        <input type="hidden" name="token" value="<?= csrfToken() ?>"> 
        <p>Nama: <input name="name" value="<?= escape($name) ?>"></p> 
        <p>E-mel: <input type="email" name="email" value="<?= escape($email) ?>"></p>
        <p>Penilaian (1–5): 
           <input name="rating" value="<?= escape((string) $rating) ?>"></p> 
        <p>Berapakah <?= newCaptcha() ?>? <input name="captcha"></p> 
        <button type="submit">Hantar</button> 
    </form> 
<?php endif; ?> 
</body> 
</html>