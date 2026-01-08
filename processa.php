<?php 

// Receber dados básicos 
$nome = $_POST['nome'] ?? 'Estudante'; 
$classe = $_POST['classe'] ?? ''; 
$interesses = $_POST['interesses'] ?? []; 

// Habilidades 
$comunicacao = $_POST['comunicacao'] ?? 'baixa'; 
$logica = $_POST['logica'] ?? 'baixa'; 
$criatividade= $_POST['criatividade'] ?? 'baixa'; 

// Preferências 
$preferencia = $_POST['preferencia_trabalho'] ?? ''; 
$ambiente = $_POST['ambiente'] ?? ''; 

// Áreas e pontuações iniciais 
$areas = [ 'Tecnologia da Informação' => 0, 
'Ciências Exatas' => 0, 'Saúde' => 0, 
'Artes e Comunicação' => 0, 
'Gestão e Negócios' => 0, 
'Ciências Sociais' => 0 ]; 

// Pontuação por interesses 

foreach ($interesses as $interesse) { 

switch ($interesse) { 
case 'tecnologia': 
$areas['Tecnologia da Informação'] += 3; 
break; 
case 'matematica': 
$areas['Ciências Exatas'] += 3; 
break; 
case 'saude': 
$areas['Saúde'] += 3; 
break; 
case 'criatividade': 
$areas['Artes e Comunicação'] += 3; 
break; 
case 'lideranca': 
$areas['Gestão e Negócios'] += 3; 
break; 
case 'problemas': 
$areas['Tecnologia da Informação'] += 2; 
$areas['Ciências Exatas'] += 2; 
break; 

} 

} 

// Pontuação por habilidades 

if ($logica == 'alta') { 

$areas['Tecnologia da Informação'] += 2; 
$areas['Ciências Exatas'] += 2; 

} 

if ($comunicacao == 'alta') { 

$areas['Ciências Sociais'] += 2; 
$areas['Gestão e Negócios'] += 2; 

} 

if ($criatividade == 'alta') { 

$areas['Artes e Comunicação'] += 2; 

} 

// Preferências 

if ($preferencia == 'pessoas') { 

$areas['Saúde'] += 2; 
$areas['Ciências Sociais'] += 2; 

} 

if ($preferencia == 'dados') { 

$areas['Tecnologia da Informação'] += 2; 

} 

if ($ambiente == 'hospital') { 

$areas['Saúde'] += 2; 

} 

// Ordenar por maior pontuação 

arsort($areas); 
// Top 3 áreas 

$topAreas = array_slice($areas, 0, 3, true); 

?> 

<!DOCTYPE html> 

<html lang="pt"> 
<head> 
<meta charset="UTF-8"> 
<title>Resultado da Orientação</title> 

<style> 

body { 
font-family: Arial, sans-serif; 
background: #f4f6f9; padding: 20px; 
} 

.container { 
max-width: 700px; 
background: #fff; 
padding: 25px; 
margin: auto; 
border-radius: 8px; 
box-shadow: 0 0 10px rgba(0,0,0,0.1); 
} 

h1 { 
color: #2c3e50; 
} 
.resultado { 
margin-top: 20px;
 } 

.area { 
background: #ecf0f1; 
padding: 10px; 
border-radius: 5px; 
margin-bottom: 10px; 
} 
.area strong { 
color: #2980b9; 
} 
.btn { 
display: inline-block; 
margin-top: 20px; 
padding: 10px 15px; 
background: #3498db; 
color: #fff; 
text-decoration: none; 
border-radius: 5px; 
} 
.btn:hover { 
background: #2980b9; 
} 
</style> 
</head> 

<body> 

<div class="container"> 
<h1>Resultado da Orientação Escolar</h1> 

<p> Olá <strong> <?php echo htmlspecialchars($nome); ?></strong>, <br> Com base nas suas respostas e perfil académico (<?php echo $classe; ?>), o sistema identificou maior afinidade com as seguintes áreas:  </p> 

<div class="resultado">

<?php foreach ($topAreas as $area => $pontos): ?> 

<div class="area"> 
<strong> <?php echo $area; ?> </strong> <br> Pontuação: <?php echo $pontos; ?> </div> <?php endforeach; ?> 
</div> 
<p> Recomendamos que explore cursos relacionados a estas áreas, converse com orientadores e pesquise instituições de ensino. </p> 

<a href="index.php" class="btn">Fazer novo teste</a>

</div> 

</body> 
</html>
