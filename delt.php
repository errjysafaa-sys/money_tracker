<?php
session_start();

require_once"connexionBD.php";

if(!isset($_SESSION["id"])){
    header("Location:login.php");
exit;
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $transaction_id=$_POST["transaction_id"];
    $id=$_SESSION["id"];

    $sql="DELETE FROM transaxtions WHERE transaction_id=? AND id=?";
    $stmt=$pdo->prepare($sql);
    $stmt->execute([$transaction_id,$id]);

    echo"TRAnsaction supprimée avec succès!";
}