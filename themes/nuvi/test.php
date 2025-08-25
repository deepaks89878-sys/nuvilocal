<?php /* Template Name:  Test Blog */ ?>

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
<!-- blog-sec start -->


<section class="blog-sec">
    <div class="container">
        <div class="blog-sec-wrap">
            <div class="blog-tab">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="all-posts-tab" data-bs-toggle="tab" data-bs-target="#all-posts-pane" type="button" role="tab" aria-controls="all-posts-pane" aria-selected="true">ALL POSTS</button>
                    </li>
                    <?php
                    // Fetch categories
                    $categories = get_categories();
                    foreach ($categories as $category) {
                        echo '<li class="nav-item" role="presentation">
                            <button class="nav-link" id="category-' . $category->term_id . '-tab" 
                            data-bs-toggle="tab" data-bs-target="#category-' . $category->term_id . '-pane" 
                            type="button" role="tab" aria-controls="category-' . $category->term_id . '-pane" 
                            aria-selected="false">' . esc_html($category->name) . '</button>
                        </li>';
                    }
                    ?>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <!-- All Posts Tab -->
                    <div class="tab-pane fade show active" id="all-posts-pane" role="tabpanel" aria-labelledby="all-posts-tab" tabindex="0">


                        <div ></div>
                        <div class="blog-tab-grid" id="all_posts_ajax">
                            <?php
                            // Query all posts
                            $paged = get_query_var('paged') ? get_query_var('paged') : 1;
                            $args = array(
                                'post_type' => 'post',
                                'posts_per_page' => 2,
                                'paged' => $paged,
                            );
                            $query = new WP_Query($args);

                            if ($query->have_posts()) {
                                while ($query->have_posts()) {
                                    $query->the_post();
                            ?>
                                    <div class="item">
                                        <div class="blog-card">
                                            <div class="card">
                                                <div class="card-header"><?php the_category(', '); ?></div>
                                                <div class="card-title"><?php the_title(); ?></div>
                                                <div class="card-img">
                                                    <?php if (has_post_thumbnail()) {
                                                        the_post_thumbnail('medium', ['class' => 'card-image']);
                                                    } ?>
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
                                                    <div class="date"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/mini-calender.svg" alt="mini-calender"> <?php echo get_the_date(); ?></div>
                                                    <a href="<?php the_permalink(); ?>" class="read-more">Read More <i class="ri-arrow-right-up-line"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            <?php }
                                wp_reset_postdata();
                            } ?>

                        </div>

                    </div>
                    <?php
// Category Tabs
foreach ($categories as $category) {
    echo '<div class="tab-pane fade" id="category-' . $category->term_id . '-pane" role="tabpanel" aria-labelledby="category-' . $category->term_id . '-tab" tabindex="0">';
    echo '<div class="blog-tab-grid" id="category-posts-' . $category->term_id . '">';

    // Fetch posts from each category
    $paged = get_query_var('paged') ? get_query_var('paged') : 1; // Default page
    $args = array(
        'category' => $category->term_id,
        'posts_per_page' => 3, // Change this as needed
        'paged' => $paged,
    );
    $query = new WP_Query($args);

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post(); ?>
            <div class="item">
                <div class="blog-card">
                    <div class="card">
                        <div class="card-header"><?php the_category(', '); ?></div>
                        <div class="card-title"><?php the_title(); ?></div>
                        <div class="card-img">
                            <?php if (has_post_thumbnail()) {
                                the_post_thumbnail('medium', ['class' => 'card-image']);
                            } ?>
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
                            <div class="date"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/mini-calender.svg" alt="mini-calender"> <?php echo get_the_date(); ?></div>
                            <a href="<?php the_permalink(); ?>" class="read-more">Read More <i class="ri-arrow-right-up-line"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        <?php }
        // Pagination
        echo '<div class="pagination-main">
                <div class="container">
                    <div class="pagination">
                        <button class="prev" id="prev-category-' . $category->term_id . '-page" disabled>
                            <!-- Previous button SVG -->
                        </button>
                        <ul id="pagination-category-' . $category->term_id . '-links"></ul>
                        <button class="next" id="next-category-' . $category->term_id . '-page">
                            <!-- Next button SVG -->
                        </button>
                    </div>
                </div>
              </div>';

    } else {
        echo '<p>No posts found for this category.</p>';
    }
    wp_reset_postdata();
    echo '</div></div>'; // Closing blog-tab-grid and tab-pane
}
?>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pagination -->
<!-- pagination start -->
<div class="pagination-main">
    <div class="container">
        <div class="pagination">
            <button class="prev" id="prev-page" >
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M15.8337 10.0013H4.16699M4.16699 10.0013L10.0003 15.8346M4.16699 10.0013L10.0003 4.16797" stroke="#344054" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </button>
            <ul id="pagination-links"></ul>
            <button class="next" id="next-page">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M4.16699 10.0013H15.8337M15.8337 10.0013L10.0003 4.16797M15.8337 10.0013L10.0003 15.8346" stroke="#344054" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </button>
        </div>
    </div>
</div>
<!-- pagination end -->


<!-- blog-sec end -->

<!-- <div class="pageination-main">
   <div class="container">
      <div class="pagination">
         <button class="prev">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
               <path d="M15.8337 10.0013H4.16699M4.16699 10.0013L10.0003 15.8346M4.16699 10.0013L10.0003 4.16797" stroke="#344054" style="
                     stroke: #344054;
                     stroke: color(display-p3 0.2053 0.2525 0.328);
                     stroke-opacity: 1;
                   " stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
         </button>
         <ul>
            <li><a href="#" class="active">1</a></li>
            <li><a href="#">2</a></li>
            <li><a href="#">3</a></li>
            <li><a href="#">...</a></li>
            <li><a href="#">8</a></li>
            <li><a href="#">9</a></li>
            <li><a href="#">10</a></li>
         </ul>
         <button class="next">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
               <path d="M4.16699 10.0013H15.8337M15.8337 10.0013L10.0003 4.16797M15.8337 10.0013L10.0003 15.8346" stroke="#344054" style="
                     stroke: #344054;
                     stroke: color(display-p3 0.2053 0.2525 0.328);
                     stroke-opacity: 1;
                   " stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
         </button>
      </div>
   </div>
</div> -->
<!-- pagination end  -->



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

<!-- <script>
   jQuery(document).ready(function($) {
    function loadPosts(page, category = '') {
        $.ajax({
            type: 'POST',
            url: ajaxpagination.ajaxurl,
            data: {
                action: 'load_posts',
                page: page,
                category: category,
                nonce: ajaxpagination.nonce
            },
            success: function(response) {
                if (response.success) {
                    if (category) {
                        $('#post-container-' + category).html(response.data.posts);
                        $('#pagination-container-' + category).html(response.data.pagination);
                    } else {
                        $('#post-container').html(response.data.posts);
                        $('#pagination-container').html(response.data.pagination);
                    }
                }
            }
        });
    }

    // Load initial posts
    loadPosts(1);

    // Handle pagination clicks
    $(document).on('click', '.page-number a', function(e) {
        e.preventDefault();
        var page = $(this).text();
        var category = $('#myTab .nav-link.active').data('category');
        loadPosts(page, category);
    });

    // Handle category tab clicks
    $(document).on('click', '.nav-link', function() {
        var category = $(this).data('category');
        loadPosts(1, category); // Load first page of selected category
    });
});

</script> -->

<script>
jQuery(document).ready(function($) {
    let currentPage = 1;
    let currentCategory = ''; // Track the current category
    let totalPages = 1;

    function loadPosts(page, category = '') {
        $.ajax({
            url: '<?php echo admin_url('admin-ajax.php') ?>',
            type: 'POST',
            data: {
                action: 'load_posts',
                page: page,
                category: category,
            },
            success: function(response) {
                console.log(response); // Log the raw response
                const data = JSON.parse(response);
                $('#all_posts_ajax').html(data.posts);
                totalPages = data.total_pages; // Update total pages
                updatePagination(currentPage); // Ensure currentPage is passed correctly
            }

        });
    }

    function updatePagination(page) {
        $('#pagination-links').empty();

        for (let i = 1; i <= totalPages; i++) {
            $('#pagination-links').append(
                `<li><a href="#" class="pagination-link ${i === page ? 'active' : ''}" data-page="${i}">${i}</a></li>`
            );
        }

        $('#prev-page').prop('disabled', page === 1);
        $('#next-page').prop('disabled', page === totalPages);
    }


    $('.nav-link').on('click', function() {
        currentCategory = $(this).data('bs-target').replace('#category-', '').replace('-pane', '');
        currentPage = 1; // Reset to the first page
        loadPosts(currentPage, currentCategory); // Load posts for the selected category
    });

    $(document).on('click', '.pagination-link', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page !== currentPage) {
            currentPage = page; // Update current page
            loadPosts(currentPage, currentCategory); // Load posts for the current category
        }
    });

    $('#prev-page').on('click', function() {
        if (currentPage > 1) {
            currentPage--;
            loadPosts(currentPage, currentCategory);
        }
    });

    $('#next-page').on('click', function() {
        if (currentPage < totalPages) {
            currentPage++;
            loadPosts(currentPage, currentCategory);
        }
    });

    // Load posts on initial page load
    loadPosts(currentPage);
});

</script>

<?php get_footer(); ?>