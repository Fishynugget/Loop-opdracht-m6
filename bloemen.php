<?php
class bloem {
    private $colour;
    private $type;
    private $length;
    public function __construct($colour, $type, $minlength, $maxlength)
   

     {
         $this->colour = $colour;
         $this->type = $type;
         $this->length = rand($minlength, $maxlength) . 'cm';
     }

     public function displayName()
     {
         return $this->colour . ' ' . $this->type. ' '. $this->length;
     }
}

$bloemen = [
    new bloem('rood', 'roos', 50, 60),
    new bloem('geel', 'paardenbloem', 10, 40),
    new bloem('paars', 'lavendel', 40, 60),
    new bloem('blauw', 'blauwe spinnen bloem', 75, 150),
    new bloem('rood', 'tulp', 30, 60),
];

 foreach ($bloemen as $bloem) {
  echo $bloem->displayName() . "\n";
 }
 ?>