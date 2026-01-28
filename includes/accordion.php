<div class="section-accordion section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <span class="section__number">
                    <span></span> <span><?php the_field('accordion_nr'); ?></span> <?php the_field('accordion_number'); ?>
                </span>
            </div>
            <div class="col-md-6">
                <span class="section__title">
                    <?php the_field('accordion_title'); ?>
                </span>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <h2>
                    <?php the_field('accordion_headline'); ?>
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
                        <div class="accordion col-md-12">
                            <span class="accordion__title">
                                <h3>
                                    <?php echo $description; ?>
                                </h3>
                            </span>
                        </div>
                        <div class="accordion__content col-md-12 p-0">
                            <div class="accordion__content__inner">     
                                <div class="row">
                                    <div class="col-md-6 offset-md-6">
                                        <div class="accordion__content__inner__text">
                                            <?php echo $content; ?>
                                        </div>   
                                    </div>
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
                $link = get_field('accordion_button');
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