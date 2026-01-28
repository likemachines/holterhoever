<?php
/*
* Template Name: Leistung Detail
*/ get_header(); ?>

<main id="main" data-barba="container" data-barba-namespace="service-detail">
	
<?php if( have_rows('module') ): $counter = 0; while ( have_rows('module') ) : the_row();

	if( get_row_layout() == 'module_hero' ): ?>
	<?php $counter++; ?>
<div class="hero section hero--service">
    <div class="container-fluid">
        <div class="row row--back">
            <div class="col">
            <?php 
                $link = get_sub_field('hero_button');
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
                    <?php the_sub_field('hero_title'); ?>
                </span>
				<?php if ($counter == 1) : ?>
                <h1>
                    <?php the_sub_field('hero_headline'); ?>
                </h1>
				<?php else : ?>
				<h2>
                    <?php the_sub_field('hero_headline'); ?>
                </h2>
				<?php endif; ?>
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
                $image = get_sub_field('hero_image');
                $size = 'full'; // (thumbnail, medium, large, full or custom size)
                if( $image ) {
                    echo wp_get_attachment_image( $image, $size, '', array('class' => 'responsive') );
                } ?>
                <?php the_sub_field('hero_content'); ?>
            </div>
        </div>
    </div>
</div>
	
    <?php elseif( get_row_layout() == 'module_accordion' ): ?>
  
<div class="section-accordion section-accordion--green section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 offset-md-6">
                <span class="section__title">
                    <?php the_sub_field('accordion_title'); ?>
                </span>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <h2>
                    <?php the_sub_field('accordion_headline'); ?>
                </h2>
            </div>
        </div>
        <div class="row">
            <div class="col">
                
            <?php if( have_rows('dropdown') ): ?>
                <div class="dropdown">
                    <?php while( have_rows('dropdown') ) : the_row(); 
                        $description = get_sub_field('description');
                        $content = get_sub_field('content');
                    ?>
                    <div class="row row--accordion">
                        <div class="accordion col-md-5 order-1 order-md-1 col-10">
                            <span class="accordion__title">
                                <h3>
                                    <?php echo $description; ?>
                                </h3>
                            </span>
                        </div>
                        <div class="accordion__content col-md-5 offset-md-1 order-3 order-md-2">
                            <div class="accordion__content__inner">            
                                <div class="accordion__content__inner__text">
                                    <?php echo $content; ?>
                                </div>       
                                
                                <?php if( have_rows('links') ): ?>
                                    <ul class="service-links__list">
                                        <?php while( have_rows('links') ) : the_row(); 
                                            $title = get_sub_field('title');
                                            $link = get_sub_field('link');
                                        ?>
                                        <li>
                                            <a href="<?php echo $link; ?>" title="<?php echo $title; ?>">
                                                <h3>
                                                    <span><?php echo $title; ?></span>
                                                    <span></span>
                                                </h3>
                                            </a>
                                        </li>
                                        <?php endwhile; ?>
                                    </ul>
                                <?php endif; ?>                  
                            </div>
                        </div>
                        <div class="icon">
                             <span class="accordion__icon">

                            </span>
                        </div>
                       
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 offset-md-6 d-flex">
            <?php 
                $link = get_sub_field('accordion_button');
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

<?php endif; endwhile; else : endif;  ?>	

<?php /* include('includes/hero-service.php'); ?>

<?php include('includes/accordion-green.php'); */ ?>

<?php include('includes/footer.php'); ?>

</main>
<?php get_footer(); ?>