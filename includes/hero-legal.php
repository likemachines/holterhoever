<div class="hero section hero--legal">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <h1>
                   <?php the_title(); ?>
                </h1>
                <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

                <?php the_content(); ?>

                <?php endwhile; else : ?>
                    <p><?php esc_html_e( 'Sorry, no posts matched your criteria.' ); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>