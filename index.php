<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 6 Praktikum PWD 1</title>
</head>
<body>
    <h2>Soal 1 Looping 1-10 genap</h2>
    <?php
    for($i=1; $i<=10; $i++){
        if($i %2 == 0){
            echo "$i ";
        }
    }
    ?>

    <h2>Soal 2 Perkalian matrik </h2>
     <table border="1">
        <tr>
            <th>Bilangan</th>
            <?php
                for($j=1; $j<=10; $j++){
                    echo "<th style='background:limegreen;'>$j</th>";
                }
            ?>
        </tr>

            <?php
            for($j=1; $j<=10; $j++){
            echo "<tr>";
            echo "<th style='background:limegreen;'>$j</th>"; // header baris

            // Kolom isi
            for($k=1; $k<=10; $k++){
                $hasil = $j * $k;
                    if($hasil %2 == 0){
                        $warna = "aqua";
                    }else{
                        $warna = "yellow";
                    }
                echo "<td style='background-color:$warna;'>$hasil</td>";
            }

            echo "</tr>";
        }
        ?>

     </table>
</body>
</html>