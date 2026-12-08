<?php
session_start();

$host = "localhost";
$dbname = "borangpermohonan_cuti";
$username = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
} catch (PDOException $e) {
    die("Database connection failed.");
}

// Pilih sumber data
$source = $_GET['source'] ?? 'session';
$data = [];
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

if ($source == "session") {
    $data = $_SESSION['form_data'] ?? [];
}

elseif ($source == "cookies") {
    if (isset($_COOKIE['permohonan'])) {
        $data = json_decode($_COOKIE['permohonan'], true) ?? [];
    }
}

elseif ($source == "mysql") {
    $stmt = $conn->query("SELECT * FROM permohonan WHERE id = 1");
    $data = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
}

function value($name, $data) {
    return htmlspecialchars($data[$name] ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <div class="d-flex justify-content-end gap-2 mb-4">

        <form method="GET">
            <button type="submit" name="source" value="session" class="btn btn-primary">Session</button>
        </form>

        <form method="GET">
            <button type="submit" name="source" value="cookies" class="btn btn-success">Cookies</button>
        </form>

        <form method="GET">
            <button type="submit" name="source" value="mysql" class="btn btn-warning">MySQL</button>
        </form>

    </div>

    <h3 class="text-center mb-4">BORANG PERMOHONAN</h3>

    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>

            <input type="text" name="nama" class="form-control"
            value="<?= value('nama', $data) ?>">

            <?php if (isset($errors['nama'])): ?>
                <div class="text-danger"><?= $errors['nama'] ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Nombor Kad Pengenalan <span class="text-danger">*</span>
            </label>

            <input type="text" name="ic" class="form-control"
            value="<?= value('ic', $data) ?>">

            <?php if (isset($errors['ic'])): ?>
                <div class="text-danger"><?= $errors['ic'] ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                E-mel <span class="text-danger">*</span>
            </label>

            <input type="text" name="email" class="form-control"
            value="<?= value('email', $data) ?>">

            <?php if (isset($errors['email'])): ?>
                <div class="text-danger"><?= $errors['email'] ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Sebab Permohonan <span class="text-danger">*</span>
            </label>

            <textarea name="sebab" class="form-control" rows="3"><?= value('sebab', $data) ?></textarea>

            <?php if (isset($errors['sebab'])): ?>
                <div class="text-danger"><?= $errors['sebab'] ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Tarikh Permohonan <span class="text-danger">*</span>
            </label>

            <input type="date" name="tarikh" class="form-control"
            value="<?= value('tarikh', $data) ?>">

            <?php if (isset($errors['tarikh'])): ?>
                <div class="text-danger"><?= $errors['tarikh'] ?></div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>

    </form>

</div>

</body>
</html>
