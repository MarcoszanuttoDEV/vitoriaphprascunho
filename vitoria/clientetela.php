<!DOCTYPE html>
<html lang="en">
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
    .a {
      height: 40%;
      width: clamp(50px, 20vw, 400px); 
      font-size: clamp(20px, 2vw, 40px);
      background-color: #BB0B0B;
      font-weight: bold;
      border: none;
      color: white;
      cursor: pointer;
      transition: all 0.3s ease; /* animação suave */
    }

    .a:hover {
      background-color: #a00909; /* muda a cor no hover */
      transform: scale(1.001);   /* aumenta levemente */
    }

    .b {
      display: flex;
      height: 100%;
      align-items: end;
      width: 100%;
      justify-content: space-evenly; /* separa os botões */
      margin-top: -0.2%;


    }
  </style>
</head>
<body>
  <header>
    <div class="topo" style="width: 100%; height: 14vh; background-color: #BB0B0B; display: flex; align-items: center;">
      <img src="img/image.png" alt="" style="width: 9%; height: 55%; margin-top: -1%;">
      <div class="b"> 
       <a href=""> <button class="a"> Produtos</button> </a>
       <a href=""> <button class="a">Pedidos</button></a>
        <a href=""><button class="a"><LABel>Ver Relatórios</LABel></button></a>
        <a href=""><button class="a" style="justify-content: baseline;">Ver Clientes</button></a>
        
        
      </div>
       <img src="img/image.png" alt="" style="width: 9%; height: 55%; margin-top: -1%;"> logar imagem
    </div>
  </header>
</body>
</html>
