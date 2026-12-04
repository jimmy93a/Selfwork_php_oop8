<?php

trait Calculator {


    public function sum($a, $b) {
      return $a + $b;
    }

    public function sub($a, $b) {
      return $a - $b;
    }

    public function mul($a, $b) {
      return $a * $b;
    }

    public function div($a, $b) {
      return $a / $b;
    }

    public function sqr($a){
      return sqrt($a);
    }

}

class Rettangolo {


public $base;
public $altezza;

use Calculator;

public function __construct($_base, $_altezza) {
    $this->base = $_base;
    $this->altezza = $_altezza;
  }

  public function area(){
    echo $this->mul($this->base, $this->altezza), "\n";
  }

public function perimetro(){
    echo $this->mul($this->sum($this->base, $this->altezza), 2), "\n";
}

public function diagonale(){
    echo $this->sqr($this->sum($this->mul($this->base, $this->base), $this->mul($this->altezza, $this->altezza))), "\n";
}

}

$rettangolo1 = new Rettangolo(5, 10);
$rettangolo1->area();
$rettangolo1->perimetro();
$rettangolo1->diagonale();