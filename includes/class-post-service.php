<?php
/**
 * Bizzeee Insights Post Service
 * Business-Logik fuer Blog-Beitraege
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BI_Post_Service {

    /**
     * Lesezeit berechnen (Woerter / 200 pro Minute)
     */
    public static function calculate_reading_time( $content ) {
        $text = strip_tags( $content );
        $word_count = str_word_count( $text );
        return max( 1, (int) ceil( $word_count / 200 ) );
    }

    /**
     * Slug generieren (eindeutig)
     */
    public static function generate_slug( $title, $exclude_id = null ) {
        global $wpdb;
        $table = BI_Database::get_table_name( 'posts' );

        $slug = sanitize_title( $title );

        if ( empty( $slug ) ) {
            $slug = 'beitrag-' . time();
        }

        // Eindeutigkeit pruefen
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

    /**
     * Beitragsdaten validieren
     */
    public static function validate( $data ) {
        $errors = array();

        if ( empty( $data['title'] ) ) {
            $errors['title'] = 'Bitte gib einen Titel ein.';
        }

        if ( empty( $data['content'] ) ) {
            $errors['content'] = 'Bitte gib einen Inhalt ein.';
        }

        return $errors;
    }

    /**
     * Beitragsdaten fuer Frontend aufbereiten
     */
    public static function prepare_for_display( $post ) {
        if ( ! $post ) {
            return null;
        }

        // Featured Image URL
        $post['featured_image_url'] = null;
        $post['featured_image_url_large'] = null;
        if ( ! empty( $post['featured_image_id'] ) ) {
            $post['featured_image_url'] = wp_get_attachment_image_url( $post['featured_image_id'], 'medium_large' );
            $post['featured_image_url_large'] = wp_get_attachment_image_url( $post['featured_image_id'], 'large' );
        }

        // Autor-Daten
        $author = get_userdata( $post['author_id'] );
        $post['author_name'] = $author ? $author->display_name : 'Unbekannt';
        $post['author_avatar'] = $author ? get_avatar_url( $post['author_id'], array( 'size' => 80 ) ) : '';
        $post['author_initial'] = $author ? mb_substr( $author->display_name, 0, 1 ) : '?';

        // Kategorien laden
        $post['categories'] = self::get_post_categories( $post['id'] );

        // Tags laden
        $post['tags'] = self::get_post_tags( $post['id'] );

        // Formatiertes Datum
        $post['date_formatted'] = self::format_date( $post['published_at'] ?? $post['created_at'] );

        // Excerpt erstellen falls leer
        if ( empty( $post['excerpt'] ) && ! empty( $post['content'] ) ) {
            $post['excerpt'] = wp_trim_words( strip_tags( $post['content'] ), 30, '...' );
        }

        // Post URL
        $post['url'] = home_url( '/' . BI_SLUG . '/' . $post['slug'] . '/' );

        return $post;
    }

    /**
     * Kategorien eines Beitrags mit Details laden
     */
    public static function get_post_categories( $post_id ) {
        global $wpdb;
        $table_pc = BI_Database::get_table_name( 'post_categories' );
        $table_cat = BI_Database::get_table_name( 'categories' );

        return $wpdb->get_results( $wpdb->prepare(
            "SELECT c.* FROM $table_cat c
             INNER JOIN $table_pc pc ON c.id = pc.category_id
             WHERE pc.post_id = %d
             ORDER BY c.sort_order ASC, c.name ASC",
            $post_id
        ), ARRAY_A );
    }

    /**
     * Tags eines Beitrags mit Details laden
     */
    public static function get_post_tags( $post_id ) {
        global $wpdb;
        $table_pt = BI_Database::get_table_name( 'post_tags' );
        $table_tag = BI_Database::get_table_name( 'tags' );

        return $wpdb->get_results( $wpdb->prepare(
            "SELECT t.* FROM $table_tag t
             INNER JOIN $table_pt pt ON t.id = pt.tag_id
             WHERE pt.post_id = %d
             ORDER BY t.name ASC",
            $post_id
        ), ARRAY_A );
    }

    /**
     * Datum formatieren (deutsch)
     */
    public static function format_date( $date ) {
        if ( empty( $date ) ) {
            return '';
        }

        $timestamp = strtotime( $date );
        $months = array(
            1 => 'Januar', 2 => 'Februar', 3 => 'M&auml;rz', 4 => 'April',
            5 => 'Mai', 6 => 'Juni', 7 => 'Juli', 8 => 'August',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Dezember',
        );

        $day = date( 'j', $timestamp );
        $month = $months[ (int) date( 'n', $timestamp ) ];
        $year = date( 'Y', $timestamp );

        return $day . '. ' . $month . ' ' . $year;
    }

    /**
     * Social Sharing URLs generieren
     */
    public static function get_sharing_urls( $post ) {
        $url = urlencode( $post['url'] );
        $title = urlencode( $post['title'] );

        return array(
            'whatsapp' => 'https://wa.me/?text=' . $title . '%20' . $url,
            'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url,
            'twitter'  => 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title,
            'facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . $url,
        );
    }

    /**
     * Beitrag speichern (erstellen oder aktualisieren)
     */
    public static function save( $data, $post_id = null ) {
        // Sanitize
        $save_data = array(
            'title'             => sanitize_text_field( $data['title'] ?? '' ),
            'content'           => wp_kses_post( $data['content'] ?? '' ),
            'excerpt'           => sanitize_textarea_field( $data['excerpt'] ?? '' ),
            'featured_image_id' => ! empty( $data['featured_image_id'] ) ? (int) $data['featured_image_id'] : null,
            'status'            => in_array( $data['status'] ?? '', array( 'draft', 'published', 'archived' ) ) ? $data['status'] : 'draft',
        );

        // Lesezeit berechnen
        $save_data['reading_time'] = self::calculate_reading_time( $save_data['content'] );

        // Slug generieren
        $save_data['slug'] = self::generate_slug( $save_data['title'], $post_id );

        // Veroeffentlichungsdatum setzen
        if ( $save_data['status'] === 'published' ) {
            if ( $post_id ) {
                $existing = BI_Post_Repository::find_by_id( $post_id );
                if ( ! $existing || empty( $existing['published_at'] ) ) {
                    $save_data['published_at'] = current_time( 'mysql' );
                }
            } else {
                $save_data['published_at'] = current_time( 'mysql' );
            }
        }

        // Erstellen oder aktualisieren
        if ( $post_id ) {
            BI_Post_Repository::update( $post_id, $save_data );
        } else {
            $save_data['author_id'] = get_current_user_id();
            $post_id = BI_Post_Repository::create( $save_data );
        }

        if ( ! $post_id ) {
            return false;
        }

        // Kategorien setzen
        $category_ids = array_map( 'intval', (array) ( $data['categories'] ?? array() ) );
        BI_Post_Repository::set_categories( $post_id, $category_ids );

        // Tags setzen
        $tag_ids = array_map( 'intval', (array) ( $data['tags'] ?? array() ) );
        BI_Post_Repository::set_tags( $post_id, $tag_ids );

        return $post_id;
    }
}
