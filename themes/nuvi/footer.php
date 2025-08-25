<!-- footer start  -->
<footer class="site-footer">
    <div class="footer-shape">
        <?php $image = get_field('footer-shape-image', 'options');
        if ($image) : ?>
            <img src="<?php echo esc_url($image['url']); ?>" alt="footer-shape">
        <?php endif; ?>
    </div>
    <div class="footer-logo">

        <?php
        $image = get_field('footer_logo_image', 'options');
        if ($image) : ?>
            <img src="<?php echo esc_url($image['url']); ?>" alt="site-logo">
        <?php endif; ?>
    </div>
    <div class="container">
        <div class="footer-content">
            <div class="footer-top">
                <div class="buttons">
                    <?php
                    $link = get_field('book_now_button', 'options');
                    if ($link):
                        $link_url = $link['url'];
                        $link_title = $link['title'];
                        $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>

                        <a class="primary-btn" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>

                    <?php endif;
                    $link = get_field('order_now_button', 'options');
                    if ($link):
                        $link_url = $link['url'];
                        $link_title = $link['title'];
                        $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>

                        <a class="primary-btn bg-transparent" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>

                    <?php endif; ?>
                </div>

                <div class="footer-social">
                    <?php
                    if (have_rows('footer-social', 'options')) :
                        while (have_rows('footer-social', 'options')) : the_row();
                            $link = get_sub_field('social_icon_link', 'options');
                            if ($link) :
                                $link_url = $link['url'];
                                $link_title = $link['title'];
                    ?>
                                <a href="<?php echo esc_url($link_url); ?>" target="_blank"><i class=" <?php echo esc_html($link_title); ?>" aria-hidden="true"></i></a>
                    <?php endif;
                        endwhile;
                    endif;
                    ?>
                </div>
            </div>

            <div class="footer-middle">
                <div class="grid">

                    <!-- <div class="item">
                        <div class="f-about">
                            <h4><?php //the_field('about_us_heading', 'options'); 
                                ?></h4>
                            <?php //wp_nav_menu(array(
                            // 'menu' => "Footer1",
                            //  'menu_class'        => "f-about",
                            // 'container'      => 'true',
                            // 'theme_location'    => " Secondary menu",

                            //  )); 
                            ?>
                        </div>
                    </div>
                    <div class="item">
                        <div class="f-expert">
                            <h4><?php //the_field('expertise_heading', 'options'); 
                                ?></h4>
                            <?php //wp_nav_menu(array(
                            //  'menu' => "Expertise",
                            // 'menu_class'        => "f-expert",
                            // 'container'      => 'true',
                            // 'theme_location'    => "Tertiary Menu",

                            // ));
                            ?>
                        </div>
                    </div>
                    <div class="item">
                        <div class="f-customer">
                            <h4><?php //the_field('for_customers', 'options'); 
                                ?></h4>
                            <?php //wp_nav_menu(array(
                            //  'menu' => "For customers",
                            //  'menu_class'        => "item",
                            //  'container'      => 'true',
                            //  'theme_location'    => " Fourth Menu",

                            // )); 
                            ?>
                        </div>
                    </div> -->


                    <div class="item">
                        <div class="f-contact">
                            <?php
                            $link = get_field('telephone', 'options');
                            if ($link):
                                $link_url = $link['url'];
                                $link_title = $link['title'];

                            ?>
                                <h5>
                                    <a href="<?php echo esc_url($link_url); ?>">
                                        <?php echo esc_html($link_title); ?>
                                    </a>
                                </h5>
                            <?php endif; ?>

                            <!-- <p><a href="<?php //echo esc_url('mailto:' . antispambot(get_field('email', 'options')));
                                                ?>"><?php // echo esc_html(antispambot(get_field('email', 'options')));
                                                    ?></a></p> -->
                            <?php
                            $link = get_field('email_id', 'options');
                            if ($link):
                                $link_url = $link['url'];
                                $link_title = $link['title'];

                            ?>
                                <p>
                                    <a href="<?php echo esc_url($link_url); ?>">
                                        <?php echo esc_html($link_title); ?>
                                    </a>
                                </p>
                            <?php endif; ?>

                            <div class="address">
                                <p><?php the_field('address', 'options'); ?></p>
                                <!-- <p>Los Angeles</p> -->
                            </div>
                            <!-- <div class="timing">
                                <h6><?php //the_field('timing', 'options');
                                    ?></h6>
                                <div class="days">
                                    <?php //the_field('timing_in_days', 'options');
                                    ?>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>

            </div>
            <div class="footer-bottom">
                <p><?php the_field('copyright-section', 'options'); ?></p>
                <p>
                    <?php
                    // the_field('copyright-section_heading', 'options'); 
                    $privacy_policy = get_field('copyright-section_heading', 'options');
                    $privacy_url = $privacy_policy['url'];
                    $privacy_title = $privacy_policy['title'];
                    if ($privacy_policy) {
                    ?>
                    <a href="<?php echo esc_url($privacy_url); ?>"><?php echo esc_html($privacy_title); ?></a>
                    <?php } ?>
                </p>


                <div class="iqsay_logo">
                    <?php if (have_rows('hcp_section', 'options')) {
                        while (have_rows('hcp_section', 'options')) {
                            the_row();   ?>
                            <a href="<?php the_sub_field('page_link', 'options'); ?>" target="_blank">
                                <img class="without_hvr" alt="hcp-logo" src="<?php the_sub_field('image_1', 'options'); ?>">
                                <img class="with_hvr" alt="hcp-logo" src="<?php the_sub_field('image_2', 'options'); ?>">
                            </a>
                    <?php }
                    } ?>
                </div>
            </div>

        </div>
    </div>
</footer>
<!-- footer end  -->

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-YHRD567FCE"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'G-YHRD567FCE');
</script>

<script src="<?php echo get_stylesheet_directory_uri(); ?>/assets/js/jquery.js"></script>
<script src="<?php echo get_stylesheet_directory_uri(); ?>/assets/js/bootstrap.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="<?php echo get_stylesheet_directory_uri(); ?>/assets/js/custom.js?ver=<?php echo time(); ?>"></script>
 <!-- Accessibility Code for "nuvilocal.com" -->
<script>
/*
Want to customize your button? visit our documentation page:
https://login.equalweb.com/custom-button
*/
window.interdeal = {
    get sitekey (){ return "6031fa1df2c78e454f22fc17285806de"} ,
    get domains(){
        return {
            "js": "https://cdn.equalweb.com/",
            "acc": "https://access.equalweb.com/"
        }
    },
    "Position": "left",
    "Menulang": "EN",
    "draggable": true,
    "btnStyle": {
        "vPosition": [
            "100%",
            "80%"
        ],
        "margin": [
            "0%",
            "0"
        ],
        "scale": [
            "0.5",
            "0.5"
        ],
        "color": {
            "main": "#ff7a00",
            "second": "#ffffff"
        },
        "icon": {
            "outline": false,
            "outlineColor": "#ffffff",
            "type":  1 ,
            "shape": "circle"
        }
    },
                              
};

(function(doc, head, body){
    var coreCall             = doc.createElement('script');
    coreCall.src             = interdeal.domains.js + 'core/5.1.15/accessibility.js';
    coreCall.defer           = true;
    coreCall.integrity       = 'sha512-IuFBhiBlQSJQU8muh9DCDRAPPfo0jqX3OXD7fBvmzPt7K0InWtrkQ662YgJWeG5zSu94WoonZn61uUUDII00eA==';
    coreCall.crossOrigin     = 'anonymous';
    coreCall.setAttribute('data-cfasync', true );
    body? body.appendChild(coreCall) : head.appendChild(coreCall);
})(document, document.head, document.body);
</script>


<?php wp_footer(); ?>
</body>

</html>