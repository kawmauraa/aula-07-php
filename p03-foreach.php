<?php
/*
ESTRUTURA LOOP FOREACH  - ARRAY

foreach ($array as $valor) {
  codigo;
}

foreach ($array as $chave=>$valor) {
  codigo;
}

*/
#------------------------------------------------
$estados = [
  "SP" => "São Paulo",
  "MG" => "Minas Gerais",
  "RJ" => "Rio de Janeiro",
  "ES" => "Espírito Santo",
  "PR" => "Paraná",
  "RS" => "Rio Grande do Sul"
];

// foreach ($estados as $uf => $estado){
//   echo "$uf - $estado <br>";
// }




#------------------------------------------------
$materias = [
  "Portugues",
  "Matematica",
  "Ciencias",
  "Informatica",
  "Educação Fisica"
];

echo "<h2>Matérias para as provas</h2>";
echo "<ol>";
foreach ($materias as $materia){
      echo "<li> $materia </li>";
}
echo "</ol>";

#------------------------------------------------