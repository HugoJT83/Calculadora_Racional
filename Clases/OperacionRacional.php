<?php


class OperacionRacional extends Operacion{

    public function __construct(string $cadena_op)
    {
        parent::__construct($cadena_op);
        $this->op1 = new Racional($this->op1);
        $this->op2 = new Racional($this->op2);
    }

    public function operar()
    {
        $resultado = match ($this->operador){

            '+' => $this->op1->sumar($this->op2),
            '-' => $this->op1->restar($this->op2),
            '*' => $this->op1->multiplicar($this->op2),
            ':' => $this->op1->dividir($this->op2),
        };

        if($resultado->reducirse()->getNum() == 0){

            return 0;
        }
        else if($resultado->reducirse()->getDen() == 0){

            return "No se puede dividir por 0";
        }
        else{
            return $resultado->reducirse();
        }
    }
}