<?php
/**
 * Bizzeee Insights - Blog Archive
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html( $page_title ); ?></title>
    <?php wp_head(); ?>
</head>
<body class="bi-body">

<!-- Header -->
<header class="bi-header">
    <div class="bi-container">
        <div class="bi-header-inner">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="bi-header-logo">Bizzeee</a>
            <nav class="bi-header-nav">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="bi-header-link">Home</a>
                <a href="<?php echo esc_url( home_url( '/' . BI_SLUG . '/' ) ); ?>" class="bi-header-link bi-header-link-active">Insights</a>
            </nav>
        </div>
    </div>
</header>

<!-- Hero -->
<section class="bi-hero">
    <div class="bi-container">
        <?php if ( ! empty( $active_category ) ) : ?>
            <span class="bi-hero-label">Kategorie</span>
            <h1 class="bi-hero-title"><?php echo esc_html( $active_category['name'] ); ?></h1>
            <?php if ( ! empty( $active_category['description'] ) ) : ?>
                <p class="bi-hero-subtitle"><?php echo esc_html( $active_category['description'] ); ?></p>
            <?php endif; ?>
        <?php elseif ( ! empty( $active_tag ) ) : ?>
            <span class="bi-hero-label">Tag</span>
            <h1 class="bi-hero-title">#<?php echo esc_html( $active_tag['name'] ); ?></h1>
        <?php else : ?>
            <h1 class="bi-hero-title">Insights</h1>
            <p class="bi-hero-subtitle">Wissen, Trends und Strategien rund um phygitale Produkte</p>
        <?php endif; ?>
    </div>
</section>

<!-- Kategorie-Filter -->
<?php if ( ! empty( $categories ) ) : ?>
<div class="bi-filter-bar">
    <div class="bi-container">
        <div class="bi-filter-list">
            <a href="<?php echo esc_url( home_url( '/' . BI_SLUG . '/' ) ); ?>" class="bi-filter-chip <?php echo empty( $active_category ) && empty( $active_tag ) ? 'active' : ''; ?>">Alle</a>
            <?php foreach ( $categories as $cat ) : ?>
                <?php if ( (int) ( $cat['post_count'] ?? 0 ) > 0 ) : ?>
                    <a href="<?php echo esc_url( home_url( '/' . BI_SLUG . '/kategorie/' . $cat['slug'] . '/' ) ); ?>" class="bi-filter-chip <?php echo ( ! empty( $active_category ) && $active_category['id'] === $cat['id'] ) ? 'active' : ''; ?>">
                        <?php echo esc_html( $cat['name'] ); ?>
                        <span class="bi-filter-count"><?php echo esc_html( $cat['post_count'] ); ?></span>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Post Grid -->
<main class="bi-main">
    <div class="bi-container">
        <?php if ( empty( $posts ) ) : ?>
            <div class="bi-empty">
                <p>Noch keine Beitraege vorhanden.</p>
                <a href="<?php echo esc_url( home_url( '/' . BI_SLUG . '/' ) ); ?>" class="bi-btn">Alle Beitraege ansehen</a>
            </div>
        <?php else : ?>
            <div class="bi-post-grid">
                <?php foreach ( $posts as $p ) : ?>
                    <article class="bi-post-card">
                        <a href="<?php echo esc_url( $p['url'] ); ?>" class="bi-post-card-link">
                            <?php if ( $p['featured_image_url'] ) : ?>
                                <div class="bi-post-card-image">
                                    <img src="<?php echo esc_url( $p['featured_image_url'] ); ?>" alt="<?php echo esc_attr( $p['title'] ); ?>" loading="lazy">
                                </div>
                            <?php else : ?>
                                <div class="bi-post-card-image bi-post-card-placeholder">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                                </div>
                            <?php endif; ?>
                            <div class="bi-post-card-body">
                                <?php if ( ! empty( $p['categories'] ) ) : ?>
                                    <div class="bi-post-card-cats">
                                        <?php foreach ( array_slice( $p['categories'], 0, 2 ) as $cat ) : ?>
                                            <span class="bi-cat-badge"><?php echo esc_html( $cat['name'] ); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <h2 class="bi-post-card-title"><?php echo esc_html( $p['title'] ); ?></h2>
                                <p class="bi-post-card-excerpt"><?php echo esc_html( $p['excerpt'] ); ?></p>
                                <div class="bi-post-card-meta">
                                    <span class="bi-post-card-author">
                                        <span class="bi-avatar-small"><?php echo esc_html( $p['author_initial'] ); ?></span>
                                        <?php echo esc_html( $p['author_name'] ); ?>
                                    </span>
                                    <span class="bi-post-card-date"><?php echo esc_html( $p['date_formatted'] ); ?></span>
                                    <span class="bi-post-card-reading"><?php echo esc_html( $p['reading_time'] ); ?> Min.</span>
                                </div>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ( $total_pages > 1 ) : ?>
                <nav class="bi-pagination">
                    <?php if ( $current_page > 1 ) : ?>
                        <a href="<?php echo esc_url( $base_url . 'page/' . ( $current_page - 1 ) . '/' ); ?>" class="bi-pagination-link">&larr; Zurueck</a>
                    <?php endif; ?>

                    <?php for ( $i = 1; $i <= $total_pages; $i++ ) : ?>
                        <?php if ( $i === $current_page ) : ?>
                            <span class="bi-pagination-link active"><?php echo esc_html( $i ); ?></span>
                        <?php else : ?>
                            <a href="<?php echo esc_url( $i === 1 ? $base_url : $base_url . 'page/' . $i . '/' ); ?>" class="bi-pagination-link"><?php echo esc_html( $i ); ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ( $current_page < $total_pages ) : ?>
                        <a href="<?php echo esc_url( $base_url . 'page/' . ( $current_page + 1 ) . '/' ); ?>" class="bi-pagination-link">Weiter &rarr;</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>

<!-- Footer -->
<footer class="bi-footer">
    <div class="bi-container">
        <p>&copy; <?php echo date( 'Y' ); ?> <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Bizzeee</a>. Alle Rechte vorbehalten.</p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
