<?php

if (!defined('ABSPATH')) {
    exit;
}


/*
|--------------------------------------------------------------------------
| Component Arguments
|--------------------------------------------------------------------------
*/

$args = wp_parse_args($args ?? [], [

    'id'    => '',

    'class' => '',

    'data'  => []

]);


$data = wp_parse_args($args['data'], [

    'category' => '',

]);


if (empty($data['category'])) {
    return;
}



/*
|--------------------------------------------------------------------------
| Load Banners
|--------------------------------------------------------------------------
*/

$banner = octo_get_banners($data['category']);


if (empty($banner['items'])) {
    return;
}



if (($banner['layout'] ?? '') !== 'grid') {
    return;
}


$items = $banner['items'];



/*
|--------------------------------------------------------------------------
| Classes
|--------------------------------------------------------------------------
*/

$class = 'banner-grid row g-3';


if (!empty($args['class'])) {

    $class .= ' ' . $args['class'];

}

?>


<section<?php if (!empty($args['id'])) : ?> id="<?php echo esc_attr(sanitize_html_class($args['id'])); ?>"<?php endif; ?> class="banner-grid-wrapper octo-container">


<div class="<?php echo esc_attr($class); ?>">



<?php foreach ($items as $item): ?>


<?php

$width = !empty($item['width'])
    ? min(12, max(1, absint($item['width'])))
    : 12;

$target = ($item['target'] ?? '_self') === '_blank' ? '_blank' : '_self';

if (empty($item['desktop_image'])) {
    continue;
}


?>


<div class="col-12 col-lg-<?php echo esc_attr($width); ?>">



<a

href="<?php echo esc_url($item['desktop_link']); ?>"

target="<?php echo esc_attr($target); ?>" <?php if ($target === '_blank') : ?>rel="noopener noreferrer"<?php endif; ?>>



<img

src="<?php echo esc_url($item['desktop_image']); ?>"

alt="<?php echo esc_attr($item['title']); ?>"

class="w-100"

loading="lazy">



</a>



</div>



<?php endforeach; ?>



</div>


</section>