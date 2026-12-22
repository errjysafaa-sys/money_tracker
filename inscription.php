<?php
require_once"connexionBD.php";

if($_SERVER["REQUEST_METHOD"]==="POST"){

$name=trim($_POST["nom"]);
$adresse=trim($_POST["adresse"]);
$email=trim($_POST["email"]);
$ps=trim($_POST["ps"] );
$hashedPassword=password_hash($ps,PASSWORD_DEFAULT);
$sql="INSERT INTO users (name,email,password,adresse)VALUES(?,?,?,?)";
// var_dump($name);
$stmt=$pdo->prepare($sql);

$stmt->execute([
    $name,
    $email,
    
    $hashedPassword,
    $adresse
    
    ]);
    echo"Inscription reussit";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="inscription.php" Methode="POST">
        <label for="name">nom et prenom</label>
        <input type="text" name="nom">

        <label for="email">Email</label>
                <input type="text" name="email">

                <label for="adresse">adresse</label>
                <input type="text" name="adresse">
                <label for="ps">password</label>
                <input type="text" name="ps">

<button>connecter</button>

    </form>
</body>
</html>
