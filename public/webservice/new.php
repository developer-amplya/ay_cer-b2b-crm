<?php

$args = array(
    'orderby' => 'name',
    'parent' => 0
);

$categories = get_categories($args);

foreach ($categories as $category) {

    if (function_exists('get_all_wp_terms_meta')) {

        $arrayMetaList = get_all_wp_terms_meta($category->term_id);
    }

    //print_r($arrayMetaList);

    $jefeObra = $arrayMetaList['Jefe de Obra'][0];
    $prescriptor = $arrayMetaList['Prescriptor'][0];
    $imagen = $arrayMetaList['Imagen'][0];

    echo '<p style="overflow: hidden">'
    . '<img src="' . $imagen . '" style="width: 10%; float: left; border-left: 15px solid #ffffff">'
    . '<a href="' . get_category_link($category->term_id) . '">' . $category->name . '</a><br/>'
    . '<span><small><strong>Jefe de Obra:</strong>' . $jefeObra . '</small></span><br/>'
    . '<span><small><strong>Prescriptor:</strong>' . $prescriptor . '</small></span>'
    . '</p>';
}