<?php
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
    public static $avg_salary = 1600;
    public static $total = 0;

    public function __construct($_name,$_location,$tot_employees){
        $this->name = $_name;
        $this->location = $_location;
        $this->tot_employees = $tot_employees;
 
    }

    public function checkIfGreater($firstOption,$secondOption ){
        if ($firstOption > $secondOption){
            return true;
        } 
        return false;
        
    }
    public function checkEmployees($number = 0){
        if ($this->checkIfGreater($this->tot_employees, $number)){
            echo "L’ufficio $this->name con sede in $this->location ha ben $this->tot_employees dipendenti. \n";
        } else{
            echo "L'ufficio $this->name con sede in  $this->location non ha dipendenti. \n";
        }
    }
    public function calculateAnnualCosts($number){
        return $this->tot_employees * (self::$avg_salary * $number);
    }
    public function printCalculateAnnualCosts($month = 12){
        echo "$this->name\n";
        echo "Il costo annuale dell'ufficio $this->name è di " . $this->calculateAnnualCosts($month) . " euro \n";
    }
    public function calculateSumCosts($month){
        return self::$total += $this->calculateAnnualCosts($month);
    }
    public static function printCalculateSumCosts(){
        echo "L'insieme dei costi degli uffici equivale a " . self::$total .  " euro \n";
    }
};
   
 
$company1 = new Company("Aulab", "Italia", 50); 
$company2 = new Company("TechSide", "USA", 300);
$company3 = new Company("WebSolutions", "Germany", 75);
$company4 = new Company("InnovateX", "Japan", 200);
$company5 = new Company("NextGen", "France", 120);


$company1->checkEmployees();
$company1->calculateSumCosts(12);
$company1->printCalculateAnnualCosts(12);

$company2->checkEmployees();
$company2->calculateSumCosts(12);
$company2->printCalculateAnnualCosts(12);

$company3->checkEmployees();
$company3->calculateSumCosts(12);
$company3->printCalculateAnnualCosts(12);

$company4->checkEmployees();
$company4->calculateSumCosts(12);
$company4->printCalculateAnnualCosts(12);

$company5->checkEmployees();
$company5->calculateSumCosts(12);
$company5->printCalculateAnnualCosts(12);

Company::printCalculateSumCosts();