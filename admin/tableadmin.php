
<?php 
session_start();
include("../loginpage/connecttodb.php");
if($_SESSION["admin_name"] ==""){
    header("location:../loginadmin/loginadmin.php");
  }
//get stade 

$date=date("Y-m-d");
if(isset($_POST['date'])){
    // echo $_POST['date'];
    $date =$_POST['date'];
}



$Q="SELECT * FROM reservation " ; 
$E=mysqli_query($connect , $Q);

if(isset($_GET['Accepter'])){
    while($rows=mysqli_fetch_array($E)){
        if(isset($_GET['check'.$rows['id_reservation']]))
        {
            // update l'etat de rservation 'accepter'
            $update_etat="UPDATE reservation SET l_etat_reservation='accepter' WHERE id_reservation=".$rows['id_reservation'];
            $exec_update_etat = mysqli_query($connect , $update_etat);
            // date acceptation 
            $datetime = date("Y-m-d H:i:s");
            $update_date="UPDATE reservation SET date_acceptation='$datetime'  WHERE id_reservation=".$rows['id_reservation'] ;
            $exec_update=mysqli_query($connect , $update_date);


        }
    }
     header("location:tableadmin.php")  ; 
}

if(isset($_GET['Rejeter'])){
    while($rows=mysqli_fetch_array($E)){
        if(isset($_GET['check'.$rows['id_reservation']])){

              // update l'etat de rservation 'rejeter'
              $update_etat1="UPDATE reservation SET l_etat_reservation='rejeter' WHERE id_reservation=".$rows['id_reservation'];
              $exec_update_etat1 = mysqli_query($connect , $update_etat1);
            
               // date acceptation 
            $datetime1 = date("Y-m-d H:i:s");
            $update_date1="UPDATE reservation SET date_acceptation='$datetime1'  WHERE id_reservation=".$rows['id_reservation'] ;
            $exec_update1=mysqli_query($connect , $update_date1);



        }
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
        *{
            margin: 0;
            padding: 0;
        }
        input:hover{
            cursor: pointer;
        }
        table{
            margin-top: 30px;
            border-spacing: 0px;
            width: 98%;
        }
        td,th{
           border-bottom: solid 1px grey;
            max-width: 100px;
        }
        td{
            height: 3vh;
            text-align: center;
        }
        .dt{
            width: 240px;
        }
        .td{
            height: 5vh;
            
        }
        input{
            background-color: black;
            padding: 5px;
            border: none;
            border-radius: 10px;
            color: white;
            margin: 0px 5px;
        }
        .tt , .td{
            border: none; 
            border-bottom: 1px solid grey;
            padding-bottom: 1px;
            
        }
        .parent{
            display: flex;
            gap:10px;
        }
      
        img{
            border-radius: 50%;
            width: 40px;
        }
        .h {
            margin-top: 50px;
            margin-left: 10px;
        }
        .ligne2{
            height: 8vh;
            border-right: 1px solid ;
        }
        .date{
            width: 14.3%;
        }
        .date input{
            background-color: white;
            color: black;
            margin-bottom: 6px;

        }
        #verifie{
            width:180px;
            margin: 6px;
            padding: 10px;
            transition: .4s;
            border-radius: 7px;
            border-radius:25px ;
            text-transform: uppercase;
            font-weight: 600;


        }
        #verifie:hover{
            background-color: orange;
        }
        p{
            color: white;
        }
        .btn-acc-rej{
            margin-top: 7px;
            display: flex;
            justify-content: flex-end;
            padding: 10px;
        }
        .btn-acc-rej input{
            border-radius: 25px;
            transition: .5s;
            width: 140px;
            padding: 7px;
            text-transform: uppercase;
            font-weight: 600;

        }
        .btn-acc-rej input:hover{
            background-color: orange;
        }
        .right{
            width: 100%;
        }

        body{
            background-image: url(../pictures/html_table.jpg)  ;
            background-size: cover;

        }
        /*   style table */
        
        .table__header {
            width: 100%;
            height: 6%;
            background-color: #fff4;
            padding: 10px 0px 10px 0px;
            
            
        }
       

        table{
            background-color: #fff5;
            backdrop-filter: blur(7px);
            box-shadow: 0 .4rem .8rem #0005;
            border-radius: .8rem;
            width: 98%;
            margin: 6px;
            max-height: calc(89% - 1.6rem);
            background-color: #fffb;
            margin: .8rem auto;
            border-radius: .6rem;
            overflow: auto;
            overflow: overlay;
        }
        table::-webkit-scrollbar{
            width: 0.5rem;
            height: 0.5rem;
        }
        table::-webkit-scrollbar-thumb{
            border-radius: .5rem;
            background-color: #0004;
            visibility: hidden;
        }
        table:hover::-webkit-scrollbar-thumb{ 
            visibility: visible;
        }
        table, th, td {
            border-collapse: collapse;
            padding: 1rem;
            text-align: left;
        }
        .table_reservation , .table_de_gestion{
            background-color: #fff5;
            backdrop-filter: blur(7px);
            box-shadow: 0 .4rem .8rem #0005;
            border-radius: .8rem;
            width: 99%;
            margin: 6px;
            max-height: calc(89% - 1.6rem);
            background-color: #fffb;
            margin: .8rem auto;
            border-radius: .6rem;
            overflow: auto;
            overflow: overlay;
        }
        .select{
            background-color: #223;
            padding: 6px;
            border-radius: 25px;
            color:white;
            font-size: 14px;
            margin-left: -10px;

            


        }
     


       


    </style>
</head>
<body>
<div class="parent">
        <div class="right">
            <h2 class="table__header">Gestion des Terrains : </h2>
            <form method="post">
            <div class="table_reservation">
            <table>
                <tr>
                    <th>time and jour </th>
                    <?php  
                    $query_horaire="SELECT * FROM horraire";
                    $exec_query_heure=mysqli_query($connect , $query_horaire);
                    while($row_horraire = mysqli_fetch_array($exec_query_heure)){    ?>  
                    <th><?php  echo strtolower($row_horraire['heure'])  ;  ?></th>
                    <?php  }   ?>
                </tr>
                <tr>
                    <td class="ligne2 date">
                        <input type="date" name="date" value="<?php echo $date; ?>"><br>
                        <select name="terrain" class="select">
                            <?php   
                            $qq="SELECT * FROM stade";
                            $exec_qqq=mysqli_query($connect , $qq);
                            while($roow = mysqli_fetch_array($exec_qqq)){
                            ?>
                            <option  value="<?php echo $roow['name_stade'] ?>"><?php echo $roow['name_stade']; ?></option>
                            <?php }   ?>
                        </select>
                    </td>
                     <?php 
                    // get name terrain
                    if(isset($_POST['terrain'])){
                        $terrain_name=$_POST["terrain"];
                    } 
                        $query_heure1= "SELECT * FROM horraire";
                        $exex_heure1=mysqli_query($connect , $query_heure1);
                        while( $row_heure1=mysqli_fetch_array($exex_heure1)){ 
                    ?>
                    <td class="ligne2">
                    <?php
                    @
                    $query_heure= "SELECT * FROM reservation WHERE date='$date' AND l_etat_reservation ='accepter' AND terrain ='$terrain_name'  ";
                    $exex_heure=mysqli_query($connect , $query_heure);
                    // $fethc = mysqli_fetch_array($exex_heure); 
                    
                    while( $row_heure=mysqli_fetch_array($exex_heure)){  
                        ?>
                    <?php 
                    $test="";
                    if($row_heure['heure']==$row_heure1['id']){ 
                        $test=$row_heure['Client'] . "<img src=\"../pictures/verification.jpg\" >";}
                        ?> 
                        <?php echo $test; ?>
                    <?php } ?>
                    </td>

                    <?php   }   ?>

                </tr>
            </table>
                <div>
                    <input type="submit" value="verifie" name="verifie" id="verifie">
                </div> 
            </div>
            </form>  
            <br>
            <div class="table_de_gestion">
            <form method="get">
            <table>
                <tr>
                    <th class="tt">nom d'utilisateur </th>
                    <th class="tt">Heure de réservation</th>
                    <th class="tt">Date de réservation</th>
                    <th class="tt">Terrain </th>
                    <th class="tt"> Selectionné </th>
                </tr>

                <?php
                $Query="SELECT * FROM reservation WHERE l_etat_reservation ='encoure' " ; 
                $Exec=mysqli_query($connect , $Query);
                while($row=mysqli_fetch_array($Exec)){
                    ?> 
                <tr>
                    <td class="td"><?php echo $row['Client'];?></td>
                    <td class="td"><?php echo $row['heure'];?></td>
                    <td class="td"> <?php  echo $row['date'];    ?>  </td>
                    <td class="td"><?php echo $row['terrain']; ?></td>
                    <td class="td"> 
                        <input type="checkbox"  name="check<?php echo $row['id_reservation'] ?>" >
                    </td>
                </tr>
                <?php }    ?>
            
            </table>
      
            <div class="btn-acc-rej">
                <input type="submit" name="Accepter" value="Accepter">
                <input type="submit" name="Rejeter" value="Rejeter">
            </div>
            </form>
            </div>
        </div>
        
</div>
</body>
</html>