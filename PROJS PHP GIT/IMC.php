<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            background-color: sienna;
            color: white;
        }
        h1{
            margin-left: 680px;
            margin-top: 240px;
            color:sienna;
            animation: col 2s ease infinite alternate;
        }
        form{
            margin-left: 600px;
            width: 400px;
            
        }
        input[type="text"]{
            font-size: 16px;
            font-family: serif;
            width: 240px;
        }
        label{
            font-size: 20px;
        }
        input[type="submit"]{
            width: 100px;
            margin-left: 140px;
            margin-top: 20px;
            font-size: 18px;
        }
        @keyframes col {
            from{color:sienna;}
            to{color: white;}
        }
    </style>
</head>
<body>
        <?php

        $resultat=$_POST["resultat"];
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            if((float)$_POST["poids"]!=0 && (float)$_POST["taille"]!=0){
            $resultat=(float)$_POST["poids"]/((float)$_POST["taille"]*(float)$_POST["taille"]);
        
        }else{
            $resultat= "erreur";
        }
        }
?>
    <h1>calculer IMC</h1>
    <form action="" method="post">
        <fieldset>
            <table>
                <tr>
                   <td>
                        <label for="poi">poids:</label>
                   </td> 
                   <td>
                    <input type="text" name="poids">
                   </td>
                </tr>
                <tr>
                   <td>
                        <label for="tai">TAILLE:</label>
                   </td> 
                   <td>
                    <input type="text" name="taille">
                   </td>
                </tr>
                <tr>
                   <td>
                        <label for="rst">RESULTAT::</label>
                   </td> 
                   <td>
                    <input type="text" name="resultat" value="<?php echo $resultat?>">
                   </td>
                </tr>
            </table>
                    <input type="submit" value="éxecuter">
        </fieldset>
    </form>

</body>
</html>