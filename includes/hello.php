<div class="hello section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <span class="section__number">
                    <span></span> <span><?php the_field('hello_nr'); ?></span> <?php the_field('hello_number'); ?>
                </span>
            </div>
            <div class="col-md-6">
                <span class="section__title">
                    <?php the_field('hello_title'); ?>
                </span>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 offset-md-6">
                <h2>
                    <?php the_field('hello_headline'); ?>
                </h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 col-lg-3 order-2 order-md-1">
                <?php the_field('hello_content'); ?>
                 <?php 
            $link = get_field('hello_button');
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
            <div class="col-md-6 offset-md-2 offset-lg-3 order-1 order-md-2">
            <?php 
            $image = get_field('hello_image');
            $size = 'full'; // (thumbnail, medium, large, full or custom size)
            if( $image ) {
                echo wp_get_attachment_image( $image, $size, '', array('class' => 'responsive') );
            } ?>

            </div>
        </div>
        <div class="row">
            <div class="col-md-6 offset-md-6 d-flex">
           
            </div>
        </div>
    </div>
</div>