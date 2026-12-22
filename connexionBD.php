<?php
$host="127.0.0.1";
$dbname="money_tracker";
$password="s@f@@551755";
$user="root";

try{
//  creer nvv  objet PDO presenter bd 
    $pdo=new PDO("mysql:host=$host;dbname=$dbname;charseet=utf8mb4",$user,
    $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    echo"Connection reussie";


}catch(PDOException $e){
    echo "erreur". $e->getMessage();}
    