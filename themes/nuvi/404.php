<?php get_header();?>
   <body>
      <!-- <header class="site-header">
         <div class="container">
            <div class="site-logo">
               <a href="index.html"><img src="images/site-logo.svg" alt="site-logo"></a>
            </div>
            <nav class="site-nav">
               <ul>
                 <li><a href="index.html#magic-behind">Our Process</a></li>
                 <li><a href="index.html#plans">Pricing</a></li>
                 <li><a href="index.html#comparison">Why Us </a></li>
                 <li><a href="index.html#how-it_works">The Plan</a></li>
                 <li><a href="index.html#client-story">Success Stories</a></li>
                 <li><a href="blog.html" class="active">Blog</a></li>
                 <div class="closed-menu">
                   <a href="#"><img src="images/cross-icon.svg" alt="cross-icon"></a>
                 </div>
               </ul>
             </nav>
            <div class="menu-toggle">
               <div class="bar-1"></div>
               <div class="bar-2"></div>
               <div class="bar-3"></div>
            </div>
         </div>
      </header> -->
      <!-- site-banner start  -->
      <section class="site-banner error-page">
         <div class="site-banner-warp">
            <div class="banner-content">
            
               <p>Oops! <span class="highlight">404 Error!</span> </p>
               <h1>Page Not Found</h1>
                                
               <div class="back-home">
                 <!-- <a href="#" class="primary-btn">BACK TO HOMEPAGE</a> -->
                 <?php 
                $link = get_field('homepage_button','options');
                if( $link ): 
                    $link_url = $link['url'];
                    $link_title = $link['title'];
                    $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                    <a class="button primary-btn" href="<?php echo  $link_url; ?>" target="<?php echo $link_target ; ?>"><?php echo $link_title; ?></a>
                <?php endif; ?>
               </div>
            </div>
            <div class="banner-curve-shape">
               <img src="<?php echo get_stylesheet_directory_uri()?>/assets/images/error-page-shape-1.svg" alt="error-page-shape-1">
               <img src="<?php echo get_stylesheet_directory_uri()?>/assets/images/error-page-shape-2.svg" alt="error-page-shape-2">
            </div>
            <div class="error_text">
                <span>404</span>
            </div>
         </div>
      </section>
      <!-- site-banner end  -->
      
    <?php get_footer();?>