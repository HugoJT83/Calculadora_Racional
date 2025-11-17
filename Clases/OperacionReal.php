<?php


class operacionReal extends Operacion{

    public function __construct(string $cadena){
        parent::__construct($cadena);
        $this->op1 = (float) $this->op1;
        $this->op2 = (float) $this->op2;
    }
    public function operar()
    {
        $resultado = match ($this->operador){
            '+' => $this->op1 + $this->op2,
            '-' => $this->op1 - $this->op2,
            '*' => $this->op1 * $this->op2,
            '/' => $this->op1 / $this->op2
        };

        return $resultado;
    }
}