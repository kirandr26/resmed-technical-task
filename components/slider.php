<?php
$title = get_field('title');
$bg = get_field('background_color');
$text = get_field('text');


if ($bg === '#fffffff') {
    $bg = '#ffffff';
}
// Determine text color
$light_bg = ['#ffffff', '#ebebeb'];
$text_color = in_array(strtolower($bg), $light_bg) ? '#000' : '#fff';

// ACF Free: image fields return array → extract URL
function get_acf_image_url($field_name) {
    $img = get_field($field_name);
    return is_array($img) && isset($img['url']) ? $img['url'] : '';
}

$images = [
    [
        'img' => get_acf_image_url('slider_1'),
        'caption' => get_field('caption_1')
    ],
    [
        'img' => get_acf_image_url('slider_2'),
        'caption' => get_field('caption_2')
    ],
    [
        'img' => get_acf_image_url('slider_3'),
        'caption' => get_field('caption_3')
    ]
];

// Remove empty images
$images = array_filter($images, fn($i) => !empty($i['img']));
?>

<section class="slider" >
    <div class="slider_left" style="background: <?= esc_attr($bg); ?>; color: <?= esc_attr($text_color); ?>;">
        <h2><?= esc_html($title); ?></h2>
        <div class="wysiwyg"><?= $text; ?></div>
    </div>

    <div class="slider_right">
        <div class="slides">
            <?php foreach ($images as $index => $item) : ?>
                <div class="slide<?= $index === 0 ? ' active' : '' ?>">
                    <?php if (!empty($item['caption'])) : ?>
                        <p class="caption"><?= esc_html($item['caption']); ?></p>
                    <?php endif; ?>
                    <img src="<?= esc_url($item['img']); ?>" alt="">
                   
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (count($images) > 1) : ?>
            <div class="dots">
                <?php foreach ($images as $i => $_) : ?>
                    <span class="dot<?= $i === 0 ? ' active' : '' ?>" data-slide="<?= esc_attr($i); ?>"></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>