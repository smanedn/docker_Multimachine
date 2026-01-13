<?php
$conn = new mysqli(
    getenv('DB_HOST'),
    getenv('DB_USER'),
    getenv('DB_PASS'),
    getenv('DB_NAME')
);

$status = '';
if ($conn->connect_error) {
    $status = '<div class="alert alert-danger" role="alert">
        Errore connessione DB: ' . $conn->connect_error . '
    </div>';
} else {
    $status = '<div class="alert alert-success" role="alert">
        Connessione OK al database!
    </div>';
}
?>

<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>App Web M340</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">M340 - Test Connessione DB</h1>
        <?php echo $status; ?>
        <p class="text-muted">Servizio web con PHP + MySQL in Docker Compose</p>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
