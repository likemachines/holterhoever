<div class="hero section hero--service hero--team hero--jobs">
    <div class="container-fluid">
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
                    <div class="swiper team__swiper-mobile">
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
                <?php the_field('hero_content_right'); ?>

                <div class="jobs">
                <?php
                $args = array(
                    'post_type' => 'stellenanzeigen',
                    'posts_per_page' => -1
                );
                $the_query = new WP_Query( $args ); ?>
                <?php if ( $the_query->have_posts() ) : ?>        
                    <ul class="service-links__list">
                        <?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
                        <li>
                            <a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>">
                                <h3>
                                    <span><?php the_title(); ?></span>
                                    <span></span>
                                </h3>
                            </a>
                        </li>
                        <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                    </ul>
                <?php endif; ?>
                </div>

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