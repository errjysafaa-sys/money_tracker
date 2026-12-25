<?php
require_once"connexionBD.php";

if($_SERVER["REQUEST_METHOD"]==="POST"){

$name=trim($_POST["nom"]);
$adresse=trim($_POST["adresse"]);
$email=trim($_POST["email"]);
$ps=$_POST["ps"];
$hashedPassword=password_hash($ps,PASSWORD_DEFAULT);


if($name===""|| !filter_var($email,FILTER_VALIDATE8EMAIL)||$ps===""){
    exit("champs vide");

}
$check=$pdo->prepare("SELECT id FROM users WHERE email=?");
$check->execute([$email]);
if($check->fetch()){
    exit("Email déjà utilisé");
}
$sql="INSERT INTO users (name,email,password,adresse)VALUES(?,?,?,?)";
// var_dump($name);
$stmt=$pdo->prepare($sql);

$stmt->execute([
    $name,
    $email,
    
    $hashedPassword,
    $adresse
    
    ]);
   header("Location: login.php"); 
    exit();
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
    <form action="inscription.php" method="POST">
        <label for="name">nom et prenom</label>
        <input type="text" name="nom" required>

        <label for="email">Email</label>
                <input type="text" name="email">

                <label for="adresse">adresse</label>
                <input type="text" name="adresse">
                <label for="ps">password</label>
                <input type="password" name="ps">

<button type="submit">S'inscrire</button>
    </form>
</body>
</html>
