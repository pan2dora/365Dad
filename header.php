
<!DOCTYPE html>
<html lang="en">

<head>
    <?php wp_head(); ?>
</head>
<body>
    
        <!-- Navigation  -->
         <header>
        <nav class="navbar" aria-label="Main navigation">
            <!-- Logo -->
            <div>
                <a href="#hero">
                    <img class="logo-img" src="<?php echo get_theme_file_uri( './img/365DAD_Logo.png' );?>" alt="logo">
                </a>
            </div>

            <!-- Nav Links -->
            <ul class="nav-links">
                <li><a href="#about">About Us</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#impact">Our Impact</a></li>
                <li><a href="#contact">Contact Us</a></li>
                <!-- <li class="openDonateBtn">
                    <a href="#donate" class="invisibility">Donate</a>
                </li> -->
            </ul>

            <!-- Donate Button (Links to Donation Page) -->
          <a href="<?php echo site_url('/donate'); ?>"><button class="btn-reuse visibility openDonateBtn" type="button">
                DONATE NOW
            </button></a>
            <!-- Modal fuctions -->
             

            <!-- Hamburger Menu -->
            <button class="hamburger" aria-label="Menu" type="button">
                <span class="fa-solid fa-bars" aria-hidden="true"></span>
            </button>

        </nav>
</header>

   

