<?php 
//Paul Lucas-Bousquié


$errors = [
    'nom' => "",
    'prenom' => "",
    'email' => "",
    'age' => "",
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $age = $_POST['age'] ?? '';

    if(empty($nom)) {
        $errors['nom'] = "<span style='color:red;'> Le nom est requis </span>";
    } elseif(strlen($nom) < 2) {
        $errors['nom'] = "<span style='color:red;'> Le nom ne peut pas être inférieur à 2 caractères </span>";
    } elseif(strlen($nom) > 50) {
        $errors['nom'] = "<span style='color:red;'> Le nom ne peut pas dépasser 50 caractères </span>";
    } elseif(empty($prenom)) {
        $errors['prenom'] = "<span style='color:red;'> Le prénom est requis </span>";
    } elseif(strlen($prenom) < 2) {
        $errors['prenom'] = "<span style='color:red;'> Le prénom ne peut pas être inférieur à 2 caractères </span>";
    } elseif(strlen($prenom) > 50) {
        $errors['prenom'] = "<span style='color:red;'> Le prénom ne peut pas dépasser 50 caractères </span>";
    } elseif(empty($email)) {
        $errors['email'] = "<span style='color:red;'> L'email est requis </span>";
    } elseif(empty($age)) {
        $errors['age'] = "<span style='color:red;'> L'âge est requis </span>";
    } elseif($age < 16) {
        $errors['age'] = "<span style='color:red;'> Vous devez avoir au moins 16 ans pour vous inscrire </span>";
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
    <form action="" method="POST">

        <label for="nom">Votre nom :</label>
        <input type="text" id="nom" name="nom" placeholder="Nom">
        <?= $errors['nom'] ?>
        <br>

        <label for="prenom">Votre prénom :</label>
        <input type="text" id="prenom" name="prenom" placeholder="Prenom">
        <?= $errors['prenom'] ?>
        <br>

        <label for="email">Votre email :</label>
        <input type="text" id="email" name="email" placeholder="Email">
        <?= $errors['email'] ?>
        <br>

        <label for="age">Votre âge :</label>
        <input type="text" id="age" name="age" placeholder="Age">
        <?= $errors['age'] ?>
        <br>

        <input type="checkbox" id="conditions">
        <label for="conditions">J'accepte les conditions générales</label>
        <br>

        <input type="submit">

    </form>
</body>
</html>