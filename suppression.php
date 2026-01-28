<?php 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ict108";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Erreur de connexion : " . htmlspecialchars($conn->connect_error));
}
if (isset($_GET['isbn'])) {
    $isbn = $_GET['isbn'];
    $stmt = $conn->prepare("DELETE FROM ouvrage WHERE isbn = ?");
    $stmt->bind_param("s", $isbn);
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "✅ Livre supprimé !";
        } else {
            echo "❗ Aucun livre trouvé avec cet ISBN.";
        }
    } else {
        echo "Erreur : " . htmlspecialchars($conn->error);
    }
    $stmt->close();
} else {
    echo "❗ Veuillez fournir un ISBN.";
}
$conn->close();
exit;
?>
