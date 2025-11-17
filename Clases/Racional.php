<?php

class Racional{

    //atributos

    private int $num;
    private int $den;

    //metodos
    public function __construct(int | string $num=1, int $den=1){

        if(is_string($num)){
            if(str_contains($num, "/")){
                $valores = explode("/", $num);
                $num = $valores[0];
                $den = $valores[1]??1;
            }
        }

            $this->num = $num;
            $this->den = $den;
    }

    public function __toString(){

        return "$this->num/$this->den";
    }

    public function sumar(Racional $r2):Racional{

        $num = ($this->num * $r2->den)+($this->den * $r2->num);
        $den = $this->den * $r2->den;

        return new Racional($num,$den);
    }

    public function restar(Racional $r2):Racional{

        $num = ($this->num * $r2->den)-($this->den * $r2->num);
        $den = $this->den * $r2->den;

        return new Racional($num,$den);
    }

    public function multiplicar(Racional $r2):Racional{

        $num = $this->num * $r2->num;
        $den = $this->den * $r2->den;

        return new Racional($num,$den);
    }

    public function dividir(Racional $r2):Racional{

        $num = $this->num * $r2->den;
        $den = $this->den * $r2->num;

        return new Racional($num,$den);
    }

    public function reducirse():Racional{

        $mcd = $this->mcd($this->num,$this->den);
        $num = $this->num/$mcd;
        $den = $this->den/$mcd;

        return new Racional($num,$den);
    }

    public function getNum():int{
        return $this->num;
    }

    public function getDen():int{
        return $this->den;
    }

    private function mcd(int $num, int $den):int{

        return $den==0?$num:$this->mcd($den,$num%$den);
    }
}

?>

