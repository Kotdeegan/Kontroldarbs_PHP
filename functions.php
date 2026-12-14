<?php
    require_once("data.php");
// $vardsErr = $epastsErr = $kurssErr = $skaitsErr = $methodErr = "";
    if($_SERVER['REQUEST_METHOD'] === "POST"){
        /* if(empty(trim($_POST["vards"]))){
            echo "Nepieciešams vārds!";
        } else {$c=$c + 1;} */
        $vards = !empty(trim($_POST["vards"])) ?? "";
        $epasts = !empty(trim($_POST["epasts"])) ?? "";
        $kurss = !empty(trim($_POST["kurss"])) ?? "";
        $skaits = !empty(trim($_POST["skaits"])) ?? "";
    } else {
        echo "Nepareiza metode.";
    }

    $c = 1;
    function parbaude ($vards, $epasts, $kurss, $skaits, $c){
        global $kursi;
        if ($vards === ""){
            echo "Vārda laukam jābūt aizpildītam!";
            $c++;
        }

        if (!filter_var($epasts, FILTER_VALIDATE_EMAIL)){
            echo "Nepareizs e-pasta formāts!";
            $c++;
        }

        if (array_key_exists($kurss,$kursi) == false) {
            echo "Šīs kurss neeksistē!";
            $c++;
        }

        if(!(is_int($skaits) || $skaits < 1 || $skaits > 5)){
            echo "Nepareizs studentu skaits!";
            $c++;
        }
        return $c;
    }
    function aprekins($kursi){
        $atgr = 0;
        global $vards, $epasts, $kurss, $skaits, $c;
        if (parbaude ($vards, $epasts, $kurss, $skaits, $c) == 1){
            if ($skaits < 3){
                $mult = 0;
            } else { $mult = 0.1;}

        $starpsumma = $kursi[$kurss][1] * $skaits;
        $atlaide = $starpsumma * $mult;
        $cena = $starpsumma - $atlaide;
        $atgr = array($vards, $epasts, $kurss, $skaits, $starpsumma, $atlaide, $cena);
        return $atgr;
        } else {echo  parbaude ($vards, $epasts, $kurss, $skaits, $c); return $atgr;}
    }
?>