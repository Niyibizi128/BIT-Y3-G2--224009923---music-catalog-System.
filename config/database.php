 <?php

$host = "sql211.infinityfree.com";
$dbname = "if0_43542892_musiccatalog";
$username = "if0_43542892";
$password = "YOUR_ACTUAL_INFINITYFREE_DATABASE_PASSWORD";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Database connection failed.");
}

?>
