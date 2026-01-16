<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exemplo de php</title>
</head>

<body>
    <h1>Exemplo php</h1>

    <?php //date_timezone indica o tempo dos fusos horarios//
       date_default_timezone_set("America/Fortaleza");
       echo "Hoje é dia " . date("d/M/Y");   //
       echo " e a hora atual é " . date("G:i:s");
    ?>
    <br>

    <h1>Variaveis e constantes</h1>

    <?php //$ = variavel , cont=contante//
       $nome="ketelen";
       $sobrenome="Leticia";
       const pais= "Brasil";


       echo "Ola! meu nome é $nome $sobrenome, e eu moro no " . pais;
    
    ?>


</body>

</html>