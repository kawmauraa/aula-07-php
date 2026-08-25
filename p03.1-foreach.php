<?php

$estados = [
  "SP" => "São Paulo",
  "MG" => "Minas Gerais",
  "RJ" => "Rio de Janeiro",
  "ES" => "Espírito Santo",
  "RS" => "Rio Grande do Sul",
];


?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exemplo de Foreach</title>
</head>

<body>

  <h3>Lista de Estados</h3>
  <hr>
  <div class="fundo">
    <ul>
      <?php foreach ($estados as $estado) { ?>
          <li><?= $estado?></li>
      <?php } ?>
    </ul>;

  </div>

</body>

</html>