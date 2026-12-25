
<?php
session_start();
require_once "connexionBD.php";

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Récupérer les données du formulaire
    $description = trim($_POST["description"]);
    $category = trim($_POST["category"]);
    $amount = $_POST["amount"];
    $date = $_POST["date"];
    $type = $_POST["type"];

    // 2. Vérifier les données
    if (
        $description === "" ||
        $category === "" ||
        !is_numeric($amount) ||
        $amount <= 0 ||
        !in_array($type, ["income", "expense"])
    ) {
        exit("Données invalides");
    }

    // 3. Ajouter la nouvelle catégorie
    $insertCategory = $pdo->prepare(
        "INSERT INTO categories (name, type, id)
         VALUES (?, ?, ?)"
    );

    $insertCategory->execute([
        $category,
        $type,
        $_SESSION["id"]
    ]);

    // 4. Récupérer l'ID de la catégorie ajoutée
    $category_id = $pdo->lastInsertId();

    // 5. Ajouter la transaction
    $insertTransaction = $pdo->prepare(
        "INSERT INTO transactions
        (description, amount, date, type, id, category_id)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $insertTransaction->execute([
        $description,
        $amount,
        $date,
        $type,
        $_SESSION["id"],
        $category_id
    ]);

    // 6. Redirection
    header("Location: afficher.php?type=" . urlencode($type));
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une transaction</title>
</head>

<body>

    <h2>Ajouter une transaction</h2>

    <form action="ajouter.php" method="POST">

        <label>Description :</label>
        <input type="text" name="description" required>

        <br><br>

        <label>Montant (DH) :</label>
        <input type="number" name="amount" step="0.01" min="0.01" required>

        <br><br>

        <label>Date :</label>
        <input type="date" name="date" required>

        <br><br>

        <label>Type :</label>
        <select name="type" required>
            <option value="income">Revenu</option>
            <option value="expense">Dépense</option>
        </select>

        <br><br>

        <label for="category">Catégorie :</label>
        <input
            type="text"
            id="category"
            name="category"
            placeholder="Saisir une catégorie"
            required
        >

        <br><br>

        <button type="submit">Ajouter</button>

    </form>

</body>
</html>
