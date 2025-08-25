<?php
if (function_exists('acf_add_options_page')) {

   acf_add_options_page(array(
      'page_title'    => 'Theme General Settings',
      'menu_title'    => 'Theme Settings',
      'menu_slug'     => 'theme-general-settings',
      'capability'    => 'edit_posts',
      'redirect'      => false
   ));

   acf_add_options_sub_page(array(
      'page_title'    => 'Theme Header Settings',
      'menu_title'    => 'Header',
      'parent_slug'   => 'theme-general-settings',
   ));

   acf_add_options_sub_page(array(
      'page_title'    => 'Theme Common Settings',
      'menu_title'    => 'Common',
      'parent_slug'   => 'theme-general-settings',
   ));

   acf_add_options_sub_page(array(
      'page_title'    => 'Theme Footer Settings',
      'menu_title'    => 'Footer',
      'parent_slug'   => 'theme-general-settings',
   ));
}


function allow_svg_upload($mimes)
{

   $mimes['svg'] = 'image/svg+xml';
   return $mimes;
}
add_filter('upload_mimes', 'allow_svg_upload');


function check_for_svg($file)
{
   $filetype = wp_check_filetype($file['name']);
   if ($filetype['ext'] === 'svg') {

      $file['type'] = 'image/svg+xml';
   }
   return $file;
}
add_filter('wp_check_filetype_and_ext', 'check_for_svg', 10, 1);


function register_custom_menus()
{
   register_nav_menus(array(
      'Tertiary'   => __('Tertiary Menu', 'your-text-domain'),
      'fourth'    => __('Fourth Menu', 'your-text-domain'),

   ));
}
add_action('init', 'register_custom_menus');

function my_login_logo()
{ ?>
   <style type="text/css">
      #login h1 a,
      .login h1 a {
         background-image: url(<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/site-logo.svg);
         height: 124px;
         width: 311px;
         background-size: 144px 123px;
         background-repeat: no-repeat;
         background-color: black;
         border-radius: 0;
      }
   </style>
   <?php }
add_action('login_enqueue_scripts', 'my_login_logo');


function load_posts_by_category()
{
   $paged = isset($_POST['page']) ? $_POST['page'] : 1;
   $category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;

   $args = array(
      'post_type' => 'post',
      'posts_per_page' => 3,
      'paged' => $paged,
   );

   if ($category_id) {
      $args['cat'] = $category_id; // Only get posts from the selected category
   }

   $query = new WP_Query($args);

   ob_start();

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
                  <div class="card-content"><?php the_excerpt(); ?></div>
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
      <?php
      endwhile;
   else :
      echo '<p>No posts found.</p>';
   endif;

   $posts = ob_get_clean();

   // Pagination
   $pagination = paginate_links(array(
      'total' => $query->max_num_pages,
      'current' => $paged,
      'prev_text' => 'Previous',
      'next_text' => 'Next',
      'type' => 'plain',
   ));

   // Send JSON response
   wp_send_json(array('posts' => $posts, 'pagination' => $pagination));

   wp_die();
}

add_action('wp_ajax_load_posts_by_category', 'load_posts_by_category');
add_action('wp_ajax_nopriv_load_posts_by_category', 'load_posts_by_category');


//new pagination part

function load_paginated_posts()
{
   // Get page number and category from AJAX request
   $paged = isset($_POST['paged']) ? intval($_POST['paged']) : 1;

   // $paged = isset($_POST['page']) ? $_POST['page'] : 1;

   // Set up query arguments
   $args = array(
      'post_status' => 'publish',
      'paged' => $paged,
      'posts_per_page' => 1, // Adjust posts per page here
   );


   // Query posts
   $query = new WP_Query($args);

   // If posts exist, output them
   if ($query->have_posts()) {
      while ($query->have_posts()) {
         $query->the_post();
         // Output each post in your desired structure (same as in your PHP)
      ?> redirect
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
                  <div class="card-content"><?php the_excerpt(); ?></div>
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

<?php
   }
   } else {
      echo '<p>No more posts found.</p>';
   }

   wp_reset_postdata();
   die(); // Terminate to return the response
}
add_action('wp_ajax_nopriv_load_paginated_posts', 'load_paginated_posts');
add_action('wp_ajax_load_paginated_posts', 'load_paginated_posts');



add_action('wp_ajax_load_posts', 'load_posts');
add_action('wp_ajax_nopriv_load_posts', 'load_posts');

function load_posts() {
    $paged = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $category = isset($_POST['category']) ? intval($_POST['category']) : '';

    $posts_per_page = 1; // Change this as needed

    $args = array(
        'post_type' => 'post',
        'posts_per_page' => $posts_per_page,
        'paged' => $paged,
    );

    // If a category is specified, add it to the query
    if ($category !== '') {
        $args['cat'] = $category;
    }

    $query = new WP_Query($args);
    $total_posts = $query->found_posts;
    $total_pages = ceil($total_posts / $posts_per_page);

    $posts_html = '';

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $posts_html .= '<div class="item">
                <div class="blog-card">
                    <div class="card">
                        <div class="card-header">' . get_the_category_list(', ') . '</div>
                        <div class="card-title">' . get_the_title() . '</div>
                        <div class="card-img">';
            if (has_post_thumbnail()) {
                $posts_html .= get_the_post_thumbnail(get_the_ID(), 'medium', ['class' => 'card-image']);
            }
            $posts_html .= '</div>
                        <div class="card-content">' . get_the_excerpt() . '</div>
                        <div class="card-tags">';
            $tags = get_the_tags();
            if ($tags) {
                foreach ($tags as $tag) {
                    $posts_html .= '<span>#' . esc_html($tag->name) . '</span>';
                }
            }
            $posts_html .= '</div>
                        <div class="card-footer">
                            <div class="date"><img src="' . get_template_directory_uri() . '/images/mini-calender.svg" alt="mini-calender"> ' . get_the_date() . '</div>
                            <a href="' . get_permalink() . '" class="read-more">Read More <i class="ri-arrow-right-up-line"></i></a>
                        </div>
                    </div>
                </div>
            </div>';
        }
    } else {
        $posts_html .= '<p>No posts found for this category.</p>';
    }

    // Return posts HTML and pagination data
    echo json_encode(array(
        'posts' => $posts_html,
        'total_posts' => $total_posts,
        'total_pages' => $total_pages,
    ));

    wp_reset_postdata();
    wp_die();
}

function filter_plugin_updates( $value ) {
    // Check if the $value object and $value->response property exist
    if ( isset( $value->response ) && is_array( $value->response ) ) {
        // Specify the plugin file path to exclude from updates
        $plugin_to_exclude = 'advanced-custom-fields-pro-master/acf.php';

        // Unset the plugin's update information if it exists in the response
        if ( isset( $value->response[ $plugin_to_exclude ] ) ) {
            unset( $value->response[ $plugin_to_exclude ] );
        }
    }

    return $value;
}
add_filter( 'site_transient_update_plugins', 'filter_plugin_updates' );

