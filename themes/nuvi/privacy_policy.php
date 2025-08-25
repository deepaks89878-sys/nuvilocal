<?php
/* Template Name: Privacy Policy */
get_header();
?>
<style>
.privacy-policy {
    padding: 50px 10px;
}
.privacy-policy span {
    margin-bottom: 2px;
}
    </style>
<section class="site-banner blog-banner">
    <div class="site-banner-warp">
        <div class="banner-content">
            <h1><span class="highlight">Privacy</span>Policy</h1>
        </div>
        <div class="banner-curve-shape">
            <img src="https://nuvilocal.com/wp-content/uploads/2024/09/blog-banner-shape-1.svg" alt="blog-banner-shape-1">
            <img src="https://nuvilocal.com/wp-content/uploads/2024/09/blog-banner-shape-2.svg" alt="blog-banner-shape-2">
        </div>
    </div>
</section>
<div class="privacy-policy">
    <div class="container">
        <?php echo get_the_content(); ?>
    </div>
</div>
<?php
get_footer();
?>