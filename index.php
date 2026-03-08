<?php

$url = "https://fakestoreapi.com/products";

$resposta = file_get_contents($url);

$produtos = json_decode($resposta, true);

?>

<!DOCTYPE html>
<html>
<head>
<title>Produtos</title>
</head>

<body>

<h1>Lista de Produtos</h1>

<a href="usuarios.php">Ver usuários</a>

<hr>

<?php foreach($produtos as $produto){ ?>

<div style="border:1px solid #ccc; padding:10px; margin:10px; width:250px;">

<h3><?php echo $produto['title']; ?></h3>

<img src="<?php echo $produto['image']; ?>" width="100">

<p>Preço: $<?php echo $produto['price']; ?></p>

<a href="produto.php?id=<?php echo $produto['id']; ?>">
Ver detalhes
</a>

</div>

<?php } ?>

</body>
</html>