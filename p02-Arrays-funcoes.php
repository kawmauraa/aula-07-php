<?php
/* ARRAY
FUNCÕES

https://www.php.net/manual-lookup.php?pattern=ARRAYS&scope=quickref


*/
echo "<pre>";
$materias = [
  "Portugues",
  "Matematica",
  "Ciencias",
  "Informatica",
];

#array_push() -Adiciona um ou mais elementos no final de um array

// print_r($materias);
// array_push($materias, "Educação Fisica <-");
// echo "Após array_push() <br>";
// print_r($materias);

#array_pop() - Extrai um elemento do final do array

// print_r($materias);
// array_pop($materias);
// echo "Após array_pop() <br>";
// print_r($materias);

#array_unshift() - Adiciona um ou mais elementos no início de um array

// print_r($materias);
// array_unshift($materias, "Ingles <-");
// echo "Após array_unshift() <br>";
// print_r($materias);

#array_shift() - Retira o primeiro elemento de um array

// print_r($materias);
// array_shift($materias);
// echo "Após array_shift() <br>";
// print_r($materias);

#sort() - Ordena um array em ordem ascendente

// print_r($materias);
// sort($materias);
// print_r($materias);

#asort() - Ordena um array mantendo a associação entre índices e valores

// print_r($materias);
// asort($materias);
// print_r($materias);


#array_slice() - Extrai uma parcela de um array
// print_r($materias);
// $teste = array_slice($materias, 2);
// print_r($teste);
// print_r($materias);


$tipoArray3 = [
    "nome" => "Pedro",
    "idade" => 22,
    "cargo" => "Medico"
];

print_r($tipoArray3);
 sort($tipoArray3);
 print_r($tipoArray3);
 echo $tipoArray3["nome"];
