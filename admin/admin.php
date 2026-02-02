
<?php  
session_start();
include("../loginpage/connecttodb.php");

if($_SESSION["admin_name"] ==""){
  header("location:../loginadmin/loginadmin.php");
}
// $_SESSION['name'];
// $_SESSION['nameadmin']="Admin";


 
//  login site and log out 

if(isset($_POST['logout'])){
  header("location:../loginpage/deconexion.php");
}
// obtenir le nombre de terrain 
$get_nombre_terrain = "SELECT COUNT(*) FROM stade";
$result_nombre_terrain=mysqli_query($connect , $get_nombre_terrain);
$fetch_nombre_terrain=mysqli_fetch_array($result_nombre_terrain)[0];



// obtenir le nombre d'utilisateur
$get_nombre_utilisateur="SELECT COUNT(*) FROM signup";
$result_nombre_utilisateur=mysqli_query($connect , $get_nombre_utilisateur);
$fetch_get_nombre_utilisateur = mysqli_fetch_array($result_nombre_utilisateur)[0];

// obtenir nombre de reservation en tableau reservation
$get_nom_reservation="SELECT COUNT(*) FROM reservation where 	l_etat_reservation ='accepter'  ";
$result_nom_reservation=mysqli_query($connect , $get_nom_reservation);
$fetch_get_nom_reservation=mysqli_fetch_array($result_nom_reservation)[0];


$inp_id="";
$inp_stadename="";
$inp_location="";
$inp_capacite="";


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="jquery-3.7.1.js"></script>
    <link rel="stylesheet" href="stylead.css">
    <title>admin dashboard</title>
  
<style>
  .btnupdate , .btndelete{
    background-color: #223;
    padding: 5px;
    color: white;
    border-radius: 14px;
    transition: .4s;
  }
  .btnupdate:hover , .btndelete:hover{
    background-color: orange;
  }
</style>
</head>
<body>

    <div class="container">
       <form method="post">
          <div class="navbar">
              <ul>
                  <li class="admin-information">
                      <img class="img" src="../pictures/admin2.png" width="50px">
                      <h2><?php if($_SESSION["admin_name"]!=""){echo ucfirst($_SESSION["admin_name"] )  ; }    ?></h2>
                      <p>admin</p>
                  </li>
                  <li class="h">
                    <img width="40px" src="../pictures/dashboard.png" alt="logo">
                    <button type="button" onclick="hide(1)">dashboard</button>
                  </li>
                  <li class="h gestion">
                  <img width="40px" src="../pictures/stadium-xxl.png" alt="logo">
                    <a href="tableadmin.php">Gestion des Terrains</a>
                  </li>
                  <li class="addterains" >
                    <img width="40px" src="../pictures/plus.png" alt="logo">
                    <div class="dropdown">
                      <button type="button" onclick="myFunction()" class="dropbtn">Ajouter
                      <i class="fa fa-caret-down"></i>
                      </button>
                      <div id="myDropdown" class="dropdown-content">
                        <button type="button" onclick="hide(2)">  A/U/D Terrains</button>
                        <button type="button"  onclick="hide(3)">Ajouter Admins </button>
                      </div>
                    </div>
                   </li>
                  <li class="h upd">
                    <img width="40px" src="../pictures/abonnement.png" alt="logo">
                    <a href="  ">  Abonnement  </a> 
                  </li>
                  <li class="hlog upd">
                    <img width="40px" src="../pictures/enter.png" alt="logo">
                    <a  href="../front/index.php">Login site</a>
                  </li>
                  <li class="hout upd">
                    <img width="40px" src="../pictures/logout.png" alt="logo">
                    <a href="../loginadmin/logout.php">Log out</a>
                  </li>
              </ul>
          </div>
        </form> 
        <!-- start information des terrains -->
         <div id="prt" >
            <div class="header-dashboard"> 
                <div id="img-logo"> 
                  <img src="../pictures/dashboard-icon-style-free-vector.jpg" alt="logo"> 
                </div>
                <?php   
                $Query="SELECT * FROM reservation WHERE l_etat_reservation ='encoure' " ; 
                $Exec=mysqli_query($connect , $Query);
                $num_rows = mysqli_num_rows($Exec);
                ?>
                <div id="notification">
                  <a href="tableadmin.php"><img width="30px" src="../pictures/icons8-notification-50.png" alt="logo"> </a>
                  <?php  
                      echo "<span class='numrows'> $num_rows </span>" ; 
                    ?>
                </div>
                <div id="name-admin"> 
                  <div>
                    <img width="30px" src="../pictures/admin1.png" alt="">
                    <h3><?php if($_SESSION["admin_name"]!=""){echo ucfirst($_SESSION["admin_name"] )  ; }    ?></h3> 
                  </div>
                  <p>admin</p>
              </div> 
            </div>
            <div class="box">
              <div class="terain-inf">
                <center><img src="../pictures/terrain.jpg" alt="logo"></center>
                 <h3>Nombre de stades disponibles</h3>
                 <h3> est :  <?php echo $fetch_nombre_terrain ;  ?></h3>
              </div>
              <div class="utilisateur">
                <center><img  src="../pictures/icon-user.png" alt="logo"></center>
                  <h3>Le nombre total des utilisateurs   </h3>
                  <h3> est :<?php  echo $fetch_get_nombre_utilisateur;  ?></h3>     
              </div>
              <div class="gains">
                  <center><img  src="../pictures/icon-gains.png" alt="logo"></center>
                  <h3>Tous les Gains </h3>
                  <h3> est : <?php  echo $fetch_get_nom_reservation*100 . "DH ";   ?></h3>                    
              </div>
              <div class="reservation">
                  <center><img  src="../pictures/terrain-de-fo.png" alt="logo"></center>
                  <h3>Le nombre total de reservation</h3>
                  <h3> est :<?php echo $fetch_get_nom_reservation ;  ?></h3>                    
              </div>
            </div>
          </div>  
        <!-- end information des terrains -->


      <!--  start add terains -->
        <div id="addterains">
          <div class="aud">
            <div id="addform">
              <form method="post"class="form-terain"> 
                <input type="hidden" value="<?= $inp_id?>" name="id" id="hidden">
                <div class="box-terrain">
                  <label for="d1">Nom de stade : </label><br>
                  <input id="d1" type="text" name="nomstade" placeholder="write..." value="<?= $inp_stadename ;  ?>">
                </div>
                <div class="box-terrain">
                  <label for="d2">L'emplacement de ce stade : </label><br>
                  <input id="d2" type="text" name="stadelocation"  placeholder="write..." value="<?= $inp_location ;   ?>">
                </div >
                <?php if($inp_capacite!=""){ ?>
                <div class="box-terrain">
                  <label for="d3">Capacité de ce stade : </label><br>
                  <input id="d3" type="text" name="capacite" value="<?= $inp_capacite ; ?>">
                </div>
                <?php }else{    ?>
                <div class="box-terrain">
                  <label for="d3">Capacité de ce stade : </label><br>
                  <input id="d3" type="text" name="capacite" value="5 vs 5">
                </div>
                <?php }  ?>
                <div class="btn-terrains">
                    <input id="btnterrains" type="button" value="update" name="update" class="update" onclick="updatedata()">
                    <input id="btnterrains" type="button" value="Ajouter" name="ajouter" class="ajouter" onclick="ajouterdata()">
                </div>
              </form>
            </div>
            <div class="table">
              <form action="" method="get">
              <table>
                <tr>
                  <th>Id</th>
                  <th>nom de stade</th>
                  <th>L'emplacement de ce stade </th>
                  <th>La capacité de ce stade </th>
                  <th>Update</th>
                  <th>Delete</th>
                </tr>
                <tbody id="tbd">
                </tbody>
                 <!-- start de crud terrain  -->        
              <script>                  
                    $.post("crudterrain.php",{}, function(data){
                        $('#tbd').html(data)
                    })            
                    $.ajax(
                      
                    )     
              </script>            
              <!-- fin de crud terrain  -->
              </table>
              </form>
            </div>
        </div>
      </div>
      <!-- end add terains -->
      
      
      <!-- start ajouter admins -->
      <?php
      if(isset($_POST['ajouteradmins'])){
          if(isset($_POST['fname']) && isset($_POST['lname']) && isset($_POST['email']) && 
          isset($_POST['phone']) && isset($_POST['password']) && isset($_POST['type']))
          {
            $fname =htmlspecialchars(trim(strip_tags( addslashes( $_POST['fname']))));
            $lname =htmlspecialchars(trim(strip_tags( addslashes($_POST['lname']))));
            $email =htmlspecialchars(trim(strip_tags( addslashes( $_POST['email']))));
            $password =sha1( $_POST['password']);
            // verfie que l'email est deja existant dans la base de données 
            $query_verification=" SELECT * FROM signup where email = '$email' limit 1 ";
            $exec_query_verification=mysqli_query($connect,$con1);
            $row_query_verification=mysqli_fetch_array($exec_query_verification) ;
            if($row_query_verification == null ){
              $sql = "INSERT INTO admins(firstname , lastname , email , password) values ('$fname' , '$lname' , '$email' , '$password' )";
              $exec_sql = mysqli_query($connect , $sql);
              $check = "Ajouté avec succès";
          }else{
            $check = "Erreur d'inscription, cet email existe déjà.";
          }
      }
    }
      
      ?>
      <div id="addadmins">
        <div id="box-form">
            <form method="post">
              <div class="box-content">
                <label for="ad1">First Name : </label><br>
                <input id="ad1" type="text" name="fname" required>
              </div>
              <div class="box-content">
                <label for="ad2">Last Name : </label><br>
                <input id="ad2" type="text" name="lname" required>
              </div >
              <div class="box-content">
                <label for="ad3">Email : </label><br>
                <input id="ad3" type="email" name="email" required>
              </div>
              <div class="box-content">
                <label for="ad5">Password : </label><br>
                <input id="ad5" type="password" name="password" required>
              </div>
              <div class="btn-admin">
                <input id="btnadmin" type="submit" value="Ajouter" name="ajouteradmins">
              </div>
            </form>
          </div>
      </div>

      <!-- end ajpouter admins -->





    


    </div>



  <script>


    function get(value){
      scroll({
        top:0 ,
        behavior:"smooth"
      });
      $('.update').css('display' , 'block');
      $('.ajouter').css('display' , 'none');
      let id = value;
      // console.log(id);
      $.post('afficherdata.php' , {id:id} , function(data){
        console.log(data);
        var myarray = data.split(",");
        $('#hidden').val(myarray[1]);
        $('#d1').val(myarray[2]);
        $('#d2').val(myarray[3]);
        $('#d3').val(myarray[4]);
      })
    }
    // start function  update data  
    function updatedata(){
      let id =$('#hidden').val();
      let name_stade = $('#d1').val();
      let stade_location = $('#d2').val();
      let capacite = $('#d3').val();
      $.post('updatedata.php', {id : id , name_stade : name_stade , stade_location:stade_location , capacite:capacite} , function(data){
        let array = data.split(',');
        $('#d1').val(array[0]);
        $('#d2').val(array[1]);
        $('#d3').val(array[2]);
        $.post("crudterrain.php",{}, function(data){
          $('#tbd').html(data)
        })
        $('.update').css('display' , 'none');
        $('.ajouter').css('display' , 'block');
      })
      
    }

    // fin function update data

    //start function ajouter datat

    function ajouterdata(){
      let name_stade = $('#d1').val();
      let stade_location = $('#d2').val();
      let capacite = $('#d3').val();
      $.post('ajouterdata.php', {name_stade : name_stade , stade_location:stade_location , capacite:capacite} , function(data){
        console.log(data);
        let array = data.split(',');
        $('#d1').val(array[0]);
        $('#d2').val(array[1]);
        $('#d3').val(array[2]);
        $.post("crudterrain.php",{}, function(data){
          $('#tbd').html(data)
        })
      })

    }
    // fin function ajouter data
    
    // start function suprimer data
    function suprimerdata(value){
      let id = value ;
      $.post('suprimerdata.php' , {id:id} ,function(data){
        $.post("crudterrain.php",{}, function(data){
          $('#tbd').html(data)
        })
      })
    }

    // fin function suprimer data

  </script>

    <script>
      let information=document.getElementById("prt");
      let addterains=document.getElementById("addterains");
      let addadmins= document.getElementById('addadmins');
 
      function hide(id){
        if(id==1){
          information.style.display="block";
          addterains.style.display="none";
          addadmins.style.display= "none";
        }
        if(id==2){
          addterains.style.display="flex";
          information.style.display="none";
          addadmins.style.display= "none";
          document.getElementsByClassName('navbar')[0].style.height = "100%";
          
        }
        if(id==3){
          addadmins.style.display= "flex";
          information.style.display="none";
          addterains.style.display="none";
        }
      }
      // script dropdown 
      function myFunction() {
         document.getElementById("myDropdown").classList.toggle("show");

         for(let i = 0 ; i< 3 ; i++){
          if(i == 0){
            document.getElementsByClassName('upd')[0].classList.toggle("updatenav1");
            console.log()
          }else{
              document.getElementsByClassName('upd')[i].classList.toggle("updatenav");
          }
          
           
         }
       
      }


    </script>
</body>
</html>