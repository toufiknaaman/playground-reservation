
<?php
include("../loginpage/connecttodb.php");

if(isset($_POST['name_stade']) && isset($_POST['stade_location']) && isset($_POST['capacite']) && isset($_POST['id'])){
    $id = $_POST['id'];
    $name_stade = $_POST['name_stade'];
    $stade_location = $_POST['stade_location'];
    $capacite = $_POST['capacite'];

    $sql ="UPDATE stade SET name_stade ='$name_stade' , stade_location ='$stade_location'   ,Capacité ='$capacite' WHERE id_stade=$id ";
    $result= mysqli_query($connect , $sql);

    $inp_stadename = "" ;
    $inp_location = "" ;
    $inp_capacite = '5 vs 5';
    $data = $inp_stadename . ',' . $inp_location. ',' .  $inp_capacite;
    echo $data ;
    
    
   
}


?>