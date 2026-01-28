<div class="hero section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 order-md-1 order-2">
                <h1>
                    <?php the_field('hero_headline'); ?>
                </h1>
            </div>
            <div class="col-md-6 d-flex order-md-2 order-1">
                <span class="section__title">
                    <?php the_field('hero_title'); ?>
                </span>
            </div>
        </div>
        <div class="row">
            <div class="col">
            <?php 
                $images = get_field('hero_slideshow');
                $size = 'full'; 
                if( $images ): ?>
                <div class="swiper hero__swiper">
                    <div class="swiper-wrapper">
                        <?php foreach( $images as $image_id ): ?>
                        <div class="swiper-slide">
                            <?php echo wp_get_attachment_image( $image_id, $size, '', array('class' => 'responsive') ); ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-pagination hero__pagination"></div>
                </div>
                <?php endif; ?>
                <?php 
                $images = get_field('hero_slideshow_mobile');
                $size = 'full'; 
                if( $images ): ?>
                <div class="swiper hero__swiper--mobile">
                    <div class="swiper-wrapper">
                        <?php foreach( $images as $image_id ): ?>
                        <div class="swiper-slide">
                            <?php echo wp_get_attachment_image( $image_id, $size, '', array('class' => 'responsive') ); ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-pagination hero__pagination--mobile"></div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>