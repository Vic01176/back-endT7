<?php
// Função para verificar aceitação do desafio 1
function verificarAceitacao($nome, $sexo, $idade) {
{ 
      if ($sexo == 'masculino' && $idade == 18) {

         return $nome . "Alistamento obrigatório";
      } else {
         return $nome . "Alistamento Facultativo, Dispensado ou Prestado";
      }
   }
}

// Função para ordenar números do desafio 2
function ordenarNumeros($num1, $num2, $num3)
{
   function ordenar_numeros($num1, $num2, $num3)
   {
      $numeros = [$num1, $num2, $num3];
      sort($numeros);  // Ordena os números em ordem crescente
      echo implode(", ", $numeros);
   }
}

// Função para calcular média do desafio 3
function calcularMediaAluno($nota1, $nota2, $nota3)
{
   function media_aluno($nota1, $nota2, $nota3)
   {
      $soma = $nota1 + $nota2 + $nota3;
      $media = $soma / 3;

      if ($media >= 7) {
         echo "Soma das notas = $soma com Média = $media está Aprovado";
      } else {
         echo "Soma das notas = $soma com Média = $media está Reprovado";
      }
   }
}