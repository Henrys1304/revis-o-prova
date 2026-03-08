<?php

$id = $_GET['id'];

$url = "https://fakestoreapi.com/products/$id";

$resposta = file_get_contents($url);

$produto = json_decode($resposta, true);

?>

<!DOCTYPE html>
<html>
<head>
<title>Detalhe do Produto</title>
</head>

<body>

<a href="index.php">Voltar</a>

<h1><?php echo $produto['title']; ?></h1>

<img src="<?php echo $produto['image']; ?>" width="200">

<p><strong>Preço:</strong> $<?php echo $produto['price']; ?></p>

<p><strong>Categoria:</strong> <?php echo $produto['category']; ?></p>

<p><?php echo $produto['description']; ?></p>

</body>
</html>