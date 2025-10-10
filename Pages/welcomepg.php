<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FitZone Fitness Center</title>
            <!-- css file connecter-->
            <link rel="stylesheet" href="style/CSS.css">
          <style>
       /* @import url('https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap');*/
       /* @import url('https://fonts.googleapis.com/css2?family=Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900&family=Rubik:ital,wght@0,300..900;1,300..900&display=swap');*/
        
        </style>
        <!--font awesome icon connector-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    </head>
<body>
    <!-------------sub head page--------------->
    <section class="subhead" >
        <nav>
        <a href="#" class="logo">
            <img src="../Image/Logo.png" alt="Fitness Center Logo">
        </a>
        <div class="navbar">
            <a href="Home.html">HOME</a>
            <a href="About.html">ABOUT US</a>
            <a href="Services.html">SERVICES</a>
            <a href="blog.html">BLOG</a>
            <a href="Gallery.html">GALLERY</a>
            <a href="contact.html">CONTACT</a>
            <a href="">|</a>
            <a href="sign-in.html">LOGOUT</a>
            <a href="">|</a>       
        </div>
        </nav>
        <h1>WELCOME 
            <?php

            session_start();
            // Check if the user is logged in
            if (isset($_SESSION['username'])) {
            // Display the username
            echo $_SESSION['username'];
            } else {
                echo "Guest";
            }
            ?>
            
            </h1>

            </section>
    <section class="explore" >
        <h1>Explore Our Programs</h1>
        
        <div class="Row">      
            
            <div class="explore-col">
                <img src="../Image/service1.jpg " alt="Training Picture">
                <h3>Personalized Training sessions</h3>          
                <p>With personalized training, you get a workout experience that’s 
                    both efficient and effective, designed specifically for you.</p>
                    <br><br>
            </div> 
            <div class="explore-col">
                <img src="../Image/service2.jpg " alt="Group Picture">
                <h3>Group Classes</h3>            
                <p>Group classes are Fun and motivating way to work out with others while following 
                    a structured routine led by a professional instructor.</p>
                    <br><br>
            </div>
            <div class="explore-col">
                <img src="../Image/service3.jpeg " alt="Meal Picture">
                <h3>Nutrition Counseling</h3>              
                <p>personalized nutrition plans can help align your diet 
                    with your workout routine, ensuring you're fueling your body 
                    to meet your fitness goals.</p>
                    <br><br>
            </div>
            <div class="explore-col">
                <img src="../Image/service4.jpg" alt="equipments Picture">
                <h3>Cardio</h3>                
                <p>Cardio trainingplays a crucial role in helping individuals 
                    achieve their fitness goals, whether it’s building strength or 
                    improving endurance.
                </p>
                    <br><br>
                    
            </div>
        </div>           
    </section>
    <section class="info1">
                <h1>REGISTER NOW FOR A PROGRAM!</h1>
                <a href="proRegpg.html" class="info1-btn">JOIN NOW</a> 
    </section>
    <section class="explore1">
        <div class="Row">
            <div class="explore-col1">
                <img src="../Image/service5.jpg" alt="Training Picture">
                <h3>Strength Training</h3>
                <p>With strength training, you get a workout experience that’s 
                    both efficient and effective, designed specifically for you.</p>
                    <br><br>
                    
            </div>
            <div class="explore-col1">
                <img src="../Image/service7.jpg" alt="Yoga Picture">
                <h3>Yoga</h3>
                <p>Yoga is Fun and motivating way to work out with others while following 
                    a structured routine led by a professional instructor.</p>
                    <br><br>
                    
            </div>
            <div class="explore-col1">
                <img src="../Image/service8.jpg" alt="Zumba Picture">
                <h3>Zumba</h3>
                <p>Zumba is a fun, high-energy workout combining dance and music.
                    Led by an instructor, it offers a structured routine that keeps you motivated and 
                    fit while enjoying the group atmosphere.</p>
                    <br><br>
                    
            </div>
        </div>
    </section>
    <!---------Footer-------------------------->
    <section class="end-page">
    <footer class="footer">
      <div class="container">
        <div class="row">
          <div class="footer-col">
            <h4>CUSTOMER SERVICE</h4>
            <ul>
              <li><a href="Contact.html">Contact us</a></li>
              <li><a href="Sign-in.html">Account Login</a></li>
             
            </ul>
          </div>
          <div class="footer-col">
            <h4>GET HELP</h4>
            <ul>
                <li><a href="contact.html#query-sec">FAQ</a></li>
                <li><a href="">Privacy Policy</a></li>
                <li><a href="">Payment Options</a></li>	   
            </ul>
        </div>
        <div class="footer-col">
            <h4>ABOUT</h4>
            <ul>
                <li><a href="About.html">About Us</a></li>
                <li><a href="">Rewards Program</a></li>
                
            </ul>
        </div>
        <div class="footer-col">
            <h4>OPEN HOURS</h4>
            <ul>
                <li class="d-flex"><span>Monday - Friday :</span><br>
                    <span> 7:00 - 21:00</span></li>     
                <li class="d-flex"><span>Saturday:</span><span> 7:00 - 19:00</span></li>
                <li class="d-flex"><span>Sunday:</span><span> 7:00 - 19:00</span></li>
            </ul>
            
        </div>
        <div class="footer-col">
          <h4>FOLLOW US ON</h4>
          <div class="social-links">
              <a href="#"><i class="fa-brands fa-facebook"></i></a>
              <a href="#"><i class="fa-brands fa-instagram"></i></a>
              <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
              <a href="#"><i class="fa-brands fa-twitter"></i></a>
              <a href="#"><i class="fa-brands fa-linkedin"></i></a> 
           </div>      
        </div>
      </div>
      <!-- Copyright Notice -->
      <div class="copyright">
        <a href=""> &copy; 2025, All rights reserved.</a>
        
      </div>
		</div>
    </footer>	
</section>
</body>
</html>