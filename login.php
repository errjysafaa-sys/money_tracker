 <?php
 
//  session_start();

// $user=["safaa"="1234",

// "user"="1237"]

//  $name = $_POST["name"];
//  $password=$_POST["password"]
// //  echo 'name';
// if($_GET['logout']==1){
//     session_destroy();
//     header("Location :form.php")
// exist;
// }
// // verifier les valeur sont null ou nn
// if(isset($user[$name])&& $user[$name]===$password){

//     $_SESSION['user']=$name
//     header('location:form.php')
// }else{
//         header('location:form.php? error=1')

//     echo "verifier votre molt de passe ou name"
// } -->


session_start();
require_once "connexionBD.php";

if(isset($Get["logout"])){

session_unset();
session_destroy();
header("Location:");
exit();
};

if($_SERVER["REQUEST_METHOD"]==="POST"){

$email=($_POST["email"]);
$password=($_POST["password"]);

$sql="SELECT *FROM users WHERE email=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$email]);
$user=$stmt->fetch(PDO::FETCH_ASSOC);
if($user && password_verify($password,$user["password"])){    session_regenerate_id(true);

    $_SESSION["id"]=$user["id"];
    $_SESSION["name"]=$user["name"];

    header("Location: afficher.php");
    exit();
    }else{
        echo " verifier vos donner";
    }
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
  <form action="login.php" method="POST">
     <input type="text" name="email" placeholder="email">
   <input type="password" name="password" placeholder="password">

<button type="submit">Connecter</button>
  </form>
</body>
</html>