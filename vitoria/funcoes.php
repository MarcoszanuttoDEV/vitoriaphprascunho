<?php
require_once 'conexao.php';
 
 
 
function carrinho(){
 
 if (isset($_POST['adiciona'])) {
    $idpro= $_POST['idprod'];
    $nome_produto= $_POST['nomeprod'];
    $precoo=$_POST['precouni'];
    $quantidadee=$_POST['quantidade'];
    $valor=$precoo*$quantidadee;
   
    $adicionando = [
        'id' => $idpro,
        'nome' => $nome_produto,
        'preco' => $valor,
        'quantidade' => $quantidadee
    ]; // vou adicionando cada produto clicado no carrinho, por que se fosse só o carrinho ele ficaria atualizando
    $carrinho[]=$adicionando;
 }
 
 
 return $carrinho;
 
 
   
}
$mostrar="SELECT
            tb_produto.TB_PRODUTO_NOME AS nome_produto,
            tb_produto.TB_PRODUTO_PRECO_UNIT AS valor,
            tb_tipo_produto.TB_TIPO_PRODUTO_DESC AS nome_categoria
        FROM
            tb_produto
        INNER JOIN
            tb_tipo_produto ON tb_produto.TB_PRODUTO_ID = tb_tipo_produto.TB_TIPO_PRODUTO_ID
        WHERE
           tb_tipo_produto.TB_TIPO_PRODUTO_ID  = ? ";
 
 
function exibatodos(){
   $conn=conectarbanco();
   $pego = "SELECT 
              tb_produto.TB_PRODUTO_NOME AS nome_produto,
              tb_produto.TB_PRODUTO_PRECO_UNIT AS valor,
              tb_tipo_produto.TB_TIPO_PRODUTO_DESC AS nome_categoria
           FROM tb_produto
           INNER JOIN tb_tipo_produto  
              ON tb_produto.TB_TIPO_PRODUTO_ID = tb_tipo_produto.TB_TIPO_PRODUTO_ID";

   $result = $conn->query($pego);
   echo "<table style='border-collapse: collapse; width: 80%;'>";
    echo "<tr style='background-color: #f2f2f2;'>";
      echo "<th style='border: 1px solid #ddd; padding: 8px;'> Nome </th>";
      echo "<th style='border: 1px solid #ddd; padding: 8px;'> Valor </th>";
      echo "<th style='border: 1px solid #ddd; padding: 8px;'> Categoria </th>";
      echo "<th style='border: 1px solid #ddd; padding: 8px;'> Ações </th>";
      echo "</tr>";
   while ($row=$result->fetch_assoc()) {  //enquanto houver produtos, executa
     
      echo "<tr style='background-color: #f2f2f2;'>";
      echo"<td style='border: 1px solid #ddd; padding: 5px;'>".$row['nome_produto']."</td>";
      echo"<td style='border: 1px solid #ddd; padding: 5px;'>".$row['valor']."</td>";
      echo"<td style='border:  1px solid #ddd; padding: 5px;'>".$row['nome_categoria']."</td>";
      echo"<td style=' border:  1px solid #ddd; padding: 5.8px; display: flex; align-items: center; justify-content: center;'> <input type='submit' name='exclui' value='exclui' class='exclui'> 
      <input type='submit' name='exclui' value='Alterar' class='alterar'></td>";
      
      echo"</tr>";
     
   }
    echo "</table>";
}
 
 function exiba(){
   $conn=conectarbanco();
   $mostra="SELECT * FROM  tb_tipo_produto";
   $result=$conn->query($mostra);  // aqui pego tudo sobre as categorias
   
   while ($row=$result->fetch_assoc()) {   // um while para mostrar as categoria, e depois os produtos
 
      $promostra="SELECT * FROM tb_produto WHERE TB_TIPO_PRODUTO_ID=?";  // pego o produto determinado pelo id da categoria
      $coman= $conn->prepare("$promostra");
      $coman->bind_param('i', $row['TB_TIPO_PRODUTO_ID']); // passo o id pelo row que ta pegando tudo sobre a categora (primeiro 1, depois repete o while id 2 e faz o select)
      $coman->execute();
      $pega=$coman->get_result(); // pego o resultado
     
      echo "<h2>".$row['TB_TIPO_PRODUTO_DESC']."</h2>"; // mostra o nome de cada categoria
     
      if ($pega->num_rows>0) {  // se tiver produto na categoria mostra, se não não mostra que não tem ainda
         while ($a=$pega->fetch_assoc()) { // ja que tem , faço o getch para mostrar as coisas de cada produto
           echo" <form action='funcoes.php' method='post'>";
            echo" ".$a['TB_PRODUTO_NOME']."<br> "; //nome
            echo"".$a['TB_PRODUTO_DESC']." <br>";  // descrição
            echo"".$a['TB_PRODUTO_PRECO_UNIT']."<br>";
            echo "<input type='hidden' name='idprod' value='".$a['TB_PRODUTO_ID']."'>";   // aqui serve para adicionar la no carrinho
            echo "<input type='hidden' name='nomeprod' value='".$a['TB_PRODUTO_NOME']."'>";
            echo "<input type='hidden' name='precouni' value='".$a['TB_PRODUTO_PRECO_UNIT']."'>";
            echo "<input type='number' value='1' name='quantidade'>";
            echo "<input type='submit' value='Adicionar' name='adiciona'><br><br> "; // e o preço unit
            echo "</form>";
            } // fim while2
      } else {
         echo"Nenhum produto cadastrado ainda!<br><br>";
      } // fim if
 
   }  //fim while1
   
   $coman->close();
   $conn->close();
 
}
 
 
function mostracat(){
$conn=conectarbanco();
   $mostra="SELECT * FROM  tb_tipo_produto";
   $result=$conn->query($mostra);  // aqui pego tudo sobre as categorias
   $tudo=[];
   while ($linha= $result->fetch_assoc()) {
      $tudo[]=$linha;
   }
   $conn->close();
   return $tudo;
 
}  
function cadastrar_prod(){
   if (isset($_POST['criouu'])) {
      $nome=$_POST['Produtoname'];
      $desc=$_POST['descprod'];
      $valor=$_POST['valueprod'];
      $id=$_POST['categ'];
      
   $conn=conectarbanco();
   $sql="INSERT INTO TB_PRODUTO(TB_PRODUTO_NOME, TB_PRODUTO_DESC, TB_PRODUTO_PRECO_UNIT, TB_TIPO_PRODUTO_ID) VALUES (?,?,?,?)";
   $executa=$conn->prepare($sql);
   $executa->bind_param('ssdi', $nome, $desc, $valor, $id);
   $executa->execute();
   $executa->close();
   $conn -> close();  // fecho conexao
   header("Location: produtosadm.php"); // volto para tela que eu quero depois de apertar
   exit;
  
      } 
  

}


 
 
 
function cadastrar(){
// aqui pego o nome do usuario, senha, dados do cliente para fazer a confirmação
 
 if (isset($_POST['cad_fim'])) {
    $user= $_POST['nome'];
    $senha=$_POST['senha'];
    $realnome=$_POST['namreal'];
    $telefone=$_POST['telefo'];
    $endereco=$_POST['endereco'];
    $numendereco=$_POST['nenderec'];
    $tipo=$_POST['tipocli'];
 }
 
 // colocando no user
 $conn=conectarBanco();
$confere="SELECT TB_NOME_USUARIO FROM  TB_USUARIO where TB_NOME_USUARIO=? And TB_SENHA_USUARIO = ?;";
$prepara=$conn->prepare($confere);
$prepara->bind_param('ss',$user, $senha);
$prepara->execute();
$resulta=$prepara->get_result();
if ($resulta->num_rows>0) {
   echo "Nome de Usuario ja existente, coloque outro.";
} else {

   $cadastro_user="INSERT INTO TB_USUARIO (TB_NOME_USUARIO, TB_SENHA_USUARIO, TIPO_USUARIO) VALUES (?,?,?)";
   $comandin=$conn->prepare($cadastro_user);
   $comandin->bind_param('sss', $user , $senha, $tipo);
   $comandin->execute();
   $comandin->close(); 

   // aqui pego o id do usuario para por na chave estrangeira do clientes
   $pecas="SELECT TB_USUARIO_ID FROM  TB_USUARIO WHERE TB_NOME_USUARIO = ? AND TB_SENHA_USUARIO = ?;";
   $executa=$conn->prepare($pecas);
   $executa->bind_param('ss',$user, $senha);
   $executa->execute();
   $result=$executa->get_result();
   $us=$result->fetch_assoc();
   $a=$us['TB_USUARIO_ID'];
 
 
   $cadastro_cliente="INSERT INTO tb_cliente (TB_CLIENTE_NOME, TB_CLIENTE_TEL, TB_CLIENTE_ENDERECO, TB_CLIENTE_ENDERECO_NUM, ID_USUARIO) VALUES (?,?,?,?,?)";
   $comando= $conn -> prepare($cadastro_cliente);
   $comando->bind_param('ssssi', $realnome, $telefone, $endereco, $numendereco, $a);
   $comando->execute();
   $comando->close();
   $conn -> close();  // fecho conexao
   header("Location: clientetela.php"); // volto para tela que eu quero depois de apertar
   exit;
}

};
 
 
function login(){
   if (isset($_POST['log'])) {
      $user= $_POST['nome'];
      $senha=$_POST['senha'];
   }
$conn=conectarbanco();
$valida="SELECT * FROM TB_USUARIO WHERE TB_NOME_USUARIO= ? AND TB_SENHA_USUARIO=?;";
$pegando=$conn->prepare($valida);
$pegando->bind_param('ss', $user, $senha);
$pegando->execute();
$result=$pegando->get_result();
 
if ($result->num_rows != 0) {
   header("Location: clientetela.php");
   exit;
} else {
   include 'login.php';
   echo "Usuario não encontrado! faça cadastro";
}
 
}
 
function admlogin(){
   if (isset($_POST['admm'])) {
     $admsenha= $_POST['padrao'];
     $tipo=$_POST['tipoadm'];
   }
$conn=conectarbanco();
$verifica="SELECT * FROM TB_USUARIO WHERE TB_SENHA_USUARIO=? AND TIPO_USUARIO=?;";
$pego=$conn->prepare($verifica);
$pego->bind_param('ss', $admsenha, $tipo);
$pego->execute();
$result= $pego->get_result();
if ($result->num_rows != 0) {
   header("Location: produtosadm.php");
   exit;
} else {
   include 'admentra.php';
   echo "Senha invalida";
}
}

function categoriaaa(){ //fazer pesquisa de  categoria de p´rodutos
if (isset($_POST['escolhe'])) {
     $escolhido= $_POST['categoria'];
   }

$conn=conectarbanco(); 
$verifica="SELECT TB_TIPO_PRODUTO_ID  FROM tb_tipo_produto WHERE LOWER(TB_TIPO_PRODUTO_DESC)=LOWER(?);";  //nao liga se ta maiusculo ou minusculo
$pego=$conn->prepare($verifica);
$pego->bind_param('s', $escolhido);
$pego->execute();
$result= $pego->get_result();
//erro aqui

if ($result->num_rows>0) {
   $a=$result->fetch_assoc();
   $id=$a['TB_TIPO_PRODUTO_ID']; 

    echo "<table style='border-collapse: collapse; width: 80%;'>";
    echo "<tr style='background-color: #f2f2f2;'>";
      echo "<th style='border: 1px solid #ddd; padding: 8px;'> Nome </th>";
      echo "<th style='border: 1px solid #ddd; padding: 8px;'> Valor </th>";
      echo "<th style='border: 1px solid #ddd; padding: 8px;'> Categoria </th>";
      echo "<th style='border: 1px solid #ddd; padding: 8px;'> Ações </th>";
      echo "</tr>";

   $sql="SELECT 
              tb_produto.TB_PRODUTO_NOME AS nome_produto,
              tb_produto.TB_PRODUTO_PRECO_UNIT AS valor,
              tb_tipo_produto.TB_TIPO_PRODUTO_DESC AS nome_categoria
           FROM tb_produto
           INNER JOIN tb_tipo_produto  
           ON tb_produto.TB_TIPO_PRODUTO_ID = tb_tipo_produto.TB_TIPO_PRODUTO_ID 
           WHERE tb_produto.TB_TIPO_PRODUTO_ID = ?"; // pegando os produtos de uma só categoria

   $busca=$conn->prepare($sql);
   $busca->bind_param('i', $id);
   $busca->execute();
   $tudo= $busca->get_result();
  
   while ($row=$tudo->fetch_assoc()) {
     echo "<tr style='background-color: #f2f2f2;'>";
      echo"<td style='border: 1px solid #ddd; padding: 5px;'>".$row['nome_produto']."</td>";
      echo"<td style='border: 1px solid #ddd; padding: 5px;'>".$row['valor']."</td>";
      echo"<td style='border:  1px solid #ddd; padding: 5px;'>".$row['nome_categoria']."</td>";
      echo"<td style=' border:  1px solid #ddd; padding: 5.8px; display: flex; align-items: center; justify-content: center;'> <input type='submit' name='exclui' value='exclui' class='exclui'> 
      <input type='submit' name='exclui' value='Alterar' class='alterar'></td>";
      
      echo"</tr>";
   }
   echo "</table>";
   
   
      } else {
         echo " <h1  >Não foi encontrado! Digite algo valido </h1>";
      }
   }


 if (isset($_POST['escolhe'])) {
   categoriaaa();
   exit;
}
if (isset($_POST['criouu'])) {
  cadastrar_prod();
}

if (isset($_POST['admm'])) {
   admlogin();
}

if (isset($_POST['log'])) {
   login();
}
 
 
 if (isset($_POST['cad_fim'])) {     // cadastrando o infeliz
    cadastrar();
 }
 
 ?>