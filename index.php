<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kursu pieteikuma kalkulators</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
        require_once("data.php");
        require_once("functions.php");

        echo "<table>";
        echo "<tr>" . "<th>Kursa nosaukums</th>" . "<th>Kursa cena</th>" . "</tr>";
        foreach($kursi as $row){
            echo "<tr>";
            foreach($row as $cell){
                echo "<td>" . $cell . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
        echo "<p>" . "Piedāvato kursu skaits ir " . count($kursi) . "</p>" . "<br>";
    ?>
    <p>Pieteikums</p>
    <form action="htmlspecialchars($_SERVER['PHP_SELF']" method="post">
    <label for="vards">Vārds:</label>
    <input type="text" id="vards" name="vards"><br>

    <label for="epasts">E-pasts</label>
    <input type="email" id="epasts" name="epasts"><br>
<!--
    <div class="kursu izvele">
        <label for="html"><?php //echo $kursi["html"][0];?></label>
        <input type="radio" id="html" name="kurss"><br>
        <label for="css"><?php //echo $kursi["css"][0];?></label>
        <input type="radio" id="css" name="kurss"><br>
        <label for="php"><?php //echo $kursi["php"][0];?></label>
        <input type="radio" id="php" name="kurss"><br>
        <label for="git"><?php //echo $kursi["git"][0];?></label>
        <input type="radio" id="git" name="kurss"><br>
    </div> // pirmā kursu izvēles versija
-->
    <label for="kursi">Kursu izvele:</label>
    <select name="kursi" id="kursi">
    <?php foreach($kursi as $a): ?>
            <option value="<?php echo $a[0];?>">
                <?php echo $a[0];?>
            </option>
        <?php endforeach; ?>
    </select> 

    <label for="skaits">Studentu skaits</label>
    <input type="number" id="skaits" name="skaits" min="1" max="5"><br>

    <button type="sumbit" name="iesn">Iesniegt</button>
    </form>
    <?php
    parbaude($vards, $kurss, $skaits, $c);
    echo aprekins();
    ?>

</body>
</html>
