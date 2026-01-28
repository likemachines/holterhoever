<div class="service-links section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <span class="section__number">
                    <span></span> <span><?php the_field('service-links_nr'); ?></span> <?php the_field('service-links_number'); ?>
                </span>
            </div>
            <div class="col-md-6">
                <span class="section__title">
                    <?php the_field('service-links_title'); ?>
                </span>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <h2>
                    <?php the_field('service-links_headline'); ?>
                </h2>
            </div>
            <div class="col-md-6 d-flex flex-column">
                <?php the_field('service-links_content'); ?>
                <?php 
                $link = get_field('service-links_button');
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
        <?php if( have_rows('service-links_list') ): ?>
        <div class="row">
            <div class="col">
                <ul class="service-links__list">
                    <?php while( have_rows('service-links_list') ) : the_row(); 
                        $service = get_sub_field('service');
                        $link = get_sub_field('link');
                    ?>
                    <li>
                        <a href="<?php echo $link; ?>" title="<?php echo $service; ?>">
                            <h3>
                                <span><?php echo $service; ?></span>
                                <span></span>
                            </h3>
                        </a>
                    </li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>
        <div class="row">
            <div class="col-md-6">
                <div class="service-links-slideshow-wrap">
                    <div class="swiper-pagination service-links__pagination"></div>
                    <?php 
                    $images = get_field('service-links_slideshow');
                    $size = 'full'; 
                    if( $images ): ?>
                    <div class="swiper service-links__swiper">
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
            </div>
            <div class="col-md-6 d-flex">
            <?php 
                $link = get_field('service-links_button_bottom');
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
    </div>
</div>