<?php

// JODER HUGO QUE BIEN PROGRAMAS, PD: Flower Boy y GOBLIN son mis albums favs

$carga = fn($clase) => require("Clases/$clase.php");
spl_autoload_register($carga);
// Mi primer fork

if(isset($_POST['submit']) && $_POST['cadena_op'] !== "")
{
    $cadena = $_POST['cadena_op'];
    switch (Operacion::tipo_operacion($cadena)) {
        case Operacion::REAL:
            $op_real = new OperacionReal($cadena);
            $resultado = $op_real ->operar();
            break;

        case Operacion::RACIONAL:
            $op_racional = new OperacionRacional($cadena);
            $resultado = $op_racional ->operar();
            break;

        case Operacion::INVALIDA:
            $resultado = "La operación no es valida";
            break;
    }

}

?>

<html>
<head>
    <meta charset="UTF-8">
    <title>Calculadora</title>
    <link rel="stylesheet" type="text/css" href="Style/estilo.css" media="screen" />
</head>
<body>
<header>
    <h1>Calculadora Real / Racional</h1>
</header>
<aside>
    <fieldset id="ayuda">
        <legend>Reglas de uso de la calculadora</legend>
        <ul>
            <li>La calculadora se usa escribiendo la operación.</li>
            <li>La  operación será <strong>Operando_1 operación Operando_2</strong>.</li>
            <li>Cada operando puede ser número <i>positivo</i><strong> real  o racional.</strong></li>
            <li>Real p.e. <strong>5</strong> o <strong>5.12 </strong> Racional p.e <strong> 6/3 </strong>o<strong> 7/1</strong></li>
            <li>Los operadores reales permitidos son <strong><span class="destacado"> +  -  *  /</span></strong></li>
            <li>Los operadores racionales permitidos son <strong><span class="destacado"> +  -  *  :</span> </strong></li>
            <li>No se deben de dejar espacios en blanco entre operandos y operación</li>
            <li>Si un operando es real y el otro racional se considerará operación racional</label></li>
            <li>Ejemplos:
                <ul>
                    <li>(Real) <strong>5.1+4</strong></li>
                    <li>(Racional) <strong>5/1:2</strong></li>
                    <li>(Error) <strong>5.2+5/1</strong></li>
                    <li>(Error) <strong>52214+</strong></li>
                </ul>
            </li>
        </ul>
    </fieldset>
</aside>
<main>
    <fieldset>
        <legend>Establece la operación</legend>
        <form action="index.php" method="post">
            <label for="operacion">Operación</label>
            <input type="text" name="cadena_op" id="">
            <input type="submit" name="submit" value="Calcular">
        </form>
    </fieldset>

    <fieldset id=rtdo><legend>Resultado</legend>
        <label><?=$resultado??""?></label>
    </fieldset>
</main>

</body>
</html>

