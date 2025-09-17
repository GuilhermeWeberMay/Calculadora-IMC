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
 <?php
 
 // Inicio - Vetor

 // Armazenamento de dados vindos do HTML
 $nomeVetor = $_POST['nomeVetor'];
 $pesoVetor = $_POST['pesoVetor'];
 $alturaVetor = $_POST['alturaVetor'];

 // Calculo do IMC
 $IMC = $pesoVetor / ($alturaVetor * $alturaVetor);

 // Formatação do valor do IMC
 $IMC = number_format($IMC, 2, ",", ".");

 // Apresentação do IMC para p usuario
 echo"<p>O IMC do usuário $nomeVetor é de $IMC. <br> 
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
 // Apresentação de resultados - Ordenado do MAIOR IMC
 arsort($vetorIMC);
 echo"<table>
       <tr>
        <th> Nome </th>
        <th> Peso </th>
        <th> Altura </th>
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
// Apresentação de resultados - Ordenado do MENOR IMC
 asort($vetorIMC);
 echo"<table>
       <tr>
        <th> Nome </th>
        <th> Peso </th>
        <th> Altura </th>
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
// Apresentação de resultados - Por ordem alfabética CRESCENTE
ksort($vetorIMC);
 echo"<table>
       <tr>
        <th> Nome </th>
        <th> Peso </th>
        <th> Altura </th>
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
// Apresentação de resultados - Por ordem alfabética DESCRESENTE
krsort($vetorIMC);
 echo"<table>
       <tr>
        <th> Nome </th>
        <th> Peso </th>
        <th> Altura </th>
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
/*
 echo"<pre>";
 print_r($vetorIMC);
 echo"</pre>";
*/

 ?>
</body>
</html>