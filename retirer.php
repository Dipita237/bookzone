<?php
$message = "";
if (isset($_GET['message'])) {
    $message = htmlspecialchars($_GET['message']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retirer un ouvrage</title>
    <style>
        body {
            background: #f5f5f5;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        .header {
            background: #fff;
            padding: 18px 0 10px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            text-align: center;
        }
        .logo-placeholder {
            font-size: 1.2em;
            color: #888;
            margin-bottom: 8px;
        }
        .nav-links {
            margin: 10px 0 0 0;
        }
        .nav-links a {
            display: inline-block;
            margin: 0 10px;
            padding: 8px 15px;
            background-color: #ffcc00;
            color: #333;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            transition: background 0.2s;
        }
        .nav-links a:hover {
            background-color: #e6b800;
        }
        .container {
            background: #fff;
            max-width: 400px;
            margin: 40px auto 0 auto;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.08);
            padding: 32px 28px 24px 28px;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 18px;
        }
        .message-info {
            background: #fffbe6;
            color: #333;
            border: 1px solid #ffcc00;
            border-radius: 6px;
            padding: 12px 18px;
            margin: 18px 0 0 0;
            text-align: center;
            font-weight: bold;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        label {
            color: #333;
            font-weight: bold;
            margin-bottom: 6px;
        }
        input[type="text"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background: #f9f9f9;
            color: #333;
            font-size: 1em;
        }
        input[type="submit"] {
            background: #ffcc00;
            color: #333;
            border: none;
            border-radius: 5px;
            padding: 10px 0;
            font-weight: bold;
            font-size: 1em;
            cursor: pointer;
            transition: background 0.2s;
        }
        input[type="submit"]:hover {
            background: #e6b800;
        }
        h2 {
            color: #333;
            text-align: center;
            margin-top: 40px;
        }
        ul {
            list-style: none;
            padding: 0;
            display: flex;
            justify-content: center;
            gap: 18px;
        }
        ul li a {
            text-decoration: none;
            color: #333;
            background: #ffcc00;
            padding: 10px 18px;
            border-radius: 6px;
            font-weight: bold;
            transition: background 0.2s;
        }
        ul li a:hover {
            background: #e6b800;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="nav-links">
            <a href="ajouter.php">Ajouter un ouvrage</a>
            <a href="afficher.php">Afficher les ouvrages</a>
            <a href="retirer.php">Retirer un ouvrage</a>
            <a href="index.html" class="btn cancel">Annuler</a>
        </div>
    </div>
    <div class="container">
        <h1>RETIRER UN OUVRAGE</h1>
        <?php if ($message): ?>
            <div class="message-info"><?php echo $message; ?></div>
        <?php endif; ?>
        <form action="suppression.php" method="get">
            <label for="isbn">Numéro ISBN :</label>
            <input type="text" id="isbn" name="isbn" required>
            <input type="submit" value="Supprimer">
        </form>
    </div>
</body>
</html>























