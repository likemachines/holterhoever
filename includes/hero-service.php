<div class="hero section hero--service">
    <div class="container-fluid">
        <div class="row row--back">
            <div class="col">
            <?php 
                $link = get_field('hero_button');
                if( $link ): 
                $link_url = $link['url'];
                $link_title = $link['title'];
                $link_target = $link['target'] ? $link['target'] : '_self';
                ?>
                <a class="button button--back" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
                    <span>
                        <span data-hover="<?php echo esc_html( $link_title ); ?>">
                            <?php _e('zurück', 'novaz'); ?>
                        </span>
                    </span>
                </a>
            <?php endif; ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 offset-md-6">
                <span class="section__title">
                    <?php the_field('hero_title'); ?>
                </span>
                <h1>
                    <?php the_field('hero_headline'); ?>
                </h1>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <?php /*
                <div class="hero__contact">
                    <?php include('block-contact.php'); ?>
                </div>
                */ ?>
            </div>
            <div class="col-md-6 offset-md-2">
                <?php 
                $image = get_field('hero_image');
                $size = 'full'; // (thumbnail, medium, large, full or custom size)
                if( $image ) {
                    echo wp_get_attachment_image( $image, $size, '', array('class' => 'responsive') );
                } ?>
                <?php the_field('hero_content'); ?>
            </div>
        </div>
    </div>
</div>