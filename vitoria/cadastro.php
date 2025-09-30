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
            height: 5.5vh;
            margin-top: 2%;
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
            margin-top: 1%;
            width: 20%;
            height: 5.4vh;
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
 
        
    </style>
</head>
<body>
    <div class="a" style="margin-top: 1%; display: flex; justify-content: space-between; width: 100%;">
        <img src="img/image.png" style="width: 9%; height: 10vh;" alt="">
        <img src="img/image.png" style="width: 9%; height: 10vh;" alt="">
    </div>
<main style="display: flex; width: 100%; height: 100vh; justify-content: center; align-items: center; margin-top: -7%;">
<div class="maior" style="width: 60%; height: 80vh;  display: flex; ">
 <div class="logar" style="width: 100%; height: 80vh; background-color: #FFFFFF;">
<form action="funcoes.php" method="post" style="height: 100%; display: flex; flex-direction: column; align-items: center; ">

   <a href=""></a>
        <H1 style="margin-top: 1.6%; font-size: 45px; font-weight: bold;">Já Possui Conta?</H1>
        <input type="hidden" value="Cliente" name="tipocli">
        <input type="text" class="inputs" name="namreal" placeholder="Nome completo">
   <input class="inputs" type="number" name="telefo" placeholder="telefone">
   <input type="text" class="inputs" name="endereco" placeholder="endereço">
   <input type="number" class="inputs" name="nenderec" placeholder="numero endereço">
   <input type="text" class="inputs" name="nome" placeholder="Nome de usuario" required>
    <input type="password" class="inputs" name="senha" placeholder="senha" required>
   
    <div style="width: 100%; display: flex; justify-content: end; margin-right: 10%;"><input type="submit" name="cad_fim" value="concluir" class="btnlogg"></div>
    
    <br>
    <br>

    </form>
 </div>

</form>
</div>
 
</main>

</body>
</html>