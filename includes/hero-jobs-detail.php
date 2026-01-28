<div class="hero section hero--service hero--team hero--jobs-detail">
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
                            <?php echo esc_attr( $link_title ); ?>
                        </span>
                    </span>
                </a>
            <?php endif; ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 order-md-1 order-2 d-flex">
                <div class="we">
                    <span class="section_title">
                    <?php the_field('we_headline'); ?>
                    </span>
                    <?php the_field('we_content'); ?>
                    <?php 
                    $link = get_field('we_button');
                    if( $link ): 
                    $link_url = $link['url'];
                    $link_title = $link['title'];
                    $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                    <a class="button" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
                        <span>
                            <span data-hover="<?php echo esc_html( $link_title ); ?>">
                                <?php echo esc_attr( $link_title ); ?>
                            </span>
                        </span>
                    </a>
                <?php endif; ?>
                </div>
                
            </div>
            <div class="col-md-6 offset-md-2 order-1 order-md-2">
                <h1 class="section__title">
                    <?php the_title(); ?>
                </h1>
                <div class="jobdesc h1">
                    <?php the_field('content'); ?>
                </div>
            </div>
        </div>
    </div>
</div>