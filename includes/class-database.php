<?php
/**
 * Bizzeee Insights Database
 * Verwaltet Datenbank-Schema und Tabellen
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BI_Database {

    /**
     * Datenbank-Version
     */
    const DB_VERSION = '1.0.0';

    /**
     * Tabellennamen
     */
    public static function get_table_name( $table ) {
        global $wpdb;
        return $wpdb->prefix . 'bi_' . $table;
    }

    /**
     * Plugin aktivieren - Tabellen erstellen
     */
    public static function activate() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        // Tabelle: posts (Blog-Beitraege)
        $table_posts = self::get_table_name( 'posts' );
        $sql_posts = "CREATE TABLE $table_posts (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            author_id BIGINT(20) UNSIGNED NOT NULL,
            title VARCHAR(500) NOT NULL,
            slug VARCHAR(500) NOT NULL,
            excerpt TEXT DEFAULT NULL,
            content LONGTEXT DEFAULT NULL,
            featured_image_id BIGINT(20) UNSIGNED DEFAULT NULL,
            status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
            view_count BIGINT(20) UNSIGNED DEFAULT 0,
            reading_time INT(11) DEFAULT 1,
            published_at DATETIME DEFAULT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY slug (slug),
            KEY author_id (author_id),
            KEY status (status),
            KEY published_at (published_at)
        ) $charset_collate;";

        dbDelta( $sql_posts );

        // Tabelle: categories (Kategorien)
        $table_categories = self::get_table_name( 'categories' );
        $sql_categories = "CREATE TABLE $table_categories (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            slug VARCHAR(255) NOT NULL,
            description TEXT DEFAULT NULL,
            sort_order INT(11) DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY slug (slug)
        ) $charset_collate;";

        dbDelta( $sql_categories );

        // Tabelle: tags
        $table_tags = self::get_table_name( 'tags' );
        $sql_tags = "CREATE TABLE $table_tags (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            slug VARCHAR(255) NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY slug (slug)
        ) $charset_collate;";

        dbDelta( $sql_tags );

        // Tabelle: post_categories (Zuordnung)
        $table_post_categories = self::get_table_name( 'post_categories' );
        $sql_pc = "CREATE TABLE $table_post_categories (
            post_id BIGINT(20) UNSIGNED NOT NULL,
            category_id BIGINT(20) UNSIGNED NOT NULL,
            PRIMARY KEY (post_id, category_id),
            KEY category_id (category_id)
        ) $charset_collate;";

        dbDelta( $sql_pc );

        // Tabelle: post_tags (Zuordnung)
        $table_post_tags = self::get_table_name( 'post_tags' );
        $sql_pt = "CREATE TABLE $table_post_tags (
            post_id BIGINT(20) UNSIGNED NOT NULL,
            tag_id BIGINT(20) UNSIGNED NOT NULL,
            PRIMARY KEY (post_id, tag_id),
            KEY tag_id (tag_id)
        ) $charset_collate;";

        dbDelta( $sql_pt );

        // Tabelle: analytics (View-Tracking)
        $table_analytics = self::get_table_name( 'analytics' );
        $sql_analytics = "CREATE TABLE $table_analytics (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            post_id BIGINT(20) UNSIGNED NOT NULL,
            ip_hash VARCHAR(64) DEFAULT NULL,
            user_agent VARCHAR(500) DEFAULT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY post_id (post_id),
            KEY created_at (created_at),
            KEY ip_hash (ip_hash)
        ) $charset_collate;";

        dbDelta( $sql_analytics );

        // Version aktualisieren
        update_option( 'bi_db_version', self::DB_VERSION );
    }

    /**
     * Plugin deinstallieren (alle Daten loeschen)
     */
    public static function uninstall() {
        global $wpdb;

        $tables = array( 'posts', 'categories', 'tags', 'post_categories', 'post_tags', 'analytics' );
        foreach ( $tables as $table ) {
            $table_name = self::get_table_name( $table );
            $wpdb->query( "DROP TABLE IF EXISTS $table_name" );
        }

        delete_option( 'bi_db_version' );
    }
}
