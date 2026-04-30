<?php 
    require 'traitement.php';

    if (isset($_GET['id'])) {
        $id = htmlspecialchars($_GET['id']);

        $req = $con->prepare("SELECT e.*, f.codfil FROM etudiants e 
                       JOIN filieres f ON e.id_codfil = f.id 
                       WHERE e.id = ?");
        $req->execute(array($id));
        $etudiant = $req->fetch();
    }

    if (isset($_POST['modif'])) {
        $id = htmlspecialchars($_POST['id']);
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $id_codfil = htmlspecialchars($_POST['codfil']);

        $md = $con->prepare("UPDATE etudiants SET nom = ?, prenom = ?, id_codfil = ? WHERE id = ?");
        $md->execute(array($nom, $prenom, $id_codfil, $id));
        
        if ($md) {
            echo "<script>alert('Elève modifié avec succès !'); window.location.href='index.php';</script>";
        }else {
            echo "<script>alert('Echec de modification !');</script>";
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="./assets/css/style.css">
    <title>Ajout des etudiants</title>
</head>
<body>
    <div class="modification">
        <form action="update.php" method="post">
            <h3>Modification des étudiants</h3>
            <input type="hidden" name="id" value="<?= $etudiant['id']?>">
            <div class="champs">
                <label for="">Nom</label>
                <input type="text" name="nom" value="<?= $etudiant['nom']?>">
            </div>

            <div class="champs">
                <label for="">Prénom(s)</label><br>
                <input type="text" name="prenom" value="<?= $etudiant['prenom']?>">
            </div>

            <div class="champs">
                <label for="">Filière</label><br>
                <select name="codfil">
                    <option value="<?=$etudiant['id_codfil']?>"><?=$etudiant['codfil']?></option>
                    <option value="1">SIL</option>
                    <option value="2">SI</option>
                    <option value="3">RIT</option>
                </select>
            </div>
            
            <input type="submit" value="Modifier" name="modif" class="btn">
        </form>
    </div>
</body>
</html>