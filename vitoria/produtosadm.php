
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
   * {
  margin: 0;
    padding: 0;
    box-sizing: border-box;
}
 
.container {
   /* Coloca lado a lado */
  height: 100vh;   /* Preenche altura toda */
}
 
.menu {
  width: 220px;
  background: #bb0b0b;
  color: white;
  padding: 20px;
 
}
 
.conteudo {
 
  padding: 20px;
}
.pesquisa{
  all: unset;
   width: 35%;
   height: 4.2vh;
     border-top-left-radius: 12px;
       border-bottom-left-radius: 12px;
   border: 1px solid transparent;
   box-shadow: 0px 1px 1px 1px #b4a2a2ff ;
    transition: border .3s ease-in-out;
    padding: 4px;
    
}
.image{
  height: 4.2vh;
  border: 1px solid transparent;
   box-shadow: 0px 1px 1px 1px #b4a2a2ff ;
}
.cria{
  width: 153%;
   background-color: #bb0b0b;
   height: 5vh;
   color:white;
    font-weight: bold;
  font-size: 17px;
  border-radius:20px;
  border: 1px solid transparent;
   box-shadow: 0px 1px 1px 1px #b4a2a2ff ;
   margin-left:9.5%;
}
.alterar{
  background-color: rgba(51, 145, 239, 0.94);
  color:#FFFFFF;
   font-weight: bold;
   width: 30%;
   border:none;
   height:3.8vh;
    border-radius:4px;

}
.exclui{
  background-color:#bb0b0b ;
  color:#FFFFFF;
   font-weight: bold;
   width: 30%;
    border:none;
    height:3.8vh;
    border-radius:4px;
    margin-right:10%;
}
.alterar:hover{
   background-color:rgba(14, 70, 125, 0.94);
   cursor: pointer;
   transition: all 0.3s ease;
}
.exclui:hover{
   background-color: #a00909;
   cursor: pointer;
   transition: all 0.3s ease;
}
.cria:hover{
  background-color: #a00909;
   cursor: pointer;
   transition: all 0.3s ease;
}
.todos{
  width: 16%;
   background-color: #a00909;
   height: 5vh;
   color:white;
    font-weight: bold;
  font-size: 17px;
  border-radius:20px;
  border: 1px solid transparent;
   box-shadow: 0px 1px 1px 1px #b4a2a2ff ;
   color: #FFFFFF;
   margin-right:1%;
}


  </style>
</head>
<body>
<div class="containerr" style="display: flex; min-height: 100vh;">
    <!-- Barra lateral -->
    <div class="a" style="width: 20.6%; background-color: #bb0b0b; display: flex; flex-direction: column; gap: 10px; ">
        <button style="width: 100%;  height:clamp(50px, 4.5vw, 5vw);">Produtos</button>
        <a href="#"><button style="width: 100%; height:clamp(50px, 4.5vw, 5vw);">Acompanhar pedidos</button></a>
        <a href="#"><button style="width: 100%;  height:clamp(50px, 4.5vw, 5vw); height:clamp(50px, 4.5vw, 5vw);">Ver relatórios</button></a>
        <a href="#"><button style="width: 100%;  height:clamp(50px, 4.5vw, 5vw);">Ver clientes</button></a>
    </div>

    <!-- Conteúdo principal -->
    <div class="b" style="flex: 1; padding: 20px; display: flex; flex-direction: column; align-items: center; width: 100%; ">
        <!-- Título centralizado -->
      <div class="asds" style="font-weight: bold; font-size:50px; display: flex; justify-content: center; width: 100%; margin-top:1.5%;">Gerenciador de Produtos</div>
           
         <div class="btn" style="display: flex; justify-content: center; width: 100%; margin-top:3%;" >  
            
          <form action="pesquisadois.php" method="post" style="display: flex; justify-content: center; width: 100%;" > <!--faz com que faça a procura e va para outra pagina -->
              <label for=""></label>
            <input type="text" class="pesquisa" name="categoria" placeholder="Ache Produtos de uma categoria"> 
              
              <button name="escolhe" class="imag" type="submit" style=" cursor:pointer; background:none; padding:0; border: 1px solid transparent;  padding-right: 4px; padding-left: 4px; box-shadow: 0px 1px 1px 1px #b4a2a2ff ; border-top-right-radius: 12px; border-bottom-right-radius: 12px;">
        <img src="img/lupa.png" style="width: 30px; height: 30px ;" class="imag">
    </button>
            </form>

        </div>
    <br>
      <div class="btn" style="display: flex; justify-content:space-between; width: 100%; margin-top:0.4%; "> <a href="criarprod.php"><button class="cria">Criar Produto</button></a> <button class="todos">Todos Produtos</button></div> <br>
        
         <?php
include 'funcoes.php';
exibatodos();

?>
        
    </div>

</div>
</body>
</html>

