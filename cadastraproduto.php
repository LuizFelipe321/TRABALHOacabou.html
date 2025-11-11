<!DOCTYPE html>
<html lang="pt-br">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Cadastro de Produto</title>
</head>
<body>
 <h2>Cadastro de Produto</h2>
 <form action="" method="post">
  Nome: <input type="text" name="produto" required><br><br>
  Preço: <input type="number" name="preco" step="0.01" required><br><br>
  Quantidade: <input type="number" name="quantidade" step="1" required><br><br>
  Categoria: <input type="text" name="categoria" required><br><br>
  <button type="submit">Cadastrar</button>
 </form>

 <?php
 include "classes.php";

 $cadProduto = new Produto();

 if ($_SERVER["REQUEST_METHOD"] == "POST") {
     $produto = $_POST['produto'];
     $preco = $_POST['preco'];
     $quantidade = $_POST['quantidade'];
     $categoria = $_POST['categoria'];

     $cadProduto->setProduto($produto);
     $cadProduto->setPreco($preco);
     $cadProduto->setQuantidade($quantidade);
     $cadProduto->setCategoria($categoria);
     $cadProduto->insereProduto();
 }

 $produtos = $cadProduto->consultaProduto();


 if ($produtos && is_array($produtos) && count($produtos) > 0) {
     echo "<h2>Produtos Cadastrados</h2>";
     echo "<table border='1'>
             <thead>
               <tr>
                 <th>ID</th><th>PRODUTO</th><th>PREÇO</th><th>QUANTIDADE</th><th>CATEGORIA</th>
               </tr>
             </thead>
             <tbody>";

     foreach ($produtos as $prod) {
         echo "<tr>
                 <td>{$prod['id']}</td>
                 <td>{$prod['produto']}</td>
                 <td>R$ {$prod['preco']}</td>
                 <td>{$prod['quantidade']}</td>
                 <td>{$prod['categoria']}</td>
               </tr>";
     }


     echo "</tbody></table>";

 } else {

     echo "<p>Nenhum produto cadastrado.</p>";

 }

 ?>
 
</body>
</html>
