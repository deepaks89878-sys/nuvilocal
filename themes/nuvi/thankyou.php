<?php
// Template name: thank you
get_header();
?>

   <body>
    <header class="site-header thankyou-header">
         <div class="container">
            <div class="site-logo">
               <!-- <a href="index.html"><img src="images/thankyou-logo.svg" alt="site-logo"></a> -->
               <?php 
                $image = get_field('site_logo_black','options');
                if( !empty( $image ) ): ?>
                    <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" />
                <?php endif; ?>
            </div>
         </div>
      </header> 
      <!-- site-banner start  -->
      <section class="site-banner thankyou-page">
         <div class="site-banner-warp">
            <div class="banner-content">
              <img src="<?php echo get_stylesheet_directory_uri()?>/assets/images/tick-thankyou.svg" alt="tick-thankyou">
              <?php the_field('thank_your_note'); ?>
              <!-- <h1>Thank you!</h1>
              <p>Than you for visiting <span>NUVI Local</span> website. You will received an email message shortly.</p> -->
              <?php 
                $link = get_field('homepage_button','options');
                if( $link ): 
                    $link_url = $link['url'];
                    $link_title = $link['title'];
                    $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                    <a class="button primary-btn" href="<?php echo  $link_url; ?>" target="<?php echo $link_target ; ?>"><?php echo $link_title; ?></a>
                <?php endif; ?>
              <!-- <a href="#" class="primary-btn">BACK TO HOMEPAGE</a> -->
              <?php the_field('thank_you_contact_details'); ?>
              <!-- <h3>Check your email!</h3>
              <p class="thank-email">If you didn't receive any mail contact <a href="">info@nuvilocal.com</a></p> -->
            </div>
            <div class="banner-curve-shape">
                <img src="<?php echo get_stylesheet_directory_uri()?>/assets/images/thankyou-right.svg" alt="error-page-shape-2">
                <img src="<?php echo get_stylesheet_directory_uri()?>/assets/images/thankyou-left.svg" alt="error-page-shape-1">
            </div>
         </div>
      </section>
      <!-- site-banner end  -->
      
    
  <?php get_footer();?>