<?php
/**
 * Plugin Name: Bizzeee Insights
 * Plugin URI: https://bizzeee.com/insights
 * Description: Premium Blog-System fuer bizzeee.com mit Dark/Gold-Design, Kategorien, Tags, Social Sharing und Lesezeit-Anzeige.
 * Version: 1.0.0
 * Author: Bizzeee
 * Author URI: https://bizzeee.com
 * Text Domain: bizzeee-insights
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Plugin-Konstanten
define( 'BI_VERSION', '1.0.0' );
define( 'BI_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'BI_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'BI_SLUG', 'insights' );

/**
 * Hauptklasse fuer das Bizzeee Insights Plugin
 */
class Bizzeee_Insights {

    /**
     * Singleton-Instanz
     */
    private static $instance = null;

    /**
     * Singleton-Instanz abrufen
     */
    public static function get_instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Konstruktor
     */
    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }

    /**
     * Abhaengigkeiten laden
     */
    private function load_dependencies() {
        // Includes
        require_once BI_PLUGIN_DIR . 'includes/class-database.php';
        require_once BI_PLUGIN_DIR . 'includes/class-post-repository.php';
        require_once BI_PLUGIN_DIR . 'includes/class-post-service.php';
        require_once BI_PLUGIN_DIR . 'includes/class-category-repository.php';
        require_once BI_PLUGIN_DIR . 'includes/class-tag-repository.php';

        // Admin
        if ( is_admin() ) {
            require_once BI_PLUGIN_DIR . 'admin/class-admin-controller.php';
            new BI_Admin_Controller();
        }

        // Public
        require_once BI_PLUGIN_DIR . 'public/class-public-controller.php';
    }

    /**
     * Hooks initialisieren
     */
    private function init_hooks() {
        add_action( 'init', array( $this, 'register_rewrite_rules' ) );
        add_filter( 'query_vars', array( $this, 'add_query_vars' ) );
        add_action( 'template_redirect', array( $this, 'handle_frontend_request' ) );
    }

    /**
     * Rewrite Rules registrieren
     */
    public function register_rewrite_rules() {
        $slug = preg_quote( BI_SLUG );

        // /insights/kategorie/{slug}/ - Kategorie-Archiv
        add_rewrite_rule(
            '^' . $slug . '/kategorie/([^/]+)/?$',
            'index.php?bi_category=$matches[1]',
            'top'
        );

        // /insights/tag/{slug}/ - Tag-Archiv
        add_rewrite_rule(
            '^' . $slug . '/tag/([^/]+)/?$',
            'index.php?bi_tag=$matches[1]',
            'top'
        );

        // /insights/page/{num}/ - Paginierung
        add_rewrite_rule(
            '^' . $slug . '/page/([0-9]+)/?$',
            'index.php?bi_archive=1&bi_page=$matches[1]',
            'top'
        );

        // /insights/kategorie/{slug}/page/{num}/ - Kategorie + Paginierung
        add_rewrite_rule(
            '^' . $slug . '/kategorie/([^/]+)/page/([0-9]+)/?$',
            'index.php?bi_category=$matches[1]&bi_page=$matches[2]',
            'top'
        );

        // /insights/tag/{slug}/page/{num}/ - Tag + Paginierung
        add_rewrite_rule(
            '^' . $slug . '/tag/([^/]+)/page/([0-9]+)/?$',
            'index.php?bi_tag=$matches[1]&bi_page=$matches[2]',
            'top'
        );

        // /insights/{post-slug}/ - Einzelner Beitrag (MUSS nach spezifischen Routen stehen!)
        add_rewrite_rule(
            '^' . $slug . '/([a-z0-9-]+)/?$',
            'index.php?bi_post=$matches[1]',
            'top'
        );

        // /insights/ - Blog-Archiv (Startseite)
        add_rewrite_rule(
            '^' . $slug . '/?$',
            'index.php?bi_archive=1',
            'top'
        );
    }

    /**
     * Query Vars registrieren
     */
    public function add_query_vars( $vars ) {
        $vars[] = 'bi_archive';
        $vars[] = 'bi_post';
        $vars[] = 'bi_category';
        $vars[] = 'bi_tag';
        $vars[] = 'bi_page';
        return $vars;
    }

    /**
     * Frontend-Anfragen verarbeiten
     */
    public function handle_frontend_request() {
        $archive  = get_query_var( 'bi_archive' );
        $post     = get_query_var( 'bi_post' );
        $category = get_query_var( 'bi_category' );
        $tag      = get_query_var( 'bi_tag' );
        $page     = max( 1, (int) get_query_var( 'bi_page', 1 ) );

        // Einzelner Beitrag
        if ( $post ) {
            BI_Public_Controller::render_single( $post );
            exit;
        }

        // Kategorie-Archiv
        if ( $category ) {
            BI_Public_Controller::render_category_archive( $category, $page );
            exit;
        }

        // Tag-Archiv
        if ( $tag ) {
            BI_Public_Controller::render_tag_archive( $tag, $page );
            exit;
        }

        // Blog-Archiv
        if ( $archive ) {
            BI_Public_Controller::render_archive( $page );
            exit;
        }
    }

    /**
     * Rewrite Rules flushen (bei Aktivierung)
     */
    public static function flush_rewrite_rules() {
        $instance = self::get_instance();
        $instance->register_rewrite_rules();
        flush_rewrite_rules();
    }
}

// Plugin starten
add_action( 'plugins_loaded', array( 'Bizzeee_Insights', 'get_instance' ) );

// Aktivierung
register_activation_hook( __FILE__, 'bi_activate_plugin' );

function bi_activate_plugin() {
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-database.php';
    BI_Database::activate();

    require_once plugin_dir_path( __FILE__ ) . 'includes/class-post-repository.php';
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-post-service.php';
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-category-repository.php';
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-tag-repository.php';
    require_once plugin_dir_path( __FILE__ ) . 'public/class-public-controller.php';

    Bizzeee_Insights::flush_rewrite_rules();
}

// Deaktivierung
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
