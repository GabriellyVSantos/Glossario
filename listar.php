<?php 
require __DIR__.'/vendor/autoload.php';
use Kreait\Firebase\Factory;

$factory = (new Factory())->withDatabaseUri('https://glossario-9ae2c-default-rtdb.firebaseio.com/');
$database = $factory->createDatabase();
$palavra = $database->getReference('Glossario/Termos/')->getSnapshot();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lista de palavras - Glossário</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" type="text/css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1 class="titulo">Lista de palavras</h1>
    <br><br><br><br><br>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col">Inglês</th>
                <th scope="col">Português</th>
            </tr>
        </thead>

        <?php foreach ($palavra->getValue() as $palavra) : ?>
        <tbody>
            <tr>
                <td><?php echo $palavra['ingles'] ?></td>
                <td><?php echo $palavra['traducao'] ?></td>
            </tr>
        </tbody>
        <?php endforeach; ?>
    </table>
    
    <center>
        <a class="ancora" href="cadastro.php">Cadastro</a> <br><br><br>
        <a class="ancora" href="index.html">Voltar</a>
    </center>
</body>
</html>
