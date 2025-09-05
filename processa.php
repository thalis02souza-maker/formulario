<?php
// Recebe os dados do formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

$matricula = htmlspecialchars(trim($_POST['matricula']));
$usuario = htmlspecialchars(trim($_POST['usuario']));
$idade = htmlspecialchars(trim($_POST['idade']));
$curso = htmlspecialchars(trim($_POST['curso']));

if (!empty($matricula) && !empty($usuario) && !empty($idade) && !empty($curso)) {
    // Exibe os dados
    $linha =  "$matricula | $usuario | $idade | $curso" . PHP_EOL;
    file_put_contents("usuarios.txt", $linha, FILE_APPEND);

    echo "<h1>Dados Cadastrados</h1>";
    echo "<p><a href='index.html'>voltar</a></p>";
   
} else {
    echo "<p> Preencha todos os campos.</p>";
      }
}   else {
      echo "<p>Requisiçao invalida.</p>";
}
?>
