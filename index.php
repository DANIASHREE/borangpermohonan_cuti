
<?php
session_start();

// Database connection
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

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Select data source
$source = $_GET['source'] ?? 'session';
$data = [];

if ($source == "session") {
    $data = $_SESSION['form_data'] ?? [];
}
elseif ($source == "cookies") {
    if (isset($_COOKIE['permohonan'])) {
        $cookieData = json_decode($_COOKIE['permohonan'], true);
        $data = is_array($cookieData) ? $cookieData : [];
    }
}
elseif ($source == "mysql") {
    $stmt = $conn->query(
        "SELECT * FROM permohonan WHERE id = 1"
    );

    $data = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
}

// Get validation errors
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

// Display data safely
function value($name, $data) {
    return htmlspecialchars($data[$name] ?? '', ENT_QUOTES, 'UTF-8');
}

function errorMessage($name, $errors) {
    if (isset($errors[$name])) {
        echo '<div class="text-danger mt-1">' .
        htmlspecialchars($errors[$name], ENT_QUOTES, 'UTF-8') .
        '</div>';
    }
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

    <!-- Three buttons -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <form method="GET">
            <button type="submit" name="source" value="session"
            class="btn btn-primary">Session</button>
        </form>

        <form method="GET">
            <button type="submit" name="source" value="cookies"
            class="btn btn-success">Cookies</button>
        </form>

        <form method="GET">
            <button type="submit" name="source" value="mysql"
            class="btn btn-warning">MySQL</button>
        </form>

    </div>

    <h3 class="text-center mb-4">BORANG PERMOHONAN</h3>

    <form action="proses.php" method="POST">

        <!-- Nama -->
        <div class="mb-3">

            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>

            <input type="text" name="nama"
            class="form-control"
            value="<?= value('nama', $data) ?>">

            <?php errorMessage('nama', $errors); ?>

        </div>

        <!-- IC -->
        <div class="mb-3">

            <label class="form-label">
                Nombor Kad Pengenalan <span class="text-danger">*</span>
            </label>

            <input type="text" name="ic"
            class="form-control"
            value="<?= value('ic', $data) ?>">

            <?php errorMessage('ic', $errors); ?>

        </div>

        <!-- Email -->
        <div class="mb-3">

            <label class="form-label">
                E-mel <span class="text-danger">*</span>
            </label>

            <input type="text" name="email"
            class="form-control"
            value="<?= value('email', $data) ?>">

            <?php errorMessage('email', $errors); ?>

        </div>

        <!-- Reason -->
        <div class="mb-3">

            <label class="form-label">
                Sebab Permohonan <span class="text-danger">*</span>
            </label>

            <textarea name="sebab"
            class="form-control"
            rows="3"><?= value('sebab', $data) ?></textarea>

            <?php errorMessage('sebab', $errors); ?>

        </div>

        <!-- Date -->
        <div class="mb-3">

            <label class="form-label">
                Tarikh Permohonan <span class="text-danger">*</span>
            </label>

            <input type="date" name="tarikh"
            class="form-control"
            value="<?= value('tarikh', $data) ?>">

            <?php errorMessage('tarikh', $errors); ?>

        </div>

        <button type="submit" class="btn btn-primary">
            Submit
        </button>

    </form>

</div>

</body>
</html>
