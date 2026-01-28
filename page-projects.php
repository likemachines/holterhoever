<?php
/*
* Template Name: Projekte
*/ get_header(); ?>

<main id="main" data-barba="container" data-barba-namespace="projects">

<link rel="stylesheet" href="<?php bloginfo('template_url'); ?>/dist/projects.css?v2">

<div id="projects">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <h1><?php the_field('project_headline'); ?></h1>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
               <?php 
                $images = get_field('projects');
                $size = 'full'; 
                if( $images ): ?>
                <div class="swiper project__swiper">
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
    </div>
</div>

</main>

<?php get_footer(); ?>