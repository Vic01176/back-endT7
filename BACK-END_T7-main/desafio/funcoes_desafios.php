<?php
function verificarAceitacao($nome, $sexo, $idade) {
   if ($sexo == "feminino" && $idade < 25) {
      return $nome . " ACEITA";
   } else {
      return $nome . " NÃO ACEITA";
   }
}


// Função para ordenar números do desafio 2function ordenarNumeros($num1, $num2, $num3) {
   function ordenarNumeros ($num1,$num2,$num3) {
    $numeros = array($num1, $num2, $num3); 
    rsort($numeros);  // Ordena em ordem decrescente
    return implode(", ", $numeros);  // Retorna os números em ordem decrescente, separados por vírgula
   }



// Função para calcular média do desafio 3
function calcularMediaAluno($nota1, $nota2, $nota3)
{

   $media = ($nota1 + $nota2 + $nota3) / 3;

   if ($media >= 7) {
      return "Média = " . $media . " está Aprovado";
   } else {
      return "Média = " . $media . " está Reprovado";
   }
}
?>