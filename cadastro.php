<?php 
require __DIR__.'/vendor/autoload.php';
use Kreait\Firebase\Factory;

if(isset($_POST['codigo'])){
    $factory = (new Factory())->withDatabaseUri('https://bdglossarioams-default-r-b8e78-default-rtdb.firebaseio.com/');
    $database = $factory->createDatabase();
    $novaPalavra = [
        'Codigo' => $_POST['codigo'],
        'ingles' => $_POST['pingles'],
        'traducao' => $_POST['ptraducao']
    ];
    $database->getReference('Glossario/Termos/'.$_POST['codigo'])->set($novaPalavra);
    $msg = 'Palavra adicionada com sucesso!';
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cadastro - Glossário</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" type="text/css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1 class="titulo">Cadastro de palavras</h1>

    <form name="Cadastro" method="POST">
        <div class="navegacao">
            Código: <br><input type="text" name="codigo" id="codigo" value=""><br><br>
            Palavra em Inglês: <br><input type="text" name="pingles" id="pingles" value=""><br><br>
            Palavra em Português: <br><input type="text" name="ptraducao" id="ptraducao" value=""><br><br>

            <center>
                <input class="ancora" type="submit" value="Salvar">
                <a class="ancora" href="index.html">Voltar</a>
            </center>
        </div>
    </form>
</body>
</html>
