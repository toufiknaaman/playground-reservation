
<?php

include("../loginpage/connecttodb.php");


if(isset($_POST['id'])){
    $id =  $_POST['id'];
    $sql = "SELECT * FROM stade WHERE id_stade =$id " ;
    $result=mysqli_query($connect , $sql);
    $row=mysqli_fetch_assoc($result);
    $inp_id = $row['id_stade'] ;
    $inp_stadename = $row['name_stade'] ;
    $inp_location = $row['stade_location'] ;
    $inp_capacite = $row['Capacité'];
    $data = "," .$inp_id ."," . $inp_stadename."," .$inp_location."," .$inp_capacite;
    echo $data;
   
  
  
    
    
}


?>