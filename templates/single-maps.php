<?php get_header(); ?>
<main class="single-map-page">
    <section class="shell heading">
        <span class="heading__tag"><?php echo get_the_category()[0]->name; ?></span>
        <h1><?php the_title(); ?></h1>
        <time datetime="2025-05">Update on <?php echo get_the_date(); ?></time>
    </section>

    <section class="featured-image">
        <figure>
            <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>" width="1080" height="607">
            <?php if (get_post_meta(get_the_ID(), '_guiga_featured_image_figcaption', true)) : ?>
                <figcaption><?php echo get_post_meta(get_the_ID(), '_guiga_featured_image_figcaption', true); ?></figcaption>
            <?php endif; ?>
        </figure>
    </section>

    <section class="shell listen-content">
        <button class="listen-content__button" type="button" name="button" aria-label="Listen Now">
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x=".5" y=".5" width="35" height="35" rx="17.5" fill="#fff" />
                <rect x=".5" y=".5" width="35" height="35" rx="17.5" stroke="#414d1d" />
                <path
                    d="M25 16.268c1.333.77 1.333 2.694 0 3.464l-9 5.196c-1.333.77-3-.192-3-1.732V12.804c0-1.54 1.667-2.502 3-1.732z"
                    stroke="#414d1d" stroke-width="1.5" stroke-linejoin="round" />
            </svg>
            <span>Hear text</span>
        </button>

        <span class="listen-content__progress">
            <span class="listen-content__progress-bar" style="width: 0%"></span>
        </span>

        <span class="listen-content__timeleft"></span>
    </section>

    <section class="shell content">
        <article><?php the_content(); ?></article>
        <a href="/map" class="explore-other-places">Explore other places</a>
    </section>
</main>

<?php get_footer(); ?>
