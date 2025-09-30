<?php
require_once 'funcoes.php';
$geralcategoria = mostracat();
?>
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
 min-height: 100vh;   /* Preenche altura toda */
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
input::placeholder {
  color: #5e5a5aff;      /* cor do placeholder */
  font-weight: bold; /* negrito */
   /* opcional: itálico */
  opacity: 1; /* garante que não fique transparente em alguns navegadores */
}
.inputprod{
  
   width: 74%;
   height: 6vh;
     border-top-left-radius: 12px;
       border-bottom-left-radius: 12px;
   border: 1px solid transparent;
   box-shadow: 0px 1px 1px 1px #b4a2a2ff ;
    transition: border .3s ease-in-out;
    padding: 4px;
    color:black;
    font-weight:bold;
    font-size:17px;
    
}
.image{
  height: 4.2vh;
  border: 1px solid transparent;
   box-shadow: 0px 1px 1px 1px #b4a2a2ff ;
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
.fil{
  border: 1px solid transparent;
   box-shadow: 2px 2px 4px 3.1px #717171ff ;
}
.cri{
  font-weight: bold;
  font-size: 45px;
}
.selec{
  width: 50%;
  height:6%;
  font-size: 20px;
  text-align:center;
  font-weight: bold;
  
}
.btncriar{
   width: 30%;
   background-color: #bb0b0b;
   height: 8vh;
   color:white;
    font-weight: bold;
  font-size: 17px;
  border-radius:20px;
  border: 1px solid transparent;
   box-shadow: 0px 1px 1px 1px #b4a2a2ff ;
  
}
.btncriar:hover{
  background-color: #a00909;
   cursor: pointer;
   transition: all 0.3s ease;
}


  </style>
</head>
<body>
<div class="containerr" style="display: flex; min-height: 100vh;">
    <!-- Barra lateral -->
    <div class="a" style="width: 18%; background-color: #bb0b0b; display: flex; flex-direction: column; gap: 10px; padding: 20px; ">
        <a href="produtosadm.php"><button style="width: 100%;">Produtos</button></a>
        <a href="#"><button style="width: 100%;">Acompanhar pedidos</button></a>
        <a href="#"><button style="width: 100%;">Ver relatórios</button></a>
        <a href="#"><button style="width: 100%;">Ver clientes</button></a>
    </div>

    <!-- Conteúdo pr
     incipal -->
     
        <!-- Título centralizado -->
      <div class="b" style="flex: 1; display: flex; flex-direction: column; align-items: center; width: 100%; height:100vh; ">
        <!-- Título centralizado -->
      <div class="asds" style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; ">
        <div class="fil" style="background-color: #f1f0f0ff; height: 90%; width: 65%; border-radius: 16px; ">
          <div class="fd" style="display: flex; align-items: center; justify-content: center; width: 100%;  ">
             <h1 class="cri">Criar Produto</h1>
             
          </div>
          <form action="funcoes.php" method="post" style=" width: 100%; height: 82.4%; " >
          <div class="sele" style="display: flex; justify-content: center; width: 100%; ">
            <H3></H3>
            <select name="categ" id="" class="selec" required>
              <option value="">Escolha Uma categoria:</option>
     <?php
foreach ($geralcategoria as $catee) {
    echo "<option value='{$catee['TB_TIPO_PRODUTO_ID']}'>{$catee['TB_TIPO_PRODUTO_DESC']}</option>";
}
?>
          </select>
          
          </div>
          <div class="g" style="height:80%; whidth:100%; margin-top:5%;">
          <div class="inputs" style="display: flex; justify-content: center; width: 100%; " >
              <input type="text" class="inputprod" name="Produtoname" placeholder="Nome do Produto" required> <br>
              </div>
               <div class="inputs" style="display: flex; justify-content: center; width: 100%; margin-top:5%; " >
              <input type="text" class="inputprod" name="descprod" placeholder="Descrição Produto" > <br>
              </div>
               <div class="inputs" style="display: flex; justify-content: center; width: 100%; margin-top:5%; " >
              <input type="number" class="inputprod" name="valueprod" placeholder="Valor do Produto" step="0.01" required> <br>
              </div>  
              <div class="inputs" style="display: flex; justify-content: center; width: 100%; margin-top:7%;" >
              <input type="submit" class="btncriar" name="criouu"> 
              </div>
              </div>
          
      

          
          </form>
          
          


      </div>
      
      </div>
           
           </div>
      <!-- <main>
    <div class="geral" style="flex;1; height: 86vh; width: 100%; background-color: #a00909;display: flex; justify-content: center; align-items: center;">
      <div class="fil" style="background-color: #e1dcdc; height: 90%; width: 45%; border-radius: 16px; ">
<h1>qodjaojd</h1>

      </div>
    </div>

  </main> -->

  <!-- <form style="display: flex; flex-direction: column; gap: 15px; margin-top: 20px;">
      <input type="text" name="nome" placeholder="Nome do Produto" 
             style="padding: 10px; border-radius: 8px; border: 1px solid #ccc;">

      <input type="number" name="preco" placeholder="Preço" 
             style="padding: 10px; border-radius: 8px; border: 1px solid #ccc;">

      <input type="text" name="categoria" placeholder="Categoria" 
             style="padding: 10px; border-radius: 8px; border: 1px solid #ccc;">

      <textarea name="descricao" placeholder="Descrição do Produto"
                style="padding: 10px; border-radius: 8px; border: 1px solid #ccc; resize: none;"></textarea>

      <button type="submit" 
              style="padding: 12px; border: none; border-radius: 8px; background-color: #bb0b0b; color: white; font-weight: bold; cursor: pointer;">
        Salvar Produto
      </button>
    </form> -->

</div>
</body>
</html>

