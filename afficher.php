<?php 
session_start();
require_once"connexionBD.php";

if(!isset($_SESSION["id"])){
    header("Location:login.php");
    exit;
}

// recuperer les dentifiant 
$id=$_SESSION["id"];
$type=$_GET["type"]??"income";

if(!in_array($type,["income","expense"])){

    exit("type invalid");

}


// preparer la requete 
$sql = "SELECT t.*, c.name AS category
        FROM transactions t
        JOIN categories c ON t.category_id = c.category_id
        WHERE t.id = ? AND t.type = ?
        ORDER BY t.date DESC";

$stmt =$pdo->prepare($sql);

// execute requete SQL 
$stmt->execute([$id,$type]);

// recupere  RSLT
$transactions=$stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2><?= $type === "income" ? "Mes revenus" : "Mes dépenses" ?></h2>

<table border="1">
    <tr>
        <th>Description</th>
        <th>Montant</th>
        <th>Date</th>
        <th>Catégorie</th>
    </tr>

    <?php foreach ($transactions as $t): ?>
        <tr>
            <td><?= htmlspecialchars($t["description"] ?? "") ?></td>
            <td><?= htmlspecialchars($t["amount"]) ?> DH</td>
            <td><?= htmlspecialchars($t["date"]) ?></td>
            <td><?= htmlspecialchars($t["category"]) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>