<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rechercher des ouvrages</title>
    <link rel="stylesheet" href="style1.css">
    <script src="form.js"></script>
</head>
<body>
    <h1>Rechercher des ouvrages</h1>
    
    <form action="recherche.php" method="get">
        <div>
            <label for="isbn">ISBN:</label>
            <input type="text" id="isbn" name="isbn">
        </div>
        
        <div>
            <label for="auteur">Auteur:</label>
            <input type="text" id="auteur" name="auteur">
        </div>
        
        <div>
            <label for="editeur">Éditeur:</label>
            <input type="text" id="editeur" name="editeur">
        </div>
        
        <div>
            <label for="annee">Année de parution:</label>
            <input type="number" id="annee" name="annee">
        </div>
        
        <button type="submit">Rechercher</button>
        <button type="button" onclick="afficherTout()">Afficher tout</button>
    </form>
    <script>
    function afficherTout() {
        document.getElementById('isbn').value = '';
        document.getElementById('auteur').value = '';
        document.getElementById('editeur').value = '';
        document.getElementById('annee').value = '';
        document.querySelector('form').submit();
    }
    </script>
    
    <nav>
        <a href="ajouter.php">Ajouter un ouvrage</a>
        <a href="retirer.php">Retirer un ouvrage</a>
        <a href="index.html" class="btn cancel">Annuler</a>
    </nav>
</body>
</html>
