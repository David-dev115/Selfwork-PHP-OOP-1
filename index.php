
<?php

// Ondemand PHP
// Selfwork PHP OOP 1
// Crea una classe Company che abbia i seguenti attributi pubblici:
// name: nome dell’azienda;
// location: stato in cui e' ubicata la sede dell’azienda;
// tot_employees: numero di dipedenti assunti in quella sede (di default, 0);
// Crea 5 istanze di 5 aziende diverse
// Crea un metodo che permetta di stampare a terminale la seguente frase: “L’ufficio Aulab con sede in Italia ha ben 50 dipendenti“; se la sede non ha dipendendi, allora stampa: “L’ufficio Aulab con sede in Italia non ha dipendenti“;
// Implementa un nuovo metodo che, per ogni oggetto Company istanziati, calcoli la spesa annuale e la stampi per ogni oggetto.
// Implementa un nuovo metodo che e' in grado di calcolare l’insieme totale delle spese di tutte le aziende create.
// Implementa un metodo statico che permetta di stampare a terminale questo totale assoluto di tutte le aziende messe insieme.


class Company {

    public $name;
    public $location;
    public $tot_employees;

    public static $stipendio_fisso = 1000;

    public static $somma_spese = 0;

    public function __construct ($_name , $_location , $_tot_employees ) {

        $this->name = $_name;
        $this->location = $_location;
        $this->tot_employees = $_tot_employees;

    }

    public function presentati(){

        if ($this->tot_employees > 0 ) {
            echo "L'uffico $this->name con sede in $this->location ha $this->tot_employees dipendenti \n ";
        } else{
            echo "L'uffico $this->name con sede in $this->location non ha dipendenti \n ";
        }

    }

    public function spese_ann($mensilita) {

        return $this->tot_employees * (self::$stipendio_fisso * $mensilita);

    }

    public function print_spese_ann ($mensilita) {

        echo "L'azienda $this->name ha delle spese fisse annue pari a " .  $this->spese_ann($mensilita) . "€ \n";

    }
    

    public function calc_spese_totali ($mensilita) {

        return self::$somma_spese += $this->spese_ann($mensilita);
    }

    public static function print_somma_spese_tot () {
        echo "La somma delle spese delle gruppo aziendale è pari a " . self::$somma_spese . "€ \n";
    }


}

$aulab = new Company ('Aulab' , 'Italia' , 50);
$parkside = new Company ('Parkside' , 'Germania' , 10);
$apple = new Company ('Apple' , 'Usa' , 100);
$vodafone = new Company ('Vodafone' , 'Lussemburgo' , 80);
$chanel = new Company ('Chanel' , 'Francia' , 40);

$aulab->presentati();
// $aulab->spese_ann(12);
$aulab->print_spese_ann(12);
$parkside->print_spese_ann(12);

$aulab->calc_spese_totali(12);
$parkside->calc_spese_totali(12);
Company::print_somma_spese_tot();

// print_r($aulab);



