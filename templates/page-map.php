<?php
/**
 * Plugin Page Template: Map Page
 */

get_header();
?>

<main class="map-page">
    <section class="shell heading">
        <span class="heading__tag">Explore the Game World</span>
        <h1>Navigate the map, discover new territories, and uncover the stories each point.</h1>
    </section>

    <section class="shell map-iteration">
        <span class="map-iteration__item">
            <figure>
                <img src="<?php echo plugins_url('assets/images/icons/hover.svg', dirname(__FILE__)); ?>" alt="Hover">
            </figure>

            <span><strong>Hover over markers</strong> to see previews.</span>
        </span>
        <span class="map-iteration__item">
            <figure>
                <img src="<?php echo plugins_url('assets/images/icons/click.svg', dirname(__FILE__)); ?>" alt="Click">
            </figure>

            <span><strong>Click on location</strong> to learn its story and details.</span>
        </span>
    </section>

    <?php
    $maps_query = new WP_Query([
        'post_type'      => 'maps',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'ASC',
    ]);

    $used_categories = [];
    $x = 1;
    ?>
    <section class="map-section">
        <figure class="map-image">
            <img src="<?php echo plugins_url('assets/images/map.svg', dirname(__FILE__)); ?>" alt="Boulaide Map">
        </figure>

        <div class="map-markers">
            <?php if ($maps_query->have_posts()) : ?>
                <?php while ($maps_query->have_posts()) : $maps_query->the_post(); ?>
                    <?php
                    $thumb_id   = get_post_meta(get_the_ID(), '_guiga_map_thumbnail_id', true);
                    $categories = get_the_category();

                    if (!$thumb_id || empty($categories)) {
                        continue;
                    }

                    $category = $categories[0];

                    // salva categorias sem duplicar
                    if (!isset($used_categories[$category->term_id])) {
                        $used_categories[$category->term_id] = $category;
                    }
                    ?>

                    <div class="map-marker"
                        data-id="<?php the_ID(); ?>"
                        data-slug="<?php echo esc_attr(get_post_field('post_name', get_the_ID())); ?>"
                        data-title="<?php the_title_attribute(); ?>">

                        <figure>
                            <a href="<?php the_permalink(); ?>" target="_blank"
                                title="<?php the_title_attribute(); ?>">
                                <?php
                                echo wp_get_attachment_image($thumb_id, 'large', false, [
                                    'class' => 'map-thumbnail'
                                ]);
                                ?>
                            </a>
                        </figure>

                        <a href="<?php the_permalink(); ?>" target="_blank"
                            title="<?php the_title_attribute(); ?>"
                            class="map-marker-label">
                            <span><?php the_title(); ?></span>
                            <span>Find out more about this area.</span>
                        </a>

                        <span class="map-marker-number"><?php echo $x; ?></span>
                    </div>

                    <a href="<?php the_permalink(); ?>" target="_blank"
                        title="<?php the_title_attribute(); ?>"
                        class="map-marker map-marker--mobile"
                        data-id="<?php the_ID(); ?>"
                        data-slug="<?php echo esc_attr(get_post_field('post_name', get_the_ID())); ?>"
                        data-title="<?php the_title_attribute(); ?>">

                        <figure>
                            <?php
                            echo wp_get_attachment_image($thumb_id, 'large', false, [
                                'class' => 'map-thumbnail'
                            ]);
                            ?>
                        </figure>

                        <span class="map-marker-label">
                            <span><?php the_title(); ?></span>
                            <span>Find out more about this area.</span>
                        </span>
                    </a>

                    <?php $x++; ?>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="map-caption">
        <span class="map-caption__tag">
            Every point on the map hides a secret. Which one will you uncover next?
        </span>

        <nav class="map-caption__content">
            <?php foreach ($used_categories as $category) : ?>
                <span
                    class="map-caption__content__item"
                    data-title="<?php echo esc_attr($category->name); ?>">
                    <?php echo esc_html($category->name); ?>
                </span>
            <?php endforeach; ?>
        </nav>
    </section>

</main>

<?php
get_footer();
