<div class="section hero hero--service hero--team">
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
            <div class="col-md-4 order-md-1 order-2">
                <div class="hero-team-slider-wrap">
                    <?php 
                    $images = get_field('hero_slideshow');
                    $size = 'full'; 
                    if( $images ): ?>
                    <div class="swiper-pagination team__pagination"></div>
                    <div class="swiper team__swiper">
                        <div class="swiper-wrapper">
                            <?php foreach( $images as $image_id ): ?>
                            <div class="swiper-slide">
                                <?php echo wp_get_attachment_image( $image_id, $size, '', array('class' => 'responsive') ); ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                    </div>
                    <?php endif; ?>
                    <?php 
                    $images = get_field('hero_slideshow_mobile');
                    $size = 'full'; 
                    if( $images ): ?>
                    <div class="swiper-pagination team__pagination--mobile"></div>
                    <div class="swiper team__swiper--mobile">
                        <div class="swiper-wrapper">
                            <?php foreach( $images as $image_id ): ?>
                            <div class="swiper-slide">
                                <?php echo wp_get_attachment_image( $image_id, $size, '', array('class' => 'responsive') ); ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                    </div>
                    <?php endif; ?>
                </div>
                <div class="row">
                    <div class="col-md-9">
                         <?php the_field('hero_content'); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6 offset-md-2 order-1 order-md-2">
                <?php 
                $image = get_field('hero_image');
                $size = 'full'; // (thumbnail, medium, large, full or custom size)
                if( $image ) {
                    echo wp_get_attachment_image( $image, $size, '', array('class' => 'responsive') );
                } ?>
                <?php the_field('hero_vita'); ?>

                <?php if( have_rows('vita') ): ?>
                <div class="dropdown">
                    <div class="row row--accordion">
                        <div class="accordion">
                            <span class="accordion__title">
                                <h3>
                                <?php _e('Lebenslauf', 'vita'); ?>
                                </h3>
                            </span>
                        </div>
                        <div class="accordion__content">
                            <div class="accordion__content__inner">     
                                <div class="accordion__content__inner__text">
                                    <?php while( have_rows('vita') ) : the_row(); 
                                    $date = get_sub_field('date');
                                    $description = get_sub_field('description');
                                    ?>
                                    <strong><?php echo $date; ?></strong>
                                    <?php echo $description; ?>
                                    <?php endwhile; ?>
                                </div>                   
                            </div>
                        </div>
                        <div class="icon">
                            <span class="accordion__icon">
                            </span>
                        </div>
                    
                    </div>
                </div>
                <?php endif; ?>

                <?php 
                $link = get_field('hero_button');
                if( $link ): 
                    $link_url = $link['url'];
                    $link_title = $link['title'];
                    $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                    <a class="button button--team" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
                        
                        <span>
                            <span data-hover="<?php echo esc_html( $link_title ); ?>">
                                <?php echo esc_html( $link_title ); ?>
                            </span>
                        </span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>