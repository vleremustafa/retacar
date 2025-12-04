<?php
    include "header.php";
    include_once('functions.php');



?>

<section class="list-entity container">
    <div class="image">
        <img src="img/car9.jpg" alt="">
    </div>
    <?php
    if (isset($_SESSION['message'])) {
        echo "<div id='message'>" . $_SESSION['message'] . "</div>";
    }

    ?>

    <table class="styled-table">
        <thead>
            <tr>
                <th>Emri</th>
                <th>Pershkrimi</th>
                <th>Kostoja</th>
                <th>Modifiko</th>
                <th>Fshiej</th>
            </tr>
        </thead>
        <tbody>
       
            <?php
            
                    
                require_once('functions.php'); 
                $kategorit = merrKategorit();
               
               while ($kategoria = mysqli_fetch_assoc($kategorit)) {
                   $kategoriaid = $kategoria['kategoriaid'];
                   echo "<tr class='active-row'>";
                   echo "<td>" .  $kategoria['emri'] . "</td>";
                   echo "<td>" .  $kategoria['pershkrimi'] . "</td>";
                   echo "<td>" .  $kategoria['kostoja'] . "</td>";
                   echo "<td><a href='shto_modifiko_kategorin.php?kid={$kategoriaid}'>
                   <i class='fas fa-edit'></i></a></td>";
                   echo "<td><a href='fshiKategori.php?kid={$kategoriaid}' onclick='return confirm(\"A jeni i sigurt që doni ta fshini këtë kategori?\")'>
<i class='fa-regular fa-trash'></i></a></td>";

                   echo "</tr>";
                  
               }
                
            ?>
        </tbody>
    </table>
    <a href="shto_modifiko_kategorin.php" id="add_entity"><i class="add_entity fas fa-plus"></i> Shto Kategori</a>
</section>
<?php
    include "footer.php";
?>