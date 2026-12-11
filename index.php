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

</body>
</html>
