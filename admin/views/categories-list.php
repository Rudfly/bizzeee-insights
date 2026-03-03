<?php
/**
 * Bizzeee Insights - Kategorien-Verwaltung
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$is_edit = ! empty( $edit_category );
?>
<div class="wrap bi-wrap">
    <h1>Kategorien</h1>

    <?php if ( isset( $_GET['saved'] ) ) : ?>
        <div class="notice notice-success is-dismissible"><p>Kategorie gespeichert.</p></div>
    <?php endif; ?>

    <div class="bi-two-col">
        <!-- Formular -->
        <div class="bi-col-form">
            <h2><?php echo $is_edit ? 'Kategorie bearbeiten' : 'Neue Kategorie'; ?></h2>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
                <?php wp_nonce_field( 'bi_save_category', 'bi_nonce' ); ?>
                <input type="hidden" name="bi_save_category" value="1">
                <?php if ( $is_edit ) : ?>
                    <input type="hidden" name="category_id" value="<?php echo esc_attr( $edit_category['id'] ); ?>">
                <?php endif; ?>

                <table class="form-table">
                    <tr>
                        <th><label for="cat-name">Name</label></th>
                        <td><input type="text" name="name" id="cat-name" class="regular-text" required value="<?php echo esc_attr( $edit_category['name'] ?? '' ); ?>"></td>
                    </tr>
                    <tr>
                        <th><label for="cat-desc">Beschreibung</label></th>
                        <td><textarea name="description" id="cat-desc" rows="3" class="large-text"><?php echo esc_textarea( $edit_category['description'] ?? '' ); ?></textarea></td>
                    </tr>
                    <tr>
                        <th><label for="cat-order">Reihenfolge</label></th>
                        <td><input type="number" name="sort_order" id="cat-order" class="small-text" value="<?php echo esc_attr( $edit_category['sort_order'] ?? 0 ); ?>"></td>
                    </tr>
                </table>

                <p class="submit">
                    <button type="submit" class="button button-primary"><?php echo $is_edit ? 'Aktualisieren' : 'Kategorie erstellen'; ?></button>
                    <?php if ( $is_edit ) : ?>
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=bizzeee-insights-categories' ) ); ?>" class="button">Abbrechen</a>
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
                        <th>Reihenfolge</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( empty( $categories ) ) : ?>
                        <tr><td colspan="4">Noch keine Kategorien erstellt.</td></tr>
                    <?php else : ?>
                        <?php foreach ( $categories as $cat ) : ?>
                            <tr>
                                <td>
                                    <strong><?php echo esc_html( $cat['name'] ); ?></strong>
                                    <div class="row-actions">
                                        <span class="edit"><a href="<?php echo esc_url( admin_url( 'admin.php?page=bizzeee-insights-categories&action=edit&id=' . $cat['id'] ) ); ?>">Bearbeiten</a> | </span>
                                        <span class="trash"><a href="#" class="bi-delete-category submitdelete" data-id="<?php echo esc_attr( $cat['id'] ); ?>">Loeschen</a></span>
                                    </div>
                                </td>
                                <td><code><?php echo esc_html( $cat['slug'] ); ?></code></td>
                                <td><?php echo esc_html( $cat['post_count'] ?? 0 ); ?></td>
                                <td><?php echo esc_html( $cat['sort_order'] ); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
