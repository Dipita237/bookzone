<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ict108";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    $error = 'Erreur : Impossible de se connecter à la base de données.';
} else {
    $sql = "SELECT isbn, titre, auteur, editeur, annee, couverture FROM ouvrage";
    $conditions = [];
    if (!empty($_GET['titre'])) {
        $titre = mysqli_real_escape_string($conn, $_GET['titre']);
        $conditions[] = "titre LIKE '%$titre%'";
    }
    if (!empty($_GET['auteur'])) {
        $auteur = mysqli_real_escape_string($conn, $_GET['auteur']);
        $conditions[] = "auteur LIKE '%$auteur%'";
    }
    if (count($conditions) > 0) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }
    $result = mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche d'ouvrages</title>
    <link rel="stylesheet" href="style4.css">
</head>
<body>
    <header>
        <div class="header-container">
            <h1 class="header-title">BookZone</h1>
        </div>
    </header>
    <main>
        <div class="container">
            <nav>
                <a href="ajouter.php">Ajouter un ouvrage</a>
                <a href="afficher.php">Afficher les ouvrages</a>
                <a href="retirer.php">Retirer un ouvrage</a>
            </nav>
            <form action="recherche.php" method="GET">
                <label for="titre">Titre :</label>
                <input type="text" name="titre" id="titre" value="<?php echo isset($_GET['titre']) ? htmlspecialchars($_GET['titre']) : ''; ?>">
                <label for="auteur">Auteur :</label>
                <input type="text" name="auteur" id="auteur" value="<?php echo isset($_GET['auteur']) ? htmlspecialchars($_GET['auteur']) : ''; ?>">
                <button type="submit">Rechercher</button>
            </form>
            <div class="resultats">
                <?php
                if (isset($error)) {
                    echo '<div class="alert">' . $error . '</div>';
                } elseif (isset($result) && mysqli_num_rows($result) > 0) {
                    echo '<table><tr><th>ISBN</th><th>Titre</th><th>Auteur</th><th>Éditeur</th><th>Année</th><th>Couverture</th></tr>';
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row['isbn']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['titre']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['auteur']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['editeur']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['annee']) . '</td>';
                        echo '<td>';
                        if (!empty($row['couverture'])) {
                            echo '<img src="' . htmlspecialchars($row['couverture']) . '" alt="Couverture" style="height:60px;">';
                        } else {
                            echo '<span>Pas d\'image</span>';
                        }
                        echo '</td>';
                        echo '</tr>';
                    }
                    echo '</table>';
                } elseif (isset($result)) {
                    echo '<div class="alert">Aucun ouvrage trouvé.</div>';
                }
                if (isset($conn) && $conn) {
                    mysqli_close($conn);
                }
                ?>
            </div>
        </div>
    </main>
</body>
</html>