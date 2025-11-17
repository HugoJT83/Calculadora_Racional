<?php

abstract class operacion{

    protected $op1;
    protected $op2;
    protected $operador;

    const REAL = 1;
    const RACIONAL = 2;
    const INVALIDA = -1;
    public function __construct(String $cadena_op)
    {
        $pos_op = $this->posicion_operador($cadena_op);
        $this->operador = $cadena_op[$pos_op];

        $this->op1 = substr($cadena_op, 0, $pos_op);
        $this->op2 = substr($cadena_op,$pos_op + 1);
    }
    public abstract function operar();

    private function posicion_operador(String $cadena){

        $operadores_validos = "+-*:/";
        for($i = 0; $i < strlen($operadores_validos); $i++){
            if($pos = strpos($cadena, $operadores_validos[$i])){
                return $pos;
            }
        }
    }

    public static function tipo_operacion(String $cadena){
        $real = "[0-9]+(\.[0-9]+)?";
        $racional = "((0)?|([1-9][0-9]*))\/[1-9]+";
        $entero = "[0-9]*";

        $operador_real = "[\+\-\*\/]";
        $operador_racional = "[\+\-\*\:]";


        $operacion_real = "#^$real$operador_real$real$#";

        $operacion_racional1 = "#^$racional$operador_racional$racional$#";
        $operacion_racional2 = "#^$entero$operador_racional$racional$#";
        $operacion_racional3 = "#^$racional$operador_racional$entero$#";

        if(preg_match($operacion_real, $cadena)){ //devuelve cuando es operacion real
            return self::REAL;
        }
        else if (preg_match($operacion_racional1, $cadena)){ //devuelve cuando es operacion racional
            return self::RACIONAL;
        }
        else if(preg_match($operacion_racional2, $cadena)){ //devuelve cuando es operacion racional tipo 2
            return self::RACIONAL;
        }
        else if(preg_match($operacion_racional3, $cadena)){ //devuelve cuando es operacion racional tipo 3
            return self::RACIONAL;
        }
        else{ //devuelve invalido

            return self::INVALIDA;
        }

    }
}