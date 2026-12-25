<?php 
session_start();
require_once"connexionBD.php";
if(!isset($_SESSION["id"])){
    header("Location:login.php");
    exit;
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $transaction_id=$_POST["transaction_id"];
    $description=trim($_POST["description"]);
    $amount=$_POST["amount"];
    $date=$_POST["date"];
    $type=$_POST["type"];
    $category_id=$_POST["category_id"];
    $id=$_SESSION["id"];


     if($description==="" || $amount<=0 || $date===""){
        exit("Données invalides");

    if(!in_array($type,["income","expense"])){
        exit("type invalid");
    }
  $check=$pdo->prepare("SELECT category_id FROM categories WHERE category_id=? AND user_id=? AND type =?");
    $check->execute([$category_id,$id,$type]);

    if(!$check->fetch()){  
        exit("categorie invalide");  
        
    }
    $sql="UPDATE transactions SET description=?,amount=?,type=?,category_id=? WHERE transaction_id=? AND id=?"; 

    $stmt =$pdo->prepare($sql);

     $stmt->execute([
        $description,
        $amount,
        $date,
        $type,
        $category_id,
        $transaction_id,
        $id
    ]);

    echo "Transaction modifiée avec succès !";

}
?>
