<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ict108";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connexion échouée : " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $titre = mysqli_real_escape_string($conn, $_POST['titre']);
    $auteur = mysqli_real_escape_string($conn, $_POST['auteur']);
    $editeur = mysqli_real_escape_string($conn, $_POST['editeur']);
    $annee = (int)$_POST['annee'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $couverture = "default.jpg";

   // Gérer la couverture
    if (isset($_FILES["couverture"]) && $_FILES["couverture"]["error"] == 0) {
        $dossier = "uploads/";
        if (!is_dir($dossier)) mkdir($dossier);
        $nomFichier = basename($_FILES["couverture"]["name"]);
        $chemin = $dossier . $nomFichier;
        move_uploaded_file($_FILES["couverture"]["tmp_name"], $chemin);
        $couverture = $nomFichier;
    } else {
        $couverture = "default.jpg"; // image par défaut
    }

    $sql = "INSERT INTO ouvrage (isbn, titre, auteur, editeur, annee, description, couverture)
            VALUES ('$isbn', '$titre', '$auteur', '$editeur', $annee, '$description', '$couverture')";

    if (mysqli_query($conn, $sql)) {
        echo "<h2>Succès</h2>";
        echo "<p>Ouvrage ajouté avec succès !</p>";
        echo "<p><strong>Récapitulatif :</strong><br>";
        echo "ISBN: $isbn<br>";
        echo "Titre: $titre<br>";
        echo "Auteur: $auteur<br>";
        echo "Éditeur: $editeur<br>";
        echo "Année: $annee<br>";
        echo "Description: $description<br>";
        echo "Couverture: $couverture</p>";
    } else {
        echo "<h2>Erreur</h2>";
        echo "<p>Échec de l'ajout de l'ouvrage : " .mysqli_error($conn) . "</p>";
    }
    echo '<nav class="main-nav" style="margin-top:2em;">'
        .'<ul class="main-nav-list">'
        .'<li><a href="ajouter.php" class="main-nav-link">Ajouter un autre ouvrage</a></li>'
        .'<li><a href="afficher.php" class="main-nav-link">Afficher les ouvrages</a></li>'
        .'<li><a href="retirer.php" class="main-nav-link">Retirer un ouvrage</a></li>'
        .'</ul>'
        .'</nav>';
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enregistrement d'un ouvrage</title>
    <link rel="stylesheet" href="style3.css">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
   

    <main class="main-container">
        <div class="main-content">
            <h1 class="main-title">Enregistrement d'un ouvrage</h1>
            <p class="main-description">Merci d'avoir ajouté un ouvrage à notre bibliothèque !</p>
            <p class="main-note">Vous pouvez maintenant ajouter un autre ouvrage ou consulter la liste des ouvrages.</p>
        </div>
    </main>
</body>
</html>
