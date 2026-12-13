<?php 
 class personne{
    protected $nom;
    protected $age;

    public function __construct($nom,$age){
        $this->nom = $nom;
        $this->age = $age;
    }
    
}
?>