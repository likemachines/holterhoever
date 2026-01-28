<div class="hello-alt section">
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
            <div class="col-md-4 d-flex order-md-1 order-2">
                <?php 
                $image = get_field('hello_image');
                $size = 'full'; // (thumbnail, medium, large, full or custom size)
                if( $image ) {
                    echo wp_get_attachment_image( $image, $size, '', array('class' => 'responsive hello-first') );
                } ?>
            </div>
            <div class="col-md-6 offset-md-2 order-1 order-md-2">
                <h2>
                    <?php the_field('hello_headline'); ?>
                </h2>
                <?php 
                $image = get_field('hello_image_right');
                $size = 'full'; // (thumbnail, medium, large, full or custom size)
                if( $image ) {
                    echo wp_get_attachment_image( $image, $size, '', array('class' => 'responsive') );
                } ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 offset-md-6">
                <?php the_field('hello_content'); ?>
                <?php 
                $image = get_field('hello_image');
                $size = 'full'; // (thumbnail, medium, large, full or custom size)
                if( $image ) {
                    echo wp_get_attachment_image( $image, $size, '', array('class' => 'responsive hello-first--mobile') );
                } ?>
            </div>
        </div>
    </div>
</div>