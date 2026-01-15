<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<form id="form1" name="form1" method="post" action="">
<p class="style2">Operações Aritméticas » Soma</p>
<p class="style1">

Operando 1
<input name="op1" type="text" id="op1" size="4" maxlength="4" />

Operando 2
<input name="op2" type="text" id="op2" size="4" maxlength="4" />

<input type="submit" name="botao" id="botao" value="Somar" />

</p>
</form>
    <?php
    $s=0;
    if($_POST['botao']){
        $s = $_POST['op1'] + $_POST['op2'];
    echo "Soma = ".$s;
    }
    
    ?>
</body>
</html>