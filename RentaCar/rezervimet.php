<?php
include "header.php";
?>
<section class="list-entity container">
    <div class="image">
        <img src="img/car.jpg" alt="">
    </div>
    <table class="styled-table">
        <thead>
        <tr>
            <th>Emri dhe Mbiemri</th>
            <th>Automobili</th>
            <th>Data e marrjes</th>
            <th>Data e kthimit</th>
           
        </tr>
        </thead>
        <tbody>
            <?php
            require_once('functions.php'); 
            $rezervimet=merrRezervime();
            while($rezervime=mysqli_fetch_assoc($rezervimet)){
                $rid=$rezervime['rezervimiid'];
                echo "<tr class='active-row'>";
                echo "<td>". $rezervime['emrimbiemri'] . "</td>";
                echo "<td>". $rezervime['emri'] . "</td>";
                echo "<td>". $rezervime['dataemarrjes'] . "</td>";
                echo "<td>". $rezervime['dataekthimit'] . "</td>";
               
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
   
</section>
<?php
include "footer.php";
?>