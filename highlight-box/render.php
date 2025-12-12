<?php
$title = $attributes['title'] ?? '';
$content = $attributes['content'] ?? '';
?>

<div class="highlight-box">
    <strong class="highlight-box__title"><?php echo wp_kses_post($title); ?></strong>
    <p><?php echo wp_kses_post($content); ?></p>
</div>