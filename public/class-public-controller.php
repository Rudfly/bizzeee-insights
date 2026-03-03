<?php
/**
 * Bizzeee Insights Public Controller
 * Frontend-Routing und View-Rendering
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BI_Public_Controller {

    /**
     * Blog-Archiv rendern
     */
    public static function render_archive( $page = 1 ) {
        $per_page = 12;
        $offset = ( $page - 1 ) * $per_page;

        $posts = BI_Post_Repository::get_published( array(
            'limit'  => $per_page,
            'offset' => $offset,
        ) );

        $total = BI_Post_Repository::count_published();
        $total_pages = ceil( $total / $per_page );

        // Beitraege aufbereiten
        $posts = array_map( array( 'BI_Post_Service', 'prepare_for_display' ), $posts );

        // Kategorien fuer Filter laden
        $categories = BI_Category_Repository::get_all_with_count();

        $page_title = 'Insights - Bizzeee Blog';
        $current_page = $page;
        $base_url = home_url( '/' . BI_SLUG . '/' );

        self::enqueue_assets();

        status_header( 200 );
        nocache_headers();
        header( 'X-Frame-Options: SAMEORIGIN' );

        include BI_PLUGIN_DIR . 'public/views/archive.php';
    }

    /**
     * Kategorie-Archiv rendern
     */
    public static function render_category_archive( $category_slug, $page = 1 ) {
        $category = BI_Category_Repository::find_by_slug( $category_slug );

        if ( ! $category ) {
            self::render_404();
            return;
        }

        $per_page = 12;
        $offset = ( $page - 1 ) * $per_page;

        $posts = BI_Post_Repository::get_published( array(
            'category_id' => $category['id'],
            'limit'       => $per_page,
            'offset'      => $offset,
        ) );

        $total = BI_Post_Repository::count_published( array( 'category_id' => $category['id'] ) );
        $total_pages = ceil( $total / $per_page );

        $posts = array_map( array( 'BI_Post_Service', 'prepare_for_display' ), $posts );

        $categories = BI_Category_Repository::get_all_with_count();

        $page_title = esc_html( $category['name'] ) . ' - Insights';
        $current_page = $page;
        $active_category = $category;
        $base_url = home_url( '/' . BI_SLUG . '/kategorie/' . $category['slug'] . '/' );

        self::enqueue_assets();

        status_header( 200 );
        nocache_headers();

        include BI_PLUGIN_DIR . 'public/views/archive.php';
    }

    /**
     * Tag-Archiv rendern
     */
    public static function render_tag_archive( $tag_slug, $page = 1 ) {
        $tag = BI_Tag_Repository::find_by_slug( $tag_slug );

        if ( ! $tag ) {
            self::render_404();
            return;
        }

        $per_page = 12;
        $offset = ( $page - 1 ) * $per_page;

        $posts = BI_Post_Repository::get_published( array(
            'tag_id' => $tag['id'],
            'limit'  => $per_page,
            'offset' => $offset,
        ) );

        $total = BI_Post_Repository::count_published( array( 'tag_id' => $tag['id'] ) );
        $total_pages = ceil( $total / $per_page );

        $posts = array_map( array( 'BI_Post_Service', 'prepare_for_display' ), $posts );

        $categories = BI_Category_Repository::get_all_with_count();

        $page_title = 'Tag: ' . esc_html( $tag['name'] ) . ' - Insights';
        $current_page = $page;
        $active_tag = $tag;
        $base_url = home_url( '/' . BI_SLUG . '/tag/' . $tag['slug'] . '/' );

        self::enqueue_assets();

        status_header( 200 );
        nocache_headers();

        include BI_PLUGIN_DIR . 'public/views/archive.php';
    }

    /**
     * Einzelnen Beitrag rendern
     */
    public static function render_single( $slug ) {
        $post = BI_Post_Repository::find_published_by_slug( $slug );

        if ( ! $post ) {
            self::render_404();
            return;
        }

        // View tracken
        BI_Post_Repository::track_view( $post['id'] );

        $post = BI_Post_Service::prepare_for_display( $post );
        $sharing_urls = BI_Post_Service::get_sharing_urls( $post );

        // Verwandte Beitraege
        $related_posts = BI_Post_Repository::get_related( $post['id'], 3 );
        $related_posts = array_map( array( 'BI_Post_Service', 'prepare_for_display' ), $related_posts );

        $page_title = esc_html( $post['title'] ) . ' - Insights';

        self::enqueue_assets();

        status_header( 200 );
        nocache_headers();
        header( 'X-Frame-Options: SAMEORIGIN' );

        include BI_PLUGIN_DIR . 'public/views/single.php';
    }

    /**
     * 404-Seite
     */
    public static function render_404() {
        global $wp_query;
        $wp_query->set_404();
        status_header( 404 );
        nocache_headers();

        $page_title = 'Nicht gefunden - Insights';

        self::enqueue_assets();

        include BI_PLUGIN_DIR . 'public/views/archive.php';
    }

    /**
     * Frontend-Assets laden
     */
    private static function enqueue_assets() {
        wp_enqueue_style(
            'bi-public',
            BI_PLUGIN_URL . 'public/css/public.css',
            array(),
            BI_VERSION
        );

        wp_enqueue_style(
            'bi-fonts',
            'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap',
            array(),
            null
        );

        wp_enqueue_script(
            'bi-public',
            BI_PLUGIN_URL . 'public/js/public.js',
            array(),
            BI_VERSION,
            true
        );
    }
}
