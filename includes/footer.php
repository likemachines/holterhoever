<div class="footer-contact section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <span class="section__number">
                    <span></span> <span><?php the_field('footer_nr'); ?></span> <?php the_field('footer_number'); ?>
                </span>
            </div>
            <div class="col-md-6">
                <span class="section__title">
                    <?php the_field('footer_title'); ?>
                </span>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <h2>
                    <?php the_field('footer_headline'); ?>
                </h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="map">
                    <?php the_field('footer_map'); ?>
                </div>
                <div class="footer-contact__contact footer-contact__contact--visible-xs">
                    <?php the_field('footer_contact'); ?>
                </div>
            </div>
            <div class="col-md-6">
            <?php 
            $image = get_field('footer_image');
            $size = 'full'; // (thumbnail, medium, large, full or custom size)
            if( $image ) {
                echo wp_get_attachment_image( $image, $size, '', array('class' => 'responsive') );
            } ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 offset-md-6">
                <h2>
                    <?php the_field('footer_headline_bottom'); ?>
                </h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="footer-contact__contact footer-contact__contact--hidden-xs">
                    <?php the_field('footer_contact'); ?>
                    <?php 
                $link = get_field('footer_button');
                if( $link ): 
                    $link_url = $link['url'];
                    $link_title = $link['title'];
                    $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                    <a class="button" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
                        
                        <span>
                            <span data-hover="<?php echo esc_html( $link_title ); ?>">
                                <?php echo esc_html( $link_title ); ?>
                            </span>
                        </span>
                    </a>
                <?php endif; ?>
                </div>
            </div>
            <div class="col-md-6">
                <ul class="footer-contact__services">
                <?php if( have_rows('footer_services') ): while( have_rows('footer_services') ) : the_row(); 
                    $servce = get_sub_field('service');
                    $icon = get_sub_field('icon');
                    $icontype = get_sub_field('icon_type');
                ?>
                <li>
                    <span><?php echo $servce; ?></span>
                    <span class="icon icon-<?php echo $icontype; ?>"><?php echo $icon; ?></span>
                </li>
                <?php endwhile; endif; ?>
                </ul>
            </div>
        </div>
        
    </div>
</div>