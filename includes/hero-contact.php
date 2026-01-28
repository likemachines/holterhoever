<div  class="hero section hero--service hero--contact">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <span class="section__number">
                    <span></span> <span><?php the_field('hero_nr'); ?></span> <?php the_field('hero_title'); ?>
                </span>
              
            </div>
            <div class="col-md-6">
                <h1>
                    <?php the_field('hero_headline'); ?>
                </h1>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 order-md-1 order-2">
                <div class="hero__contact">
                    <div class="row">
                        <div class="col-md-4">
                            <?php the_field('contact_info'); ?>
                        </div>
                        <div class="col-md-4">
                            <?php the_field('contact_info_right'); ?>
                        </div>
                    </div>
                    <?php 
                    $link = get_field('hero_button');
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
            <div class="col-md-6 offset-md-2 order-1 order-md-2">
                <?php 
                $image = get_field('hero_image');
                $size = 'full'; // (thumbnail, medium, large, full or custom size)
                if( $image ) {
                    echo wp_get_attachment_image( $image, $size, '', array('class' => 'responsive') );
                } ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <h2 class="form"><?php the_field('form_headline'); ?></h2>
            </div>
            <div class="col-md-6">
                <div class="hero__form">
                    <?php echo do_shortcode('[contact-form-7 id="7e3bc98" title="Kontaktformular 1"]'); ?>
                </div>
            </div>
        </div>
    </div>
</div>