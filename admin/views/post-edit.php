<?php
/**
 * Bizzeee Insights - Beitrag erstellen/bearbeiten
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$is_edit = ! empty( $post );
$page_title = $is_edit ? 'Beitrag bearbeiten' : 'Neuer Beitrag';

// Featured Image
$featured_image_url = '';
if ( $is_edit && ! empty( $post['featured_image_id'] ) ) {
    $featured_image_url = wp_get_attachment_image_url( $post['featured_image_id'], 'medium' );
}
?>
<div class="wrap bi-wrap">
    <h1><?php echo esc_html( $page_title ); ?></h1>

    <?php if ( isset( $_GET['saved'] ) ) : ?>
        <div class="notice notice-success is-dismissible"><p>Beitrag gespeichert.</p></div>
    <?php endif; ?>

    <?php if ( ! empty( $errors ) ) : ?>
        <div class="notice notice-error is-dismissible">
            <?php foreach ( $errors as $err ) : ?>
                <p><?php echo esc_html( $err ); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
        <?php wp_nonce_field( 'bi_save_post', 'bi_nonce' ); ?>
        <input type="hidden" name="bi_save_post" value="1">
        <?php if ( $is_edit ) : ?>
            <input type="hidden" name="post_id" value="<?php echo esc_attr( $post['id'] ); ?>">
        <?php endif; ?>

        <div class="bi-edit-layout">
            <!-- Hauptbereich -->
            <div class="bi-edit-main">
                <!-- Titel -->
                <div class="bi-field">
                    <input type="text" name="title" id="bi-title" class="bi-title-input" placeholder="Beitragstitel eingeben..." value="<?php echo esc_attr( $post['title'] ?? '' ); ?>" required>
                </div>

                <?php if ( $is_edit && $post['status'] === 'published' ) : ?>
                    <div class="bi-permalink">
                        URL: <a href="<?php echo esc_url( home_url( '/' . BI_SLUG . '/' . $post['slug'] . '/' ) ); ?>" target="_blank"><?php echo esc_html( home_url( '/' . BI_SLUG . '/' . $post['slug'] . '/' ) ); ?></a>
                    </div>
                <?php endif; ?>

                <!-- Kurzfassung -->
                <div class="bi-field">
                    <label for="bi-excerpt"><strong>Kurzfassung</strong> <small>(optional, fuer Vorschau-Karten)</small></label>
                    <textarea name="excerpt" id="bi-excerpt" rows="3" class="large-text"><?php echo esc_textarea( $post['excerpt'] ?? '' ); ?></textarea>
                </div>

                <!-- Inhalt (TinyMCE) -->
                <div class="bi-field">
                    <label><strong>Inhalt</strong></label>
                    <?php
                    wp_editor(
                        $post['content'] ?? '',
                        'bi_content',
                        array(
                            'textarea_name' => 'bi_content',
                            'textarea_rows' => 20,
                            'media_buttons' => true,
                            'teeny'         => false,
                            'quicktags'     => true,
                            'tinymce'       => array(
                                'toolbar1' => 'formatselect,bold,italic,underline,strikethrough,bullist,numlist,blockquote,hr,alignleft,aligncenter,alignright,link,unlink,wp_more,spellchecker,wp_adv',
                                'toolbar2' => 'styleselect,forecolor,pastetext,removeformat,charmap,outdent,indent,undo,redo,wp_help',
                            ),
                        )
                    );
                    ?>
                </div>
            </div>

            <!-- Seitenleiste -->
            <div class="bi-edit-sidebar">
                <!-- Veroeffentlichen -->
                <div class="bi-sidebar-box">
                    <h3>Veroeffentlichen</h3>
                    <div class="bi-sidebar-box-content">
                        <div class="bi-field">
                            <label for="bi-status">Status</label>
                            <select name="status" id="bi-status" class="bi-select">
                                <option value="draft" <?php selected( $post['status'] ?? 'draft', 'draft' ); ?>>Entwurf</option>
                                <option value="published" <?php selected( $post['status'] ?? '', 'published' ); ?>>Veroeffentlicht</option>
                                <option value="archived" <?php selected( $post['status'] ?? '', 'archived' ); ?>>Archiviert</option>
                            </select>
                        </div>

                        <?php if ( $is_edit ) : ?>
                            <p class="bi-meta-info">
                                Erstellt: <?php echo esc_html( BI_Post_Service::format_date( $post['created_at'] ) ); ?><br>
                                <?php if ( ! empty( $post['published_at'] ) ) : ?>
                                    Veroeffentlicht: <?php echo esc_html( BI_Post_Service::format_date( $post['published_at'] ) ); ?><br>
                                <?php endif; ?>
                                Lesezeit: <?php echo esc_html( $post['reading_time'] ); ?> Min.<br>
                                Aufrufe: <?php echo esc_html( number_format_i18n( $post['view_count'] ) ); ?>
                            </p>
                        <?php endif; ?>

                        <div class="bi-publish-actions">
                            <button type="submit" class="button button-primary button-large" style="width: 100%;">
                                <?php echo $is_edit ? 'Aktualisieren' : 'Speichern'; ?>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Beitragsbild -->
                <div class="bi-sidebar-box">
                    <h3>Beitragsbild</h3>
                    <div class="bi-sidebar-box-content">
                        <input type="hidden" name="featured_image_id" id="bi-featured-image-id" value="<?php echo esc_attr( $post['featured_image_id'] ?? '' ); ?>">
                        <div id="bi-featured-image-preview" class="bi-image-preview" <?php echo $featured_image_url ? '' : 'style="display:none;"'; ?>>
                            <?php if ( $featured_image_url ) : ?>
                                <img src="<?php echo esc_url( $featured_image_url ); ?>" alt="">
                            <?php endif; ?>
                        </div>
                        <button type="button" class="button" id="bi-select-image" style="width: 100%; margin-bottom: 5px;">Bild auswaehlen</button>
                        <button type="button" class="button" id="bi-remove-image" style="width: 100%; <?php echo $featured_image_url ? '' : 'display:none;'; ?>">Bild entfernen</button>
                    </div>
                </div>

                <!-- Kategorien -->
                <div class="bi-sidebar-box">
                    <h3>Kategorien</h3>
                    <div class="bi-sidebar-box-content bi-checkbox-list">
                        <?php if ( empty( $categories ) ) : ?>
                            <p class="description">Noch keine Kategorien. <a href="<?php echo esc_url( admin_url( 'admin.php?page=bizzeee-insights-categories' ) ); ?>">Erstellen</a></p>
                        <?php else : ?>
                            <?php foreach ( $categories as $cat ) : ?>
                                <label class="bi-checkbox-label">
                                    <input type="checkbox" name="categories[]" value="<?php echo esc_attr( $cat['id'] ); ?>" <?php checked( in_array( $cat['id'], $post_categories ) ); ?>>
                                    <?php echo esc_html( $cat['name'] ); ?>
                                </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tags -->
                <div class="bi-sidebar-box">
                    <h3>Tags</h3>
                    <div class="bi-sidebar-box-content bi-checkbox-list">
                        <?php if ( empty( $tags ) ) : ?>
                            <p class="description">Noch keine Tags. <a href="<?php echo esc_url( admin_url( 'admin.php?page=bizzeee-insights-tags' ) ); ?>">Erstellen</a></p>
                        <?php else : ?>
                            <?php foreach ( $tags as $tag ) : ?>
                                <label class="bi-checkbox-label">
                                    <input type="checkbox" name="tags[]" value="<?php echo esc_attr( $tag['id'] ); ?>" <?php checked( in_array( $tag['id'], $post_tags ) ); ?>>
                                    <?php echo esc_html( $tag['name'] ); ?>
                                </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
