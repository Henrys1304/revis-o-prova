<?php

$url = "https://fakestoreapi.com/users";

$resposta = file_get_contents($url);

$usuarios = json_decode($resposta, true);

?>

<!DOCTYPE html>
<html>
<head>
<title>Usuários</title>
</head>

<body>

<h1>Lista de Usuários</h1>

<a href="index.php">Ver produtos</a>

<hr>

<?php foreach($usuarios as $usuario){ ?>

<div style="border:1px solid #ccc; padding:10px; margin:10px;">

<h3>
<?php echo $usuario['name']['firstname']; ?>
<?php echo $usuario['name']['lastname']; ?>
</h3>

<p>Email: <?php echo $usuario['email']; ?></p>

<p>Cidade: <?php echo $usuario['address']['city']; ?></p>

</div>

<?php } ?>

</body>
</html>