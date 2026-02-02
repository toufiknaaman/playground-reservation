

<?php  
include("../loginpage/connecttodb.php");



// gerer abonnement 

// acepter
$sql_abn = "SELECT * FROM abonnement";
$result_abn = mysqli_query($connect , $sql_abn);
if(isset($_POST['accepter'])){
    while($row_abn =mysqli_fetch_array($result_abn)){
        if(isset($_GET['chec'.$row_abn['id_abonnemnt']])){
            echo $row_abn['id_abonnemnt'];
            echo "test";
        }
    }

}
//rejeter
if(isset($_POST['rejeter'])){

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
            padding: 0;
            margin: 0;
            font-family: sans-serif;
        }
        body{
            background-color: #123;

        }
        td{
            text-align: center;
        }
        .conteiner ,.verification{
            background-color: #fff;
            margin: 10px;
            border-radius: 10px;
        }
        .verification{
            max-height: 50vh;
            overflow: auto;
        }
        table{
            width: 100%;
        }
        .tabledetaill{
            border-spacing: 0;
            padding: 10px;
        }
        .tabledetaill td{
            border: 1px solid grey;
            height: 8vh;
            border-radius: 2x;
        }
     
        .btn{
            padding: 10px;
        }
        .btnafficherdetaill{
            border: none;
            padding: 10px;
            background-color: black;
            border-radius: 23px;
            color: white;
            transition: .5s;
            cursor: pointer;

        }
        .btnafficherdetaill:hover{
            background-color: orange;
        }
        .btnselectionne{
            display: flex;
            justify-content: flex-end;
        }
        .btnselectionne button{
            padding: 10px;
            border: none;
            border-radius: 23px;
            background-color: black;
            cursor: pointer;
            color: #fff;
            width: 100px;
            transition: .5s;
            margin: 6px;
        }
        .btnselectionne button:hover{
            background-color: orange;
        }
       
    </style>
</head>
<body>
    <form method="post">
        <!-- start table de afficher detaill de abonnement -->
    <div class="verification">
        <table class="tabledetaill">
            <tr >
                <th>Client</th>
                <th>heure</th>
                <th>terrain</th>
                <th>dure de abonnement</th>
                <th>date de debut</th>
                <th>date de fin</th>
            </tr>
            <?php    
            if(isset($_POST['afficherdetaill'])){
                $sql = "SELECT * FROM abonnement";
                $result = mysqli_query($connect , $sql);
                while($row = mysqli_fetch_array($result)){
            
            ?>
            <tr>
                <td><?php echo $row['client']  ?></td>
                <td><?php echo $row['heure']  ?></td>
                <td><?php echo $row['terrain']  ?></td>
                <td><?php echo $row['plan_duration']  ?></td>
                <td><?php echo $row['srart_time']  ?></td>
                <td><?php echo $row['end_time']  ?></td>
            </tr>
            <?php }}  ?>
        
        </table>
        <div class="btn"><button type="submit" name="afficherdetaill" class="btnafficherdetaill">Afficher Detaill</button></div>
    </div>
    </form>
    <!-- end table de afficher detaill de abonnement -->

    <br><br>

    <!-- table de gerer les abonnement -->
    <form method="get">
    <div class="conteiner">
        <table>
            <tr>
                <th>Client</th>
                <th>Heure</th>
                <th>Terrain</th>
                <th>dure de abonnement</th>
                <th>selectionne</th>
            </tr>
            <?php 
            $sql2 = "SELECT * FROM abonnement WHERE l_etat='encoure'  ";
            $result2 = mysqli_query($connect , $sql2);
            while($row2 = mysqli_fetch_array($result2)){
            ?>
            <tr>
            <td><?php echo $row2['client']  ?></td>
                <td><?php echo $row2['heure']  ?></td>
                <td><?php echo $row2['terrain']  ?></td>
                <td><?php echo $row2['plan_duration']  ?></td>
                <td><input type="checkbox" name="chec<?= $row2['id_abonnemnt']?>"></td>
            </tr>
            <?php }  ?>
        </table>
        <div class="btnselectionne">
            <button type="submit" name="accepter"> Accepter</button>
            <button type="submit" name="rejeter"> Rejeter</button>
        </div>
    </div>
    </form>







</body>
</html>