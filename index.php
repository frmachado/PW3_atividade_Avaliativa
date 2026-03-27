<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRABALHO</title>
</head>
<body>
    <h1>Trabalho</h1>
    <p>Acesse <a href="get.php"> para ver o JSON</a></p>
    <form action="post.php" method="POST">
        <label>Titulo</label><br>
        <input type="text" id="titulo" name="titulo" require></input><br><br>   

        <label>Data</label><br>
        <input type="date" id="data" name="data" require></input> <br><br>

        <label>Local</label><br>
        <input type="text" id="local" name="local" require></input><br><br>   
        <button type="submit" >Salvar</button>
    </form>

</body>
</html>