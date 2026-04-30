<?php 
    require 'traitement.php';

    if (isset($_GET['id'])) {
        $id = htmlspecialchars($_GET['id']);

        $req = $con->prepare("DELETE FROM etudiants WHERE id = ?");
        $req->execute(array($id));

        if ($req->rowCount() > 0) {
            header("Location: index.php");
        } else {
            echo "Aucun étudiant trouvé avec cet ID.";
        }
    }

?>