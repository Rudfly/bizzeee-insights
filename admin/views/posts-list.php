<?php
/**
 * Bizzeee Insights - Admin Beitrags-Uebersicht
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="wrap bi-wrap">
    <h1 class="wp-heading-inline">Insights Beitraege</h1>
    <a href="<?php echo esc_url( admin_url( 'admin.php?page=bizzeee-insights-new' ) ); ?>" class="page-title-action">Neuer Beitrag</a>
    <hr class="wp-header-end">

    <?php if ( isset( $_GET['deleted'] ) ) : ?>
        <div class="notice notice-success is-dismissible"><p>Beitrag geloescht.</p></div>
    <?php endif; ?>

    <!-- Statistiken -->
    <div class="bi-stats-row">
        <div class="bi-stat-card">
            <span class="bi-stat-number"><?php echo esc_html( $stats['total'] ); ?></span>
            <span class="bi-stat-label">Gesamt</span>
        </div>
        <div class="bi-stat-card">
            <span class="bi-stat-number" style="color: #10b981;"><?php echo esc_html( $stats['published'] ); ?></span>
            <span class="bi-stat-label">Veroeffentlicht</span>
        </div>
        <div class="bi-stat-card">
            <span class="bi-stat-number" style="color: #f59e0b;"><?php echo esc_html( $stats['draft'] ); ?></span>
            <span class="bi-stat-label">Entwuerfe</span>
        </div>
        <div class="bi-stat-card">
            <span class="bi-stat-number" style="color: #6366f1;"><?php echo esc_html( $stats['total_views'] ); ?></span>
            <span class="bi-stat-label">Aufrufe</span>
        </div>
    </div>

    <!-- Filter -->
    <ul class="subsubsub">
        <li><a href="<?php echo esc_url( admin_url( 'admin.php?page=bizzeee-insights' ) ); ?>" <?php echo empty( $_GET['status'] ) ? 'class="current"' : ''; ?>>Alle <span class="count">(<?php echo esc_html( $stats['total'] ); ?>)</span></a> |</li>
        <li><a href="<?php echo esc_url( admin_url( 'admin.php?page=bizzeee-insights&status=published' ) ); ?>" <?php echo ( $_GET['status'] ?? '' ) === 'published' ? 'class="current"' : ''; ?>>Veroeffentlicht <span class="count">(<?php echo esc_html( $stats['published'] ); ?>)</span></a> |</li>
        <li><a href="<?php echo esc_url( admin_url( 'admin.php?page=bizzeee-insights&status=draft' ) ); ?>" <?php echo ( $_GET['status'] ?? '' ) === 'draft' ? 'class="current"' : ''; ?>>Entwuerfe <span class="count">(<?php echo esc_html( $stats['draft'] ); ?>)</span></a></li>
    </ul>

    <!-- Suche -->
    <form method="get" class="search-box" style="float: right; margin-bottom: 10px;">
        <input type="hidden" name="page" value="bizzeee-insights">
        <input type="search" name="s" value="<?php echo esc_attr( $_GET['s'] ?? '' ); ?>" placeholder="Beitrag suchen...">
        <input type="submit" class="button" value="Suchen">
    </form>

    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th style="width: 40%;">Titel</th>
                <th>Autor</th>
                <th>Kategorien</th>
                <th>Status</th>
                <th>Aufrufe</th>
                <th>Datum</th>
            </tr>
        </thead>
        <tbody>
            <?php if ( empty( $posts ) ) : ?>
                <tr><td colspan="6">Keine Beitraege gefunden. <a href="<?php echo esc_url( admin_url( 'admin.php?page=bizzeee-insights-new' ) ); ?>">Ersten Beitrag erstellen</a></td></tr>
            <?php else : ?>
                <?php foreach ( $posts as $p ) :
                    $author = get_userdata( $p['author_id'] );
                    $cats = BI_Post_Service::get_post_categories( $p['id'] );
                    $edit_url = admin_url( 'admin.php?page=bizzeee-insights&action=edit&id=' . $p['id'] );
                    $delete_url = wp_nonce_url( admin_url( 'admin.php?page=bizzeee-insights&action=delete&id=' . $p['id'] ), 'bi_delete_' . $p['id'] );
                ?>
                    <tr>
                        <td>
                            <strong><a href="<?php echo esc_url( $edit_url ); ?>"><?php echo esc_html( $p['title'] ); ?></a></strong>
                            <div class="row-actions">
                                <span class="edit"><a href="<?php echo esc_url( $edit_url ); ?>">Bearbeiten</a> | </span>
                                <?php if ( $p['status'] === 'published' ) : ?>
                                    <span class="view"><a href="<?php echo esc_url( home_url( '/' . BI_SLUG . '/' . $p['slug'] . '/' ) ); ?>" target="_blank">Ansehen</a> | </span>
                                <?php endif; ?>
                                <span class="trash"><a href="<?php echo esc_url( $delete_url ); ?>" onclick="return confirm('Beitrag wirklich loeschen?');" class="submitdelete">Loeschen</a></span>
                            </div>
                        </td>
                        <td><?php echo esc_html( $author ? $author->display_name : 'Unbekannt' ); ?></td>
                        <td>
                            <?php if ( ! empty( $cats ) ) : ?>
                                <?php echo esc_html( implode( ', ', array_column( $cats, 'name' ) ) ); ?>
                            <?php else : ?>
                                <span style="color: #999;">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                            $status_colors = array( 'published' => '#10b981', 'draft' => '#f59e0b', 'archived' => '#6b7280' );
                            $status_labels = array( 'published' => 'Veroeffentlicht', 'draft' => 'Entwurf', 'archived' => 'Archiviert' );
                            $color = $status_colors[ $p['status'] ] ?? '#6b7280';
                            $label = $status_labels[ $p['status'] ] ?? $p['status'];
                            ?>
                            <span class="bi-status-badge" style="background: <?php echo esc_attr( $color ); ?>20; color: <?php echo esc_attr( $color ); ?>; border: 1px solid <?php echo esc_attr( $color ); ?>40;">
                                <?php echo esc_html( $label ); ?>
                            </span>
                        </td>
                        <td><?php echo esc_html( number_format_i18n( $p['view_count'] ) ); ?></td>
                        <td>
                            <?php echo esc_html( $p['published_at'] ? BI_Post_Service::format_date( $p['published_at'] ) : BI_Post_Service::format_date( $p['created_at'] ) ); ?>
                            <br><small><?php echo esc_html( $p['reading_time'] ); ?> Min. Lesezeit</small>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
