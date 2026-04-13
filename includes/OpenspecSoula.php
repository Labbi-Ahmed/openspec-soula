<?php

namespace WeLabs\OpenspecSoula;

/**
 * OpenspecSoula class
 *
 * @class OpenspecSoula The class that holds the entire OpenspecSoula plugin
 */
final class OpenspecSoula {

    /**
     * Plugin version
     *
     * @var string
     */
    public $version = '0.0.1';

    /**
     * Instance of self
     *
     * @var OpenspecSoula
     */
    private static $instance = null;

    /**
     * Holds various class instances
     *
     * @since 2.6.10
     *
     * @var array
     */
    private $container = [];

    /**
     * Constructor for the OpenspecSoula class
     *
     * Sets up all the appropriate hooks and actions
     * within our plugin.
     */
    private function __construct() {
        $this->define_constants();

        register_activation_hook( OPENSPEC_SOULA_FILE, [ $this, 'activate' ] );
        register_deactivation_hook( OPENSPEC_SOULA_FILE, [ $this, 'deactivate' ] );

        add_action( 'plugins_loaded', [ $this, 'init_plugin' ] );
        add_action( 'woocommerce_flush_rewrite_rules', [ $this, 'flush_rewrite_rules' ] );
        add_action( 'rest_api_init', [ $this, 'register_rest_route' ] );
    }

    /**
     * Initializes the OpenspecSoula() class
     *
     * Checks for an existing OpenspecSoula instance
     * and if it doesn't find one then create a new one.
     *
     * @return OpenspecSoula
     */
    public static function init() {
        if ( self::$instance === null ) {
			self::$instance = new self();
		}

        return self::$instance;
    }

    /**
     * Magic getter to bypass referencing objects
     *
     * @since 2.6.10
     *
     * @param string $prop
     *
     * @return Class Instance
     */
    public function __get( $prop ) {
		if ( array_key_exists( $prop, $this->container ) ) {
            return $this->container[ $prop ];
		}
    }

    /**
     * Placeholder for activation function
     *
     * Nothing is being called here yet.
     */
    public function activate() {
        // Rewrite rules during openspec_soula activation
        if ( $this->has_woocommerce() ) {
            $this->flush_rewrite_rules();
        }
    }

    /**
	 * Register plugin REST routes
	 *
	 * @return void
	 */
	public function register_rest_route() {
        // Register your REST routes here
	}

    /**
     * Flush rewrite rules after openspec_soula is activated or woocommerce is activated
     *
     * @since 3.2.8
     */
    public function flush_rewrite_rules() {
        // fix rewrite rules
        flush_rewrite_rules();
    }

    /**
     * Placeholder for deactivation function
     *
     * Nothing being called here yet.
     */
    public function deactivate() {     }

    /**
     * Define all constants
     *
     * @return void
     */
    public function define_constants() {
        defined( 'OPENSPEC_SOULA_PLUGIN_VERSION' ) || define( 'OPENSPEC_SOULA_PLUGIN_VERSION', $this->version );
        defined( 'OPENSPEC_SOULA_DIR' ) || define( 'OPENSPEC_SOULA_DIR', dirname( OPENSPEC_SOULA_FILE ) );
        defined( 'OPENSPEC_SOULA_INC_DIR' ) || define( 'OPENSPEC_SOULA_INC_DIR', OPENSPEC_SOULA_DIR . '/includes' );
        defined( 'OPENSPEC_SOULA_TEMPLATE_DIR' ) || define( 'OPENSPEC_SOULA_TEMPLATE_DIR', OPENSPEC_SOULA_DIR . '/templates' );
        defined( 'OPENSPEC_SOULA_PLUGIN_ASSET' ) || define( 'OPENSPEC_SOULA_PLUGIN_ASSET', plugins_url( 'assets', OPENSPEC_SOULA_FILE ) );
        defined( 'OPENSPEC_SOULA_PLUGIN_ADMIN_ASSET' ) || define( 'OPENSPEC_SOULA_PLUGIN_ADMIN_ASSET' , OPENSPEC_SOULA_PLUGIN_ASSET . '/admin' );
        defined( 'OPENSPEC_SOULA_PLUGIN_PUBLIC_ASSET' ) || define( 'OPENSPEC_SOULA_PLUGIN_PUBLIC_ASSET' , OPENSPEC_SOULA_PLUGIN_ASSET . '/public' );

        // give a way to turn off loading styles and scripts from parent theme
        defined( 'OPENSPEC_SOULA_LOAD_STYLE' ) || define( 'OPENSPEC_SOULA_LOAD_STYLE', true );
        defined( 'OPENSPEC_SOULA_LOAD_SCRIPTS' ) || define( 'OPENSPEC_SOULA_LOAD_SCRIPTS', true );
    }

    /**
     * Load the plugin after WP User Frontend is loaded
     *
     * @return void
     */
    public function init_plugin() {
        $this->includes();
        $this->init_hooks();

        do_action( 'openspec_soula_loaded' );
    }

    /**
     * Initialize the actions
     *
     * @return void
     */
    public function init_hooks() {
        // initialize the classes
        add_action( 'init', [ $this, 'init_classes' ], 4 );
        add_action( 'plugins_loaded', [ $this, 'after_plugins_loaded' ] );
    }

    /**
     * Include all the required files
     *
     * @return void
     */
    public function includes() {
        // include_once STUB_PLUGIN_DIR . '/functions.php';
    }

    /**
     * Init all the classes
     *
     * @return void
     */
    public function init_classes() {
        $this->container['scripts']   = new Assets();
        $this->container['templates'] = new Templates();
    }

    /**
     * Executed after all plugins are loaded
     *
     * At this point openspec_soula Pro is loaded
     *
     * @since 2.8.7
     *
     * @return void
     */
    public function after_plugins_loaded() {
        // Initiate background processes and other tasks
    }

    /**
     * Check whether woocommerce is installed and active
     *
     * @since 2.9.16
     *
     * @return bool
     */
    public function has_woocommerce() {
        return class_exists( 'WooCommerce' );
    }

    /**
     * Check whether woocommerce is installed
     *
     * @since 3.2.8
     *
     * @return bool
     */
    public function is_woocommerce_installed() {
        return in_array( 'woocommerce/woocommerce.php', array_keys( get_plugins() ), true );
    }

    /**
	 * Get the plugin url.
	 *
	 * @return string
	 */
	public function plugin_url() {
		return untrailingslashit( plugins_url( '/', OPENSPEC_SOULA_FILE ) );
	}

    /**
     * Get the template file path to require or include.
     *
     * @param string $name
     * @return string
     */
    public function get_template_path( $name ) {
        $template = untrailingslashit( OPENSPEC_SOULA_TEMPLATE_DIR ) . '/' . untrailingslashit( $name );

        return apply_filters( 'openspec-soula_template', $template, $name );
    }

    /**
     * Get templates passing attributes and including the file.
     * You can use this method to load php template file by following:
     * Example-1: welabs_openspec_soula()->get_template( 'admin/custom-meta-fields.php' );
     * Example-2: welabs_openspec_soula()->get_template( 'admin/custom-meta-fields.php', [
			'loop' => $loop,
			'variation_data' => $variation_data,
			'variation' => $variation
		] );
     * 
     * @param mixed  $template_name
     * @param array  $args          (default: array())
     * @param string $template_path (default: '')
     * @param string $default_path  (default: '')
     *
     * @return void
     */
    function get_template( $template_name, $args = [] ) {
        if ( $args && is_array( $args ) ) {
            extract( $args ); // phpcs:ignore
        }

        $template_path = $this->get_template_path( $template_name );

        if ( ! file_exists( $template_path ) ) {
            _doing_it_wrong( __FUNCTION__, sprintf( '<code>%s</code> does not exist.', esc_html( $template_path ) ), OPENSPEC_SOULA_PLUGIN_VERSION );

            return;
        }

        do_action( 'openspec_soula_before_template_part', $template_name, $args );

        include $this->get_template_path( $template_name );

        do_action( 'openspec_soula_after_template_part', $template_name, $args );
    }
}
