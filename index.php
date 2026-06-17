<?php get_header(); ?>

<div class="container">
    <h2 style="margin-top: 40px; text-transform: uppercase;">Güncel Araç Listemiz</h2>
    
    <div class="car-grid">
        <?php 
        // Sadece 'araba' post türündeki verileri çekiyoruz
        $args = array(
            'post_type' => 'araba',
            'posts_per_page' => 9
        );
        $query = new WP_Query($args);

        if ($query->have_posts()) : 
            while ($query->have_posts()) : $query->the_post(); ?>
                
                <div class="car-card">
                    <div class="car-image">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium_large'); ?>
                        <?php else : ?>
                            <img src="https://via.placeholder.com/400x250?text=Araba+Gorseli+Yok" alt="Görsel Yok">
                        <?php endif; ?>
                    </div>
                    <div class="car-details">
                        <h3 class="car-title"><?php the_title(); ?></h3>
                        <div class="car-price">
                            <?php 
                            // Kısa açıklama alanına fiyat yazılırsa onu gösterir
                            echo get_the_excerpt() ? get_the_excerpt() : 'Fiyat İçin İletişime Geçin'; 
                            ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="btn-detail">İncele & Satın Al</a>
                    </div>
                </div>

            <?php endwhile; 
            wp_reset_postdata();
        else : ?>
            <p>Henüz galeriye araç eklenmemiş.</p>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>