<?php get_header(); ?>
<!-- site-banner start  -->
<section class="site-banner article-banner" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>');">
   <div class="site-banner-warp">
      <?php if (have_posts()) :
         while (have_posts()) : the_post(); ?>
            <div class="banner-content">
               <div class="article-banner-btn">
                  <?php
                  // Get the categories
                  $categories = get_the_category();
                  if (!empty($categories)) {
                     // Display the first category name as a non-clickable anchor
                     echo '<a type="button">' . esc_html($categories[0]->name) . '</a>';
                  }
                  ?>

                  <a type="button"><img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/icons-calendar-dark.svg" alt="icons-calendar-dark"> <?php echo get_the_date(); ?></a>
               </div>
               <h1><?php the_title(); ?></h1>
               <p><?php
                  // the_excerpt(); 
                  // or the_content();
                  //echo the_field('sub_title_single_page', 'options');
                  ?></p>

               <div class="footer-social">
                  <?php
                  // Check rows exists.
                  if (have_rows('social_icon_section', 'options')):
                     // Loop through rows.
                     while (have_rows('social_icon_section', 'options')) : the_row(); ?>
                        <a href="<?php echo the_sub_field('social_link', 'options'); ?>" target="_blank"><?php echo the_sub_field('social_icon', 'options'); ?></i></a>
                  <?php
                     endwhile;
                  endif; ?>
               </div>
            </div>
      <?php endwhile;
      endif;
      wp_reset_postdata(); ?>

      <div class="banner-curve-shape">
         <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/blog-banner-shape-1.svg" alt="blog-banner-shape-1">
         <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/blog-banner-shape-2.svg" alt="blog-banner-shape-2">
      </div>
   </div>
</section>
<!-- site-banner end  -->
<?php
$the_content = get_the_content();
if (!empty($the_content)) {
?>
   <!-- The real content start -->
   <section class="secure-pay cst-blog-detail">
      <div class="container">
         <?php
         echo $the_content;
         ?>
      </div>
   </section>
   <!-- The real content end -->
<?php } 
else { ?>
   <!-- secure-pay start -->
   <section class="secure-pay ">
      <div class="container">
         <div class="secure-pay-content">
            <h2><?php echo the_field('heading', 'options'); ?></h2>
            <p><?php echo the_field('description', 'options'); ?></p>
         </div>
         <div class="secure-key-feature">
            <h4><?php echo the_field('key_heading', 'options'); ?></h4>
            <ul>
               <?php
               // Check rows exists.
               if (have_rows('key_feature_section', 'options')):

                  // Loop through rows.
                  while (have_rows('key_feature_section', 'options')) : the_row();

                     // Load sub field value.
                     //$sub_value = get_sub_field('sub_field');
               ?>
                     <li>
                        <span class="list-icon">
                           <i class="ri-check-line"></i>
                        </span>
                        <div class="list-content">
                           <h4><?php echo the_sub_field('key_heading', 'options'); ?></h4>
                           <p><?php echo the_sub_field('key_description', 'options'); ?></p>
                        </div>
                     </li>

               <?php // End loop.
                  endwhile;

               endif; ?>
            </ul>
         </div>
         <div class="article-vertical">
            <div class="article-vertical-img">
               <?php
               $image = get_field('article_image_', 'options');
               if (!empty($image)): ?>
                  <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
               <?php endif; ?>
            </div>
            <div class="article-vertical-content">
               <h4><?php echo the_field('article_heading', 'options'); ?></h4>
               <p><?php echo the_field('article_description', 'options'); ?></p>
            </div>
         </div>
         <div class="article-horizontal grid grid-cols-2">
            <?php
            // Check rows exists.
            if (have_rows('sub_article_', 'options')):

               // Loop through rows.
               while (have_rows('sub_article_', 'options')) : the_row(); ?>
                  <div class="article-horizontal-card">
                     <div class="article-horizontal-img">
                        <?php
                        $image = get_sub_field('sub_article_image', 'options');
                        if (!empty($image)): ?>
                           <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                        <?php endif; ?>
                     </div>
                     <div class="article-horizontal-content">
                        <h4><?php echo the_sub_field('sub_article_heading', 'options'); ?></h4>
                        <p><?php echo the_sub_field('sub_article_description', 'options'); ?></p>
                     </div>
                  </div>
            <?php
               endwhile;
            endif; ?>

         </div>
      </div>
   </section>
   <!-- secure-pay end  -->
<?php
}
?>
<!-- tag-social-bar start  -->
<div class="tag-social-bar">
   <div class="container">
      <div class="tag-social-bar-wrap">
         <div class="date"><img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/icons-calendar-dark.svg" alt="icons-calendar-dark"> <?php echo get_the_date(); ?></div>
         <div class="footer-social">
            <?php
            // Check rows exists.
            if (have_rows('social_icon_section', 'options')):
               // Loop through rows.
               while (have_rows('social_icon_section', 'options')) : the_row(); ?>
                  <a href="<?php echo the_sub_field('social_link', 'options'); ?>"><?php echo the_sub_field('social_icon', 'options'); ?></i></a>
            <?php
               endwhile;
            endif; ?>
         </div>
         <div class="card-tags">
            <?php
            // Get the post tags
            $post_tags = get_the_tags();
            if ($post_tags) {
               foreach ($post_tags as $tag) {
                  echo '<span>#' . esc_html($tag->name) . '</span>';
               }
            }
            ?>
         </div>

      </div>
   </div>
</div>
<!-- tag-social-bar end  -->
<?php //the_field('editor','options'); 
?>
<section class="recommend-article">
   <div class="container">
      <h2 class="section-title">Maybe interesting:</h2>
      <div class="blog-tab-grid">
         <?php
         // Get current post categories
         $categories = get_the_category();
         if ($categories) {
            $category_ids = array();
            foreach ($categories as $category) {
               $category_ids[] = $category->term_id;
            }

            // Query for related posts
            $args = array(
               'category__in' => $category_ids,
               'post__not_in' => array(get_the_ID()), // Exclude current post
               'posts_per_page' => 3, // Number of related posts to display
               'orderby' => 'date',
               'order' => 'DESC',
            );
            $related_posts = new WP_Query($args);

            if ($related_posts->have_posts()) :
               while ($related_posts->have_posts()) : $related_posts->the_post(); ?>
                  <div class="item">
                     <div class="blog-card">
                        <div class="card">
                           <!-- <div class="card-header"><?php //the_category(', '); 
                                                         ?></div> -->
                           <?php
                           $categories = get_the_category();
                           if (! empty($categories)) {
                              echo '<div class="card-header">' . esc_html($categories[0]->name) . '</div>';
                           }
                           ?>

                           <div class="card-title">
                              <?php //the_title(); 
                              echo wp_trim_words(get_the_title(), 7);
                              ?>
                           </div>
                           <div class="card-img">
                              <?php if (has_post_thumbnail()) : ?>
                                 <img src="<?php the_post_thumbnail_url(); ?>" alt="Card image" class="card-image">
                              <?php endif; ?>
                           </div>
                           <div class="card-content">
                              <?php //the_excerpt(); 
                              echo "<p>" . wp_trim_words(get_the_excerpt(), 18) . "</p>";
                              ?>
                           </div>
                           <div class="card-tags">
                              <?php
                              $post_tags = get_the_tags();
                              if ($post_tags) {
                                 foreach ($post_tags as $tag) {
                                    echo '<span>#' . esc_html($tag->name) . '</span>';
                                 }
                              }
                              ?>
                           </div>
                           <div class="card-footer">
                              <div class="date">
                                 <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/icons-calendar-dark.svg" alt="icons-calendar-dark"> <?php echo get_the_date(); ?>
                              </div>
                              <a href="<?php the_permalink(); ?>" class="read-more">Read More <i class="ri-arrow-right-up-line"></i></a>
                           </div>
                        </div>
                     </div>
                  </div>
         <?php endwhile;
               wp_reset_postdata(); // Reset the query
            else :
               echo '<p>No related posts found.</p>';
            endif;
         }
         ?>
      </div>
   </div>
</section>
<?php get_footer(); ?>