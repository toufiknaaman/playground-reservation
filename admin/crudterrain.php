<?php 

include("../loginpage/connecttodb.php");

$terrain_inf = "SELECT * FROM stade";
$result=mysqli_query($connect , $terrain_inf);

// Get stadium information

while($row_inf = mysqli_fetch_array($result)){
    echo '<tr>';
        echo "<td>{$row_inf['id_stade']}</td>";
        echo "<td>{$row_inf['name_stade']}</td>";
        echo "<td>{$row_inf['stade_location']}</td>";
        echo "<td>{$row_inf['Capacité']}</td>";
        // echo "<td><button  type='button' class='btnupdate' data-id ='$row_inf[id_stade]' >Update</button></td>";
        echo "<td><button  type='button' class='btnupdate' value ='$row_inf[id_stade]' onclick='get(this.value)'>Update</button></td>";
        // echo "<td><a class=\"btnupdate\" onclick=\"get_data($row_inf[id_stade] )\" href=\"admin.php?idupdate= $row_inf[id_stade]&update\">update</a></td>";
        echo "<td><button type='button' class='btndelete' value='$row_inf[id_stade]' onclick= 'suprimerdata(this.value)'>Delete</button></td>";
        // echo "<td> <a class ='btnupdate' onclick='get_data($row_inf[id_stade])      "
    echo '</tr>';
}



?>