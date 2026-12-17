<?php
class bloem {
    private $colour;
    private $type;
    private $length;
    private $petals;
    private $fullygrown;
    public function __construct($colour, $type, $minlength, $maxlength, $petals, $fullygrown)
   

     {
         $this->colour = $colour;
         $this->type = $type;
         $this->length = rand($minlength, $maxlength) . 'cm';
         $this->petals = $petals;
         $this->fullygrown = $fullygrown;
     }

     public function displayName()
     {
         return $this->colour . ' ' . $this->type. ' ' . $this->length . ' ' . $this->petals . ' ' . $this->fullygrown;
     }
}

$bloemen = [
    new bloem('rood', 'roos', 50, 60, 7, true),
    new bloem('geel', 'paardenbloem', 10, 40, 23, false),
    new bloem('paars', 'lavendel', 40, 60, 30, false),
    new bloem('blauw', 'blauwe spinnen bloem', 75, 150, 20, true),
    new bloem('rood', 'tulp', 30, 60, 5, true)
];

 foreach ($bloemen as $bloem) {
  echo $bloem->displayName() . "\n";
 }
 ?>