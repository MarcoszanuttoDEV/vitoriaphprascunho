
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
         margin: 0;
         padding: 0;
         box-sizing: border-box;
         
        }
        .maior{
        border-radius:20px;
        box-shadow:  2px 2px 4px 3.1px #717171ff;
   
        }
        .logar{
        border-top-left-radius: 20px;
        border-bottom-left-radius: 20px;
  
        }
        .cadastro{
          
        border-top-right-radius: 20px;
        border-bottom-right-radius: 20px;
  
        }
        .inputs{
             all: unset;
            width: 70%;
            height: 6.5vh;
            margin-top: 11%;
            border-radius: 10px;
             border: 1px solid #dbdbdb;
             padding: 5px;
            box-shadow: 2px 2px 2px 1px #b4a2a2ff ;
            font-weight: bold;
            font-size: 20px;
        }
        .inputs::placeholder{
            color: rgb(106, 106, 106);         /* muda a cor */
  font-weight: bold;  /* deixa em itálico */
  font-size: 17px;     /* muda o tamanho */
  
        }
        .btnlogg{
            margin-top: 11%;
            width: 30%;
            height: 6vh;
            border-radius: 12px;
            background-color: #bb0b0b;
            color: #FFFFFF;
            font-weight: bold;
            font-size: clamp(10px, 1.5vw, 6vw);
            border: none;
        }
        .btnlogg:hover{
            background-color: #850a0a;
   cursor: pointer;
   transition: all 0.2s ease;
        }
        .cad{
            width: 140%;
            height: 6vh;
            font-weight: bold;
            font-size: clamp(10px, 1.5vw, 6vw);
            border: none;
            border-radius: 12px;
            
        }
         .cad:hover{
            background-color: #dbd4d4;
   cursor: pointer;
   transition: all 0.2s ease;
        }
        .ad{
            
        }
        
    </style>
</head>
<body>
    <div class="a" style="margin-top: 1%; display: flex; justify-content: space-between; width: 100%;">
        <img src="img/image.png" style="width: 9%; height: 10vh;" alt="">
        <img src="img/image.png" style="width: 9%; height: 10vh;" alt="">
    </div>
<main style="display: flex; width: 100%; height: 100vh; justify-content: center; align-items: center; margin-top: -5.6%;">
<div class="maior" style="width: 60%; height: 80vh;  display: flex; ">
 <div class="logar" style="width: 65%; height: 100%; background-color: #FFFFFF;">
<form action="funcoes.php" method="post" style="height: 100%; display: flex; flex-direction: column; align-items: center; ">
    <div class="ad" style="display: flex; width: 100%; justify-content: start; margin-left:10%; ">
<a href="admentra.php" style=" color:black;  font-size: 20px;">ADM</a>
    </div>

   
        <H1 style="margin-top: 7.9%; font-size: 45px; font-weight: bold; font-weight: bold;">Já Possui Conta?</H1>

        
    <input class="inputs" type="text" name="nome" placeholder="nome usuario" required>
    <input class="inputs" type="password" name="senha" placeholder="coloque senha" required>
    <input class="btnlogg" type="submit" value="Logar" name="log">
    <br>
    <br>

    </form>
 </div>
 


</form>
 <div class="cadastro" style="width: 38%; height: 100%; background-color: #bb0b0b;">
<div style="height: 100%; display: flex; align-items: center; flex-direction: column; width: 100%; ">
    <h1 style="margin-top: 20%; font-size: 43px; color:#FFFFFF;">Criar Conta</h1> <br>
     <a href="cadastro.php"><button class="cad"  type="button" style="margin-top: 272.3%; margin-left: -10%;color: #d60505;">Cadastrar</button></a>


    </div>
 </div>
</div>
 
</main>

</body>
</html>