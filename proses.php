<?php
session_start();

// Sambungan database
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
    die("Database connection failed.");
}

// Ambil data daripada borang
$nama = trim($_POST['nama'] ?? '');
$ic = trim($_POST['ic'] ?? '');
$email = trim($_POST['email'] ?? '');
$sebab = trim($_POST['sebab'] ?? '');
$tarikh = trim($_POST['tarikh'] ?? '');

// Pengesahan data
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

// Jika terdapat ralat
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;

    $_SESSION['form_data'] = [
        'nama' => $nama,
        'ic' => $ic,
        'email' => $email,
        'sebab' => $sebab,
        'tarikh' => $tarikh
    ];

    header("Location: index.php?source=session");
    exit();
}

// Simpan data dalam array
$data = [
    'nama' => $nama,
    'ic' => $ic,
    'email' => $email,
    'sebab' => $sebab,
    'tarikh' => $tarikh
];

// 1. SIMPAN DALAM SESSION
$_SESSION['form_data'] = $data;

// 2. SIMPAN DALAM COOKIES (2 MINIT)
setcookie(
    'permohonan',
    json_encode($data),
    time() + 120,
    '/'
);

// 3. SIMPAN DALAM MYSQL
$stmt = $conn->prepare(
    "SELECT id FROM permohonan WHERE id = 1"
);

$stmt->execute();

if ($stmt->fetch()) {

    // UPDATE jika data sudah wujud
    $stmt = $conn->prepare(
        "UPDATE permohonan
         SET nama=?, ic=?, email=?, sebab=?, tarikh=?
         WHERE id=1"
    );

    $stmt->execute([
        $nama, $ic, $email, $sebab, $tarikh
    ]);

} else {

    // INSERT jika data belum wujud
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
         (id, nama, ic, email, sebab, tarikh)
         VALUES (1, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $nama, $ic, $email, $sebab, $tarikh
    ]);
}

// Kembali ke index.php
header("Location: index.php?source=session");
exit();
?>
