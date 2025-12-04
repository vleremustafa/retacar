<?php
// session_start();
$dbconn;
dbConnection();
function dbConnection(){
    global $dbconn;
    $dbconn=mysqli_connect("localhost",'root','','rentacar');
    if(!$dbconn){
        die("Deshtoi lidhja me DB".mysqli_error($dbconn));
    }
}

/*===========Funksionet per kategorin==========*/
function merrKategorit(){
    global $dbconn;
    $sql="SELECT * FROM kategorit";
    return mysqli_query($dbconn,$sql); 
}

function merrKategoriId($kid){
    global $dbconn;
    $sql="SELECT * FROM kategorit WHERE kategoriaid=$kid";
    $res=mysqli_query($dbconn,$sql);
    return mysqli_fetch_assoc($res);
}

function shtoKategorin($emri,$pershkrimi,$kostoja){
    global $dbconn;
    $sql="INSERT INTO kategorit(emri,pershkrimi,kostoja) VALUES ('$emri','$pershkrimi','$kostoja')";
    $res=mysqli_query($dbconn,$sql);
    if($res){
        $_SESSION['message']="Kategoria u shtua me sukses";
        header('Location:kategorit.php');
    }else{
        die(mysqli_error($dbconn));
    }
}

function modifikoKategorin($kategoriaid,$emri,$pershkrimi,$kostoja){
    global $dbconn;
    $perdoruresi=2;
    $sql="UPDATE kategorit SET emri='$emri',pershkrimi='$pershkrimi',kostoja='$kostoja' WHERE kategoriaid=$kategoriaid";
    $res=mysqli_query($dbconn,$sql);
    if($res){
        $_SESSION['message']="Kategoria u modifiku me sukses";
        header("Location: kategorit.php");
    }else{
        die("Deshtoi modifikimi i kategoris" . mysqli_error($dbconn));
    }
}

function fshiKategorin($kategoriaid){
    global $dbconn;
    $sql = "DELETE FROM kategorit WHERE kategoriaid = $kategoriaid";
    $res = mysqli_query($dbconn, $sql);
    if($res){
        $_SESSION['message'] = "Kategoria u fshi me sukses";
        header("Location: kategorit.php");
    } else {
        die("Deshtoi fshirja e kategoris: " . mysqli_error($dbconn));
    }
}


/*Duhet te rregullohet edhe fshi kategorin */




/*===================Perdoruesit==============*/
function merrPerdoruesin() {
    global $dbconn;
    $sql="SELECT perdoruesiid,emri,mbiemri,email,telefoni FROM perdoruesit";
    return mysqli_query($dbconn,$sql);
}


function merrPerdoruesinId($pid){
    global $dbconn;
    $sql="SELECT perdoruesiid,emri,mbiemri,email,telefoni,role,fjalekalimi,nrpersonal FROM perdoruesit WHERE perdoruesiid=$pid";
    $res=mysqli_query($dbconn,$sql);
    return mysqli_fetch_assoc($res);
}

function shtoPerdoruesin($emri, $mbiemri, $email, $fjalekalimi, $telefoni, $nrpersonal, $role){
    global $dbconn;
    $sql="INSERT INTO perdoruesit(emri,mbiemri,email,fjalekalimi,telefoni,nrpersonal,role) VALUES";
    $sql.="('$emri', '$mbiemri', '$email', '$fjalekalimi', '$telefoni', '$nrpersonal', '$roli')";
    $res=mysqli_query($dbconn,$sql);
    if($res){
        $_SESSION['message']="Perdoruesi u shtua me sukses";
        header("Location:perdoruesi.php");
    }else{
        die("Deshtoi shtimi i perdoruesit".mysqli_error($dbconn));
    }
}

function modifikoPerdoruesin($perdoruesiid,$emri,$mbiemri,$roli,$nrpersonal,$telefoni,$email,$fjalekalimi){
    global $dbconn;
    $sql="UPDATE perdoruesit SET emri='$emri',mbiemri='$mbiemri', email='$email' ,";
    $sql.="fjalekalimi='$fjalekalimi', telefoni='$telefoni', nrpersonal='$nrpersonal'";
    $sql.=", role='$roli' WHERE perdoruesiid=$perdoruesiid ";
    $res=mysqli_query($dbconn,$sql);
    if($res){
        $_SESSION['message']="Perdoruesi u shtua me sukses";
        header("Location:perdoruesi.php");

    }else{
        die("Deshtoi modifikimi i perdoruesit" . mysqli_error($dbconn));
    }
}

function fshiPerdoruesin($perdoruesiid) {
    global $dbconn;
    $sql = "DELETE FROM perdoruesit WHERE perdoruesiid = $perdoruesiid";
    $res = mysqli_query($dbconn, $sql);

    if ($res) {
        $_SESSION['message'] = "Përdoruesi u fshi me sukses!";
    } else {
        $_SESSION['message'] = "Fshirja e përdoruesit dështoi: " . mysqli_error($dbconn);
    }

    // Redirect back to the users list
    header("Location: perdoruesit.php");
    exit();
}


/*===================Rezervimet======================*/
function merrRezervime(){
    global $dbconn;
    $sql="SELECT r.rezervimiid, a.emri, CONCAT(k.emri,' ',k.mbiemri) AS emrimbiemri, r.dataemarrjes, r.dataekthimit";
    $sql.=" FROM rezervimet r INNER JOIN automjetet a  ON a.automjetiid=r.automjetiid INNER JOIN klientet k ON r.klientiid=k.klientiid";
    $sql.=" ORDER BY r.rezervimiid DESC";
    return mysqli_query($dbconn,$sql);
}

function merrRezervimeId($rezervimiid){
    global $dbconn;
    $sql="SELECT r.rezervimiid,a.automjetiid, a.emri,k.klientiid, CONCAT(k.emri,' ',k.mbiemri) AS emrimbiemri, r.dataemarrjes, r.dataekthimit";
    $sql.=" FROM rezervimet r INNER JOIN automjetet a  ON a.automjetiid=r.automjetiid INNER JOIN klientet k ON r.klientiid=k.klientiid";
    $sql.=" WHERE rezervimiid=$rezervimiid";
    $res=mysqli_query($dbconn,$sql);
    return mysqli_fetch_assoc($res);
}

function shtoRezervim($klientiid,$automjetiid,$dataemarrjes,$dataekthimit){
    global $dbconn;
    $perdoruesiid=$_SESSION['user']['perdoruesiid'];
    $sql="INSERT INTO rezervimet(klientiid, automjetiid, perdoruesiid, dataemarrjes, dataekthimit) VALUES ";
    $sql.="('$klientiid', '$automjetiid', '$perdoruesiid', '$dataemarrjes', '$dataekthimit')";
    $res=mysqli_query($dbconn,$sql);
    if($res){
        $_SESSION['message']="Rezerimi u shtua me suksese";
        header("Location:rezervimi.php");

    }else{
        die("Deshtoi shtimi i rezervimit". mysqli_error($dbconn));
    }
}

function modifikoRezervim($rezervimiid,$klientiid,$automjetiid,$dataemarrjes,$dataekthimit){
    global $dbconn;
    $perdoruesiid=2;
    $sql="UPDATE rezervimet  SET klientiid='$klientiid', automjetiid='$automjetiid', perdoruesiid='$perdoruesiid',";
    $sql.=" dataemarrjes='$dataemarrjes', dataekthimit='$dataekthimit' WHERE rezervimiid=$rezervimiid ";
    $res=mysqli_query($dbconn,$sql);
    if($res){
        $_SESSION['message']="Rezervimi u modifiku me sukses";
        header("Location: rezervimet.php");
    }else{
        die("Deshtoi modifikimi i rezervimit" . mysqli_error($dbconn));
    }
}




function merrAutomjetet() {
    global $dbconn;  // Ensure the database connection is available
    $sql = "SELECT * FROM automjetet";  // Modify with the correct table name if necessary
    return mysqli_query($dbconn, $sql);  // Executes the SQL query and returns the result
}



?>
