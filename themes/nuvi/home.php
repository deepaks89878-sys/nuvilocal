<?php /*Template Name: Home */ ?> <?php get_header(); ?>


<section class="site-banner">
    <div class="site-banner-warp">
        <div class="banner-video">
            <?php if (get_field('site-banner_video')) : ?>
                <video src="<?php the_field('site-banner_video'); ?>" loop muted autoplay>
                <?php endif; ?>
                </video>
        </div>
        <div class="banner-content">
            <h1><?php the_field('site_banner_heading'); ?></h1>
            <p><?php the_field('site_banner_content'); ?></p>
            <?php
            $link = get_field('site_banner_buttons');
            if ($link):
                $link_url = $link['url'];
                $link_title = $link['title'];
            ?>
                <a href="<?php echo esc_url($link_url); ?>" target="_blank" class="primary-btn">
                    <?php echo esc_html($link_title); ?>
                </a>
            <?php endif; ?>
        </div>
        <div class="banner-curve-shape">

            <?php if (get_field('site_banner__image')): ?>
                <img src="<?php the_field('site_banner__image'); ?>" />
            <?php endif; ?>

        </div>
    </div>
</section>
<!-- site-banner end  -->
<!-- calendar-sec start  -->
<section class="calendar-sec">
    <div class="container">
        <!-- test start  -->
        <div class="calender-main">
            <div class="calender-container">
                <div class="after-before-text">
                    <p class="before-text"> Before <span class="highlight">NUVI Local:</span></p>
                    <p class="after-text"> After <span class="highlight">NUVI Local:</span></p>
                </div>
                <div class="image-container">
                    <img
                        class="image-before slider-image"
                        src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/calender-var-1-cropped.jpg"
                        alt="color photo" />
                    <img
                        class="image-after slider-image"
                        src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/calender-var-2-cropped.jpg"
                        alt="black and white" />
                </div>
                <!-- step="10" -->
                <input
                    type="range"
                    min="0"
                    max="100"
                    value="50"
                    aria-label="Percentage of before photo shown"
                    class="slider" />
                <div class="slider-button" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="321" height="866" viewBox="0 0 321 866" fill="none">
                        <g filter="url(#filter0_dd_1_354)">
                            <g clip-path="url(#clip0_1_354)">
                                <rect x="48.47" y="243.277" width="58" height="703" transform="rotate(-11.7689 48.47 243.277)" fill="#1B1A1E" />
                                <g filter="url(#filter1_f_1_354)">
                                    <line x1="74.3367" y1="193.965" x2="232.409" y2="952.673" stroke="url(#paint0_linear_1_354)" stroke-width="2.7619" />
                                </g>
                                <path d="M16.5752 90.1904C15.153 83.3639 19.534 76.677 26.3604 75.2547L58.4203 68.5752C65.2468 67.153 71.9337 71.534 73.356 78.3604L105.251 231.447L48.47 243.277L16.5752 90.1904Z" fill="url(#paint1_linear_1_354)" />
                            </g>
                        </g>
                        <defs>
                            <filter id="filter0_dd_1_354" x="-58" y="-1.99997" width="378.638" height="1009.5" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                <feOffset dx="4.73469" dy="4.73469" />
                                <feGaussianBlur stdDeviation="12.6258" />
                                <feComposite in2="hardAlpha" operator="out" />
                                <feColorMatrix type="matrix" values="0 0 0 0 0.309804 0 0 0 0 0.27451 0 0 0 0 0.211765 0 0 0 0.15 0" />
                                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_1_354" />
                                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                                <feOffset dy="4" />
                                <feGaussianBlur stdDeviation="36" />
                                <feComposite in2="hardAlpha" operator="out" />
                                <feColorMatrix type="matrix" values="0 0 0 0 0.308434 0 0 0 0 0.27443 0 0 0 0 0.2102 0 0 0 0.1 0" />
                                <feBlend mode="normal" in2="effect1_dropShadow_1_354" result="effect2_dropShadow_1_354" />
                                <feBlend mode="normal" in="SourceGraphic" in2="effect2_dropShadow_1_354" result="shape" />
                            </filter>
                            <filter id="filter1_f_1_354" x="52.4678" y="173.166" width="201.81" height="800.305" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape" />
                                <feGaussianBlur stdDeviation="10.2585" result="effect1_foregroundBlur_1_354" />
                            </filter>
                            <linearGradient id="paint0_linear_1_354" x1="489.279" y1="503.335" x2="-186.216" y2="644.07" gradientUnits="userSpaceOnUse">
                                <stop stop-color="white" stop-opacity="0" />
                                <stop offset="0.5" stop-color="white" />
                                <stop offset="1" stop-color="white" stop-opacity="0" />
                            </linearGradient>
                            <linearGradient id="paint1_linear_1_354" x1="31.235" y1="160.554" x2="95.9509" y2="147.07" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#EBE2D1" />
                                <stop offset="0.25" stop-color="white" />
                                <stop offset="0.5" stop-color="white" />
                                <stop offset="0.75" stop-color="white" />
                                <stop offset="1" stop-color="#EBE2D1" />
                            </linearGradient>
                            <clipPath id="clip0_1_354">
                                <path d="M16.5752 90.1904C15.153 83.3639 19.534 76.677 26.3604 75.2547L58.4203 68.5752C65.2468 67.153 71.9337 71.534 73.356 78.3604L248.638 919.669L191.857 931.499L16.5752 90.1904Z" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                </div>
                <div class="drag-exmaple">
                    <div class="drag-hand">
                        <img src="<?php echo the_field('drag_hand'); ?>" alt="drag-exmaple" />
                    </div>
                    <h4><?php echo get_field('calender_heading'); ?></h4>
                </div>
            </div>
        </div>
        <!-- test end  -->
    </div>
    </div>
</section>
<!-- calendar-sec end  -->
<!-- magic-behind start  -->
<section class="animate-work"></section>

<section class="magic-behind" id="magic-behind">
    <div class="container">
        <?php if (have_rows('or_section_heading')) {
            while (have_rows('or_section_heading')) {
                the_row(); ?>
                <h2 class="section-title"><?php the_sub_field('before'); ?> <span class="highlight"><?php the_sub_field('color_text'); ?></span> <?php the_sub_field('after'); ?></h2>
        <?php }
        } ?>
        <p class="sub-title"><?php the_field('or_details'); ?></p>
        <div class="magic-behind-wrap">
            <div class="timeline">
                <div class="grid">
                    <div class="item timeline-child-left">
                        <div class="timeline-content t_left">

                            <?php if (have_rows('o_results')) {
                                $index = 0;
                                while (have_rows('o_results')) {
                                    the_row();
                                    $index++;
                                    if ($index % 2 == 0) { ?>
                                        <div class="timeline-card">
                                            <div class="timeline-video-container">
                                                <video src="<?php the_sub_field('r_video'); ?>" loop autoplay muted></video>
                                            </div>
                                            <div class="timeline-card-content">
                                                <?php if (have_rows('r_heading')) {
                                                    while (have_rows('r_heading')) {
                                                        the_row(); ?>
                                                        <h4><?php the_sub_field('before'); ?> <span class="highlight"><?php the_sub_field('color_text'); ?></span> <?php the_sub_field('after'); ?></h4>
                                                <?php }
                                                } ?>
                                                <p><?php the_sub_field('r_details'); ?></p>
                                            </div>
                                        </div>
                            <?php }
                                }
                            } ?>

                        </div>
                    </div>
                    <div class="item timeline-child-center">
                        <div class="dynamic-line"></div>
                        <div class="timeline-shapes">

                            <div class="timeline-shapes-solid">
                                <svg xmlns="http://www.w3.org/2000/svg" width="241" height="2672" viewBox="0 0 241 2672" fill="none">
                                    <path d="M226.5 0V180.211C226.5 265.643 187.345 346.363 120.25 399.25L83.4766 428.236C39.6035 462.818 14 515.601 14 571.465V571.465C14 613.829 28.7482 654.871 55.7125 687.546L177.881 835.585C209.31 873.67 226.5 921.507 226.5 970.885V970.885C226.5 1020.4 209.213 1068.37 177.622 1106.5L65.3228 1242.05C32.152 1282.09 14 1332.45 14 1384.45V1384.45C14 1432.53 29.5252 1479.32 58.2648 1517.87L179.301 1680.2C209.946 1721.3 226.5 1771.19 226.5 1822.46V1822.46C226.5 1871.3 211.474 1918.96 183.462 1958.97L53.2272 2144.97C27.6952 2181.44 14 2224.88 14 2269.39V2269.39C14 2324.7 35.1239 2377.92 73.0534 2418.17L164.434 2515.14C204.298 2557.44 226.5 2613.37 226.5 2671.5V2671.5" stroke="url(#paint0_linear_1_73)" stroke-width="28" />
                                    <defs>
                                        <linearGradient id="paint0_linear_1_73" x1="120.25" y1="0" x2="120.25" y2="2672" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="white" />
                                            <stop offset="0.04" stop-color="#FDECCB" />
                                            <stop offset="0.125" stop-color="#FF7A00" />
                                            <stop offset="0.25" stop-color="#FF7A00" />
                                            <stop offset="0.375" stop-color="#FF7A00" />
                                            <stop offset="0.5" stop-color="#FF7A00" />
                                            <stop offset="0.625" stop-color="#FDECCB" />
                                            <stop offset="0.75" stop-color="#FDECCB" />
                                            <stop offset="0.875" stop-color="#FDECCB" />
                                            <stop offset="0.915" stop-color="#FDECCB" />
                                            <stop offset="0.995" stop-color="white" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                                <div class="timeline-numb">
                                    <span style="--i:1;">1.</span>
                                    <span style="--i:2;">2.</span>
                                    <span style="--i:3;">3.</span>
                                    <span style="--i:4;">4.</span>
                                    <span style="--i:5;">5.</span>
                                    <span style="--i:6;">6.</span>
                                </div>
                            </div>
                            <div class="timeline-shapes-dotted">
                                <svg xmlns="http://www.w3.org/2000/svg" width="241" height="2672" viewBox="0 0 241 2672" fill="none">
                                    <path opacity="0.15" d="M14 0V180.211C14 265.643 53.1551 346.363 120.25 399.25L157.023 428.236C200.897 462.818 226.5 515.601 226.5 571.465V571.465C226.5 613.829 211.752 654.871 184.787 687.546L62.6188 835.585C31.19 873.67 14 921.507 14 970.885V970.885C14 1020.4 31.2872 1068.37 62.8777 1106.5L175.177 1242.05C208.348 1282.09 226.5 1332.45 226.5 1384.45V1384.45C226.5 1432.53 210.975 1479.32 182.235 1517.87L61.1995 1680.2C30.5545 1721.3 14 1771.19 14 1822.46V1822.46C14 1871.3 29.0257 1918.96 57.0382 1958.97L187.273 2144.97C212.805 2181.44 226.5 2224.88 226.5 2269.39V2269.39C226.5 2324.7 205.376 2377.92 167.447 2418.17L76.0665 2515.14C36.2016 2557.44 14 2613.37 14 2671.5V2671.5" stroke="url(#paint0_linear_1_72)" stroke-width="28" stroke-dasharray="24 24" />
                                    <defs>
                                        <linearGradient id="paint0_linear_1_72" x1="120.25" y1="0" x2="120.25" y2="2672" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="white" />
                                            <stop offset="0.04" stop-color="#FDECCB" />
                                            <stop offset="0.125" stop-color="#FF7A00" />
                                            <stop offset="0.25" stop-color="#FF7A00" />
                                            <stop offset="0.375" stop-color="#FF7A00" />
                                            <stop offset="0.5" stop-color="#FF7A00" />
                                            <stop offset="0.625" stop-color="#FF7A00" />
                                            <stop offset="0.75" stop-color="#FF7A00" />
                                            <stop offset="0.875" stop-color="#FF7A00" />
                                            <stop offset="0.915" stop-color="#FDECCB" />
                                            <stop offset="0.995" stop-color="white" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="item timeline-child-right">
                        <div class="timeline-content t_right">

                            <?php if (have_rows('o_results')) {
                                $index = 0;
                                while (have_rows('o_results')) {
                                    the_row();
                                    $index++;
                                    if ($index % 2 != 0) { ?>
                                        <div class="timeline-card">
                                            <div class="timeline-video-container">
                                                <video src="<?php the_sub_field('r_video'); ?>" loop autoplay muted></video>
                                            </div>
                                            <div class="timeline-card-content">
                                                <?php if (have_rows('r_heading')) {
                                                    while (have_rows('r_heading')) {
                                                        the_row(); ?>
                                                        <h4><?php the_sub_field('before'); ?> <span class="highlight"><?php the_sub_field('color_text'); ?></span> <?php the_sub_field('after'); ?></h4>
                                                <?php }
                                                } ?>
                                                <p><?php the_sub_field('r_details'); ?></p>
                                            </div>
                                        </div>
                            <?php }
                                }
                            } ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="magic-behind-para">
        <?php if (have_rows('or_section_bottom_text')) {
            while (have_rows('or_section_bottom_text')) {
                the_row(); ?>
                <p><?php the_sub_field('before'); ?> <span class="highlight"><?php the_sub_field('color_text'); ?></span> <?php the_sub_field('after'); ?></p>
        <?php }
        } ?>
        <div class="shape">
            <img src="<?php the_field('or_shape_image'); ?>" alt="timeline-para-shape">
        </div>
    </div>
</section>
<!-- magic-behind end -->

<!-- plans start -->
<section class="plans" id="plans">
    <div class="plans-bg">
        <?php if (get_field('plans_section_image')): ?>
            <img src="<?php the_field('plans_section_image'); ?>" alt="plans-bg">
        <?php endif; ?>
    </div>
    <div class="container">
        <div class="plans-warp">
            <div class="plans-box">
                <div class="plans-box-content">
                    <h3><?php the_field('plans_section_main_heading'); ?></h3>
                    <p><?php the_field('plans_section_main_content'); ?></p>
                </div>
                <div class="grid">
                    <div class="item">
                        <div class="plan-card">
                            <div class="plan-card-body">
                                <h4><?php the_field('digital_presence_heading'); ?></h4>
                                <p><?php the_field('digital_presence__content'); ?></p>
                                <ul class="check-mark">
                                    <?php if (have_rows('check-mark_repeater')) :
                                        while (have_rows('check-mark_repeater')) : the_row(); ?>
                                            <li data-title="<?php the_sub_field('check_mark_title'); ?>">
                                                <i class="<?php the_sub_field('ri_check_line_icon'); ?>"></i>
                                                <?php the_sub_field('ri_check__heading'); ?>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                    <path opacity="0.3" d="M9 0C4.03743 0 0 4.03743 0 9C0 13.9626 4.03743 18 9 18C13.9626 18 18 13.9626 18 9C18 4.03743 13.9626 0 9 0ZM9 1.35C13.233 1.35 16.65 4.76703 16.65 9C16.65 13.233 13.233 16.65 9 16.65C4.76702 16.65 1.35 13.233 1.35 9C1.35 4.76703 4.76702 1.35 9 1.35ZM9 4.5C8.7613 4.5 8.53239 4.59482 8.3636 4.7636C8.19482 4.93239 8.1 5.1613 8.1 5.4C8.1 5.63869 8.19482 5.86761 8.3636 6.0364C8.53239 6.20518 8.7613 6.3 9 6.3C9.23869 6.3 9.46761 6.20518 9.6364 6.0364C9.80518 5.86761 9.9 5.63869 9.9 5.4C9.9 5.1613 9.80518 4.93239 9.6364 4.7636C9.46761 4.59482 9.23869 4.5 9 4.5ZM8.98945 7.64033C8.81059 7.64313 8.64014 7.7168 8.51556 7.84518C8.39097 7.97355 8.32243 8.14613 8.325 8.325V13.275C8.32374 13.3644 8.34026 13.4533 8.37361 13.5363C8.40697 13.6193 8.45649 13.6948 8.51929 13.7585C8.5821 13.8222 8.65694 13.8728 8.73946 13.9073C8.82198 13.9418 8.91055 13.9596 9 13.9596C9.08945 13.9596 9.17802 13.9418 9.26054 13.9073C9.34306 13.8728 9.4179 13.8222 9.48071 13.7585C9.54351 13.6948 9.59303 13.6193 9.62639 13.5363C9.65974 13.4533 9.67626 13.3644 9.675 13.275V8.325C9.6763 8.23466 9.65944 8.14497 9.62544 8.06126C9.59143 7.97755 9.54097 7.90152 9.47704 7.83767C9.41311 7.77382 9.33701 7.72345 9.25326 7.68955C9.1695 7.65566 9.0798 7.63892 8.98945 7.64033Z" fill="#111111" />
                                                </svg>
                                            </li>
                                    <?php

                                        endwhile;

                                    endif;
                                    ?>
                                </ul>
                            </div>
                            <div class="plan-card-footer">
                                <p><?php the_field('plan_card_pricefirst'); ?></p>
                                <?php
                                $link = get_field('button');
                                if ($link):
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];

                                ?>
                                    <a href="<?php echo esc_url($link_url); ?>" target="_blank" class="primary-btn"><?php echo esc_html($link_title); ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="plan-card preminum">
                            <div class="plan-card-body">
                                <?php the_field('plan_card_preminum_heading'); ?>
                                <p><?php the_field('content'); ?></p>
                                <ul class="check-mark">
                                    <?php if (have_rows('plan_card_preminum_repeater')) :
                                        while (have_rows('plan_card_preminum_repeater')) : the_row(); ?>
                                            <li data-title="<?php the_sub_field('plan_card_preminum_title'); ?>">
                                                <i class="<?php the_sub_field('ri_check_line_text'); ?>"></i>
                                                <?php the_sub_field('ri_check_line_heading'); ?>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                    <path opacity="0.3" d="M9 0C4.03743 0 0 4.03743 0 9C0 13.9626 4.03743 18 9 18C13.9626 18 18 13.9626 18 9C18 4.03743 13.9626 0 9 0ZM9 1.35C13.233 1.35 16.65 4.76703 16.65 9C16.65 13.233 13.233 16.65 9 16.65C4.76702 16.65 1.35 13.233 1.35 9C1.35 4.76703 4.76702 1.35 9 1.35ZM9 4.5C8.7613 4.5 8.53239 4.59482 8.3636 4.7636C8.19482 4.93239 8.1 5.1613 8.1 5.4C8.1 5.63869 8.19482 5.86761 8.3636 6.0364C8.53239 6.20518 8.7613 6.3 9 6.3C9.23869 6.3 9.46761 6.20518 9.6364 6.0364C9.80518 5.86761 9.9 5.63869 9.9 5.4C9.9 5.1613 9.80518 4.93239 9.6364 4.7636C9.46761 4.59482 9.23869 4.5 9 4.5ZM8.98945 7.64033C8.81059 7.64313 8.64014 7.7168 8.51556 7.84518C8.39097 7.97355 8.32243 8.14613 8.325 8.325V13.275C8.32374 13.3644 8.34026 13.4533 8.37361 13.5363C8.40697 13.6193 8.45649 13.6948 8.51929 13.7585C8.5821 13.8222 8.65694 13.8728 8.73946 13.9073C8.82198 13.9418 8.91055 13.9596 9 13.9596C9.08945 13.9596 9.17802 13.9418 9.26054 13.9073C9.34306 13.8728 9.4179 13.8222 9.48071 13.7585C9.54351 13.6948 9.59303 13.6193 9.62639 13.5363C9.65974 13.4533 9.67626 13.3644 9.675 13.275V8.325C9.6763 8.23466 9.65944 8.14497 9.62544 8.06126C9.59143 7.97755 9.54097 7.90152 9.47704 7.83767C9.41311 7.77382 9.33701 7.72345 9.25326 7.68955C9.1695 7.65566 9.0798 7.63892 8.98945 7.64033Z" fill="#111111" />
                                                </svg>
                                            </li>
                                    <?php

                                        endwhile;

                                    endif;
                                    ?>
                                </ul>
                                <div class="appointment-engine">
                                    <?php the_field('appointment_heading'); ?>
                                    <p><?php the_field('appointment_content'); ?></p>
                                </div>
                            </div>
                            <div class="plan-card-footer">
                                <p><?php the_field('plan_card_price'); ?></p>
                                <?php
                                $link = get_field('plan_card_button');
                                if ($link):
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];

                                ?>
                                    <a href="<?php echo esc_url($link_url); ?>" target="_blank" class="primary-btn bg_white"><?php echo esc_html($link_title); ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- plans end  -->
<!-- training start  -->
<section class="training">
    <div class="training-shape">
        <?php if (get_field('training_shape_image')): ?>
            <img src="<?php the_field('training_shape_image'); ?>" alt="training-curve-shape">
        <?php endif; ?>
    </div>
    <div class="container">
        <div class="training-wrap">
            <div class="grid">
                <div class="item">
                    <div class="training_content">
                        <h4><?php the_field('training_section_heading'); ?></h4>
                        <p><?php the_field('training_section_contentes'); ?></p>
                        <p><?php the_field('training_section_sub_content'); ?></p>
                        <ul class="check-mark">
                            <?php if (have_rows('training_section_repeater')) :
                                while (have_rows('training_section_repeater')) : the_row(); ?>
                                    <li data-title="<?php the_sub_field('training_section_title'); ?>">
                                        <i class="<?php the_sub_field('training_section_icheck_icon'); ?>"></i>
                                        <?php the_sub_field('training_section__icon_heading'); ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                            <path opacity="0.3" d="M9 0C4.03743 0 0 4.03743 0 9C0 13.9626 4.03743 18 9 18C13.9626 18 18 13.9626 18 9C18 4.03743 13.9626 0 9 0ZM9 1.35C13.233 1.35 16.65 4.76703 16.65 9C16.65 13.233 13.233 16.65 9 16.65C4.76702 16.65 1.35 13.233 1.35 9C1.35 4.76703 4.76702 1.35 9 1.35ZM9 4.5C8.7613 4.5 8.53239 4.59482 8.3636 4.7636C8.19482 4.93239 8.1 5.1613 8.1 5.4C8.1 5.63869 8.19482 5.86761 8.3636 6.0364C8.53239 6.20518 8.7613 6.3 9 6.3C9.23869 6.3 9.46761 6.20518 9.6364 6.0364C9.80518 5.86761 9.9 5.63869 9.9 5.4C9.9 5.1613 9.80518 4.93239 9.6364 4.7636C9.46761 4.59482 9.23869 4.5 9 4.5ZM8.98945 7.64033C8.81059 7.64313 8.64014 7.7168 8.51556 7.84518C8.39097 7.97355 8.32243 8.14613 8.325 8.325V13.275C8.32374 13.3644 8.34026 13.4533 8.37361 13.5363C8.40697 13.6193 8.45649 13.6948 8.51929 13.7585C8.5821 13.8222 8.65694 13.8728 8.73946 13.9073C8.82198 13.9418 8.91055 13.9596 9 13.9596C9.08945 13.9596 9.17802 13.9418 9.26054 13.9073C9.34306 13.8728 9.4179 13.8222 9.48071 13.7585C9.54351 13.6948 9.59303 13.6193 9.62639 13.5363C9.65974 13.4533 9.67626 13.3644 9.675 13.275V8.325C9.6763 8.23466 9.65944 8.14497 9.62544 8.06126C9.59143 7.97755 9.54097 7.90152 9.47704 7.83767C9.41311 7.77382 9.33701 7.72345 9.25326 7.68955C9.1695 7.65566 9.0798 7.63892 8.98945 7.64033Z" fill="#111111" />
                                        </svg>
                                    </li>
                            <?php

                                endwhile;

                            endif;
                            ?>
                        </ul>
                    </div>
                </div>
                <div class="item">
                    <div class="training_img">

                        <?php
                        // Get the first link (Plan Card Button)
                        $link1 = get_field('training_section_button');
                        if ($link1):
                            $link_url1 = $link1['url'];
                            $link_title1 = $link1['title'];
                        ?>
                            <a href="<?php echo esc_url($link_url1); ?>" class="primary-btn yellow-bg"><?php echo esc_html($link_title1); ?></a>
                        <?php endif; ?>

                        <!-- Display price (adjust field name as needed) -->
                        <p><?php the_field('training_section_content'); ?></p>

                        <?php
                        // Get the second link (Choose Plan Button)
                        $link2 = get_field('training_section_button2');
                        if ($link2):
                            $link_url2 = $link2['url'];
                            $link_title2 = $link2['title'];
                        ?>
                            <a href="<?php echo esc_url($link_url2); ?>" target="_blank" class="primary-btn bg_white"><?php echo esc_html($link_title2); ?></a>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- training end  -->
<!-- comparison start -->
<section class="comparison" id="comparison" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/comparison-bg.svg');">

    <div class="container">
        <div class="heading">
            <?php the_field('comparison_section_main_heading'); ?>
        </div>
        <p class="sub-title"><?php the_field('comparison_section_main_content'); ?></p>
        <?php if (have_rows('comparison_items_reapter')): ?>
            <div class="comparison-content">
                <div class="grid">
                    <?php
                    the_row(); ?>
                    <!-- Left Column -->
                    <div class="item">

                        <?php $list_count = 0;
                        if (have_rows('left_list_items')): ?>
                            <div class="comparison-list bg-orange">
                                <ul>
                                    <?php while (have_rows('left_list_items')): the_row();
                                        $list_count++;  ?>
                                        <li><?php the_sub_field('left_list_item_heading'); ?></li>
                                    <?php endwhile; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                    </div>
                    <!-- VS Column -->
                    <div class="item">
                        <div class="comparison-vs-img">
                            <div class="cover-line"></div>
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/comparison-vs.svg" alt="comparison">
                            <div class="test-vs">
                                <?php for ($i = 0; $i < $list_count; $i++) {
                                    echo '<span class="vs_animation">vs</span>';
                                } ?>

                            </div>
                        </div>
                    </div>
                    <!-- Right Column -->
                    <div class="item">

                        <?php if (have_rows('right_list_items')): ?>
                            <div class="comparison-list bg_white">
                                <ul>
                                    <?php while (have_rows('right_list_items')): the_row(); ?>
                                        <li><?php the_sub_field('right_list_item_heading'); ?></li>
                                    <?php endwhile; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
                <!-- End of the Single Item Block -->
            </div>
        <?php endif; ?>
    </div>
    <div class="inverting-sec">
        <h2><?php the_field('inverting_section_heading'); ?></h2>
        <div class="grid">
            <?php if (have_rows('inverting_card_repeater')) :
                while (have_rows('inverting_card_repeater')) : the_row(); ?>
                    <div class="item">
                        <div class="inverting-card">
                            <div class="inverting-logo">
                                <img src="<?php the_sub_field('inverting_card__image'); ?>" alt="investing-logo-1">
                            </div>
                            <h4><?php the_sub_field('inverting_card__heading'); ?></h4>
                            <p><?php the_sub_field('inverting_card__content'); ?></p>
                        </div>
                    </div>
            <?php

                endwhile;

            endif;
            ?>
            <!-- <div class="item">
                    <div class="inverting-card">
                        <div class="inverting-logo">
                            <img src="<?php //echo get_stylesheet_directory_uri();
                                        ?>/assets/images/investing-logo-2.svg" alt="investing-logo-2">
                        </div>
                        <h4>Attracts Quality Employees: </h4>
                        <p>A respected brand attracts top talent and loyal customers.</p>
                    </div>
                </div> -->
            <!-- <div class="item">
                    <div class="inverting-card">
                        <div class="inverting-logo">
                            <img src="<?php //echo get_stylesheet_directory_uri();
                                        ?>/assets/images/investing-logo-3.svg" alt="investing-logo-3">
                        </div>
                        <h4>Agile Expansion: </h4>
                        <p>A well-established brand easily pivots into new markets.</p>
                    </div>
                </div> -->
        </div>
    </div>
    </div>
</section>
<!-- comparison end  -->

<!-- how-it_works Start -->
<section class="how-it_works" id="how-it_works">
    <div class="how-work-shape">
        <img src="<?php the_field('w_shape_image'); ?>" alt="how-work-shape">
    </div>
    <div class="container">
        <?php if (have_rows('w_section_heading')) {
            while (have_rows('w_section_heading')) {
                the_row(); ?>

                <h2 class="section-title"><?php the_sub_field('before'); ?> <span class="highlight"><?php the_sub_field('color_text'); ?></span>:</h2>
        <?php }
        } ?>
        <div class="how-it_works-box">
            <?php
            $box_count = 0;
            $total_box = 0;
            if (have_rows('w_points')):
                $modal_count = 11;
                //$one = 1;
                while (have_rows('w_points')): the_row();
                    $box_count++;
                    $heading = get_sub_field('p_heading');
                    $details = get_sub_field('p_details');
                    $modal_id = 'exampleModal' . $modal_count;
            ?>
                    <div class="how-card <?php echo $modal_count - 10; ?>" id="how-card-id" data-bs-toggle="modal" data-bs-target="#<?php echo $modal_id; ?>">
                        <h4>0<?php echo $modal_count - 10; ?></h4>
                        <p><?php the_sub_field('p_heading'); ?></p>
                    </div>
            <?php
                    $modal_count++;
                endwhile;
            endif;
            // $total_box=$box_count;
            // echo $total_box;
            ?>
        </div>
    </div>
</section>
<!-- how-it_works end  -->

<!-- how-card-modal start -->
<?php if (have_rows('w_points')):
    $modal_count = 11;
    while (have_rows('w_points')): the_row();
        $heading = get_sub_field('p_heading');
        $details = get_sub_field('p_details');
        $modal_id = 'exampleModal' . $modal_count;
?>
        <div class="how-card-modal">
            <div class="modal fade" id="<?php echo $modal_id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <h4><?php the_sub_field('p_heading'); ?></h4>
                            <!-- <h4><?php // echo esc_html($heading); 
                                        ?></h4> -->
                            <p><?php echo esc_html($details); ?></p>
                        </div>
                        <div class="modal-footer">

                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
        $modal_count++;
    endwhile;
endif; ?>
<!-- how-card-modal end -->

<!-- client-story start -->
<section class="client-story" id="client-story">
    <div class="container">
        <?php if (have_rows('sc_heading')) {
            while (have_rows('sc_heading')) {
                the_row(); ?>
                <h2 class="section-title"><?php the_sub_field('before'); ?> <span class="highlight"><?php the_sub_field('color_text'); ?></span> <?php the_sub_field('after'); ?></h2>
        <?php }
        } ?>

        <div class="client-story-wrap">
            <div class="grid grid-cols-3">
                <?php if (have_rows('c_stories')):
                    $modal_count = 20;
                    while (have_rows('c_stories')): the_row();
                        $heading = get_sub_field('heading');
                        $image = get_sub_field('image');
                        $modal_id = 'exampleModal' . $modal_count;
                ?>
                        <div class="item">
                            <div class="client-story-card" data-bs-toggle="modal" data-bs-target="#<?php echo $modal_id; ?>">
                                <div class="hover-img">
                                    <?php if ($image): ?>
                                        <img src="<?php echo $image; ?>" alt="<?php echo $heading; ?>">
                                    <?php endif; ?>
                                </div>
                                <button>Case Study <?php echo $modal_count - 19; ?>:</button>
                                <h3><?php echo esc_html($heading); ?></h3>
                                <a href="#">READ CASE <i class="ri-arrow-right-up-line"></i></a>
                            </div>
                        </div>
                <?php
                        $modal_count++;
                    endwhile;
                endif; ?>
            </div>
        </div>
    </div>
</section>
<!-- client-story end  -->
<!-- client-story-card modal start  -->
<div class="client-story-card-modal">
    <?php if (have_rows('c_stories')):
        $modal_count = 20;
        while (have_rows('c_stories')): the_row();
            $modal_id = 'exampleModal' . $modal_count;
    ?>
            <div class="modal fade" id="<?php echo $modal_id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <ul>
                                <?php if (have_rows('content')):
                                    while (have_rows('content')): the_row();
                                        $content_heading = get_sub_field('heading');
                                        $detail = get_sub_field('detail');
                                ?>
                                        <li>
                                            <h4><?php echo esc_html($content_heading); ?></h4>
                                            <p><?php echo esc_html($detail); ?></p>
                                        </li>
                                <?php endwhile;
                                endif; ?>
                            </ul>
                        </div>
                        <div class="modal-footer"></div>
                    </div>
                </div>
            </div>
    <?php
            $modal_count++;
        endwhile;
    endif; ?>
</div>
<!-- client-story-card modal end -->



<section class="secret-sauce">
    <div class="secret-curve-shape">
        <img src="<?php the_field('ss_shape_image'); ?>" alt="secret-curve-shape">
    </div>
    <div class="container">
        <div class="secret-sauce-wrap">
            <div class="grid grid-cols-2">
                <div class="item">
                    <div class="secret-sauce-cont">
                        <?php if (have_rows('ss_heading')) {
                            while (have_rows('ss_heading')) {
                                the_row(); ?>
                                <h2 class="section-title"><?php the_sub_field('before'); ?> <span class="highlight"><?php the_sub_field('color_text'); ?></span> <?php the_sub_field('after'); ?></h2>
                                <?php }
                        }

                        if (have_rows('sub_sections')) {
                            while (have_rows('sub_sections')) {
                                the_row();

                                if (have_rows('sub_group')) {
                                    while (have_rows('sub_group')) {
                                        the_row(); ?>
                                        <?php the_sub_field('content'); ?>
                        <?php }
                                }
                            }
                        } ?>

                    </div>
                </div>

                <?php if (have_rows('sub_sections')): ?>
                    <?php while (have_rows('sub_sections')): the_row(); ?>

                        <?php if (have_rows('sub_group')): ?>
                            <?php while (have_rows('sub_group')): the_row(); ?>
                                <div class="item">
                                    <div class="secret-sauce-img">
                                        <img src="<?php the_sub_field('image'); ?>" alt="secret-img-1">
                                        <div class="social-float-logos">
                                            <?php
                                            $id_mappings = array(
                                                'LinkedIn' => 'LinkedIn',
                                                'YouTube' => 'YouTube',
                                                'Twitter' => 'Twitter',
                                                'Instagram' => 'Instagram'
                                            );

                                            if (have_rows('floating_logos')): ?>
                                                <?php while (have_rows('floating_logos')): the_row();
                                                    $logo_image = get_sub_field('logo_images'); // Image URL from the field
                                                    $logo_id = 'default-logo'; // Default ID if no match is found

                                                    foreach ($id_mappings as $keyword => $id) {
                                                        if (strpos($logo_image, $keyword) !== false) {
                                                            $logo_id = $id;
                                                            break;
                                                        }
                                                    }
                                                ?>
                                                    <img src="<?php echo esc_url($logo_image); ?>" id="<?php echo esc_attr($logo_id); ?>" alt="<?php echo esc_attr($logo_id); ?>">
                                                <?php endwhile; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>

                        <?php if (have_rows('sub_group2')): ?>
                            <?php while (have_rows('sub_group2')): the_row(); ?>
                                <div class="item">
                                    <div class="secret-sauce-img">
                                        <img src="<?php the_sub_field('image'); ?>" alt="secret-img-2">
                                        <div class="social-float-logos">
                                            <?php
                                            $id_mappings = array(
                                                'Facebook' => 'Facebook',
                                                'Dribbble' => 'Dribbble',
                                                'Messenger' => 'Messenger',
                                                'Pinterest' => 'Pinterest'
                                            );

                                            if (have_rows('floating_logos')): ?>
                                                <?php while (have_rows('floating_logos')): the_row();
                                                    $logo_images = get_sub_field('logo_images'); // Image URL from the field
                                                    $logo_id = 'default-logo'; // Default ID if no match is found

                                                    foreach ($id_mappings as $keyword => $id) {
                                                        if (strpos($logo_images, $keyword) !== false) {
                                                            $logo_id = $id;
                                                            break;
                                                        }
                                                    }
                                                ?>
                                                    <img src="<?php echo esc_url($logo_images); ?>" id="<?php echo esc_attr($logo_id); ?>" alt="<?php echo esc_attr($logo_id); ?>">
                                                <?php endwhile; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="secret-sauce-cont">
                                        <?php the_sub_field('content'); ?>
                                        <div class="partner-highlight">
                                            <?php if (have_rows('highlight_area')): ?>
                                                <?php while (have_rows('highlight_area')): the_row(); ?>
                                                    <p><?php the_sub_field('content'); ?></p>
                                                    <img src="<?php the_sub_field('image'); ?>" alt="partner-highlight-logo">
                                                <?php endwhile; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>

                    <?php endwhile; ?>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<!-- testimonial start  -->
<section class="testimonial">
    <div class="container">
        <div class="testimonial-content">
            <div class="testimonial-card-warp">
                <div class="grid grid-cols-4">
                    <?php if (have_rows('profiles')) {
                        while (have_rows('profiles')) {
                            the_row(); ?>
                            <div class="item">
                                <div class="testimonial-card">
                                    <div class="card_img">
                                        <img src="<?php the_sub_field('image'); ?>" alt="testimonial-1">
                                    </div>
                                    <div class="card_content">
                                        <h4><?php the_sub_field('name'); ?></h4>
                                        <span><?php the_sub_field('designation'); ?></span>
                                    </div>
                                </div>
                            </div>
                    <?php }
                    } ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- testimonial end  -->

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

<style>
    .how-card {
        transition: background-color 0.3s ease;
    }

    .how-card.hovered {
        background-color: orange;
    }

    .slider {
        width: 100% !important;
        margin: 20px 0 !important;
    }

    .slider-button {
        position: absolute !important;
        transition: transform 0.3s ease !important;
        /* Smooth rotation */
    }
</style>



<!-- <script>

const comparisonSection = document.querySelector('.comparison-content');

let scrollTimeout;

comparisonSection.addEventListener('wheel', (event) => {
    event.preventDefault(); // Default scrolling ko rokna

    clearTimeout(scrollTimeout); // Pichla timeout clear karna

    scrollTimeout = setTimeout(() => {
        // Scroll direction
        const delta = event.deltaY > 0 ? 150 : -150; // Up ya down scroll
        window.scrollBy({
            top: delta,
            behavior: 'smooth' // Smooth scrolling
        });
    }, 100); // Delay before scrolling
});

    const startBgFrom = $('.comparison-content').position().top;
const bgHeight = $('.comparison-vs-img').height();
const vsHeight = $('.comparison-list').height();
// $('.comparison-list').css('height', `${vsHeight}px`);

$('.cover-line').css('height', `${bgHeight}px`);

let currentAnimationIndex = 80; // Track the current visible animation index
const scrollThreshold = 10; // Minimum scroll distance to trigger an animation change
const scrollSensitivity = 1; // Sensitivity factor for scroll height reduction

$(window).scroll(function () {
  const scroll = $(window).scrollTop();
  const newBgHeight = Math.max(0, startBgFrom - (scroll * scrollSensitivity)); // Reduce height by scrollSensitivity pixels

  // console.log(`scroll: ${scroll}`);
  console.log(`newBgHeight: ${newBgHeight}`);
  console.log(`scroll: ${scroll}`);
  // Update cover-line height
  if (newBgHeight <= bgHeight) {
    $('.cover-line').css('height', `${newBgHeight}px`);
  } else {
    $('.cover-line').css('height', `${bgHeight}px`);
  }

  // Manage visibility of vs_animation elements
  let foundCurrent = false; // Track if we found the current animation
  $('.vs_animation').each(function(index) {
    const animationTop = $(this).offset().top; // Get the position of each animation

    // Check if the scroll position is past the animation
    if (scroll + $('.comparison-content').outerHeight() > animationTop - scrollThreshold) {
      // Only show the animation if it's not already visible
      if (currentAnimationIndex !== index) {
        // If it's a new animation, reset the previous one
        if (currentAnimationIndex !== -1) {
          $('.vs_animation').eq(currentAnimationIndex).removeClass('vault').css('opacity', '0'); // Hide previous animation
        }
        $(this).addClass('vault').css('opacity', '1'); // Show current animation
        currentAnimationIndex = index; // Update the current animation index
      }
      foundCurrent = true; // Set foundCurrent to true
    }
  });

  // If no current animation is found, reset
  if (!foundCurrent && currentAnimationIndex !== -1) {
    $('.vs_animation').eq(currentAnimationIndex).removeClass('vault').css('opacity', '0');
    currentAnimationIndex = -1; // Reset the current animation index
  }
 
});
</script> -->

<style>
    /* aman */
    @media (max-width: 767px) {
        .comparison-vs-img .test-vs span:nth-child(4) {
            opacity: 1 !important;
            transform: rotate(-90deg) translateX(-18px);
        }

        .comparison-vs-img .test-vs span {
            opacity: 0 !important;
        }
    }

    .cover-line {
        background: #000000;
        width: 35px;
        left: -11px;
        height: 95%;
        position: absolute;
        bottom: 0;
    }


    .vs_animation {
        opacity: 0;
    }

    .vs_animation.vault {
        transition: opacity 0.5s ease;
        animation: pulse2 2s infinite;

    }


    .vault {
        opacity: 1;
    }

    @keyframes pulse2 {
        0% {
            -webkit-box-shadow: 0 0 0 0 rgb(255 122 0);
        }

        70% {
            -webkit-box-shadow: 0 0 0 18px rgb(255 122 0 / 5%);
        }

        100% {
            -webkit-box-shadow: 0 0 0 0 rgba(7, 150, 194, 0);
        }
    }

    @keyframes pulse3 {
        0% {
            -webkit-box-shadow: 0 0 0 0 rgb(255 122 0);
        }

        70% {
            -webkit-box-shadow: 0 0 0 19px rgba(7, 150, 194, 0);
        }

        100% {
            -webkit-box-shadow: 0 0 0 0 rgba(7, 150, 194, 0);
        }
    }

    .timeline-numb span {
        animation: pulse3 2s infinite;
    }

    .dynamic-line {
        background: #ffffff;
        width: calc(100% + 60px);
        left: -32px;
        height: 95%;
        position: absolute;
        bottom: 0;
        z-index: 99999;
        transition: height 0.3s ease;
    }

    .item.timeline-child-center {
        position: relative;
    }

    /* .dynamic-line {
  transition: height 0.5s ease-in-out;
  height: 0; 
}

.animated {
  height: 100%; 
} */
</style>







<!-- for magic section -->
<script>
    $(document).ready(function() {
        // Ensure that the magic-behind and dynamic line elements exist before proceeding
        if ($('.magic-behind').length && $('.dynamic-line').length) {

            // Get the top position of the magic-behind section
            const magicBehindTop = $('.magic-behind').offset().top;
            const magicBehindHeight = $('.magic-behind').outerHeight(); // Full height of the magic-behind section
            const maxLineHeight = $('.item.timeline-child-center').outerHeight(); // Max height the dynamic line starts with

            // Set the default height of the dynamic line to 100% or maxLineHeight
            $('.dynamic-line').css('height', `${maxLineHeight}px`);

            $(window).on('scroll', function() {
                var scrollPosition = $(window).scrollTop();

                // Check if the scroll position is within the magic-behind section
                if (scrollPosition >= magicBehindTop && scrollPosition <= (magicBehindTop + magicBehindHeight)) {
                    // Calculate the percentage of scroll within the magic-behind section
                    const scrollInMagicBehind = scrollPosition - magicBehindTop;

                    // Calculate how much to reduce the height by 100 pixels per scroll event
                    const newLineHeight = Math.max(maxLineHeight - Math.floor(scrollInMagicBehind / 100) * 120, 0);

                    // Apply the new height to the dynamic line
                    $('.dynamic-line').css('height', `${newLineHeight}px`);

                } else if (scrollPosition < magicBehindTop) {
                    // Before reaching the magic-behind, set the height to maxLineHeight
                    $('.dynamic-line').css('height', `${maxLineHeight}px`);

                } else if (scrollPosition > (magicBehindTop + magicBehindHeight)) {
                    // After scrolling past the magic-behind, set the height to 0
                    $('.dynamic-line').css('height', `0px`);
                }
            });
        }
    });
</script>