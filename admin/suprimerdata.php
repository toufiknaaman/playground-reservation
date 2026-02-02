
<?php
include("../loginpage/connecttodb.php");
if(isset($_POST['id'])){
    $id = $_POST['id'];
    $sql = "DELETE FROM stade WHERE id_stade=$id ";
    $result = mysqli_query($connect , $sql);
}

?>