<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        
        <title>collecte infos ouvrage</title>
    
    </head>
<body>
    <header class="header"><center><h1>DONNER VOTRE RECOMMENDATION EN AJOUTANT UN OUVRAGE</center></h1>
       </header>
<form method="post" action="enregistrement.php">
    <div class="cont">
       <fieldset>
          <h1 style="text-align:center;">NOUVEL OUVRAGE</h1>
          <div class="form-group">
             <label for="isbn">Numéro ISBN :</label>
             <input type="text" id="isbn" name="isbn" required>
         </div>
         <div class="form-group">
              <label for="titre">Titre :</label>
              <input type="text" id="titre" name="titre" required>
          </div>
         <div class="form-group">
              <label for="auteur">Auteur :</label>
              <input type="text" id="auteur" name="auteur" required>
        </div>
        <div class="form-group">
            <label for="editeur">Éditeur :</label>
            <input type="text" id="editeur" name="editeur" required>
        </div>
        <div class="form-group">
            <label for="annee">Année de parution :</label>
            <input type="number" id="annee" name="annee" min="1000" max="9999" required>
        </div>
        <div class="form-group">
            <label for="description">Description :</label>
            <textarea id="description" name="description" rows="5" cols="20" required></textarea>
        </div>
        <div class="form-group">
            <label for="couverture">Photo de couverture :</label>
            <input type="file" id="couverture" name="couverture" accept="image/*">
        </div>
        <button type="submit" class="btn">Ajouter le livre</button>
        <a href="afficher.php" class="btn">Afficher ouvrages</a>
        <a href="retirer.php" class="btn">Retirer ouvrage</a>
        <a href="index.html" class="btn cancel">Annuler</a>
        </fieldset>
    </div>
     
</form>
<div class="foot">
<footer >
           <P> <i><u>Votre recommandation est une lueur d'eclaire dans notre developpement <br>@biblio.com</u></i></P>
        </footer> 
        </div>
        <style>
        body {
            background: #f5f5f5;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .header {
            background: #fff;
            padding: 20px 0 10px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        h1 {
            color: #333;
            margin: 0 0 10px 0;
        }
        .cont {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 80vh;
        }
        fieldset {
            background: #fff;
            border: 2px solid #ffcc00;
            border-radius: 10px;
            padding: 30px 40px 20px 40px;
            box-shadow: 0 0 15px rgba(0,0,0,0.08);
            min-width: 350px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            color: #333;
            font-weight: bold;
            margin-bottom: 6px;
        }
        input[type="text"],
        input[type="date"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background: #f9f9f9;
            color: #333;
            font-size: 1em;
        }
        input[type="file"] {
            background: #fff;
        }
        textarea {
            resize: vertical;
        }
        .btn {
            background: #ffcc00;
            color: #333;
            border: none;
            border-radius: 5px;
            padding: 10px 18px;
            margin: 8px 5px 0 0;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background: #e6b800;
        }
        .btn.cancel {
            background: #ccc;
            color: #333;
        }
        .btn.cancel:hover {
            background: #b0b0b0;
        }
        .foot {
            background: #fff;
            border-top: 2px solid #ffcc00;
            margin-top: 30px;
            padding: 15px 0;
            text-align: center;
        }
        .foot p {
            color: #888;
            margin: 0;
        }
    </style>
        </body>
</html>
