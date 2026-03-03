<?php
/**
 * Bizzeee Insights Category Repository
 * CRUD-Operationen fuer Kategorien
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BI_Category_Repository {

    private static function table() {
        return BI_Database::get_table_name( 'categories' );
    }

    /**
     * Kategorie nach ID finden
     */
    public static function find_by_id( $id ) {
        global $wpdb;
        $table = self::table();

        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM $table WHERE id = %d",
            $id
        ), ARRAY_A );
    }

    /**
     * Kategorie nach Slug finden
     */
    public static function find_by_slug( $slug ) {
        global $wpdb;
        $table = self::table();

        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM $table WHERE slug = %s",
            sanitize_title( $slug )
        ), ARRAY_A );
    }

    /**
     * Alle Kategorien abrufen
     */
    public static function get_all() {
        global $wpdb;
        $table = self::table();

        return $wpdb->get_results(
            "SELECT * FROM $table ORDER BY sort_order ASC, name ASC",
            ARRAY_A
        );
    }

    /**
     * Kategorien mit Beitragszahl abrufen
     */
    public static function get_all_with_count() {
        global $wpdb;
        $table = self::table();
        $table_pc = BI_Database::get_table_name( 'post_categories' );
        $table_posts = BI_Database::get_table_name( 'posts' );

        return $wpdb->get_results(
            "SELECT c.*, COUNT(DISTINCT CASE WHEN p.status = 'published' THEN pc.post_id END) as post_count
             FROM $table c
             LEFT JOIN $table_pc pc ON c.id = pc.category_id
             LEFT JOIN $table_posts p ON pc.post_id = p.id
             GROUP BY c.id
             ORDER BY c.sort_order ASC, c.name ASC",
            ARRAY_A
        );
    }

    /**
     * Kategorie erstellen
     */
    public static function create( $data ) {
        global $wpdb;
        $table = self::table();

        $insert = array(
            'name'        => sanitize_text_field( $data['name'] ),
            'slug'        => sanitize_title( $data['name'] ),
            'description' => sanitize_textarea_field( $data['description'] ?? '' ),
            'sort_order'  => (int) ( $data['sort_order'] ?? 0 ),
            'created_at'  => current_time( 'mysql' ),
        );

        // Slug eindeutig machen
        $insert['slug'] = self::unique_slug( $insert['slug'] );

        $result = $wpdb->insert( $table, $insert );

        return $result ? $wpdb->insert_id : false;
    }

    /**
     * Kategorie aktualisieren
     */
    public static function update( $id, $data ) {
        global $wpdb;
        $table = self::table();

        $update = array(
            'name'        => sanitize_text_field( $data['name'] ),
            'slug'        => sanitize_title( $data['name'] ),
            'description' => sanitize_textarea_field( $data['description'] ?? '' ),
            'sort_order'  => (int) ( $data['sort_order'] ?? 0 ),
        );

        $update['slug'] = self::unique_slug( $update['slug'], $id );

        return $wpdb->update( $table, $update, array( 'id' => $id ) );
    }

    /**
     * Kategorie loeschen
     */
    public static function delete( $id ) {
        global $wpdb;
        $table = self::table();
        $table_pc = BI_Database::get_table_name( 'post_categories' );

        // Zuordnungen loeschen
        $wpdb->delete( $table_pc, array( 'category_id' => $id ) );

        return $wpdb->delete( $table, array( 'id' => $id ) );
    }

    /**
     * Eindeutigen Slug generieren
     */
    private static function unique_slug( $slug, $exclude_id = null ) {
        global $wpdb;
        $table = self::table();

        $base_slug = $slug;
        $counter = 1;

        while ( true ) {
            if ( $exclude_id ) {
                $exists = $wpdb->get_var( $wpdb->prepare(
                    "SELECT COUNT(*) FROM $table WHERE slug = %s AND id != %d",
                    $slug,
                    $exclude_id
                ) );
            } else {
                $exists = $wpdb->get_var( $wpdb->prepare(
                    "SELECT COUNT(*) FROM $table WHERE slug = %s",
                    $slug
                ) );
            }

            if ( ! $exists ) {
                break;
            }

            $counter++;
            $slug = $base_slug . '-' . $counter;
        }

        return $slug;
    }
}
