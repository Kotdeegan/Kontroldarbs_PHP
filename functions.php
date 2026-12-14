<?php
    require_once("data.php");
// $vardsErr = $epastsErr = $kurssErr = $skaitsErr = $methodErr = "";
    if($_SERVER['REQUEST_METHOD'] === "POST"){
        if (isset($_POST["iesn"])){
        /* if(empty(trim($_POST["vards"]))){
            echo "Nepieciešams vārds!";
        } else {$c=$c + 1;} */
        $vards = !empty(trim($_POST["vards"])) ?? "";
        $epasts = !empty(trim($_POST["epasts"])) ?? "";
        $kurss = !empty(trim($_POST["kursi"])) ?? "";
        $skaits = !empty(trim($_POST["skaits"])) ?? "";
    } else {
        echo "Nepareiza metode.";
    }

    $c = 1;
    $errV = "";
    $errE ="";
    $errK="";
    $errS="";
    function parbaude ($vards, $kurss, $skaits, $c){
        global $kursi, $errV, $errE, $errK, $errS, $ke;
        if ($vards == ""){
            $errV = "Vārda laukam jābūt aizpildītam!";
            echo $errV;
            $c++;
        }

        if (!filter_var(trim($_POST["epasts"]), FILTER_VALIDATE_EMAIL)){
            $errE="Nepareizs e-pasta formāts!";
            echo $errE;
            $c++;
        }

        foreach($kursi as $k){
            if ($k[0] != $kurss){
                $errK= "Šīs kurss neeksistē!";
                echo $errK;
                $c++;}
                }


        if(!(is_int((int)$skaits) or $skaits < 1 or $skaits > 5)){
            $errS= "Nepareizs studentu skaits!";
            echo $errS;
            $c++;
        }
        return $c;
    }
        $skaits =($_POST["skaits"]);
    function aprekins(){
        global $kurss;
        if (isset($_POST["iesn"])){
        $atgr = array();
        global $vards, $epasts, $kurss, $skaits, $c, $kursi;
        if (parbaude ($vards, $kurss, $skaits, $c) == 1){
            if ($skaits < 3){
                $mult = 0;
            } else { $mult = 0.1;}

            if ($_POST["kursi"] == "HTML pamati"){
                $ke = 25.00;
            } elseif ($_POST["kursi"] == "CSS pamati") {
                $ke = 30.00;
            } elseif ($_POST["kursi"] == "PHP pamati"){
                $ke = 45.00;
            } elseif ($_POST["kursi"] == "Git un Github"){
                $ke = 20.00;
            } else {$ke = 0.00;} // cringe, but works.

            $starpsumma = $ke * (int) $skaits;
            $atlaide = $starpsumma * $mult;
            $cena = $starpsumma - $atlaide;
            $atgr = array($vards, $epasts, $kurss, $skaits, $starpsumma, $atlaide, $cena);
            foreach ($atgr as $a){
                echo "$a" . " ";
            }
        }
        }
    }}
?>