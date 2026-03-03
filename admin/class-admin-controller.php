<?php
/**
 * Bizzeee Insights Admin Controller
 * Verwaltet das WordPress Admin-Interface
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BI_Admin_Controller {

    /**
     * Konstruktor
     */
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_action( 'admin_init', array( $this, 'handle_actions' ) );
        add_action( 'wp_ajax_bi_delete_category', array( $this, 'ajax_delete_category' ) );
        add_action( 'wp_ajax_bi_delete_tag', array( $this, 'ajax_delete_tag' ) );
    }

    /**
     * Admin-Menue hinzufuegen
     */
    public function add_admin_menu() {
        add_menu_page(
            'Insights Blog',
            'Insights',
            'edit_posts',
            'bizzeee-insights',
            array( $this, 'render_posts_page' ),
            'dashicons-edit-large',
            31
        );

        add_submenu_page(
            'bizzeee-insights',
            'Alle Beitraege',
            'Alle Beitraege',
            'edit_posts',
            'bizzeee-insights',
            array( $this, 'render_posts_page' )
        );

        add_submenu_page(
            'bizzeee-insights',
            'Neuer Beitrag',
            'Neuer Beitrag',
            'edit_posts',
            'bizzeee-insights-new',
            array( $this, 'render_edit_page' )
        );

        add_submenu_page(
            'bizzeee-insights',
            'Kategorien',
            'Kategorien',
            'manage_options',
            'bizzeee-insights-categories',
            array( $this, 'render_categories_page' )
        );

        add_submenu_page(
            'bizzeee-insights',
            'Tags',
            'Tags',
            'manage_options',
            'bizzeee-insights-tags',
            array( $this, 'render_tags_page' )
        );
    }

    /**
     * Assets laden
     */
    public function enqueue_assets( $hook ) {
        if ( strpos( $hook, 'bizzeee-insights' ) === false ) {
            return;
        }

        wp_enqueue_style(
            'bi-admin',
            BI_PLUGIN_URL . 'admin/css/admin.css',
            array(),
            BI_VERSION
        );

        wp_enqueue_script(
            'bi-admin',
            BI_PLUGIN_URL . 'admin/js/admin.js',
            array( 'jquery' ),
            BI_VERSION,
            true
        );

        wp_enqueue_media();

        wp_localize_script( 'bi-admin', 'biAdmin', array(
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'bi_admin_nonce' ),
        ) );
    }

    /**
     * Admin-Aktionen verarbeiten
     */
    public function handle_actions() {
        if ( ! current_user_can( 'edit_posts' ) ) {
            return;
        }

        // Beitrag speichern
        if ( isset( $_POST['bi_save_post'] ) && wp_verify_nonce( $_POST['bi_nonce'], 'bi_save_post' ) ) {
            $this->handle_save_post();
        }

        // Beitrag loeschen
        if ( isset( $_GET['action'] ) && $_GET['action'] === 'delete' && isset( $_GET['id'] ) ) {
            if ( wp_verify_nonce( $_GET['_wpnonce'], 'bi_delete_' . $_GET['id'] ) ) {
                $this->handle_delete_post( intval( $_GET['id'] ) );
            }
        }

        // Kategorie speichern
        if ( isset( $_POST['bi_save_category'] ) && wp_verify_nonce( $_POST['bi_nonce'], 'bi_save_category' ) ) {
            if ( current_user_can( 'manage_options' ) ) {
                $this->handle_save_category();
            }
        }

        // Tag speichern
        if ( isset( $_POST['bi_save_tag'] ) && wp_verify_nonce( $_POST['bi_nonce'], 'bi_save_tag' ) ) {
            if ( current_user_can( 'manage_options' ) ) {
                $this->handle_save_tag();
            }
        }
    }

    /**
     * Beitrag speichern
     */
    private function handle_save_post() {
        $post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;

        $data = array(
            'title'             => $_POST['title'] ?? '',
            'content'           => $_POST['bi_content'] ?? '',
            'excerpt'           => $_POST['excerpt'] ?? '',
            'featured_image_id' => $_POST['featured_image_id'] ?? '',
            'status'            => $_POST['status'] ?? 'draft',
            'categories'        => $_POST['categories'] ?? array(),
            'tags'              => $_POST['tags'] ?? array(),
        );

        // Validieren
        $errors = BI_Post_Service::validate( $data );

        if ( ! empty( $errors ) ) {
            set_transient( 'bi_post_errors', $errors, 60 );
            $redirect_page = $post_id ? 'bizzeee-insights' : 'bizzeee-insights-new';
            $redirect_args = array( 'page' => $redirect_page, 'error' => 1 );
            if ( $post_id ) {
                $redirect_args['action'] = 'edit';
                $redirect_args['id'] = $post_id;
            }
            wp_redirect( add_query_arg( $redirect_args, admin_url( 'admin.php' ) ) );
            exit;
        }

        $saved_id = BI_Post_Service::save( $data, $post_id ?: null );

        wp_redirect( add_query_arg( array(
            'page'   => 'bizzeee-insights',
            'action' => 'edit',
            'id'     => $saved_id,
            'saved'  => 1,
        ), admin_url( 'admin.php' ) ) );
        exit;
    }

    /**
     * Beitrag loeschen
     */
    private function handle_delete_post( $id ) {
        if ( ! current_user_can( 'manage_options' ) ) {
            // Autoren duerfen nur eigene Beitraege loeschen
            $post = BI_Post_Repository::find_by_id( $id );
            if ( ! $post || (int) $post['author_id'] !== get_current_user_id() ) {
                wp_die( 'Keine Berechtigung.' );
            }
        }

        BI_Post_Repository::delete( $id );

        wp_redirect( add_query_arg( array(
            'page'    => 'bizzeee-insights',
            'deleted' => 1,
        ), admin_url( 'admin.php' ) ) );
        exit;
    }

    /**
     * Kategorie speichern
     */
    private function handle_save_category() {
        $id = isset( $_POST['category_id'] ) ? intval( $_POST['category_id'] ) : 0;

        $data = array(
            'name'        => $_POST['name'] ?? '',
            'description' => $_POST['description'] ?? '',
            'sort_order'  => $_POST['sort_order'] ?? 0,
        );

        if ( $id ) {
            BI_Category_Repository::update( $id, $data );
        } else {
            BI_Category_Repository::create( $data );
        }

        wp_redirect( add_query_arg( array(
            'page'  => 'bizzeee-insights-categories',
            'saved' => 1,
        ), admin_url( 'admin.php' ) ) );
        exit;
    }

    /**
     * Tag speichern
     */
    private function handle_save_tag() {
        $id = isset( $_POST['tag_id'] ) ? intval( $_POST['tag_id'] ) : 0;

        $data = array(
            'name' => $_POST['name'] ?? '',
        );

        if ( $id ) {
            BI_Tag_Repository::update( $id, $data );
        } else {
            BI_Tag_Repository::create( $data );
        }

        wp_redirect( add_query_arg( array(
            'page'  => 'bizzeee-insights-tags',
            'saved' => 1,
        ), admin_url( 'admin.php' ) ) );
        exit;
    }

    /**
     * AJAX: Kategorie loeschen
     */
    public function ajax_delete_category() {
        check_ajax_referer( 'bi_admin_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Keine Berechtigung.' );
        }

        $id = intval( $_POST['id'] ?? 0 );
        if ( $id ) {
            BI_Category_Repository::delete( $id );
            wp_send_json_success();
        }

        wp_send_json_error( 'Ungueltige ID.' );
    }

    /**
     * AJAX: Tag loeschen
     */
    public function ajax_delete_tag() {
        check_ajax_referer( 'bi_admin_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Keine Berechtigung.' );
        }

        $id = intval( $_POST['id'] ?? 0 );
        if ( $id ) {
            BI_Tag_Repository::delete( $id );
            wp_send_json_success();
        }

        wp_send_json_error( 'Ungueltige ID.' );
    }

    /**
     * Beitrags-Uebersicht rendern
     */
    public function render_posts_page() {
        // Edit-Modus?
        if ( isset( $_GET['action'] ) && $_GET['action'] === 'edit' && isset( $_GET['id'] ) ) {
            $this->render_edit_page( intval( $_GET['id'] ) );
            return;
        }

        $stats = BI_Post_Repository::get_stats();

        $args = array(
            'status' => isset( $_GET['status'] ) ? sanitize_text_field( $_GET['status'] ) : null,
            'search' => isset( $_GET['s'] ) ? sanitize_text_field( $_GET['s'] ) : null,
        );

        // Nicht-Admins sehen nur eigene Beitraege
        if ( ! current_user_can( 'manage_options' ) ) {
            $args['author_id'] = get_current_user_id();
        }

        $posts = BI_Post_Repository::get_all( $args );

        include BI_PLUGIN_DIR . 'admin/views/posts-list.php';
    }

    /**
     * Beitrag bearbeiten/erstellen
     */
    public function render_edit_page( $id = null ) {
        $post = null;
        $post_categories = array();
        $post_tags = array();

        if ( $id ) {
            $post = BI_Post_Repository::find_by_id( $id );
            if ( ! $post ) {
                wp_die( 'Beitrag nicht gefunden.' );
            }
            // Nicht-Admins: nur eigene Beitraege
            if ( ! current_user_can( 'manage_options' ) && (int) $post['author_id'] !== get_current_user_id() ) {
                wp_die( 'Keine Berechtigung.' );
            }
            $post_categories = BI_Post_Repository::get_category_ids( $id );
            $post_tags = BI_Post_Repository::get_tag_ids( $id );
        }

        $categories = BI_Category_Repository::get_all();
        $tags = BI_Tag_Repository::get_all();
        $errors = get_transient( 'bi_post_errors' );
        delete_transient( 'bi_post_errors' );

        include BI_PLUGIN_DIR . 'admin/views/post-edit.php';
    }

    /**
     * Kategorien-Seite rendern
     */
    public function render_categories_page() {
        $categories = BI_Category_Repository::get_all_with_count();

        // Bearbeiten?
        $edit_category = null;
        if ( isset( $_GET['action'] ) && $_GET['action'] === 'edit' && isset( $_GET['id'] ) ) {
            $edit_category = BI_Category_Repository::find_by_id( intval( $_GET['id'] ) );
        }

        include BI_PLUGIN_DIR . 'admin/views/categories-list.php';
    }

    /**
     * Tags-Seite rendern
     */
    public function render_tags_page() {
        $tags = BI_Tag_Repository::get_all_with_count();

        $edit_tag = null;
        if ( isset( $_GET['action'] ) && $_GET['action'] === 'edit' && isset( $_GET['id'] ) ) {
            $edit_tag = BI_Tag_Repository::find_by_id( intval( $_GET['id'] ) );
        }

        include BI_PLUGIN_DIR . 'admin/views/tags-list.php';
    }
}
