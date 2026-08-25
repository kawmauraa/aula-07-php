<?php
/* ARRAY
Formas para declarar um Array
*/

/*----------------------------------------------------*/
## maneira antiga ##
/*----------------------------------------------------*/

// $tipoArray1 = array(1, 2, 3);

/*----------------------------------------------------*/
## maneira nova somente [] ##
/*----------------------------------------------------*/

// $tipoArray2 = ["Laranja", "Maça", "Uva"];
// echo "<pre>";
// var_dump($tipoArray2);
// echo $tipoArray2[2];
// print_r($tipoArray2);

/*----------------------------------------------------*/
## Array com chave => valor ##
/*----------------------------------------------------*/

$tipoArray3 = [
  "nome" => "Pedro",
  "idade" => 22,
  "cargo" => "Medico",
  "email" => "pedro@email.com"
];
echo "<pre>";
print_r($tipoArray3);
echo "<br>";
echo $tipoArray3["nome"] .'-'.$tipoArray3["idade"] ;



/*----------------------------------------------------*/
## Para saber o tamanho do array usamos o count() ##
/*----------------------------------------------------*/

// echo "<pre>";
// $carros = ["Uno", 12, "Gol", "Toyota", "BMW", true];
// print_r($carros);
// echo count($carros); // 4


/*----------------------------------------------------*/
## Para acessar um valor do array ##
/*----------------------------------------------------*/

echo "<br>";
$carros = ["Uno", "Gol", "Toyota", "BMW"];
echo $carros[2];
