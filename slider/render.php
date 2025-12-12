<?php
$images = $attributes['images'] ?? [];

if (empty($images)) {
    return '<p>No images in slider.</p>';
}

$arrow = '<svg width="13" height="10" viewBox="0 0 13 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 5 4.707.293a1 1 0 1 1 1.414 1.414L3.828 4h7.586a1 1 0 1 1 0 2H3.828l2.293 2.293a.997.997 0 0 1 0 1.414 1 1 0 0 1-1.414 0z" fill="#666"/></svg>'
?>

<div class="slider">
    <div class="slider__images">
        <?php foreach ($images as $index => $img): ?>
            <figure class="slider__image <?php echo $index === 0 ? 'slider__image--active' : ''; ?>">
                <img src="<?php echo esc_url($img['url']); ?>" alt="<?php echo esc_attr($img['alt'] ?? ''); ?>">
            </figure>
        <?php endforeach; ?>
    </div>

    <div class="slider__arrows">
        <button class="slider__arrow slider__arrow--prev" aria-label="Previous Slide"><?php echo $arrow; ?></button>
        <button class="slider__arrow slider__arrow--next" aria-label="Next Slide"><?php echo $arrow; ?></button>
    </div>
</div>
