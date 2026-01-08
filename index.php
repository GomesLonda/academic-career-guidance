<!DOCTYPE html> 
<html lang="pt"> 
<head> 
<meta charset="UTF-8"> 
<title>Orientação Escolar e Vocacional</title> 
<meta name="viewport" content="width=device-width, initial-scale=1.0"> 

<style> 

body { font-family: Arial, sans-serif; 
background: #f4f6f9; 
padding: 20px; 
} 

.container { 
max-width: 800px; 
background: #fff; 
padding: 25px; 
margin: auto; 
border-radius: 8px; 
box-shadow: 0 0 10px rgba(0,0,0,0.1); 
}
 
h2 { 
color: #2c3e50; 
border-bottom: 2px solid #3498db; 
padding-bottom: 5px; 
} 
.form-group { 
margin-bottom: 15px; 
} 

label { 
display: block; 
font-weight: bold; 
margin-bottom: 5px; 
} 

input[type="text"], input[type="number"], select { 
width: 100%; 
padding: 8px; 
border-radius: 5px; 
border: 1px solid #ccc; 
} 

.options label { 
font-weight: normal; 
display: block; 
margin: 5px 0; 
} 

button { 
background: #3498db; 
color: #fff; 
border: none; 
padding: 12px 20px; 
border-radius: 5px; 
font-size: 16px; 
cursor: pointer; 
} 

button:hover { 
background: #2980b9; 
} 

</style>

</head> 

<body> 
<div class="container"> 
<h1>Formulário de Orientação Escolar</h1>
<form action="processa.php" method="POST"> 

<!-- Dados Pessoais --> 
<h2>1. Dados do Estudante</h2> 

<div class="form-group"> 

<label>Nome Completo</label> 
<input type="text" name="nome" required> 

</div> 

<div class="form-group"> 

<label>Idade</label> 
<input type="number" name="idade" min="13" max="25" required> 

</div> 

<div class="form-group"> 

<label>Classe</label> 

<select name="classe" required> 
<option value="">Selecione</option> 
<option>10ª Classe</option> 
<option>11ª Classe</option> 
<option>12ª Classe</option> 
</select> 

</div> 

<!-- Interesses --> 

<h2>2. Interesses Pessoais</h2> 

<div class="options"> 
<label>
<input type="checkbox" name="interesses[]" value="matematica"> Gosto de matemática e números
</label> 

<label>
<input type="checkbox" name="interesses[]" value="tecnologia"> Gosto de tecnologia e computadores
</label> 

<label>
<input type="checkbox" name="interesses[]" value="saude"> Gosto de ajudar pessoas
</label> 

<label>
<input type="checkbox" name="interesses[]" value="criatividade"> Gosto de desenhar ou criar
</label> 

<label>
<input type="checkbox" name="interesses[]" value="lideranca"> Gosto de liderar e organizar
</label> 

<label>
<input type="checkbox" name="interesses[]" value="problemas"> Gosto de resolver problemas
</label> 

</div> <!-- Habilidades --> 

<h2>3. Habilidades</h2> 

<div class="form-group"> 

<label>
Comunicação
</label> 

<select name="comunicacao"> 
<option value="baixa">Baixa</option> 
<option value="media">Média</option> 
<option value="alta">Alta</option> 
</select> 
</div> 

<div class="form-group"> 

<label>
Raciocínio Lógico
</label> 

<select name="logica"> 
<option value="baixa">Baixa</option> 
<option value="media">Média</option>
 <option value="alta">Alta</option> 
</select>

 </div> 

<div class="form-group"> 
<label>
Criatividade
</label> 

<select name="criatividade"> 
<option value="baixa">Baixa</option> 
<option value="media">Média</option> 
<option value="alta">Alta</option> 
</select> 
</div> 

<!-- Preferências --> 
<h2>4. Preferências Profissionais</h2> 

<div class="form-group"> 

<label>Prefere trabalhar com:</label> 

<select name="preferencia_trabalho"> 
<option value="pessoas">Pessoas</option> 
<option value="dados">Dados</option> 
<option value="maquinas">Máquinas</option> 
<option value="arte">Arte</option> 
</select> 

</div> 

<div class="form-group"> 
<label>Ambiente de Trabalho Preferido</label> 
<select name="ambiente"> 
<option value="escritorio">Escritório</option> 
<option value="campo">Campo</option> 
<option value="hospital">Hospital</option> 
<option value="escola">Escola</option> 
</select> 
</div> 
<!-- Enviar --> 
<br> 
<button type="submit">Ver Resultado</button> 
</form> 
</div> 

</body> 
</html>
