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
        border-radius: 20px;
  
        }
        .cadastro{
          
        border-top-right-radius: 20px;
        border-bottom-right-radius: 20px;
  
        }
        .inputs{
             all: unset;
            width: 67%;
            height: 7vh;
            margin-bottom: 6%;
            border-radius: 10px;
            background-color: #FFFFFF;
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
            margin-top: 13%;
            width: 300%;
            height: 5.4vh;
            border-radius: 12px;
            background-color: #FFFFFF;
            color: #bb0b0b;
            font-weight: bold;
            font-size: clamp(10px, 1.5vw, 6vw);
            border: none;
        }
        .btnlogg:hover{
            background-color: #850a0a;
   cursor: pointer;
   transition: all 0.2s ease;
        }
        .btnlagg{
            margin-top: 1%;
            width: 20%;
            height: 5.4vh;
            border-radius: 12px;
            background-color: #FFFFFF;
            color: #bb0b0b;
            font-weight: bold;
            font-size: clamp(10px, 1.5vw, 6vw);
            border: none;
        }
        .btnlagg:hover{
            background-color: #850a0a;
   cursor: pointer;
   transition: all 0.2s ease;
        }
 
        
    </style>
</head>
<body>
    <div class="a" style="margin-top: 1%; display: flex; justify-content: space-between; width: 100%;">
        <img src="img/image.png" style="width: 9%; height: 10vh;" alt="">
        <img src="img/image.png" style="width: 9%; height: 10vh;" alt="">
    </div>
<main style="display: flex; width: 100%; height: 100vh; justify-content: center; align-items: center; margin-top: -7%;">
<div class="maior" style="width: 60%; height: 80vh;  display: flex; ">
 <div class="logar" style="width: 100%; height: 80vh; background-color: #bb0b0b;">
<form action="funcoes.php" method="post" style="height: 100%; display: flex; flex-direction: column; align-items: center; ">

        <H1 style="margin-top: 5%; font-size: 45px; font-weight: bold; color:white;">Entrar como Adm</H1>
       
    <input type="hidden" value="administrador" name="tipoadm">
    <div class="b" style="margin-top: 10%; width: 100%; display: flex; justify-content: center; height: 100%; align-items: center;"><input type="password" placeholder="Senha padrao de Adm" name="padrao" class="inputs"></div>
    <div class="b" style="width: 100%; display: flex; justify-content: center; height: 100%; "><div style="width: 100%; display: flex; justify-content: space-around; "><input type="submit" value="confirmar" name="admm" class="btnlagg"> <a href="login.php"><button type="button" class="btnlogg"style="margin-left:-200%;">Voltar</button></a></div></div>
   
    
    <br>
    <br>

    </form>
 </div>

</form>
</div>
 
</main>

</body>
</html>