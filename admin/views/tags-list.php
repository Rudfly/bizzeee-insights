<?php
/**
 * Bizzeee Insights - Tag-Verwaltung
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$is_edit = ! empty( $edit_tag );
?>
<div class="wrap bi-wrap">
    <h1>Tags</h1>

    <?php if ( isset( $_GET['saved'] ) ) : ?>
        <div class="notice notice-success is-dismissible"><p>Tag gespeichert.</p></div>
    <?php endif; ?>

    <div class="bi-two-col">
        <!-- Formular -->
        <div class="bi-col-form">
            <h2><?php echo $is_edit ? 'Tag bearbeiten' : 'Neuer Tag'; ?></h2>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
                <?php wp_nonce_field( 'bi_save_tag', 'bi_nonce' ); ?>
                <input type="hidden" name="bi_save_tag" value="1">
                <?php if ( $is_edit ) : ?>
                    <input type="hidden" name="tag_id" value="<?php echo esc_attr( $edit_tag['id'] ); ?>">
                <?php endif; ?>

                <table class="form-table">
                    <tr>
                        <th><label for="tag-name">Name</label></th>
                        <td><input type="text" name="name" id="tag-name" class="regular-text" required value="<?php echo esc_attr( $edit_tag['name'] ?? '' ); ?>"></td>
                    </tr>
                </table>

                <p class="submit">
                    <button type="submit" class="button button-primary"><?php echo $is_edit ? 'Aktualisieren' : 'Tag erstellen'; ?></button>
                    <?php if ( $is_edit ) : ?>
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=bizzeee-insights-tags' ) ); ?>" class="button">Abbrechen</a>
                    <?php endif; ?>
                </p>
            </form>
        </div>

        <!-- Liste -->
        <div class="bi-col-list">
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Beitraege</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( empty( $tags ) ) : ?>
                        <tr><td colspan="3">Noch keine Tags erstellt.</td></tr>
                    <?php else : ?>
                        <?php foreach ( $tags as $tag ) : ?>
                            <tr>
                                <td>
                                    <strong><?php echo esc_html( $tag['name'] ); ?></strong>
                                    <div class="row-actions">
                                        <span class="edit"><a href="<?php echo esc_url( admin_url( 'admin.php?page=bizzeee-insights-tags&action=edit&id=' . $tag['id'] ) ); ?>">Bearbeiten</a> | </span>
                                        <span class="trash"><a href="#" class="bi-delete-tag submitdelete" data-id="<?php echo esc_attr( $tag['id'] ); ?>">Loeschen</a></span>
                                    </div>
                                </td>
                                <td><code><?php echo esc_html( $tag['slug'] ); ?></code></td>
                                <td><?php echo esc_html( $tag['post_count'] ?? 0 ); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
