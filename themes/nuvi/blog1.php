<?php /* Template Name: Blog1 */ ?>
<?php get_header(); ?>

<!-- blog-sec start -->
<section class="blog-sec hello">
   <div class="container">
      <div class="blog-sec-wrap">
         <div class="blog-tab">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
               <!-- Default Button for All Posts -->
               <li class="nav-item" role="presentation">

                  <button class="nav-link <?php echo !is_category() ? 'active' : ''; ?>" id="all-posts-tab" data-bs-toggle="tab" data-bs-target="#all-posts-pane" type="button" role="tab" aria-controls="all-posts-pane" aria-selected="<?php echo !is_category() ? 'true' : 'false'; ?>">ALL TOPICS</button>
               </li>
               <?php
               // Get all categories
               $categories = get_categories();
               foreach ($categories as $category) {
                  $active_class = ($category->term_id == get_queried_object_id() && is_category()) ? 'active' : '';
                  echo '<li class="nav-item" role="presentation">';
                  echo '<button class="nav-link ' . $active_class . '" id="category-' . $category->term_id . '-tab" data-category-id="' . $category->term_id . '" data-bs-toggle="tab" data-bs-target="#category-' . $category->term_id . '-pane" type="button" role="tab" aria-controls="category-' . $category->term_id . '-pane" aria-selected="' . ($category->term_id == get_queried_object_id() ? 'true' : 'false') . '">' . esc_html($category->name) . '</button>';

                  // echo '<button class="nav-link ' . $active_class . '" id="category-' . $category->term_id . '-tab" data-bs-toggle="tab" data-bs-target="#category-' . $category->term_id . '-pane" type="button" role="tab" aria-controls="category-' . $category->term_id . '-pane" aria-selected="' . ($category->term_id == get_queried_object_id() ? 'true' : 'false') . '">' . esc_html($category->name) . '</button>';
                  echo '</li>';
               }
               ?>
            </ul>
            <div class="tab-content" id="myTabContent">
               <!-- All Posts Pane -->
               <div class="tab-pane fade <?php echo !is_category() ? 'show active' : ''; ?>" id="all-posts-pane" role="tabpanel" aria-labelledby="all-posts-tab" tabindex="0">
                  <div class="blog-tab-grid">
                     <?php
                     // Query all posts
                     $paged = get_query_var('paged') ? get_query_var('paged') : 1;
                     $args = array(
                        'post_type' => 'post',
                        'posts_per_page' => 3,
                        'paged' => $paged,
                     );
                     $query = new WP_Query($args);

                     if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                     ?>
                           <div class="item">
                              <div class="blog-card">
                                 <div class="card">
                                    <div class="card-header">
                                       <?php the_category(', '); ?></div>
                                    <div class="card-title"><?php the_title(); ?></div>
                                    <div class="card-img">
                                       <?php if (has_post_thumbnail()) : ?>
                                          <img src="<?php the_post_thumbnail_url('full'); ?>" alt="<?php the_title(); ?>" class="card-image">
                                       <?php endif; ?>
                                    </div>
                                    <div class="card-content">
                                       <?php the_excerpt(); ?>
                                    </div>
                                    <div class="card-tags">
                                       <?php
                                       $tags = get_the_tags();
                                       if ($tags) {
                                          foreach ($tags as $tag) {
                                             echo '<span>#' . esc_html($tag->name) . '</span>';
                                          }
                                       }
                                       ?>
                                    </div>
                                    <div class="card-footer">
                                       <div class="date"><?php the_time('M d, Y'); ?></div>
                                       <a href="<?php the_permalink(); ?>" class="read-more">Read More <i class="ri-arrow-right-up-line"></i></a>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        <?php endwhile; ?>
                     <?php else : ?>
                        <p>No posts found.</p>
                     <?php endif; ?>
                     <?php wp_reset_postdata(); ?>
                  </div>
                  <!-- Pagination -->
                  <div class="pagination custom">
                     <?php
                     $total_pages = $query->max_num_pages;
                     $current_page = $paged;
                     // $current_page = max(1, get_query_var('paged'));
                     $prev_arrow = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                              <path d="M15.8337 10.0013H4.16699M4.16699 10.0013L10.0003 15.8346M4.16699 10.0013L10.0003 4.16797" stroke="#344054" style="
                     stroke: #344054;
                     stroke: color(display-p3 0.2053 0.2525 0.328);
                     stroke-opacity: 1;
                   " stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"></path>
                           </svg>';
                     $next_arrow = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                              <path d="M4.16699 10.0013H15.8337M15.8337 10.0013L10.0003 4.16797M15.8337 10.0013L10.0003 15.8346" stroke="#344054" style="
                     stroke: #344054;
                     stroke: color(display-p3 0.2053 0.2525 0.328);
                     stroke-opacity: 1;
                   " stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"></path>
                           </svg>';

                     echo paginate_links(array(
                        'total'            => $total_pages,
                        'current'          => $current_page,
                        'prev_text'        => $prev_arrow,
                        'next_text'        => $next_arrow,
                        'type'             => 'plain',
                        'before_page_number' => '<span class="page-number">',
                        'after_page_number'  => '</span>',
                        'show_all'         => false,
                        'mid_size'         => 0,
                        'end_size'         => 3,
                        'prev_next'        => true,

                     ));
                     ?>
                  </div>
               </div>

               <?php
               // Loop through categories and display posts
               foreach ($categories as $category) {
                  $active_class = ($category->term_id == get_queried_object_id() && is_category()) ? 'show active' : '';
               ?>
                  <div class="tab-pane fade <?php echo $active_class; ?>" id="category-<?php echo $category->term_id; ?>-pane" role="tabpanel" aria-labelledby="category-<?php echo $category->term_id; ?>-tab" tabindex="0">
                     <div class="blog-tab-grid">
                        <?php
                        // Query posts for the current category
                        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
                        $args = array(
                           'post_type' => 'post',
                           'posts_per_page' => 2, // Number of posts per page
                           'paged' => $paged,
                           'cat' => $category->term_id,
                        );
                        $query = new WP_Query($args);

                        if ($query->have_posts()) :
                           while ($query->have_posts()) : $query->the_post();
                        ?>
                              <div class="item">
                                 <div class="blog-card">
                                    <div class="card">
                                       <div class="card-header"><?php the_category(', '); ?></div>
                                       <div class="card-title"><?php the_title(); ?></div>
                                       <div class="card-img">
                                          <?php if (has_post_thumbnail()) : ?>
                                             <img src="<?php the_post_thumbnail_url('full'); ?>" alt="<?php the_title(); ?>" class="card-image">
                                          <?php endif; ?>
                                       </div>
                                       <div class="card-content">
                                          <?php the_excerpt(); ?>
                                       </div>
                                       <div class="card-tags">
                                          <?php
                                          $tags = get_the_tags();
                                          if ($tags) {
                                             foreach ($tags as $tag) {
                                                echo '<span>#' . esc_html($tag->name) . '</span>';
                                             }
                                          }
                                          ?>
                                       </div>
                                       <div class="card-footer">
                                          <div class="date"><?php the_time('M d, Y'); ?></div>
                                          <a href="<?php the_permalink(); ?>" class="read-more">Read More <i class="ri-arrow-right-up-line"></i></a>
                                       </div>
                                    </div>
                                 </div>
                              </div>


                           <?php endwhile; ?>
                        <?php else : ?>
                           <p>No posts found.</p>
                        <?php endif; ?>
                        <?php wp_reset_postdata(); ?>
                     </div>
                     <!-- Pagination -->
                     <div class="pagination custom">
                        <?php
                        $total_pages = $query->max_num_pages;
                        $current_page = $paged;
                        // $current_page = max(1, get_query_var('paged'));
                        $prev_arrow = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                              <path d="M15.8337 10.0013H4.16699M4.16699 10.0013L10.0003 15.8346M4.16699 10.0013L10.0003 4.16797" stroke="#344054" style="
                     stroke: #344054;
                     stroke: color(display-p3 0.2053 0.2525 0.328);
                     stroke-opacity: 1;
                   " stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"></path>
                           </svg>';
                        $next_arrow = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                              <path d="M4.16699 10.0013H15.8337M15.8337 10.0013L10.0003 4.16797M15.8337 10.0013L10.0003 15.8346" stroke="#344054" style="
                     stroke: #344054;
                     stroke: color(display-p3 0.2053 0.2525 0.328);
                     stroke-opacity: 1;
                   " stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"></path>
                           </svg>';

                        echo paginate_links(array(
                           'total'            => $total_pages,
                           'current'          => $current_page,
                           'prev_text'        => $prev_arrow,
                           'next_text'        => $next_arrow,
                           'type'             => 'plain',
                           'before_page_number' => '<span class="page-number">',
                           'after_page_number'  => '</span>',
                           'show_all'         => false,
                           'mid_size'         => 0,
                           'end_size'         => 3,
                           'prev_next'        => true,

                        ));
                        ?>
                     </div>
                  </div>
               <?php
               }
               ?>
            </div>
         </div>
      </div>
   </div>
</section>
<!-- blog-sec end -->

<!-- All Posts Pane -->
<div id="blog-posts">
   <!-- Content will be loaded via AJAX here -->
</div>
<div id="pagination" class="pagination custom">
   <!-- Pagination will be loaded via AJAX here -->
</div>

<script>
   jQuery(document).ready(function($) {
      // Event listener for tab clicks to load posts
      $('body').on('click', '.nav-link', function() {
         let category_id = $(this).data('category-id');
         //alert(category_id);
         loadPosts(1, category_id);

      });

      // Event listener for pagination clicks
      $('body').on('click', '.pagination a', function(e) {
         e.preventDefault();
         let page = $(this).data('page');
         let category_id = $('.nav-link.active').data('category-id');
         alert(category_id);
         loadPosts(page, category_id);
      });



      // Function to handle pagination and category post loading
      function loadPosts(page, category_id) {
         $.ajax({
            url: '<?php echo admin_url('admin-ajax.php') ?>',
            type: 'POST',
            data: {
               action: 'load_posts_by_category',
               page: page,
               category_id: category_id
            },
            success: function(response) {
               // Load new posts and update the content area
               $('#blog-posts').html(response.posts);
               $('#pagination').html(response.pagination);
            }
         });
      }


   });
</script>


<?php get_footer(); ?>