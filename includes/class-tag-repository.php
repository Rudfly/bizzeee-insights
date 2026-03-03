<?php
/**
 * Bizzeee Insights Tag Repository
 * CRUD-Operationen fuer Tags
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BI_Tag_Repository {

    private static function table() {
        return BI_Database::get_table_name( 'tags' );
    }

    /**
     * Tag nach ID finden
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
     * Tag nach Slug finden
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
     * Alle Tags abrufen
     */
    public static function get_all() {
        global $wpdb;
        $table = self::table();

        return $wpdb->get_results(
            "SELECT * FROM $table ORDER BY name ASC",
            ARRAY_A
        );
    }

    /**
     * Tags mit Beitragszahl abrufen
     */
    public static function get_all_with_count() {
        global $wpdb;
        $table = self::table();
        $table_pt = BI_Database::get_table_name( 'post_tags' );
        $table_posts = BI_Database::get_table_name( 'posts' );

        return $wpdb->get_results(
            "SELECT t.*, COUNT(DISTINCT CASE WHEN p.status = 'published' THEN pt.post_id END) as post_count
             FROM $table t
             LEFT JOIN $table_pt pt ON t.id = pt.tag_id
             LEFT JOIN $table_posts p ON pt.post_id = p.id
             GROUP BY t.id
             ORDER BY t.name ASC",
            ARRAY_A
        );
    }

    /**
     * Tag erstellen
     */
    public static function create( $data ) {
        global $wpdb;
        $table = self::table();

        $name = sanitize_text_field( $data['name'] );
        $slug = sanitize_title( $name );

        // Slug eindeutig machen
        $base_slug = $slug;
        $counter = 1;
        while ( $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $table WHERE slug = %s", $slug ) ) ) {
            $counter++;
            $slug = $base_slug . '-' . $counter;
        }

        $result = $wpdb->insert( $table, array(
            'name'       => $name,
            'slug'       => $slug,
            'created_at' => current_time( 'mysql' ),
        ) );

        return $result ? $wpdb->insert_id : false;
    }

    /**
     * Tag aktualisieren
     */
    public static function update( $id, $data ) {
        global $wpdb;
        $table = self::table();

        $name = sanitize_text_field( $data['name'] );
        $slug = sanitize_title( $name );

        // Slug eindeutig machen (ausser eigene ID)
        $base_slug = $slug;
        $counter = 1;
        while ( $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $table WHERE slug = %s AND id != %d", $slug, $id ) ) ) {
            $counter++;
            $slug = $base_slug . '-' . $counter;
        }

        return $wpdb->update( $table, array(
            'name' => $name,
            'slug' => $slug,
        ), array( 'id' => $id ) );
    }

    /**
     * Tag loeschen
     */
    public static function delete( $id ) {
        global $wpdb;
        $table = self::table();
        $table_pt = BI_Database::get_table_name( 'post_tags' );

        // Zuordnungen loeschen
        $wpdb->delete( $table_pt, array( 'tag_id' => $id ) );

        return $wpdb->delete( $table, array( 'id' => $id ) );
    }

    /**
     * Tag nach Name finden oder erstellen
     */
    public static function find_or_create( $name ) {
        $name = trim( $name );
        if ( empty( $name ) ) {
            return false;
        }

        $slug = sanitize_title( $name );
        $tag = self::find_by_slug( $slug );

        if ( $tag ) {
            return (int) $tag['id'];
        }

        return self::create( array( 'name' => $name ) );
    }
}
