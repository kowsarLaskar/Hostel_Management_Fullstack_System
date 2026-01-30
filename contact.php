<?php
 require 'includes/config.inc.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>HMS | Contact</title>
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="utf-8">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="web_home/css_home/bootstrap.css"> 
    <link rel="stylesheet" href="web_home/css_home/style.css" type="text/css" media="all" /> 
    <link rel="stylesheet" href="web_home/css_home/fontawesome-all.css"> 
    
    <link href="//fonts.googleapis.com/css?family=Poiret+One&amp;subset=cyrillic,latin-ext" rel="stylesheet">
    
    <style>
        /* FIX: Ensure banner has height and spacing so content doesn't overlap navbar */
        .inner-page-banner {
            min-height: auto !important;
            height: auto !important;
            padding-bottom: 20px;
        }

        /* Modern Form Styling */
        .contact-form-input {
            border-radius: 5px;
            padding: 12px;
            border: 1px solid #ced4da;
            margin-bottom: 20px;
            width: 100%;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
            background-color: #fff;
        }
        .contact-form-input:focus {
            border-color: #86b7fe;
            outline: 0;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        textarea.contact-form-input {
            min-height: 150px;
            resize: vertical;
        }
        .btn-submit {
            background-color: #0d6efd;
            color: white;
            padding: 12px 40px;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            transition: background 0.3s;
            width: 100%;
        }
        .btn-submit:hover {
            background-color: #0b5ed7;
        }
        
        /* Spacing Fix for the Contact Section */
        .contact-section-wrapper {
            margin-top: 80px; /* Pushes the section down below navbar */
        }
    </style>
</head>

<body>

<div class="inner-page-banner" id="home">      
  <header>
    <div class="container agile-banner_nav">
      <nav class="navbar navbar-expand-lg navbar-light bg-light">
        
        <h1><a class="navbar-brand" href="home.php">NITC <span class="display"></span></a></h1>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="navbarSupportedContent">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item">
              <a class="nav-link" href="home.php">Home <span class="sr-only">(current)</span></a>
            </li>
            
            <li class="nav-item">
              <a class="nav-link" href="services.php">Hostels</a>
            </li>
            <li class="nav-item active">
              <a class="nav-link" href="contact.php">Contact</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="message_user.php">Message Received</a>
          </li>
            <li class="dropdown nav-item">
            <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown"><?php echo $_SESSION['roll']; ?>
              <b class="caret"></b>
            </a>
            <ul class="dropdown-menu agile_short_dropdown">
              <li>
                <a href="profile.php">My Profile</a>
              </li>
              <li>
                <a href="includes/logout.inc.php">Logout</a>
              </li>
            </ul>
          </li>
          </ul>
        </div>
        
      </nav>
    </div>
  </header>
  </div>
<section class="contact py-5 contact-section-wrapper">
  <div class="container">
    <h2 class="heading text-capitalize mb-sm-5 mb-4 text-center"> Contact Us </h2>
      <div class="mail_grid_w3l">
        <form action="contact.php" method="post">
          <div class="row">
            
            <div class="col-md-6 contact_left_grid">
              
              <div class="mb-3">
                <label class="form-label text-muted small">Hostel Name</label>
                <input type="text" name="hostel_name" class="contact-form-input" placeholder="Enter Hostel Name" required="">
              </div>
              
              <div class="mb-3">
                <label class="form-label text-muted small">Your Name</label>
                <input type="text" name="name" class="contact-form-input" placeholder="Name" value="<?php echo $_SESSION['fname']." ".$_SESSION['lname']; ?>" required="">
              </div>
              
              <div class="mb-3">
                <label class="form-label text-muted small">Roll Number</label>
                <input type="text" name="rol_no" class="contact-form-input" placeholder="Roll Number" value="<?php echo $_SESSION['roll']; ?>" required="">
              </div>
              
              <div class="mb-3">
                 <label class="form-label text-muted small">Subject</label>
                <input type="text" name="subject" class="contact-form-input" placeholder="Subject" required="">
              </div>

            </div>
            
            <div class="col-md-6 contact_left_grid">
              <div class="mb-4">
                 <label class="form-label text-muted small">Message</label>
                <textarea name="message" class="contact-form-input" placeholder="Write your message here..." required=""></textarea>
              </div>
              
              <div class="d-grid">
                  <input type="submit" name="submit" value="Send Message" class="btn-submit">
              </div>
            </div>

          </div>
        </form>
      </div>
    
  </div>
</section>
<footer class="py-5">
  <div class="container py-md-5">
    <div class="footer-logo mb-5 text-center">
      <a class="navbar-brand" href="http://www.nitc.ac.in/" target="_blank">NIT <span class="display"> CALICUT</span></a>
    </div>
    <div class="footer-grid">
      <div class="list-footer">
        <ul class="footer-nav text-center">
          <li>
            <a href="home.php">Home</a>
          </li>
          <li>
            <a href="services.php">Hostels</a>
          </li>
          <li>
            <a href="contact.php">Contact</a>
          </li>
          <li>
            <a href="profile.php">Profile</a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</footer>
<script type="text/javascript" src="web_home/js/jquery-2.2.3.min.js"></script>
  <script type="text/javascript" src="web_home/js/bootstrap.js"></script> 
  
  <script src="web_home/js/SmoothScroll.min.js"></script>
  <script type="text/javascript" src="web_home/js/move-top.js"></script>
  <script type="text/javascript" src="web_home/js/easing.js"></script>
  <script type="text/javascript">
    jQuery(document).ready(function($) {
      $(".scroll").click(function(event){   
        event.preventDefault();
        $('html,body').animate({scrollTop:$(this.hash).offset().top},1000);
      });
      $().UItoTop({ easingType: 'easeOutQuart' });
    });
  </script>
</body>
</html>

<?php
if(isset($_POST['submit'])){
  /*echo "<script type='text/javascript'>alert('hello')</script>";*/
  $subject = $_POST['subject'];
  $message = $_POST['message'];
  $hostel_name = $_POST['hostel_name'];

    $query7 = "SELECT * FROM Hostel WHERE Hostel_name = '$hostel_name'";
    $result7 = mysqli_query($conn,$query7);
    $row7 = mysqli_fetch_assoc($result7);
    $hostel_id = $row7['Hostel_id'];

    $query6 = "SELECT * FROM Hostel_Manager WHERE Hostel_id = '$hostel_id'";
    $result6 = mysqli_query($conn,$query6);
    $row6 = mysqli_fetch_assoc($result6);
    $hos_man_user = $row6['Hostel_man_id'];

  $roll = $_SESSION['roll'];

    $today_date =  date("Y-m-d");
    $time = date("h:i A");

  $query = "INSERT INTO Message (sender_id,receiver_id,hostel_id,subject_h,message,msg_date,msg_time) VALUES ('$roll','$hos_man_id','$hostel_id','$subject','$message','$today_date','$time')";
    $result = mysqli_query($conn,$query);
    if($result){
         echo "<script type='text/javascript'>alert('Message sent Successfully!')</script>";
    }
    else{
         echo "<script type='text/javascript'>alert('Error in sending message!!! Please try again.')</script>";
   }
  }
?>