<?php
include "config.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
 if(isset($_POST['nome'],$_POST['sobrenome'],$_POST['data_nascimento'],$_POST['email'],$_POST['senha']))
  $nome = htmlspecialchars($_POST['nome']);
  $sobrenome = htmlspecialchars($_POST['sobrenome']);
  $telefone = htmlspecialchars($_POST['telefone']);
  $data_nascimento = htmlspecialchars($_POST['data_nascimento']);
  $email = htmlspecialchars($_POST['email']);
  $senha = htmlspecialchars($_POST['senha']);

  try {
   $valida = "SELECT 1 FROM cadastro WHERE email = '$email'";
   $result = mysqli_query($conn,$valida);
   if (mysqli_num_rows($result) > 0) {
    echo "E-mail já cadastrado.";

   } else{

    $hash_senha = password_hash($senha, PASSWORD_DEFAULT);
    $sql = "INSERT INTO cadastro (nome, sobrenome, telefone, data_nascimento, email, senha)
    VALUES ('$nome', '$sobrenome', '$telefone', '$data_nascimento', '$email', '$hash_senha')";
    mysqli_query($conn,$sql);
   echo 'Cadastro realizado com sucesso! <a href="login.html">Login</a>';
  }

} catch (mysqli_sql_exception $e) {
   
    echo "Erro aoprocessar o cadastro.".$e->getMessage();

}finally{

 mysqli_close($conn);
} 

}else{
    
 echo "Campos não encontrados no formulário!";
}


?>