<?php
    session_start();
    require 'traitement.php';

    if (isset($_POST['btn'])) {
        if (!empty($_POST['nom'] && !empty($_POST['prenom']) && !empty($_POST['codfil']))) {
            $nom = htmlspecialchars($_POST['nom']);
            $prenom = htmlspecialchars($_POST['prenom']);
            $id_codfil = htmlspecialchars($_POST['codfil']);

            $insert = $con->prepare("INSERT INTO etudiants(nom, prenom, id_codfil) VALUES(?,?,?)");
            $insert->execute(array($nom, $prenom, $id_codfil));
            if ($insert) {
                echo "<script>alert('Etudiant enrégistré avec succès !');</script>";
            }else {
                echo "<script>alert('Echec d'enrégistrement !');</script>";
            }
        }else {
            echo "<script>alert('Veuillez remplir tous les champs !');</script>";
        }
    }

    $recup = $con->prepare("SELECT * FROM filieres");
    $recup->execute();

    $recuplist = $con->prepare(
        "SELECT e.*, f.codfil 
        FROM etudiants AS e 
        INNER JOIN filieres AS f 
        ON e.id_codfil = f.id
        ORDER BY e.id DESC"
    );
    $recuplist->execute();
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
    <div class="conteneur">
        <div class="conetnt1">
            <div class="form">
                <form action="index.php" method="post">
                    <h3>Inscription des étudiants</h3>
                    <div class="champs">
                            <label for="">Nom</label>
                            <input type="text" name="nom">
                    </div>

                    <div class="champs">
                        <label for="">Prénom(s)</label><br>
                        <input type="text" name="prenom">
                    </div>

                    <div class="champs">
                        <label for="">Filière</label><br>
                        <select name="codfil">
                            <?php 
                                while ($result = $recup->fetch()) { 
                            ?>
                                <option value="<?=$result['id']?>"><?=$result['codfil']?></option>
                            <?php
                                }
                            
                            ?>
                        </select>
                    </div>
                    <input type="submit" value="Enrégistrer" name="btn" class="btn">
                </form>
            </div>
        </div>
        <div class="content2">
            <table border="1" width="100%">
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Prénom(s)</th>
                    <th>Filières</th>
                    <th>Actions</th>
                </tr>
                <?php 
                    while ($lalist = $recuplist->fetch()) {
                ?>
                <tr>
                    <td><?= $lalist['id']?></td>
                    <td><?= $lalist['nom']?></td>
                    <td><?= $lalist['prenom']?></td>
                    <td><?= $lalist['codfil']?></td>
                    <td>
                        <a href="update.php?id=<?= $lalist['id'] ?>" class="act-modif">Modifier</a>
                        <a href="delete.php?id=<?= $lalist['id'] ?>" onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?')" class="act-sup">Supprimer</a>
                    </td>
                </tr>
                <?php      
                    }
                ?>
            </table>
        </div>
    </div>
</body>
</html>