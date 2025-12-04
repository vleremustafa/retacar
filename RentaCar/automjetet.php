<?php
include 'header.php';

if (isset($_SESSION['message'])) {
    echo "<div id='message'>" . $_SESSION['message'] . "</div>";
}
?>
<section class="list-entity container">
    <div class="image">
        <img src="img/car8.jpg" alt="">
    </div>

    <div class="filter">
        <form action="">
            <input type="radio" name="filter" id="te_gjithe" checked>
            <label for="te_gjithe">Te gjith | </label>
            <input type="radio" name="filter">
            <label for="te_gjithe">Kategoria | </label>
            <input type="radio" name="filter">
            <label for="te_gjithe">Pershkrimi</label>
            <input type="submit" class="btn-filtro" value="Filtro">
        </form>
    </div>
    <table class="styled-table">
        <thead>
            <tr>
                <th>Emri</th>
                <th>Nr Regjistrimi</th>
                <th>Kategoria</th>
                <th>Pershkrimi</th>
            
            </tr>
        </thead>
        <tbody>
            <?php
            require_once('functions.php'); 

            // Fetching the car data
            $automjetet = merrAutomjetet();  // Assuming this function retrieves the car records.

            while ($automjeti = mysqli_fetch_assoc($automjetet)) {
                $automjetiid = $automjeti['automjetiid'];
                $kategoriaid = $automjeti['kategoriaid'];
                $emri = $automjeti['emri'];
                $nrregjistrimi = $automjeti['nrregjistrimi'];
                $pershkrimi = $automjeti['pershkrimi'];

                // Fetch category name based on kategoriaid
                $kategoria = merrKategoriId($kategoriaid); // Assuming this function fetches the category name
                $kategoriaEmri = $kategoria['emri']; // Name of the category

                echo "<tr class='active-row'>";
                echo "<td>" . $emri . "</td>";
                echo "<td>" . $nrregjistrimi . "</td>";
                echo "<td>" . $kategoriaEmri . "</td>";
                echo "<td>" . $pershkrimi . "</td>";
               
            }
            ?>
        </tbody>
    </table>

</section>

<?php
include "footer.php";
?>
