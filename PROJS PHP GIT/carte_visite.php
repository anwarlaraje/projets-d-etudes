<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>carte visite</title>
    <style>
        body{
            background: linear-gradient(135deg,white,green,yellow,black);
            animation: gradientMove 4s ease infinite;
            background-size: 300% 300%;
        }
        form{
            margin-left: 600px;
            margin-top: 300px;
            width: 500px;
            height: 240px;
            }
        #rs{
            margin-left: 150px;
            
        }
        #env{
            margin-top: 30px;
        
        }
        div{
            margin-left: 700px;
        }
        form>fieldset{
            border: 3px double lightgoldenrodyellow ;
            border-width: 6px;
        }
        form>fieldset>table{
            font-size: 20px;
         }
        @keyframes gradientMove  {
            0% {background-position: 0% 50% ;}
            50% {background-position: 100% 50%;}
            100% {background-position: 20% 50%;}
         }
         
         
    </style>
</head>
<body>
    <form action="" method="post">
        <fieldset>
            <table>
                <tr>
                    <td>
                        <label for="nom">NOM:</label>
                    </td>
                    <td>
                        <input type="text" name="nom" style="width:292px;height:25px" placeholder="NOM">
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="metier">METIER:</label>
                    </td>
                    <td>
                        <input type="text" style="width:292px;height:25px" placeholder="METIER"name="metier">
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="email">EMAIL:</label>
                    </td>
                    <td>
                        <input type="email" style="width:292px;height:25px" placeholder="E-MAIL"name="email">
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="ville">VILLE:</label>
                    </td>
                    <td>
                        <select name="ville" style="width:300px;height:30px">
                                <optgroup label="ville">
                                    <option value="">choisir ville</option>
                                    <option value="Meknes">Meknes</option>
                                    <option value="Fes">Fes</option>
                                    <option value="Rabat">Rabat</option>
                                    <option value="casablanca">casablanca</option>
                                    <option value="guerssif">guerssif</option>
                                    <option value="oujda"> oujda</option>
                                    <option value="berkane">berkane</option>
                                    <option value="Nador">Nador</option>
                                    <option value="Sidi Ifni">Sidi Ifni</option>
                                    <option value="Dakhla">Dakhla</option>
                                    <option value="Agadir">Agadir</option>
                                </optgroup>
                        </select>
                    </td>
                </tr>


            </table>
            <input type="reset" value="RESSEYER" id="rs"> 
            <input type="submit" value="ENVOYER" id="env">


        </fieldset>


</form>
<?php
$tab = [];

// ✅ Vérifier d'abord si le formulaire est envoyé
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ✅ empty() vérifie si le champ est vide
    if (empty($_POST["nom"])) {
        array_push($tab, "⚠️ Entrez votre nom !");
    }
    if (empty($_POST["metier"])) {
        array_push($tab, "⚠️ Entrez votre métier !");
    }
    if (empty($_POST["email"])) {
        array_push($tab, "⚠️ Entrez votre email !");
    }
    if (empty($_POST["ville"])) {
        array_push($tab, "⚠️ Entrez votre ville !");
    }

    // ✅ Rediriger seulement si aucune erreur
    if (count($tab) == 0) {
        $tab="";
        header("location: accueil_carte.php");
        exit();// ✅ toujours mettre exit() après header()
    }
}
?>

<!-- ✅ Afficher les erreurs si elles existent -->
<?php 
echo "<div>";?>
<?php if (count($tab) > 0): ?>
  <ul style="color: red;">
    <?php foreach ($tab as $erreur): ?>
      <li><?= $erreur ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
<?php 
echo "</div>";?>
</body>
</html>