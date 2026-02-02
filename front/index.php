
<?php  
session_start();
include("../loginpage/connecttodb.php");
if(!isset($_SESSION['name'])){
  header("location:../loginpage/deconexion.php");

}
?>
<?php
$selectedDate=date("Y-m-d");

if (isset($_POST['timing'])) {
    $selectedDate = $_POST['date'];
    $selectedTime = $_POST['time'];
    $clientName = $_SESSION['name'];
    


    
    $id_std=$_POST['idter'];

    $requete="SELECT name_stade FROM stade WHERE id_stade =$id_std ";

    $execute2 = mysqli_query($connect , $requete );
    $id_stade = mysqli_fetch_array($execute2)[0];

    $date=date("Y-m-d H:i:s");



    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "nador_sports";
  
    $connect = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($connect->connect_error) {
        die("Connection failed: " . $connect->connect_error);
    }

    $sql_check_availability = "SELECT * FROM reservation WHERE   terrain = '$id_stade'  AND heure = '$selectedTime'  AND date = '$selectedDate' ";
    $result_availability = $connect->query($sql_check_availability);

    // CHECKING
    if ($result_availability->num_rows > 0) {
        echo "<script>
                  alert('Stade data inserted successfully.');
              </script>";
    } else {
        // INSERTION
        $sql_stade_insert = "INSERT INTO reservation (date_reservation,terrain,Client,heure, date) VALUES ('$date' , '$id_stade' , '$clientName','$selectedTime', '$selectedDate')";
        if ($connect->query($sql_stade_insert) === TRUE) {
            echo "<script>alert('Stade data inserted successfully.');</script>";
        } else {
            echo "Error inserting data: " . $connect->error;
        }
    }
}



?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NadorFootball</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
  <?php   //   $query_heure = "SELECT * FROM reservation WHERE date = '$selectedDate' AND l_etat_reservation = 'accepter' AND terrain = '$id_stade'";
    // $excute3 = mysqli_query($connect, $query_heure);
    
    // if (!$excute3) {
    //     die("Query failed: " . mysqli_error($connect));
    // }
    
    // while ($row3 = mysqli_fetch_array($excute3)) {
    //     var_dump($row3);
    // }
    
     ?>

 <style>

     *{
      font-family: "Montserrat", sans-serif;
      padding: 0;
      margin: 0;
      }
      #logo{
        width: 110px;
        height: 90px;
        border-radius: 12px;
        cursor: pointer;
      }
      /* first page background*/
      .menu{
        background-image: url(../pictures/homeBack.jpg);
        background-size: cover; 
        height: 1000px;
        width: 100%; 
      }
      /*Navigation bar*/
      .navigation{
        display: flex;
        justify-content: space-around;
        align-items: center;
        padding-top: 5px;
        color: white;
      }
      .navigation a, label{
        text-decoration: none;
        color: azure;
        font-size: 22px;
      }      

      .navigation a:hover{
        color: #ff8000;
      }
      /* HEADERS */      

      .headers {
        padding-top: 7%;
        padding-left: 9%;
        color: azure;
      }
      #header4 {
        font-size: 30px;
      }
      #header1 {
        font-size: 57px;
        letter-spacing: 5px;
      }
      #sideImage{
       width: 900px;
       float: right;     
      }
      /*Button*/
      #logout{
      background-color: #df1815;
      border-radius: 16px;
      border-width: 0 0 4px;
      color: #FFFFFF;
      cursor: pointer;
      font-size: 15px;
      font-weight: 500;
      overflow: visible;
      padding: 13px 19px;
      text-align: center;
      text-transform: uppercase;
      transition: filter .2s;
      }
      #logout:hover{
      filter: brightness(1.5);      

      }
      .bookButton {
        padding: 1.3em 3em;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 2.5px;
        font-weight: 500;
        color: #000;
        background-color: #fff;
        border: none;
        border-radius: 45px;
        box-shadow: 0px 8px 15px #ff8000 ;
        transition: all 0.3s ease 0s;
        cursor: pointer;
        outline: none;
      }      

      .bookButton:hover {
        background-color: #ff8000 ;
        box-shadow: 0px 15px 20px #ff8000 ;
        color: #fff;
        transform: translateY(-7px);
      }      

      .bookButton:active {
        transform: translateY(-1px);
      }
      /*ALL SECTIONS HERE*/
      main{
        background-image: url(../pictures/NextBack.jpg);
        background-size: cover;
        height: 3000px;
        width: 100%; 
      }      

      /*About section*/      

      #aboutPic{
      width: 25%;
      }
      .align{
        display: flex;
        padding-top: 10%;
        justify-content: space-around;
      }
      .align p{
      font-size: 26px;
      line-height: 26px;
      margin: auto;
      max-width: 800px;
      }
      .align p span{
      color: #ff8000;
      font-size: 35px;
      font-weight: bold;
      }
      /* THE BOOKING SECTION*/      

      #book span{
        color: #ff8000;
      }
      #book h1{
        text-align: center;
        font-size: 35px;
        margin-top: 3%
      }
      /* CARDS */
      .cards {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        max-width: 1000px; /* Adjust the maximum width as needed */
        margin: 0 auto; /* Centers the card container */
        
      }      
      .card {
        width: calc(28% - 10px); /* Adjust the width and margin as needed */
        margin-bottom: 90px; /* Adds space between cards */
        box-sizing: border-box; /* Includes padding and border in the width calculation */
        padding: 0.8em;
        background: #f5f5f5;
        position: relative;
        overflow: visible;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
      }      

       .card-img img{
        background-color: #ffcaa6;
        height: 40%;
        width: 100%;
        border-radius: .5rem;
        transition: .3s ease;
       }
       .card-info {
        padding-top: 10%;
       }
       .card-footer {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 10px;
        border-top: 1px solid #ddd;
       }
       .card-footer .text-title{
         font-size: 0px;
       }
       
       /*Text*/
       .text-title {
        font-weight: 900;
        font-size: 1.2em;
        line-height: 1.5;
       }      

       .text-body {
        font-size: .9em;
        padding-bottom: 10px;
       }
       
       /*Button*/
       .card-button {
        border: 1px solid ;
        display: flex;
        padding: .3em;
        cursor: pointer;
        border-radius: 3px;
        transition: .3s ease-in-out;
       }
       
       /*Hover*/
       .card-img img:hover {
        transform: translateY(-25%);
        box-shadow: rgba(226, 196, 63, 0.25) 0px 13px 47px -5px, rgba(180, 71, 71, 0.3) 0px 8px 16px -8px;
       }
       
       .card-button:hover {
        border: 10px solid #ff8000;
        background-color: #ff8000;
       }      

       
      /*BOOK COURT*/    

      .book-court {
          display: none;
          justify-content: center;
          align-items: center;
          margin-left: 27%;
          position: fixed;
          background-color: #F2F3F4;
          top: 0;
          bottom: 0;
          left: 0;
          right: 0;
          z-index: -1;
          width: 700px;
          opacity: 1;
          border-radius: 1000px;
          animation-name: example;
          animation-duration: 3s;    
        }      
      
        .inner-court {
          width: 380px;
          padding-left: 15px 20px;
          margin: auto;
          text-align: center;
        }
        .inner-court label{
        color: #000;
      }
        .inner-court h2 {
          margin-bottom: 65px;
        }      

        .inner-court img {
          width: 150px;
        }      

        .book-court.open {
          z-index: 999;
          opacity: 1;
          display: flex;
        }      

        .mainPage.blurOn {
          background-color: #df1815;
          filter: blur(10px);
        }      

        .close {
          color: black;
          font-size: 40px;
          border-radius: 9px;
          border: 2px solid var(--zinc-800);
          cursor: pointer;
          position: absolute;
          top: 15px;
          right: 15px;
        }      

        .close:hover {
          transition: all 0.3s ease;
        }      

        /* TIME */      

        .list-size {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 0.60rem;
        margin-top: 0.45rem;
      }      

      .list-size .item-list {
        flex-basis: calc(27% - 1rem);
        list-style: none;
        text-align: center;
      }      
 
      .list-size .item-list-button {
        cursor: pointer;
        padding: 0.75rem;
        font-weight: bold;
        font-size: 1rem;
        color: var(--light);
        border: 2px solid black;
        border-radius: 0.25rem;
        transition: all 0.3s ease-in-out;
        width: 100%;
        box-sizing: border-box;

      }      

      .item-list-button:hover {
        background-color: #7ed321;
        color: white;
      }      

      input[type='radio'] { 
           transform: scale(1.5);   
       }
      .selected {
         background-color: #7ed321; 
              }
       #submitTime{
        background-color: #0F3571;
        color: white;
        border-radius: 6px;
        width: 200px;
        height: 60px;
        cursor: pointer;
        border: 1px solid;
       }
       #submitTime:hover{
         background:  #7ed321;;
         color: black;
       }

       .container{
	max-width: 1170px;
	margin:auto;
}
.row{
	display: flex;
	flex-wrap: wrap;
}
ul{
	list-style: none;
}
.footer{
	background-color: #24262b;
    padding: 70px 0;
}
.footer-col{
   width: 25%;
   padding: 0 15px;
}
.footer-col h4{
	font-size: 18px;
	color: #ffffff;
	text-transform: capitalize;
	margin-bottom: 35px;
	font-weight: 500;
	position: relative;
}
.footer-col h4::before{
	content: '';
	position: absolute;
	left:0;
	bottom: -10px;
	background-color: #e91e63;
	height: 2px;
	box-sizing: border-box;
	width: 50px;
}
.footer-col ul li:not(:last-child){
	margin-bottom: 10px;
}
.footer-col ul li a{
	font-size: 16px;
	text-transform: capitalize;
	color: #ffffff;
	text-decoration: none;
	font-weight: 300;
	color: #bbbbbb;
	display: block;
	transition: all 0.3s ease;
}
.footer-col ul li a:hover{
	color: #ffffff;
	padding-left: 8px;
}
.footer-col .social-links a{
	display: inline-block;
	height: 40px;
	width: 40px;
	background-color: rgba(255,255,255,0.2);
	margin:0 10px 10px 0;
	text-align: center;
	line-height: 40px;
	border-radius: 50%;
	color: #ffffff;
	transition: all 0.5s ease;
}
.footer-col .social-links a:hover{
	color: #24262b;
	background-color: #ffffff;
}

/*responsive*/
@media(max-width: 767px){
  .footer-col{
    width: 50%;
    margin-bottom: 30px;
}
}
@media(max-width: 574px){
  .footer-col{
    width: 100%;
}
}

</style>
<section id="mainPage" class="mainPage">

      <div class="menu">
          <div class="navigation">
              <img src="../pictures/logo.jpeg" id="logo" onclick=" ">
              <a href="#home">HOME</a>
              <a href="#about">ABOUT</a>
              <a href="#book">BOOK</a>
              <label > <?php {echo $_SESSION['name']; } ?></label>
              <form action="" method="post">
                <a href="../loginpage/deconexion.php" id="logout">Log out</a>
              </form>
              
          </div>
              <img id="sideImage" src="../pictures/soccer-player-celebrating-victory-Photoroom.png-Photoroom.png" alt="">
            <div class="headers">  
              <h4 id="header4">Have any match plan today?</h4><br><br>
              <h1 id="header1"><span style="color: #ff8000">Score</span> Big</h1><br>
              <h1 id="header1">Football Booking</h1><br><br><br><br> 
            <a href="#book">  <button class="bookButton" >Book now!</button></a>
          </div> 
      </div>
      <main>
    
    <section id="about">
        <div class="align">
          <img id="aboutPic" src="../pictures/homePic-removebg-preview.png" alt="">
          <p><span>Let's know more about us</span><br><br><br> Welcome to our football reservation website in Nador! We offer a seamless and user-friendly platform for reserving football pitches. With a wide selection of top-notch facilities, you can easily secure your preferred time slot. We provide various options, including grass and synthetic turf fields, to suit different playing styles and budgets. Our dedicated support team is available to assist you throughout the process. Join us today and embark on an unforgettable football experience in Nador!</p>
       </div>
    </section>

    <section id="book">
      <h1>Explore near by <span>Pitches</span> </h1>
      <br><br>
      <form action="index.php" method="post">
        <?php 
      $query =  "SELECT * FROM stade" ;
      $execute = mysqli_query($connect, $query);  
              ?>
      <div class="cards">
   
         <?php 
              while($row = mysqli_fetch_array($execute)){
          ?>
         <div class="card">
          <div class="card-img"><img src="../pictures/green-grass-cinematic-lighting-football-stadium.jpg" alt=""></div>
              <div class="card-info">
                <p class="text-title"> <?php echo $row["name_stade"] ?></p>
              <p class="text-body">Terrain 5 vs 5</p>
            </div>
          <div class="card-footer">
          <p>100DHS</p>
            <span class="text-title"><?php echo $row["name_stade"] ?> </span>
            <input type="button" name="redBack"  class="card-button openCourt" value="Book" onclick="getId(<?php echo $row['id_stade'] ?>)"> 
         
          </div></div>
        <?php } ?>
      </div>
      </form>
 
    </section>
</section>


            <!-- BOOK COURT -->
            <div class="book-court" id="book-court" >
               <div class="inner-court">
                 <h3>You selected :</h3>
                <form action="index.php" method="post" id="timeForm">
                   <h2 id="pitchName" style="color:#247BB8"></h2>
                     <input type="hidden" name="idter" id="pitchId" value="">
                       <label  for="date">Date :</label>
                        <input type="date" class="date2" name="date" id="date" value='<?php echo $selectedDate   ?>' required><br><br><br>
                           <label for="time" >Time :</label><br>

                              <div class="time">    
                                 <ul class="list-size">
                                    <?php  
                                    // if (isset($_POST['redBack'])) {
                                    // $query_hh="SELECT * FROM  reservation WHERE  l_etat_reservation='accepter'  AND date = '$selectedDate'  AND  terrain = '$id_stade' ";
                                    // $execute_hh = mysqli_query($connect , $query_hh );
                                    // $rowcount=mysqli_num_rows($execute_hh);
                                    
                                      // echo "hhhh";
                                      // while($row = mysqli_fetch_array($execute_hh)){
                                        $query2 = "SELECT * FROM horraire ";
                                        $horraire = mysqli_query($connect,$query2);
                                        while( $row2 = mysqli_fetch_array($horraire)){
                                  
                                    ?>
                                    
                              <li class="item-list item-list-button">
                                
                                <input name="time" onclick="changeBack(this)"  type="radio" readonly  value="<?php echo $row2["heure"] ?>"><?php echo $row2["heure"]?>
                              </li>
                            <?php 
                                  
                            }

                            ?>

                        </ul>
                                    </div><br>
                    <button type="submit" id="submitTime" name="timing">Submit</button>
                     
                </form>
                <button class="close" id="closeCourt" style ="font-size: 40px;">x</button>

              </div> 
            </div>
           
  </div>



  <footer class="footer">
  	 <div class="container">
  	 	<div class="row">
  	 		<div class="footer-col">
  	 			<h4>Company</h4>
  	 			<ul>
  	 				<li><a href="#about">about us</a></li>
  	 				<li><a href="#book">Our services</a></li>
  	 				<li><a href="#">privacy policy</a></li>
  	 				<li><a href="#">affiliate program</a></li>
  	 			</ul>
  	 		</div>

  	 		<div class="footer-col">
  	 			<h4>Contact</h4>
  	 			<ul>
  	 				<li><a href="#">Phone : 05 22 22 22 22</a></li>
  	 				<li><a href="#">NadorFootball@gmail.com</a></li>
  	 				<li><a href="#">shoes</a></li>
  	 				<li><a href="#">dress</a></li>
  	 			</ul>
  	 		</div>
  	 		<div class="footer-col">
  	 			<h4>Location</h4>
  	 			<ul>
  	 				<li><a href="#">Hay al matar, tribunal, Nador, Morocco</a></li>

  	 			</ul>

          
  	 		</div>
         <img src="../pictures/logo.jpeg" width="170" alt="" style="border-radius: 9px; cursor: pointer;" onclick="location.reload(true)">
  	 		</div>
  	 	</div>
  	 </div>
  </footer>


</main> 

<script >

  function getId(idTerrain){
    document.getElementById('pitchId').value = idTerrain;
  }

  function showTime(){
     document.getElementByClassName('item-list').style.display = "  ";
  }
const openBtns = document.querySelectorAll(".openCourt");
const closeBtn = document.getElementById("closeCourt");
const book = document.getElementById("book-court");
const main = document.getElementById("mainPage");
const pitchNameElement = document.getElementById("pitchName");

openBtns.forEach(openBtn => {
   openBtn.addEventListener("click", () => {
    const pitchName = openBtn.parentNode.querySelector(".text-title").innerText;
    pitchNameElement.innerText = pitchName;
    
    book.classList.add("open");
    main.classList.add("blurOn");

   });
});

closeBtn.addEventListener("click", () => {
    book.classList.remove("open");
    main.classList.remove("blurOn");
});

function changeBack(radio) {

            var listItem = radio.parentNode;

            var listItems = document.querySelectorAll('.item-list');
            listItems.forEach(function(item) {
                item.classList.remove('selected');
            });

            listItem.classList.add('selected');
        }

  document.getElementByClassName('date2').value = new Date().toDateInputValue();


</script>





</body>
</html>