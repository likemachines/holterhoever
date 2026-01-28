<div class="team section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <span class="section__number">
                    <span></span> <span><?php the_field('team_nr'); ?></span> <?php the_field('team_number'); ?>
                </span>
            </div>
            <div class="col-md-6">
                <span class="section__title">
                    <?php the_field('team_title'); ?>
                </span>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <h1>
                    <?php the_field('team_headline'); ?>
                </h1>
            </div>
            <div class="col-md-6">
                <?php the_field('team_content'); ?>
            </div>
        </div>
        <div class="row row--member">
        <?php if( have_rows('team_member') ): ?>
            <?php while( have_rows('team_member') ) : the_row(); 
                $name = get_sub_field('name');
                $link = get_sub_field('link');
                $image = get_sub_field('image');
                $size = "full";
            ?>
            <div class="col-md-6">
                <div class="team__member">
                    <?php if ($link) : ?>
                    <a href="<?php echo $link; ?>" title="<?php echo $name; ?>">
                        <?php  if( $image ) {
                            echo wp_get_attachment_image( $image, $size, '', array('class' => 'responsive') );
                        } ?> 
                        <div class="team__member__info">
                            <span>
                                <h3>
                                    <?php echo $name; ?>
                                </h3>
                            </span>
                            <span>

                            </span>
                        </div>
                    </a>
                    <?php else : ?>
                        <div class="nodetail">
                            <?php  if( $image ) {
                                echo wp_get_attachment_image( $image, $size, '', array('class' => 'responsive') );
                            } ?> 
                            <div class="team__member__info">
                                <span>
                                    <h3>
                                        <?php echo $name; ?>
                                    </h3>
                                </span>
                                <span>

                                </span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        <?php endif; ?>
        </div>
        <div class="row">
            <div class="col-md-6 offset-md-6 d-flex">
            <?php 
                $link = get_field('team_button');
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