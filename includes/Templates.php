<?php

namespace WeLabs\OpenspecSoula;

/**
 * Templates class
 */
class Templates {

    /**
     * The constructor.
     */
    public function __construct() {
        add_filter( 'dokan_get_template_part', [ $this, 'override_dokan_template' ], 10, 3 );
    }

    /**
     * Override Dokan templates
     *
     * @param string $template
     * @param string $slug
     * @param string $name
     *
     * @return string
     */
    public function override_dokan_template( $template, $slug, $name ) {
        // Option 2: Order details refinement
        if ( $slug === 'orders/details' ) {
            $custom_template = OPENSPEC_SOULA_DIR . '/templates/dokan/orders/details.php';
            if ( file_exists( $custom_template ) ) {
                return $custom_template;
            }
        }

        // Option 3: Downloadable and Virtual tooltips
        if ( $slug === 'products/download-virtual' ) {
            $custom_template = OPENSPEC_SOULA_DIR . '/templates/dokan/products/download-virtual.php';
            if ( file_exists( $custom_template ) ) {
                return $custom_template;
            }
        }

        return $template;
    }
}
