<?php

$data = $_POST['data'];

$dataObj = new DateTime($data);

$mes = $dataObj->format('m');
$dia = $dataObj->format('d');

$dataFormatada = "$mes-$dia";

$xml = simplexml_load_file("signos.xml");

$resultado = null;

foreach($xml->signo as $signo){

    $inicio = (string)$signo->inicio;
    $fim = (string)$signo->fim;

    if($inicio > $fim){

        if($dataFormatada >= $inicio || $dataFormatada <= $fim){
            $resultado = $signo;
        }

    }else{

        if($dataFormatada >= $inicio && $dataFormatada <= $fim){
            $resultado = $signo;
        }

    }

}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<meta charset="UTF-8">
<title>Resultado</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h1>Seu Signo</h1>

<?php if($resultado){ ?>

<h2><?php echo $resultado->nome ?></h2>

<img src="<?php echo $resultado->imagem ?>" class="imagem-signo">

<p><?php echo $resultado->descricao ?></p>

<?php } else { ?>

<p>Signo não encontrado</p>

<?php } ?>

<button onclick="window.location.href='index.php'">Nova consulta</button>

</div>

</body>
</html>