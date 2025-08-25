<?php /* Template Name: Blog */ ?>

<?php get_header(); ?>


<!-- site-banner start  -->
<section class="site-banner blog-banner">
   <div class="site-banner-warp">
      <div class="banner-content">
         <?php if (have_rows('b_heading')) {
            while (have_rows('b_heading')) {
               the_row(); ?>
               <h1><span class="highlight"><?php the_sub_field('color_text'); ?></span> <?php the_sub_field('simple_text'); ?> </h1>
         <?php }
         } ?>
         <p><?php the_field('b_details'); ?></p>
      </div>
      <div class="banner-curve-shape">
         <?php if (have_rows('b_shapes')) {
            while (have_rows('b_shapes')) {
               the_row(); ?>
               <img src="<?php the_sub_field('shape1'); ?>" alt="blog-banner-shape-1">
               <img src="<?php the_sub_field('shape2'); ?>" alt="blog-banner-shape-2">
         <?php }
         } ?>
      </div>
   </div>
</section>
<!-- site-banner end  -->

<?php include get_stylesheet_directory() . '/template-parts/blog-functionality.php';?>

<!-- partner start  -->
<section class="partner">
   <div class="container">
      <?php if (have_rows('p_heading', 'options')) {
         while (have_rows('p_heading', 'options')) {
            the_row(); ?>
            <h2 class="section-title"><?php the_sub_field('before'); ?> <span class="highlight"><?php the_sub_field('color_text'); ?></span> <?php the_sub_field('after'); ?></h2>
      <?php }
      } ?>

      <div class="partner-logos">
         <?php if (have_rows('p_images', 'options')) {
            while (have_rows('p_images', 'options')) {
               the_row(); ?>
               <div class="partner-logo">
                  <img src="<?php the_sub_field('images'); ?>" alt="images">
               </div>
         <?php }
         } ?>
      </div>
   </div>
</section>
<!-- partner end  -->

<?php get_footer(); ?>