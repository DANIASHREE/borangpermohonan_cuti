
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

// Accept POST data only
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: index.php");
    exit();
}

// Get form data
$nama = trim($_POST['nama'] ?? '');
$ic = trim($_POST['ic'] ?? '');
$email = trim($_POST['email'] ?? '');
$sebab = trim($_POST['sebab'] ?? '');
$tarikh = trim($_POST['tarikh'] ?? '');

// Validate form
$errors = [];

if ($nama == "") {
    $errors['nama'] = "Sila isi nama penuh anda.";
}

if ($ic == "") {
    $errors['ic'] = "Sila isi nombor kad pengenalan.";
} elseif (!ctype_digit($ic)) {
    $errors['ic'] = "Nombor kad pengenalan mestilah angka semata-mata.";
} elseif (strlen($ic) != 12) {
    $errors['ic'] = "Nombor kad pengenalan mestilah 12 digit.";
}

if ($email == "") {
    $errors['email'] = "Sila isi alamat e-mel anda.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "E-mel anda tidak lengkap atau tidak sah.";
}

if ($sebab == "") {
    $errors['sebab'] = "Sila nyatakan sebab permohonan.";
}

if ($tarikh == "") {
    $errors['tarikh'] = "Sila pilih tarikh permohonan.";
} elseif (
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tarikh) ||
    !checkdate(
        (int) substr($tarikh, 5, 2),
        (int) substr($tarikh, 8, 2),
        (int) substr($tarikh, 0, 4)
    )
) {
    $errors['tarikh'] = "Sila masukkan tarikh yang sah.";
}

// Save form data temporarily
$data = [
    'nama' => $nama,
    'ic' => $ic,
    'email' => $email,
    'sebab' => $sebab,
    'tarikh' => $tarikh
];

// If there are errors, return to form
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['form_data'] = $data;

    header("Location: index.php?source=session");
    exit();
}

// 1. Save to SESSION
$_SESSION['form_data'] = $data;

// 2. Save to COOKIES (2 minutes)
setcookie(
    'permohonan',
    json_encode($data),
    time() + 120,
    '/'
);

// 3. Save to MYSQL
$stmt = $conn->prepare(
    "SELECT id FROM permohonan WHERE id = 1"
);

$stmt->execute();

if ($stmt->fetch()) {

    // UPDATE existing data
    $stmt = $conn->prepare(
        "UPDATE permohonan
         SET nama = ?, ic = ?, email = ?, sebab = ?, tarikh = ?
         WHERE id = 1"
    );

    $stmt->execute([
        $nama,
        $ic,
        $email,
        $sebab,
        $tarikh
    ]);

} else {

    // INSERT new data
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (id, nama, ic, email, sebab, tarikh)
        VALUES (1, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $nama,
        $ic,
        $email,
        $sebab,
        $tarikh
    ]);
}

// Return to index.php
header("Location: index.php?source=session");
exit();
?>
