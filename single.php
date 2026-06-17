<?php get_header(); ?>

<div class="container" style="margin-top: 40px; margin-bottom: 60px;">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        
        <div style="display: flex; flex-wrap: wrap; gap: 40px;">
            <div style="flex: 1; min-width: 300px;">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('large', array('style' => 'width:100%; border-radius:8px; box-shadow:0 5px 15px rgba(0,0,0,0.1);')); ?>
                <?php endif; ?>
            </div>
            
            <div style="flex: 1; min-width: 300px;">
                <h1 style="font-size: 32px; margin-top: 0;"><?php the_title(); ?></h1>
                <hr style="border: 1px solid #ddd; margin: 20px 0;">
                
                <div class="araba-aciklama" style="font-size: 16px; line-height: 1.6; margin-bottom: 30px;">
                    <?php the_content(); ?>
                </div>

                <div style="background: #e9ecef; padding: 20px; border-radius: 6px;">
                    <p style="margin: 0 0 10px 0; font-weight: bold;">Bu araçla ilgileniyor musunuz?</p>
                    <p style="font-size: 14px; margin-bottom: 15px;">Satın alma şartları ve kredi seçenekleri için hemen form doldurun.</p>
                    </div>
            </div>
        </div>

    <?php endwhile; endif; ?>
</div>

<?php get_footer(); ?>