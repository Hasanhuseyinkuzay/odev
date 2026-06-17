<?php get_header(); ?>

<div class="container" style="margin-top: 30px; margin-bottom: 50px;">
    <?php 
    if (have_posts()) : 
        while (have_posts()) : the_post(); ?>
            
            <article id="post-<?php the_ID(); ?>" <?php body_class(); ?>>
                <h1 class="page-title" style="font-size: 36px; margin-bottom: 20px;"><?php the_title(); ?></h1>
                
                <div class="page-content-wrapper">
                    <?php the_content(); ?>
                </div>
            </article>

        <?php endwhile; 
    endif; ?>
</div>

<?php get_footer(); ?>