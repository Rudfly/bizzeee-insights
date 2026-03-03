<?php
/**
 * Bizzeee Insights Post Repository
 * CRUD-Operationen fuer Blog-Beitraege
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BI_Post_Repository {

    private static function table() {
        return BI_Database::get_table_name( 'posts' );
    }

    private static function table_post_categories() {
        return BI_Database::get_table_name( 'post_categories' );
    }

    private static function table_post_tags() {
        return BI_Database::get_table_name( 'post_tags' );
    }

    private static function table_analytics() {
        return BI_Database::get_table_name( 'analytics' );
    }

    /**
     * Beitrag nach ID finden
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
     * Beitrag nach Slug finden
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
     * Veroeffentlichten Beitrag nach Slug finden
     */
    public static function find_published_by_slug( $slug ) {
        global $wpdb;
        $table = self::table();

        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM $table WHERE slug = %s AND status = 'published'",
            sanitize_title( $slug )
        ), ARRAY_A );
    }

    /**
     * Alle Beitraege abrufen (fuer Admin)
     */
    public static function get_all( $args = array() ) {
        global $wpdb;
        $table = self::table();

        $defaults = array(
            'status'    => null,
            'author_id' => null,
            'search'    => null,
            'orderby'   => 'created_at',
            'order'     => 'DESC',
            'limit'     => 20,
            'offset'    => 0,
        );

        $args = wp_parse_args( $args, $defaults );

        $where = array( '1=1' );
        $values = array();

        if ( $args['status'] ) {
            $where[] = 'status = %s';
            $values[] = $args['status'];
        }

        if ( $args['author_id'] ) {
            $where[] = 'author_id = %d';
            $values[] = $args['author_id'];
        }

        if ( $args['search'] ) {
            $search = '%' . $wpdb->esc_like( $args['search'] ) . '%';
            $where[] = '(title LIKE %s OR excerpt LIKE %s)';
            $values[] = $search;
            $values[] = $search;
        }

        $where_clause = implode( ' AND ', $where );

        $allowed_orderby = array( 'created_at', 'published_at', 'title', 'view_count', 'updated_at' );
        $orderby = in_array( $args['orderby'], $allowed_orderby ) ? $args['orderby'] : 'created_at';
        $order = strtoupper( $args['order'] ) === 'ASC' ? 'ASC' : 'DESC';

        $values[] = $args['limit'];
        $values[] = $args['offset'];

        $sql = "SELECT * FROM $table WHERE $where_clause ORDER BY $orderby $order LIMIT %d OFFSET %d";

        return $wpdb->get_results( $wpdb->prepare( $sql, $values ), ARRAY_A );
    }

    /**
     * Veroeffentlichte Beitraege abrufen (fuer Frontend)
     */
    public static function get_published( $args = array() ) {
        global $wpdb;
        $table = self::table();
        $table_pc = self::table_post_categories();
        $table_pt = self::table_post_tags();

        $defaults = array(
            'category_id' => null,
            'tag_id'      => null,
            'limit'       => 12,
            'offset'      => 0,
        );

        $args = wp_parse_args( $args, $defaults );

        $where = array( "p.status = 'published'" );
        $values = array();
        $join = '';

        if ( $args['category_id'] ) {
            $join .= " INNER JOIN $table_pc pc ON p.id = pc.post_id";
            $where[] = 'pc.category_id = %d';
            $values[] = $args['category_id'];
        }

        if ( $args['tag_id'] ) {
            $join .= " INNER JOIN $table_pt pt ON p.id = pt.post_id";
            $where[] = 'pt.tag_id = %d';
            $values[] = $args['tag_id'];
        }

        $where_clause = implode( ' AND ', $where );

        $values[] = $args['limit'];
        $values[] = $args['offset'];

        $sql = "SELECT p.* FROM $table p $join WHERE $where_clause ORDER BY p.published_at DESC LIMIT %d OFFSET %d";

        return $wpdb->get_results( $wpdb->prepare( $sql, $values ), ARRAY_A );
    }

    /**
     * Anzahl der Beitraege
     */
    public static function count( $status = null ) {
        global $wpdb;
        $table = self::table();

        if ( $status ) {
            return (int) $wpdb->get_var( $wpdb->prepare(
                "SELECT COUNT(*) FROM $table WHERE status = %s",
                $status
            ) );
        }

        return (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table" );
    }

    /**
     * Anzahl veroeffentlichter Beitraege (mit optionalem Filter)
     */
    public static function count_published( $args = array() ) {
        global $wpdb;
        $table = self::table();
        $table_pc = self::table_post_categories();
        $table_pt = self::table_post_tags();

        $defaults = array(
            'category_id' => null,
            'tag_id'      => null,
        );

        $args = wp_parse_args( $args, $defaults );

        $where = array( "p.status = 'published'" );
        $values = array();
        $join = '';

        if ( $args['category_id'] ) {
            $join .= " INNER JOIN $table_pc pc ON p.id = pc.post_id";
            $where[] = 'pc.category_id = %d';
            $values[] = $args['category_id'];
        }

        if ( $args['tag_id'] ) {
            $join .= " INNER JOIN $table_pt pt ON p.id = pt.post_id";
            $where[] = 'pt.tag_id = %d';
            $values[] = $args['tag_id'];
        }

        $where_clause = implode( ' AND ', $where );

        if ( ! empty( $values ) ) {
            return (int) $wpdb->get_var( $wpdb->prepare(
                "SELECT COUNT(*) FROM $table p $join WHERE $where_clause",
                $values
            ) );
        }

        return (int) $wpdb->get_var(
            "SELECT COUNT(*) FROM $table p WHERE p.status = 'published'"
        );
    }

    /**
     * Neuen Beitrag erstellen
     */
    public static function create( $data ) {
        global $wpdb;
        $table = self::table();

        $defaults = array(
            'author_id'   => get_current_user_id(),
            'status'      => 'draft',
            'view_count'  => 0,
            'reading_time' => 1,
            'created_at'  => current_time( 'mysql' ),
        );

        $data = wp_parse_args( $data, $defaults );

        $result = $wpdb->insert( $table, $data );

        if ( $result ) {
            return $wpdb->insert_id;
        }

        return false;
    }

    /**
     * Beitrag aktualisieren
     */
    public static function update( $id, $data ) {
        global $wpdb;
        $table = self::table();

        $data['updated_at'] = current_time( 'mysql' );

        return $wpdb->update(
            $table,
            $data,
            array( 'id' => $id )
        );
    }

    /**
     * Beitrag loeschen
     */
    public static function delete( $id ) {
        global $wpdb;
        $table = self::table();

        // Kategorie-Zuordnungen loeschen
        $wpdb->delete( self::table_post_categories(), array( 'post_id' => $id ) );

        // Tag-Zuordnungen loeschen
        $wpdb->delete( self::table_post_tags(), array( 'post_id' => $id ) );

        // Analytics loeschen
        $wpdb->delete( self::table_analytics(), array( 'post_id' => $id ) );

        // Beitrag loeschen
        return $wpdb->delete( $table, array( 'id' => $id ) );
    }

    /**
     * Kategorien eines Beitrags setzen
     */
    public static function set_categories( $post_id, $category_ids ) {
        global $wpdb;
        $table = self::table_post_categories();

        // Bestehende loeschen
        $wpdb->delete( $table, array( 'post_id' => $post_id ) );

        // Neue setzen
        foreach ( (array) $category_ids as $cat_id ) {
            $wpdb->insert( $table, array(
                'post_id'     => $post_id,
                'category_id' => (int) $cat_id,
            ) );
        }
    }

    /**
     * Tags eines Beitrags setzen
     */
    public static function set_tags( $post_id, $tag_ids ) {
        global $wpdb;
        $table = self::table_post_tags();

        // Bestehende loeschen
        $wpdb->delete( $table, array( 'post_id' => $post_id ) );

        // Neue setzen
        foreach ( (array) $tag_ids as $tag_id ) {
            $wpdb->insert( $table, array(
                'post_id' => $post_id,
                'tag_id'  => (int) $tag_id,
            ) );
        }
    }

    /**
     * Kategorie-IDs eines Beitrags abrufen
     */
    public static function get_category_ids( $post_id ) {
        global $wpdb;
        $table = self::table_post_categories();

        return $wpdb->get_col( $wpdb->prepare(
            "SELECT category_id FROM $table WHERE post_id = %d",
            $post_id
        ) );
    }

    /**
     * Tag-IDs eines Beitrags abrufen
     */
    public static function get_tag_ids( $post_id ) {
        global $wpdb;
        $table = self::table_post_tags();

        return $wpdb->get_col( $wpdb->prepare(
            "SELECT tag_id FROM $table WHERE post_id = %d",
            $post_id
        ) );
    }

    /**
     * View-Count erhoehen (IP-dedupliziert)
     */
    public static function track_view( $post_id ) {
        global $wpdb;
        $table = self::table();
        $table_analytics = self::table_analytics();

        // IP hashen
        $ip = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
        $ip_hash = hash( 'sha256', $ip . wp_salt() );

        // Pruefen ob in letzten 24h schon gezaehlt
        $since = date( 'Y-m-d H:i:s', strtotime( '-24 hours' ) );
        $exists = $wpdb->get_var( $wpdb->prepare(
            "SELECT COUNT(*) FROM $table_analytics WHERE post_id = %d AND ip_hash = %s AND created_at >= %s",
            $post_id,
            $ip_hash,
            $since
        ) );

        if ( $exists > 0 ) {
            return false;
        }

        // Analytics-Eintrag
        $user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? substr( sanitize_text_field( $_SERVER['HTTP_USER_AGENT'] ), 0, 500 ) : '';

        $wpdb->insert( $table_analytics, array(
            'post_id'    => $post_id,
            'ip_hash'    => $ip_hash,
            'user_agent' => $user_agent,
            'created_at' => current_time( 'mysql' ),
        ) );

        // View-Count erhoehen
        $wpdb->query( $wpdb->prepare(
            "UPDATE $table SET view_count = view_count + 1 WHERE id = %d",
            $post_id
        ) );

        return true;
    }

    /**
     * Verwandte Beitraege finden (gleiche Kategorien)
     */
    public static function get_related( $post_id, $limit = 3 ) {
        global $wpdb;
        $table = self::table();
        $table_pc = self::table_post_categories();

        $category_ids = self::get_category_ids( $post_id );

        if ( empty( $category_ids ) ) {
            // Fallback: neueste Beitraege
            return $wpdb->get_results( $wpdb->prepare(
                "SELECT * FROM $table WHERE id != %d AND status = 'published' ORDER BY published_at DESC LIMIT %d",
                $post_id,
                $limit
            ), ARRAY_A );
        }

        $placeholders = implode( ',', array_fill( 0, count( $category_ids ), '%d' ) );
        $values = array_merge( $category_ids, array( $post_id, $limit ) );

        return $wpdb->get_results( $wpdb->prepare(
            "SELECT DISTINCT p.* FROM $table p
             INNER JOIN $table_pc pc ON p.id = pc.post_id
             WHERE pc.category_id IN ($placeholders)
             AND p.id != %d
             AND p.status = 'published'
             ORDER BY p.published_at DESC
             LIMIT %d",
            $values
        ), ARRAY_A );
    }

    /**
     * Statistiken fuer Admin-Dashboard
     */
    public static function get_stats() {
        global $wpdb;
        $table = self::table();

        $stats = array(
            'total'     => 0,
            'published' => 0,
            'draft'     => 0,
            'archived'  => 0,
            'total_views' => 0,
        );

        $results = $wpdb->get_results(
            "SELECT status, COUNT(*) as count, SUM(view_count) as views FROM $table GROUP BY status",
            ARRAY_A
        );

        foreach ( $results as $row ) {
            $stats[ $row['status'] ] = (int) $row['count'];
            $stats['total'] += (int) $row['count'];
            $stats['total_views'] += (int) $row['views'];
        }

        return $stats;
    }
}
