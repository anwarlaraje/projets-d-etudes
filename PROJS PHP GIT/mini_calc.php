<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
background-color: rgb(153 102 153);
  color: rgb(255 255 204);        }
  form{
    margin-left: 550px;
    width: 290px;
  }
  input[type="text"]{
    width: 200px;
    height: 25px;
    font-size: 19px;
  }
  #operation{
    width: 200px;
    height: 25px;
        font-size: 19px;

  }
  h4{
    font-size: 24px;
    font-family: 'Times New Roman', Times, serif;
  }
  input[type="submit"]{
    width: 130px;
    height: 25px;
    margin-left: 60px;
    font-size: 19px;
    background-color: black;
    position: relative;
    animation:anw 4s ease infinite alternate;
  }
  h1{
        margin-left: 525px;
        
  }
  form>fieldset{
    border: 8px solid lightsteelblue;
    border-style: dashed;
    border-style:double;
    border-radius: 8px;
  }
  @keyframes anw {
    0%{background-color:black;left:-60px;}
    25%{background-color:#708090;left:-30px;}
    50%{background-color:#B0C4DE;left:0px;}
    75%{background-color: lightgrey;left:10px;}
    100%{background-color:white;left:20px;}
    from{
        color: white;
    }
    to{
        color: black;
    }
  }
 footer{
    margin-top: 100px;
 }
    </style>
</head>
<body>
        <?php
    $nombre1=0;
    $nombre2=0;
    $resultat="";
    $oper="";
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $nombre1=(float)$_POST["nbr1"];
        $nombre2=(float)$_POST["nbr2"];
        $resultat=$_POST["rst"];
        $oper=$_POST["operat"];
        switch($oper){
            case "add":
                $resultat=$nombre1+$nombre2;
                break;
            case "sub":
                $resultat=$nombre1-$nombre2;
                break;
            case "mul":
                $resultat=$nombre1*$nombre2;
                break;
            case "div":
                if($nombre2!=0){
                    $resultat=$nombre1/$nombre2;
                }else{
                    $resultat="ERREUR: division par zéro";
                }
                break;
            default:
                $resultat=0;
    }  
    }
    ?>
    <h1>MINI CALCULATRICE</h1>
    <form action="" method="post">
        <fieldset>
            <h4>Nombre 1:</h4>
            <input type="text" name="nbr1" value="<?php echo $nombre1 ?>" >
            <h4>Nombre 2:</h4> 
            <input type="text" name="nbr2" value="<?php echo $nombre2 ?>">
            <h4>Operation:</h4>
            <select name="operat" id="operation">
                <!--<option value="" selected disabled>choisir</option>-->
                <option value="add">addition (+)</option>
                <option value="sub">soustraction (-)</option>
                <option value="mul">multiplication (*)</option>
                <option value="div">division (/)</option>
            </select>
            <h4>Resultat:</h4>
            <input type="text" name="rst" value="<?php echo $resultat ?>" ><br><br>
            <input type="submit" value="Calcule">
        </fieldset>
    </form>
    <footer>
<p>Auteur: ANOUAR<br>
<a href="anwarlaraje3@gmail.com">anwarlaraje3@gmail.com</a></p>
</footer>
</body>
</html>