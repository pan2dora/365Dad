<?php
get_header();

while(have_posts()){
    the_post();

?>

<!-- Add this script to redirect header links on this page -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Change all nav links to go to homepage
    const navLinks = document.querySelectorAll('.nav-links a');
    navLinks.forEach(link => {
        link.href = '<?php echo home_url(); ?>';
    });
    
    // Change logo link to homepage too
    const logoLink = document.querySelector('.logo-img').parentElement;
    if(logoLink) {
        logoLink.href = '<?php echo home_url(); ?>';
    }
});
</script>







<!-- Donate Section (now a regular page, not a modal) -->
<section id="donate" style="padding-top: 120px;">
    <article class="flex">
        <div class="flex-row">
            <!-- 365Dad Logo Image -->
            <img class="img-style" src="<?php echo get_theme_file_uri('./img/365DAD LOGO2.jpg');?>" alt="website logo image">

            <!-- Donation Form Column -->
            <div class="flex-column-container">
                <!-- <h2>Support 365Dad</h2> -->
                <p>Your donation helps empower fathers every day.</p>

                <!-- Quick-Select Buttons -->
                <!-- <div class="flex" style="gap: 1rem; margin-bottom: 1rem">
                    <button class="btn-reuse donate-btn" data-amount="25">$25</button>
                    <button class="btn-reuse donate-btn" data-amount="50">$50</button>
                    <button class="btn-reuse donate-btn" data-amount="100">$100</button>
                </div> -->

                <!-- Donation Form -->
                 <?php echo do_shortcode('[wcdp_donation_form id="85" style="2"]'); ?>

                <!-- <form id="donationForm" >
                    <label for="donorName">Name</label>
                    <input type="text" id="donorName" name="donorName" placeholder="Your name" required="">

                    <label for="donorEmail">Email</label>
                    <input type="email" id="donorEmail" name="donorEmail" placeholder="Your email" required="">

                    <label for="donationAmount">Donation Amount ($)</label>
                    <input type="number" id="donationAmount" name="donationAmount" min="1" placeholder="Enter amount" required="">

                    <div class="form-btns">
                        <input class="btn-reuse" type="submit" value="Donate">
                        <input class="btn-reuse cancel-btn" type="button" value="Cancel">
                    </div>
                </form> -->
            </div>
        </div>
    </article>
</section>

<?php
}
get_footer();
?>