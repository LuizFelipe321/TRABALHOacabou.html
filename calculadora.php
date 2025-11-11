<?php
    function somar($a, $b) {
        return $a + $b;
    }
    function subtrair($a, $b) {
        return $a - $b;
    }
    function multiplicar($a, $b) {
        return $a * $b;
    }
    function dividir($a, $b) {
     if ($b == 0) {
      throw new Exception("Não é possível realizar uma divisão por zero");
     }
        return $a / $b;
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
     $num1 = $_POST['num1'];
     $num2 = $_POST['num2'];
     $operacao = $_POST['operacao'];
     $resultado = '';
try {
     switch ($operacao) {
      case 'soma':
       $resultado = somar($num1, $num2);
       break;
       case 'subtracao':
        $resultado = subtrair($num1, $num2);
        break;
        case 'multiplicação':
         $resultado = multiplicar($num1, $num2);
         break;
         case 'divisão':
          $resultado = dividir($num1, $num2);
          break;
          default:
          $resultado = "Operação inválida!";
     }
     echo "<p>Resultado: $resultado</p>";
    }catch(Exception $e) {
     echo "Erro:" . $e->getMessage();
    }
   }

    ?>