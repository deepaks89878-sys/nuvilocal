<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/fonts/helvetica.css">
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/fonts/SangBleu-Sunrise/SangBleuSunrise.css">
    <link rel="shortcut icon" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/favicon.svg" type="image/x-icon">
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/css/bootstrap.css">
    <!-- <link rel="stylesheet" href="<?php //echo get_stylesheet_directory_uri(); ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php //echo get_stylesheet_directory_uri(); ?>/assets/css/responsive.css"> -->
	 <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/css/style.css?ver=<?php echo time(); ?>">
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/css/responsive.css?ver=<?php echo time(); ?>">
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>


    

<!--     <title><?php //echo get_the_title(); ?></title> -->
    <?php wp_head(); ?>


   
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <button class="back-to-top" type="button"></button>
    <header class="site-header">
        <div class="container">
            <div class="site-logo">
                <a href="<?php echo esc_url(home_url(path: '/')); ?>">
                    <img src="<?php echo wp_get_attachment_url(get_theme_mod('custom_logo')); ?>" alt="Logo" /></a>
            </div>
            <nav class="site-nav">
                <?php
                wp_nav_menu(array(
                    'menu' => "header",
                    'container'      => 'false',
                    'theme_location'    => " Primary menu",

                ));
                ?>

                <div class="closed-menu">
                    <!-- <a href="#"><img src="<?php //the_field('closed-menu', 'options'); ?>" alt="cross-icon"></a> -->
                    <a type="button"><img src="<?php echo get_stylesheet_directory_uri();
                                                ?>/assets/images/cross-icon.svg" alt="cross-icon"></a>


                    <?php
                    // Get the image from ACF
                    // $image = get_field('closed-menu', 'options'); // Replace 'your_acf_image_field' with the actual field name

                    // if ($image) : ?>
                    <!-- //     <a href="#"> -->
                    <!-- //         <img src="<?php //echo esc_url($image['url']); ?>" alt="cross-icon"> -->
                    <!-- //     </a> -->
                    <?php //endif; ?>

                </div>
            </nav>
            <div class="menu-toggle">
                <div class="bar-1"></div>
                <div class="bar-2"></div>
                <div class="bar-3"></div>
            </div>
        </div>
    </header>