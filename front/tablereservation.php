
<?php 
session_start();
include("../loginpage/connecttodb.php");

for($i=16 ; $i<=23;$i++){
    if(isset($_POST["mt1res{$i}"])){
        $datetime = date("Y-m-d H:i:s");
        $terrain="Al-matar Terrain 1";
        $_SESSION['terrain']= $terrain;
        $queryinsert="INSERT INTO reservation(date_reservation,l_etat_reservation,terrain) VALUES ('$datetime', 'encoure', '$terrain')";
        $excute_queryinsert=mysqli_query($connect,$queryinsert);
        if($excute_queryinsert){
            $reservationId = mysqli_insert_id($connect);
            $_SESSION['residmt1']=$reservationId;
            $_SESSION['heuremt1']=$i;
        }
        $get_etat_reservation="SELECT l_etat_reservation  FROM reservation where id_reservation=$reservationId ";
        $execute_get_etat_reservation=mysqli_query($connect ,$get_etat_reservation );
        $fetch_get_etat_reservation=mysqli_fetch_array($execute_get_etat_reservation);
        $request_reservation=1;
        
    }
    elseif(isset($_POST["mt2res{$i}"])){
        $datetime2 = date("Y-m-d H:i:s");
        $terrain2="Al-matar Terrain 2";
        $_SESSION['terrain']= $terrain2;
        $queryinsert2="INSERT INTO reservation(date_reservation,l_etat_reservation,terrain) VALUES ('$datetime2', 'encoure','$terrain2' )";
        $excute_queryinsert2=mysqli_query($connect,$queryinsert2);
        if($excute_queryinsert2){
            $reservationId = mysqli_insert_id($connect);
            $_SESSION['residmt2']=$reservationId;
            $_SESSION['heuremt2']=$i;
        }  
        $get_etat_reservation="SELECT l_etat_reservation  FROM reservation where id_reservation=$reservationId ";
        $execute_get_etat_reservation=mysqli_query($connect ,$get_etat_reservation );
        $fetch_get_etat_reservation=mysqli_fetch_array($execute_get_etat_reservation);
        $request_reservation=1;
    }
    elseif(isset($_POST["mt3res{$i}"])){
        $datetime3 = date("Y-m-d H:i:s");
        $terrain3="Al-matar Terrain 3";
        $_SESSION['terrain']= $terrain3;
        $queryinsert3="INSERT INTO reservation(date_reservation,l_etat_reservation,terrain) VALUES ('$datetime3', 'encoure','$terrain3' )";
        $excute_queryinsert3=mysqli_query($connect,$queryinsert3);
        if($excute_queryinsert3){
            $reservationId = mysqli_insert_id($connect);
            $_SESSION['residmt3']=$reservationId;
            $_SESSION['heuremt3']=$i;
        }  
        $get_etat_reservation="SELECT l_etat_reservation  FROM reservation where id_reservation=$reservationId ";
        $execute_get_etat_reservation=mysqli_query($connect ,$get_etat_reservation );
        $fetch_get_etat_reservation=mysqli_fetch_array($execute_get_etat_reservation);
        $request_reservation=1;
    }
    elseif(isset($_POST["mt4res{$i}"])){
        $datetime4 = date("Y-m-d H:i:s");
        $terrain4="Al-matar Terrain 4";
        $_SESSION['terrain']= $terrain4;
        $queryinsert4="INSERT INTO reservation(date_reservation,l_etat_reservation,terrain) VALUES ('$datetime4', 'encoure','$terrain4' )";
        $excute_queryinsert4=mysqli_query($connect,$queryinsert4);
        if($excute_queryinsert4){
            $reservationId = mysqli_insert_id($connect);
            $_SESSION['residmt4']=$reservationId;
            $_SESSION['heuremt4']=$i;
        }  
        $get_etat_reservation="SELECT l_etat_reservation  FROM reservation where id_reservation=$reservationId ";
        $execute_get_etat_reservation=mysqli_query($connect ,$get_etat_reservation );
        $fetch_get_etat_reservation=mysqli_fetch_array($execute_get_etat_reservation);
        $request_reservation=1;
    }
    elseif(isset($_POST["mh1res{$i}"])){
        $datetime5 = date("Y-m-d H:i:s");
        $terrain5="Al-Mahata Terrain 1";
        $_SESSION['terrain']= $terrain5;
        $queryinsert5="INSERT INTO reservation(date_reservation,l_etat_reservation,terrain) VALUES ('$datetime5', 'encoure' ,'$terrain5')";
        $excute_queryinsert5=mysqli_query($connect,$queryinsert5);
        if($excute_queryinsert5){
            $reservationId = mysqli_insert_id($connect);
            $_SESSION['residmh1']=$reservationId;
            $_SESSION['heuremh1']=$i;
        }  
        $get_etat_reservation="SELECT l_etat_reservation  FROM reservation where id_reservation=$reservationId ";
        $execute_get_etat_reservation=mysqli_query($connect ,$get_etat_reservation );
        $fetch_get_etat_reservation=mysqli_fetch_array($execute_get_etat_reservation);
        $request_reservation=1;
    }
    elseif(isset($_POST["mh2res{$i}"])){
        $datetime6 = date("Y-m-d H:i:s");
        $terrain6="Al-Mahata Terrain 2";
        $_SESSION['terrain']= $terrain6;
        $queryinsert6="INSERT INTO reservation(date_reservation,l_etat_reservation,terrain) VALUES ('$datetime6', 'encoure','$terrain6' )";
        $excute_queryinsert6=mysqli_query($connect,$queryinsert6);
        if($excute_queryinsert6){
            $reservationId = mysqli_insert_id($connect);
            $_SESSION['residmh2']=$reservationId;
            $_SESSION['heuremh2']=$i;
        }  
        $get_etat_reservation="SELECT l_etat_reservation  FROM reservation where id_reservation=$reservationId ";
        $execute_get_etat_reservation=mysqli_query($connect ,$get_etat_reservation );
        $fetch_get_etat_reservation=mysqli_fetch_array($execute_get_etat_reservation);
        $request_reservation=1;
    }
    elseif(isset($_POST["cr1res{$i}"])){
        $datetime7 = date("Y-m-d H:i:s");
        $terrain7="Corniche Terrain 1";
        $_SESSION['terrain']= $terrain7;
        $queryinsert7="INSERT INTO reservation(date_reservation,l_etat_reservation,terrain) VALUES ('$datetime7', 'encoure' ,'$terrain7')";
        $excute_queryinsert7=mysqli_query($connect,$queryinsert7);
        if($excute_queryinsert7){
            $reservationId = mysqli_insert_id($connect);
            $_SESSION['residcr1']=$reservationId;
            $_SESSION['heurecr1']=$i;
        }  
        $get_etat_reservation="SELECT l_etat_reservation  FROM reservation where id_reservation=$reservationId ";
        $execute_get_etat_reservation=mysqli_query($connect ,$get_etat_reservation );
        $fetch_get_etat_reservation=mysqli_fetch_array($execute_get_etat_reservation);
        $request_reservation=1;
    }
    elseif(isset($_POST["cr2res{$i}"])){
        $datetime8 = date("Y-m-d H:i:s");
        $terrain8="Corniche Terrain 2";
        $_SESSION['terrain']= $terrain8;
        $queryinsert8="INSERT INTO reservation(date_reservation,l_etat_reservation,terrain) VALUES ('$datetime8', 'encoure','$terrain8' )";
        $excute_queryinsert8=mysqli_query($connect,$queryinsert8);
        if($excute_queryinsert8){
            $reservationId = mysqli_insert_id($connect);
            $_SESSION['residcr2']=$reservationId;
            $_SESSION['heurecr2']=$i;
        }  
        $get_etat_reservation="SELECT l_etat_reservation  FROM reservation where id_reservation=$reservationId ";
        $execute_get_etat_reservation=mysqli_query($connect ,$get_etat_reservation );
        $fetch_get_etat_reservation=mysqli_fetch_array($execute_get_etat_reservation);
        $request_reservation=1;
    }
    elseif(isset($_POST["chb1res{$i}"])){
        $datetime9 = date("Y-m-d H:i:s");
        $terrain9="Chabiba Terrain 1";
        $_SESSION['terrain']= $terrain9;
        $queryinsert9="INSERT INTO reservation(date_reservation,l_etat_reservation,terrain) VALUES ('$datetime9', 'encoure' ,'$terrain9')";
        $excute_queryinsert9=mysqli_query($connect,$queryinsert9);
        if($excute_queryinsert9){
            $reservationId = mysqli_insert_id($connect);
            $_SESSION['residchb1']=$reservationId;
            $_SESSION['heurechb1']=$i;
        }  
        $get_etat_reservation="SELECT l_etat_reservation  FROM reservation where id_reservation=$reservationId ";
        $execute_get_etat_reservation=mysqli_query($connect ,$get_etat_reservation );
        $fetch_get_etat_reservation=mysqli_fetch_array($execute_get_etat_reservation);
        $request_reservation=1;
    }
    elseif(isset($_POST["chb2res{$i}"])){
        $datetime10 = date("Y-m-d H:i:s");
        $terrain10="Chabiba Terrain 2";
        $_SESSION['terrain']= $terrain10;
        $queryinsert10="INSERT INTO reservation(date_reservation,l_etat_reservation,terrain) VALUES ('$datetime10', 'encoure' ,'$terrain10')";
        $excute_queryinsert10=mysqli_query($connect,$queryinsert10);
        if($excute_queryinsert10){
            $reservationId = mysqli_insert_id($connect);
            $_SESSION['residchb2']=$reservationId;
            $_SESSION['heurechb2']=$i;
        } 
        $get_etat_reservation="SELECT l_etat_reservation  FROM reservation where id_reservation=$reservationId ";
        $execute_get_etat_reservation=mysqli_query($connect ,$get_etat_reservation );
        $fetch_get_etat_reservation=mysqli_fetch_array($execute_get_etat_reservation);
        $request_reservation=1; 
    }
    elseif(isset($_POST["chb3res{$i}"])){
        $datetime11 = date("Y-m-d H:i:s");
        $terrain11="Chabiba Terrain 3";
        $_SESSION['terrain']= $terrain11;
        $queryinsert11="INSERT INTO reservation(date_reservation,l_etat_reservation,terrain) VALUES ('$datetime11', 'encoure' ,'$terrain11')";
        $excute_queryinsert11=mysqli_query($connect,$queryinsert11);
        if($excute_queryinsert11){
            $reservationId = mysqli_insert_id($connect);
            $_SESSION['residchb3']=$reservationId;
            $_SESSION['heurechb3']=$i;
        }  
        $get_etat_reservation="SELECT l_etat_reservation  FROM reservation where id_reservation=$reservationId ";
        $execute_get_etat_reservation=mysqli_query($connect ,$get_etat_reservation );
        $fetch_get_etat_reservation=mysqli_fetch_array($execute_get_etat_reservation);
        $request_reservation=1;
    }
    elseif(isset($_POST["om1res{$i}"])){
        $datetime12 = date("Y-m-d H:i:s");
        $terrain12="Oulad Mimoun Terrain 1";
        $_SESSION['terrain']= $terrain12;
        $queryinsert12="INSERT INTO reservation(date_reservation,l_etat_reservation,terrain) VALUES ('$datetime12', 'encoure' ,'$terrain12')";
        $excute_queryinsert12=mysqli_query($connect,$queryinsert12);
        if($excute_queryinsert12){
            $reservationId = mysqli_insert_id($connect);
            $_SESSION['residom1']=$reservationId;
            $_SESSION['heureom1']=$i;
        }  
        $get_etat_reservation="SELECT l_etat_reservation  FROM reservation where id_reservation=$reservationId ";
        $execute_get_etat_reservation=mysqli_query($connect ,$get_etat_reservation );
        $fetch_get_etat_reservation=mysqli_fetch_array($execute_get_etat_reservation);
        $request_reservation=1;
    }
    elseif(isset($_POST["om2res{$i}"])){
        $datetime13 = date("Y-m-d H:i:s");
        $terrain13="Oulad Mimoun Terrain 2";
        $_SESSION['terrain']= $terrain13;
        $queryinsert13="INSERT INTO reservation(date_reservation,l_etat_reservation,terrain) VALUES ('$datetime13', 'encoure' ,'$terrain13')";
        $excute_queryinsert13=mysqli_query($connect,$queryinsert13);
        if($excute_queryinsert13){
            $reservationId = mysqli_insert_id($connect);
            $_SESSION['residom2']=$reservationId;
            $_SESSION['heureom2']=$i;
        }  
        $get_etat_reservation="SELECT l_etat_reservation  FROM reservation where id_reservation=$reservationId ";
        $execute_get_etat_reservation=mysqli_query($connect ,$get_etat_reservation );
        $fetch_get_etat_reservation=mysqli_fetch_array($execute_get_etat_reservation);
        $request_reservation=1;
    }





}










?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .parent, .card2{
            display: none;
        }
       
        table{
            margin-top: 10px;
            border-spacing: 0px;
            width: 100%;
        }
        td,th{
            border: 2px solid grey;
        }
        td{
            height: 17vh;
            text-align: center;
            font-size: 18px;
            
        }
        .dt{
            width: 200px;
        }
        input{
            background-color: orange;
            padding: 10px;
            border: none;
            border-radius: 10px;
            margin-left: 6px;
            width: 100px;
            margin: 10px;
            
        }
        input:hover{
            background-color: darkorange;
            cursor: pointer;
        }
    </style>
</head>
<body>
<form method="post">
        <center><h1>This is the schedule for this stadium</h1></center><br><br>
    <table>
        <tr>
            <th>time and jour </th>
            <th>16-17 </th>
            <th>17-18 </th>
            <th>18-19 </th>
            <th>19-20 </th>
            <th>20-21 </th>
            <th>21-22 </th>
            <th>22-23 </th>
            <th>23-00 </th>
        </tr>
        <?php if($_SESSION['mt1h16']  &&  $_SESSION['mt1h16']!="") {    ?>
        <tr>
            <td class="dt"><?php echo date('l jS \of F Y h:i:s A');  ?></td>
            <td><?php echo $_SESSION['mt1h16'] ;if($_SESSION['mt1h16'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt1res16\" > ";} ?></td>
            <td><?php echo $_SESSION['mt1h17'] ;if($_SESSION['mt1h17'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt1res17\"> ";} ?></td>
            <td><?php echo $_SESSION['mt1h18'] ;if($_SESSION['mt1h18'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt1res18\"> ";} ?></td>
            <td><?php echo $_SESSION['mt1h19'] ;if($_SESSION['mt1h19'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt1res19\"> ";} ?></td>
            <td><?php echo $_SESSION['mt1h20'] ;if($_SESSION['mt1h20'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt1res20\"> ";} ?></td>
            <td><?php echo $_SESSION['mt1h21'] ;if($_SESSION['mt1h21'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt1res21\"> ";} ?></td>
            <td><?php echo $_SESSION['mt1h22'] ;if($_SESSION['mt1h22'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt1res22\"> ";} ?></td>
            <td><?php echo $_SESSION['mt1h23'] ;if($_SESSION['mt1h23'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt1res23\"> ";} ?></td>
        </tr>
        <?php   };?>

        <?php if($_SESSION['mt2h16']  &&  $_SESSION['mt2h16']!=""  ) {    ?>
        <tr>
            <td class="dt"><?php echo date('l jS \of F Y h:i:s A');  ?></td>
            <td><?php echo $_SESSION['mt2h16'] ; if($_SESSION['mt2h16'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt2res16\"> ";} ?></td>
            <td><?php echo $_SESSION['mt2h17'] ;if($_SESSION['mt2h17'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt2res17\"> ";} ?></td>
            <td><?php echo $_SESSION['mt2h18'] ;if($_SESSION['mt2h18'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt2res18\"> ";} ?></td>
            <td><?php echo $_SESSION['mt2h19'] ;if($_SESSION['mt2h19'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt2res19\"> ";} ?></td>
            <td><?php echo $_SESSION['mt2h20'] ;if($_SESSION['mt2h20'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt2res20\"> ";} ?></td>
            <td><?php echo $_SESSION['mt2h21'] ;if($_SESSION['mt2h21'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt2res21\"> ";} ?></td>
            <td><?php echo $_SESSION['mt2h22'] ;if($_SESSION['mt2h22'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt2res22\"> ";} ?></td>
            <td><?php echo $_SESSION['mt2h23'] ;if($_SESSION['mt2h23'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt2res23\"> ";} ?></td>
        </tr>
        <?php   };?>

        <?php if($_SESSION['mt3h16']  &&  $_SESSION['mt3h16']!=""  ) {    ?>
        <tr>
            <td class="dt"><?php echo date('l jS \of F Y h:i:s A');  ?></td>
            <td><?php echo $_SESSION['mt3h16'] ; if($_SESSION['mt3h16'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt3res16\"> ";} ?></td>
            <td><?php echo $_SESSION['mt3h17'] ;if($_SESSION['mt3h17'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt3res17\"> ";} ?></td>
            <td><?php echo $_SESSION['mt3h18'] ;if($_SESSION['mt3h18'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt3res18\"> ";} ?></td>
            <td><?php echo $_SESSION['mt3h19'] ;if($_SESSION['mt3h19'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt3res19\"> ";} ?></td>
            <td><?php echo $_SESSION['mt3h20'] ;if($_SESSION['mt3h20'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt3res20\"> ";} ?></td>
            <td><?php echo $_SESSION['mt3h21'] ;if($_SESSION['mt3h21'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt3res21\"> ";} ?></td>
            <td><?php echo $_SESSION['mt3h22'] ;if($_SESSION['mt3h22'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt3res22\"> ";} ?></td>
            <td><?php echo $_SESSION['mt3h23'] ;if($_SESSION['mt3h23'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt3res23\"> ";} ?></td>
        </tr>
        <?php   };?>


        <?php if($_SESSION['mt4h16']  &&  $_SESSION['mt4h16']!="") {    ?>
        <tr>
            <td class="dt"><?php echo date('l jS \of F Y h:i:s A');  ?></td>
            <td><?php echo $_SESSION['mt4h16'] ; if($_SESSION['mt4h16'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt4res16\"> ";} ?></td>
            <td><?php echo $_SESSION['mt4h17'] ;if($_SESSION['mt4h17'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt4res17\"> ";} ?></td>
            <td><?php echo $_SESSION['mt4h18'] ;if($_SESSION['mt4h18'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt4res18\"> ";} ?></td>
            <td><?php echo $_SESSION['mt4h19'] ;if($_SESSION['mt4h19'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt4res19\"> ";} ?></td>
            <td><?php echo $_SESSION['mt4h20'] ;if($_SESSION['mt4h20'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt4res20\"> ";} ?></td>
            <td><?php echo $_SESSION['mt4h21'] ;if($_SESSION['mt4h21'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt4res21\"> ";} ?></td>
            <td><?php echo $_SESSION['mt4h22'] ;if($_SESSION['mt4h22'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt4res22\"> ";} ?></td>
            <td><?php echo $_SESSION['mt4h23'] ;if($_SESSION['mt4h23'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mt4res23\"> ";} ?></td>
        </tr>
        <?php   };?>


        <?php if($_SESSION['mh1h16']  &&  $_SESSION['mh1h16']!="" ) {    ?>
        <tr>
            <td class="dt"><?php echo date('l jS \of F Y h:i:s A');  ?></td>
            <td><?php echo $_SESSION['mh1h16'] ; if($_SESSION['mh1h16'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh1res16\"> ";} ?></td>
            <td><?php echo $_SESSION['mh1h17'] ;if($_SESSION['mh1h17'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh1res17\"> ";} ?></td>
            <td><?php echo $_SESSION['mh1h18'] ;if($_SESSION['mh1h18'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh1res18\"> ";} ?></td>
            <td><?php echo $_SESSION['mh1h19'] ;if($_SESSION['mh1h19'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh1res19\"> ";} ?></td>
            <td><?php echo $_SESSION['mh1h20'] ;if($_SESSION['mh1h20'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh1res20\"> ";} ?></td>
            <td><?php echo $_SESSION['mh1h21'] ;if($_SESSION['mh1h21'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh1res21\"> ";} ?></td>
            <td><?php echo $_SESSION['mh1h22'] ;if($_SESSION['mh1h22'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh1res22\"> ";} ?></td>
            <td><?php echo $_SESSION['mh1h23'] ;if($_SESSION['mh1h23'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh1res23\"> ";} ?></td>
        </tr>
        <?php   };?>

        <?php if($_SESSION['mh2h16']  &&  $_SESSION['mh2h16']!="" ) {    ?>
        <tr>
            <td class="dt"><?php echo date('l jS \of F Y h:i:s A');  ?></td>
            <td><?php echo $_SESSION['mh2h16'] ; if($_SESSION['mh2h16'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh2res16\"> ";} ?></td>
            <td><?php echo $_SESSION['mh2h17'] ;if($_SESSION['mh2h17'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh2res17\"> ";} ?></td>
            <td><?php echo $_SESSION['mh2h18'] ;if($_SESSION['mh2h18'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh2res18\"> ";} ?></td>
            <td><?php echo $_SESSION['mh2h19'] ;if($_SESSION['mh2h19'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh2res19\"> ";} ?></td>
            <td><?php echo $_SESSION['mh2h20'] ;if($_SESSION['mh2h20'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh2res20\"> ";} ?></td>
            <td><?php echo $_SESSION['mh2h21'] ;if($_SESSION['mh2h21'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh2res21\"> ";} ?></td>
            <td><?php echo $_SESSION['mh2h22'] ;if($_SESSION['mh2h22'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh2res22\"> ";} ?></td>
            <td><?php echo $_SESSION['mh2h23'] ;if($_SESSION['mh2h23'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"mh2res23\"> ";} ?></td>
        </tr>
        <?php   };?>


        <?php if($_SESSION['cr1h16']  &&  $_SESSION['cr1h16']!="" ) {    ?>
        <tr>
            <td class="dt"><?php echo date('l jS \of F Y h:i:s A');  ?></td>
            <td><?php echo $_SESSION['cr1h16'] ; if($_SESSION['cr1h16'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr1res16\"> ";} ?></td>
            <td><?php echo $_SESSION['cr1h17'] ;if($_SESSION['cr1h17'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr1res17\"> ";} ?></td>
            <td><?php echo $_SESSION['cr1h18'] ;if($_SESSION['cr1h18'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr1res18\"> ";} ?></td>
            <td><?php echo $_SESSION['cr1h19'] ;if($_SESSION['cr1h19'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr1res19\"> ";} ?></td>
            <td><?php echo $_SESSION['cr1h20'] ;if($_SESSION['cr1h20'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr1res20\"> ";} ?></td>
            <td><?php echo $_SESSION['cr1h21'] ;if($_SESSION['cr1h21'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr1res21\"> ";} ?></td>
            <td><?php echo $_SESSION['cr1h22'] ;if($_SESSION['cr1h22'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr1res22\"> ";} ?></td>
            <td><?php echo $_SESSION['cr1h23'] ;if($_SESSION['cr1h23'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr1res23\"> ";} ?></td>
        </tr>
        <?php   };?>

        <?php if($_SESSION['cr2h16']  &&  $_SESSION['cr2h16']!=""  ) {    ?>
        <tr>
            <td class="dt"><?php echo date('l jS \of F Y h:i:s A');  ?></td>
            <td><?php echo $_SESSION['cr2h16'] ; if($_SESSION['cr2h16'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr2res16\"> ";} ?></td>
            <td><?php echo $_SESSION['cr2h17'] ;if($_SESSION['cr2h17'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr2res17\"> ";} ?></td>
            <td><?php echo $_SESSION['cr2h18'] ;if($_SESSION['cr2h18'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr2res18\"> ";} ?></td>
            <td><?php echo $_SESSION['cr2h19'] ;if($_SESSION['cr2h19'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr2res19\"> ";} ?></td>
            <td><?php echo $_SESSION['cr2h20'] ;if($_SESSION['cr2h20'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr2res20\"> ";} ?></td>
            <td><?php echo $_SESSION['cr2h21'] ;if($_SESSION['cr2h21'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr2res21\"> ";} ?></td>
            <td><?php echo $_SESSION['cr2h22'] ;if($_SESSION['cr2h22'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr2res22\"> ";} ?></td>
            <td><?php echo $_SESSION['cr2h23'] ;if($_SESSION['cr2h23'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"cr2res23\"> ";} ?></td>
        </tr>
        <?php   };?>



        <?php if($_SESSION['chb1h16']  &&  $_SESSION['chb1h16']!=""  ) {    ?>
        <tr>
            <td class="dt"><?php echo date('l jS \of F Y h:i:s A');  ?></td>
            <td><?php echo $_SESSION['chb1h16'] ; if($_SESSION['chb1h16'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb1res16\"> ";} ?></td>
            <td><?php echo $_SESSION['chb1h17'] ;if($_SESSION['chb1h17'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb1res17\"> ";} ?></td>
            <td><?php echo $_SESSION['chb1h18'] ;if($_SESSION['chb1h18'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb1res18\"> ";} ?></td>
            <td><?php echo $_SESSION['chb1h19'] ;if($_SESSION['chb1h19'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb1res19\"> ";} ?></td>
            <td><?php echo $_SESSION['chb1h20'] ;if($_SESSION['chb1h20'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb1res20\"> ";} ?></td>
            <td><?php echo $_SESSION['chb1h21'] ;if($_SESSION['chb1h21'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb1res21\"> ";} ?></td>
            <td><?php echo $_SESSION['chb1h22'] ;if($_SESSION['chb1h22'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb1res22\"> ";} ?></td>
            <td><?php echo $_SESSION['chb1h23'] ;if($_SESSION['chb1h23'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb1res23\"> ";} ?></td>
        </tr>
        <?php   };?>


        <?php if($_SESSION['chb2h16']  &&  $_SESSION['chb2h16']!="" ) {    ?>
        <tr>
            <td class="dt"><?php echo date('l jS \of F Y h:i:s A');  ?></td>
            <td><?php echo $_SESSION['chb2h16'] ; if($_SESSION['chb2h16'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb2res16\"> ";} ?></td>
            <td><?php echo $_SESSION['chb2h17'] ;if($_SESSION['chb2h17'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb2res17\"> ";} ?></td>
            <td><?php echo $_SESSION['chb2h18'] ;if($_SESSION['chb2h18'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb2res18\"> ";} ?></td>
            <td><?php echo $_SESSION['chb2h19'] ;if($_SESSION['chb2h19'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb2res19\"> ";} ?></td>
            <td><?php echo $_SESSION['chb2h20'] ;if($_SESSION['chb2h20'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb2res20\"> ";} ?></td>
            <td><?php echo $_SESSION['chb2h21'] ;if($_SESSION['chb2h21'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb2res21\"> ";} ?></td>
            <td><?php echo $_SESSION['chb2h22'] ;if($_SESSION['chb2h22'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb2res22\"> ";} ?></td>
            <td><?php echo $_SESSION['chb2h23'] ;if($_SESSION['chb2h23'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb2res23\"> ";} ?></td>
        </tr>
        <?php   };?>


        <?php if($_SESSION['chb3h16']  &&  $_SESSION['chb3h16']!=""  ) {    ?>
        <tr>
            <td class="dt"><?php echo date('l jS \of F Y h:i:s A');  ?></td>
            <td><?php echo $_SESSION['chb3h16'] ; if($_SESSION['chb3h16'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb3res16\"> ";} ?></td>
            <td><?php echo $_SESSION['chb3h17'] ;if($_SESSION['chb3h17'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb3res17\"> ";} ?></td>
            <td><?php echo $_SESSION['chb3h18'] ;if($_SESSION['chb3h18'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb3res18\"> ";} ?></td>
            <td><?php echo $_SESSION['chb3h19'] ;if($_SESSION['chb3h19'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb3res19\"> ";} ?></td>
            <td><?php echo $_SESSION['chb3h20'] ;if($_SESSION['chb3h20'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb3res20\"> ";} ?></td>
            <td><?php echo $_SESSION['chb3h21'] ;if($_SESSION['chb3h21'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb3res21\"> ";} ?></td>
            <td><?php echo $_SESSION['chb3h22'] ;if($_SESSION['chb3h22'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb3res22\"> ";} ?></td>
            <td><?php echo $_SESSION['chb3h23'] ;if($_SESSION['chb3h23'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"chb3res23\"> ";} ?></td>
        </tr>
        <?php   };?>



        <?php if($_SESSION['om1h16']  &&  $_SESSION['om1h16']!="" ) {    ?>
        <tr>
            <td class="dt"><?php echo date('l jS \of F Y h:i:s A');  ?></td>
            <td><?php echo $_SESSION['om1h16'] ; if($_SESSION['om1h16'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om1res16\"> ";} ?></td>
            <td><?php echo $_SESSION['om1h17'] ;if($_SESSION['om1h17'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om1res17\"> ";} ?></td>
            <td><?php echo $_SESSION['om1h18'] ;if($_SESSION['om1h18'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om1res18\"> ";} ?></td>
            <td><?php echo $_SESSION['om1h19'] ;if($_SESSION['om1h19'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om1res19\"> ";} ?></td>
            <td><?php echo $_SESSION['om1h20'] ;if($_SESSION['om1h20'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om1res20\"> ";} ?></td>
            <td><?php echo $_SESSION['om1h21'] ;if($_SESSION['om1h21'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om1res21\"> ";} ?></td>
            <td><?php echo $_SESSION['om1h22'] ;if($_SESSION['om1h22'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om1res22\"> ";} ?></td>
            <td><?php echo $_SESSION['om1h23'] ;if($_SESSION['om1h23'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om1res23\"> ";} ?></td>
        </tr>
        <?php   };?>


        <?php if($_SESSION['om2h16']  &&  $_SESSION['om2h16']!=""  ) {    ?>
        <tr>
            <td class="dt"><?php echo date('l jS \of F Y h:i:s A');  ?></td>
            <td><?php echo $_SESSION['om2h16'] ; if($_SESSION['om2h16'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om2res16\"> ";} ?></td>
            <td><?php echo $_SESSION['om2h17'] ;if($_SESSION['om2h17'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om2res17\"> ";} ?></td>
            <td><?php echo $_SESSION['om2h18'] ;if($_SESSION['om2h18'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om2res18\"> ";} ?></td>
            <td><?php echo $_SESSION['om2h19'] ;if($_SESSION['om2h19'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om2res19\"> ";} ?></td>
            <td><?php echo $_SESSION['om2h20'] ;if($_SESSION['om2h20'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om2res20\"> ";} ?></td>
            <td><?php echo $_SESSION['om2h21'] ;if($_SESSION['om2h21'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om2res21\"> ";} ?></td>
            <td><?php echo $_SESSION['om2h22'] ;if($_SESSION['om2h22'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om2res22\"> ";} ?></td>
            <td><?php echo $_SESSION['om2h23'] ;if($_SESSION['om2h23'] == "available"){echo "<input type=\"submit\" value=\"Reserver\" name=\"om2res23\"> ";} ?></td>
        </tr>
        <?php   };?>


        </table>
        <br><br><br><br>
            <center>
                 <h2>
                    <?php  
                    if(@$request_reservation==1){
                        if($fetch_get_etat_reservation[0]=='encoure'){
                            echo "Votre demande de réservation a été envoyée.";
                        }
                        if($fetch_get_etat_reservation[0]=='accepter'){
                            echo "Votre réservation a été demandée avec succès.";
                        }
                        if($fetch_get_etat_reservation[0]=='rejeter'){
                            echo "Désolé, votre demande a été rejetée. Pour plus de détails, essayez de visiter le siège social.";
                        }
                    }
                    
                    ; ?>
                 </h2>   
            </center>







    </form>
    
</body>
</html>