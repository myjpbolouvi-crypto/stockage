<?php
require 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['username'];
    $email = $_POST['email'];
    $mdp = password_hash($_POST['password'], PASSWORD_DEFAULT);
    var_dump 
    $role_id = 1; 
    $role_nom = 'Utilisateur'§HJ

    $sql = "INSERT INTO users (users_name, users_mail, use_mdp, roles_id_roles, roles_nom_roles) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$nom, $email, $mdp, $role_id, $role_nom])) {
        echo "Inscription réussie !;
    } else {
        echo "Une erreur est survenue.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inscription</title>
</head>
<body>
   <div class="card">
        <h2>Créer un compte</h2>
        <form action="inscription.php" method="POST">
            <input type="text" name="username" placeholder="Nom d'utilisateur" required>
            <input type="email" name="email" placeholder="Adresse e-mail" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit">S'inscrire</button>
        </form>
        <div class="footer-link">
            Déjà inscrit ? <a href="index.php">Se connecter</a>
        </div>
    </div> 
</body>
</html>

