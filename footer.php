
<footer id="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <nav id="footer__navigation">
                    <?php $defaults = array(
                        'theme_location'  => 'header',
                        'menu'            => '',
                        'container'       => '',
                        'container_class' => '',
                        'container_id'    => '',
                        'menu_class'      => 'footer__navigation__list',
                        'menu_id'         => '',
                        'echo'            => true,
                        'fallback_cb'     => '',
                        'before'          => '',
                        'after'           => '',
                        'link_before'     => '',
                        'link_after'      => '',
                        'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        'depth'           => 0,
                        'walker'          => '',
                    );
                    wp_nav_menu( $defaults ); ?>
                </nav>
            </div>
            <div class="col-md-2 d-flex">
                <div class="footer__content">
                    <?php the_field('footer_content', 'options'); ?>
                </div>
            </div>
             <div class="col-md-4 d-flex">
                <nav id="footer__sidenav">
                    <?php $defaults = array(
                        'theme_location'  => 'footer',
                        'menu'            => '',
                        'container'       => '',
                        'container_class' => '',
                        'container_id'    => '',
                        'menu_class'      => 'footer__navigation__list',
                        'menu_id'         => '',
                        'echo'            => true,
                        'fallback_cb'     => '',
                        'before'          => '',
                        'after'           => '',
                        'link_before'     => '',
                        'link_after'      => '',
                        'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        'depth'           => 0,
                        'walker'          => '',
                    );
                    wp_nav_menu( $defaults ); ?>
                </nav>
            </div>
        </div>
        <div class="row">
            <div class="col-md-9 d-flex">
                
            </div>
            <div class="col-md-3">
                 <a id="footer__logo" href="<?php bloginfo('url'); ?>" title="<?php bloginfo('name'); ?>">
                    <img src="<?php bloginfo('template_url'); ?>/assets/img/logo-footer.svg" alt="<?php bloginfo('name'); ?>" />
                </a>
            </div>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>