<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tipos primitivos</title>
</head>

<body>
    <h1>Tipos primitivos</h1>

    <h2>tipo 1</h2>
    <?php 
       //0x = hexadecimal 0b = binario 0 = octal
       $num=010;
       echo "o valor da variavel é $num"
    ?>
    <h2>tipo 2</h2>
    <?php 
       $v="kete";
       var_dump($v);
    ?>
    <h2>tipo 3</h2>
    <?php 
       $num2=(int) 3e2;//3 x 10(2) //
       echo "o valor é $num2 ";
       var_dump($num2);
    
    ?>
    <h2>tipo 4</h2>
    <?php 
       $num3=(float) "950";
       var_dump($num3);
    ?>
</body>

</html>