<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>presentation dynamique</title>
    <style>
        body{
            background-color: black;
            color: white;
        }
        form{
            height: 150px;
            margin-left: 500px;
            margin-top: 300px;
            width: 450px;
            
        }
        div{
            margin-top: -440px;
            font-size: 24px;
        }
        #bt{
            display: flex;
            justify-content: center; 
            align-items: center;  
            margin-left: 250px;
            margin-top: 35px;
            width: 140px;
            font-size: 20px;
            background-color: black;
            color: white;
            animation: neon 4s ease infinite;

   
    }
    form>fieldset{
        height: 100px;
        border:2px solid teal;
        border-width: 5px;
        border-radius: 5px;
        width: 600px;
    }
    form>fieldset>table{
        font-family: serif;
        font-size: 24px;

    }
    @keyframes neon {
            0%,100%{box-shadow:
                0 0 5px #7c3aed,
                0 0 10px #7c3aed,
                0 0 20px #7c3aed,
                0 0 40px #7c3aed;
  }
  50% {
    box-shadow: 0 0 2px #7c3aed,
                0 0 5px #7c3aed;
  }
}
    </style>
</head>
<body>
    <form action="" method="post">
        <fieldset>
            <table>
                <tr>
                    <td>    
        <label for="prenom">ENTRER VOTRE PRENOM:</label>
        </td>
        <td>
    <input type="text" id="prenom" name="prenom" style="width:250px;height:20px;">
    </td>
    </tr>
    </table>
    <input type="submit" value="VALIDE" id="bt">
    
    </fieldset>
    </form>

   <?php
   echo "<div>";
$date = new DateTime();

if (isset($_POST["prenom"]) && !empty($_POST["prenom"])) {
    $prenom = htmlspecialchars($_POST["prenom"]);

    echo "BONJOUR $prenom";
    echo "<br>";

    $date->sub(new DateInterval("PT1H"));
    echo $date->format("d/m/Y H:i:s");
}else{
    echo "veuiller entrer votre prenom!!";
}
echo "</div>";
?>
</body>
</html>