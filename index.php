<!DOCTYPE html>
<html lang="pt-BR">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="stylesheet" href="style.css">
 <title> Calculadora IMC </title>
</head>
<body>
 <h1> Calculadora IMC - PHP </h1>

 <form action="index.php" method="post">
  <!-- Inicio - VETOR -->
  <fieldset>
   <legend> Calculadora Individual - Vetor </legend>

   <label for="nomeVetor">Nome: </label> 
   <input type="text" name="nomeVetor" id="nomeVetor" required autofocus> <br>

   <label for="pesoVetor">Peso(kg):</label>
   <input type="number" name="pesoVetor" min="0" max="700" step="0.01" id="pesoVetor" required><br>

   <label for="alturaVetor">Altura:</label>
   <input type="number" name="alturaVetor" min="0" max="3" step="0.01" id="alturaVetor" required> <br>
   
  </fieldset>
  <!-- Fim - VETOR -->

  <!-- Inicio - MATRIZ -->
  <fieldset>
   <legend> Calculadora Coletiva - Matriz </legend>
   <!-- Inicio - Usuario 1-->
   <fieldset>
    <legend> Calculadora Coletiva - 1 </legend>

    <label for="nome1">Nome: </label> 
    <input type="text" name="nome1" id="nome1" required > <br>

    <label for="peso1">Peso(kg):</label>
    <input type="number" name="peso1" min="0" max="700" step="0.01" id="peso1" required><br>

    <label for="altura1">Altura:</label>
    <input type="number" name="altura1" min="0" max="3" step="0.01" id="altura1" required> <br>
   </fieldset>
   <!-- Inicio - Usuario 1 -->

   <!-- Inicio - Usuario 2 -->
   <fieldset>
    <legend> Calculadora Coletiva - 2 </legend>

    <label for="nome2">Nome: </label> 
    <input type="text" name="nome2" id="nome2" required > <br>

    <label for="peso2">Peso(kg):</label>
    <input type="number" name="peso2" min="0" max="700" step="0.01" id="peso2" required><br>

    <label for="altura2">Altura:</label>
    <input type="number" name="altura2" min="0" max="3" step="0.01" id="altura2" required> <br>
   
   </fieldset>
   <!-- Fim - Usuario 2 -->

   <!-- Inicio - Usuario 3 -->
   <fieldset>
    <legend> Calculadora Coletiva - 3 </legend>

    <label for="nome3">Nome: </label> 
    <input type="text" name="nome3" id="nome3" required > <br>

    <label for="peso3">Peso(kg):</label>
    <input type="number" name="peso3" min="0" max="700" step="0.01" id="peso3" required><br>

    <label for="altura3">Altura:</label>
    <input type="number" name="altura3" min="0" max="3" step="0.01" id="altura3" required> <br>
   </fieldset>
   <!-- Fim - Usuario 3 -->

  </fieldset>
  <!-- Fim - MATRIZ -->
  <button name="clicou"> Calcular IMC </button>
 </form>
 <!-- Inicio - Comandos do PHP - Backend -->
 <?php

 if(isset($_POST['clicou'])){

 // Inicio - Vetor

 // Armazenamento de dados vindos do HTML
 $nomeVetor = $_POST['nomeVetor'];
 $pesoVetor = $_POST['pesoVetor'];
 $alturaVetor = $_POST['alturaVetor'];

 // Calculo do IMC
 $IMC = $pesoVetor / ($alturaVetor * $alturaVetor);

 // Formatação do valor do IMC
 $IMC = number_format($IMC, 2, ",", ".");

 // Apresentação do IMC para o usuario
 echo"<p> Apresentação de resultados - Vetor <br>
      O IMC do usuário $nomeVetor é de $IMC. <br> 
      Altura: $alturaVetor m<br>
      Peso: $pesoVetor kg<br></p>";

 // Fim - Vetor

 // Inicio - Matriz

 // Armazenamento de dados vindos do HTML
 $nome1 = $_POST['nome1'];
 $nome2 = $_POST['nome2'];
 $nome3 = $_POST['nome3'];

 $peso1 = $_POST['peso1'];
 $peso2 = $_POST['peso2'];
 $peso3 = $_POST['peso3'];

 $altura1 = $_POST['altura1'];
 $altura2 = $_POST['altura2'];
 $altura3 = $_POST['altura3'];

 // Armazenando dados vindos do HTML em uma matriz
 $matrizIMC = [$nome1 => array($peso1, $altura1),
               $nome2 => array($peso2, $altura2),
               $nome3 => array($peso3, $altura3)
              ];

 // Calculo do IMC - MATRIZ
 foreach($matrizIMC as $nome => $vetorInterno){
  $vetorIMC[$nome] = $vetorInterno[0] / ($vetorInterno[1] * $vetorInterno[1]);
 }

 // Formatação dos resultados
 foreach($vetorIMC as $nome => $IMC){
  $vetorIMC[$nome] = number_format($IMC, 1, ",", ".");
 }

 //Apresentação de resultados legenda
 echo"<p> Apresentação de resultados - Matriz <br>
      Padrão</p>";

 // Apresentação de resultados - PADRÃO
 echo"<table>
       <tr>
        <th> Nome </th>
        <th> Peso </th>
        <th> Altura </th>
        <th> IMC </th>
       </tr>";
 foreach($matrizIMC as $nome => $vetorInterno){
 echo "<tr>
         <td>$nome</td>
         <td>$vetorInterno[0]</td>
         <td>$vetorInterno[1]</td>
         <td>$vetorIMC[$nome]</td>
        </tr>";
 }
 echo"</table>";
//====================================================
 //Apresentação de resultados legenda - Ordenado do MAIOR IMC
 echo"<p> Maior IMC </p>";

 // Apresentação de resultados - Ordenado do MAIOR IMC
 arsort($vetorIMC);
 echo"<table>
       <tr>
        <th> Nome </th>
        <th> Peso </th>
        <th> Altura </th>
        <th> IMC </th>
       </tr>";
 foreach($vetorIMC as $nome => $imc){
  $pesoTemp = $matrizIMC[$nome][0];
  $alturaTemp = $matrizIMC[$nome][1];
 echo "<tr>
         <td>$nome</td>
         <td>$pesoTemp</td>
         <td>$alturaTemp</td>
         <td>$vetorIMC[$nome]</td>
        </tr>";
 }
 echo"</table>"; 
//====================================================

//Apresentação de resultados legenda - Ordenado do MAIOR IMC
echo"<p> Menor IMC </p>";

// Apresentação de resultados - Ordenado do MENOR IMC
 asort($vetorIMC);
 echo"<table>
       <tr>
        <th> Nome </th>
        <th> Peso </th>
        <th> Altura </th>
        <th> IMC </th>
       </tr>";
 foreach($vetorIMC as $nome => $imc){
  $pesoTemp = $matrizIMC[$nome][0];
  $alturaTemp = $matrizIMC[$nome][1];
 echo "<tr>
         <td>$nome</td>
         <td>$pesoTemp</td>
         <td>$alturaTemp</td>
         <td>$vetorIMC[$nome]</td>
        </tr>";
 }
 echo"</table>"; 
//====================================================

//Apresentação de resultados legenda - Ordenado ordem alfabética crescente
echo"<p> Ordem alfabética crescente </p>";

// Apresentação de resultados - Por ordem alfabética CRESCENTE
ksort($vetorIMC);
 echo"<table>
       <tr>
        <th> Nome </th>
        <th> Peso </th>
        <th> Altura </th>
        <th> IMC </th>
       </tr>";
 foreach($vetorIMC as $nome => $imc){
  $pesoTemp = $matrizIMC[$nome][0];
  $alturaTemp = $matrizIMC[$nome][1];
 echo "<tr>
         <td>$nome</td>
         <td>$pesoTemp</td>
         <td>$alturaTemp</td>
         <td>$vetorIMC[$nome]</td>
        </tr>";
 }
 echo"</table>";
 //====================================================

//Apresentação de resultados legenda - Ordenado ordem alfabética decrescente
echo"<p> Ordem alfabética decrescente </p>";

// Apresentação de resultados - Por ordem alfabética DECRESENTE
krsort($vetorIMC);
 echo"<table>
       <tr>
        <th> Nome </th>
        <th> Peso </th>
        <th> Altura </th>
        <th> IMC </th>
       </tr>";
 foreach($vetorIMC as $nome => $imc){
  $pesoTemp = $matrizIMC[$nome][0];
  $alturaTemp = $matrizIMC[$nome][1];
 echo "<tr>
         <td>$nome</td>
         <td>$pesoTemp</td>
         <td>$alturaTemp</td>
         <td>$vetorIMC[$nome]</td>
        </tr>";
 }
 echo"</table>"; 

} 

 ?>
 <!-- Fim - Comandos do PHP - Backend -->
</body>
</html>