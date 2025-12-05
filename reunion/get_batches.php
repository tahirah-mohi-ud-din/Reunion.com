<?php
// Database connection
$host = 'localhost';
$db = 'reunion';
$user = 'root';
$pass = '';

$pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_GET['college_id'])) {
    $college_id = $_GET['college_id'];

    // Query to get batch years associated with the selected college
    $stmt = $pdo->prepare("
        SELECT b.batch_year 
        FROM batches b
        INNER JOIN colleges_batches cb ON b.batch_id = cb.batch_id
        WHERE cb.institution_id = ?
        ORDER BY b.batch_year
    ");
    $stmt->execute([$college_id]);
    $batches = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($batches) {
        echo '<option value="">Select a Batch Year</option>';
        foreach ($batches as $batch) {
            echo '<option value="' . $batch['batch_year'] . '">' . $batch['batch_year'] . '</option>';
        }
    } else {
        echo '<option value="">No batches found</option>';
    }
}
?>
