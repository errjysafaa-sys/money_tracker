<?php
$host="localhost";
$dbname="money_tracker";
$password="";
$user="root";

try{
//  creer nvv  objet PDO presenter bd 
    $pdo=new PDO("mysql:host=$host;dbname=$dbname;charseet=utf8mb4",$user,
    $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    // echo"Connection reussie";


}catch(PDOException $e){
    exit("Erreur de connexion") ;}

    
    