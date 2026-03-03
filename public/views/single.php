<?php
/**
 * Bizzeee Insights - Einzelner Beitrag
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html( $page_title ); ?></title>

    <!-- Open Graph / Social Sharing -->
    <meta property="og:title" content="<?php echo esc_attr( $post['title'] ); ?>">
    <meta property="og:description" content="<?php echo esc_attr( $post['excerpt'] ); ?>">
    <meta property="og:url" content="<?php echo esc_url( $post['url'] ); ?>">
    <meta property="og:type" content="article">
    <?php if ( $post['featured_image_url_large'] ) : ?>
        <meta property="og:image" content="<?php echo esc_url( $post['featured_image_url_large'] ); ?>">
    <?php endif; ?>
    <meta name="twitter:card" content="summary_large_image">

    <?php wp_head(); ?>
</head>
<body class="bi-body bi-body-single">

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

<main class="bi-main bi-single-main">
    <article class="bi-article">
        <!-- Featured Image -->
        <?php if ( $post['featured_image_url_large'] ) : ?>
            <div class="bi-article-hero">
                <div class="bi-container">
                    <img src="<?php echo esc_url( $post['featured_image_url_large'] ); ?>" alt="<?php echo esc_attr( $post['title'] ); ?>" class="bi-article-hero-img">
                </div>
            </div>
        <?php endif; ?>

        <div class="bi-container bi-article-container">
            <!-- Kategorien -->
            <?php if ( ! empty( $post['categories'] ) ) : ?>
                <div class="bi-article-cats">
                    <?php foreach ( $post['categories'] as $cat ) : ?>
                        <a href="<?php echo esc_url( home_url( '/' . BI_SLUG . '/kategorie/' . $cat['slug'] . '/' ) ); ?>" class="bi-cat-badge"><?php echo esc_html( $cat['name'] ); ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Titel -->
            <h1 class="bi-article-title"><?php echo esc_html( $post['title'] ); ?></h1>

            <!-- Meta -->
            <div class="bi-article-meta">
                <div class="bi-article-author">
                    <span class="bi-avatar-small"><?php echo esc_html( $post['author_initial'] ); ?></span>
                    <span><?php echo esc_html( $post['author_name'] ); ?></span>
                </div>
                <span class="bi-article-meta-sep">&middot;</span>
                <span><?php echo esc_html( $post['date_formatted'] ); ?></span>
                <span class="bi-article-meta-sep">&middot;</span>
                <span><?php echo esc_html( $post['reading_time'] ); ?> Min. Lesezeit</span>
                <span class="bi-article-meta-sep">&middot;</span>
                <span><?php echo esc_html( number_format_i18n( $post['view_count'] ) ); ?> Aufrufe</span>
            </div>

            <!-- Inhalt -->
            <div class="bi-article-content">
                <?php echo wp_kses_post( $post['content'] ); ?>
            </div>

            <!-- Tags -->
            <?php if ( ! empty( $post['tags'] ) ) : ?>
                <div class="bi-article-tags">
                    <?php foreach ( $post['tags'] as $tag ) : ?>
                        <a href="<?php echo esc_url( home_url( '/' . BI_SLUG . '/tag/' . $tag['slug'] . '/' ) ); ?>" class="bi-tag-badge">#<?php echo esc_html( $tag['name'] ); ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Social Sharing -->
            <div class="bi-sharing">
                <span class="bi-sharing-label">Teilen:</span>
                <a href="<?php echo esc_url( $sharing_urls['whatsapp'] ); ?>" target="_blank" rel="noopener" class="bi-share-btn bi-share-whatsapp" title="WhatsApp">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                </a>
                <a href="<?php echo esc_url( $sharing_urls['linkedin'] ); ?>" target="_blank" rel="noopener" class="bi-share-btn bi-share-linkedin" title="LinkedIn">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                </a>
                <a href="<?php echo esc_url( $sharing_urls['twitter'] ); ?>" target="_blank" rel="noopener" class="bi-share-btn bi-share-twitter" title="X (Twitter)">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
                <a href="<?php echo esc_url( $sharing_urls['facebook'] ); ?>" target="_blank" rel="noopener" class="bi-share-btn bi-share-facebook" title="Facebook">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
            </div>

            <!-- Autor-Box -->
            <div class="bi-author-box">
                <div class="bi-author-avatar">
                    <?php if ( $post['author_avatar'] ) : ?>
                        <img src="<?php echo esc_url( $post['author_avatar'] ); ?>" alt="<?php echo esc_attr( $post['author_name'] ); ?>">
                    <?php else : ?>
                        <span class="bi-avatar-large"><?php echo esc_html( $post['author_initial'] ); ?></span>
                    <?php endif; ?>
                </div>
                <div class="bi-author-info">
                    <span class="bi-author-label">Geschrieben von</span>
                    <strong class="bi-author-name"><?php echo esc_html( $post['author_name'] ); ?></strong>
                </div>
            </div>
        </div>
    </article>

    <!-- Verwandte Beitraege -->
    <?php if ( ! empty( $related_posts ) ) : ?>
        <section class="bi-related">
            <div class="bi-container">
                <h2 class="bi-related-title">Weitere Beitraege</h2>
                <div class="bi-post-grid bi-post-grid-3">
                    <?php foreach ( $related_posts as $rp ) : ?>
                        <article class="bi-post-card">
                            <a href="<?php echo esc_url( $rp['url'] ); ?>" class="bi-post-card-link">
                                <?php if ( $rp['featured_image_url'] ) : ?>
                                    <div class="bi-post-card-image">
                                        <img src="<?php echo esc_url( $rp['featured_image_url'] ); ?>" alt="<?php echo esc_attr( $rp['title'] ); ?>" loading="lazy">
                                    </div>
                                <?php else : ?>
                                    <div class="bi-post-card-image bi-post-card-placeholder">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                                    </div>
                                <?php endif; ?>
                                <div class="bi-post-card-body">
                                    <h2 class="bi-post-card-title"><?php echo esc_html( $rp['title'] ); ?></h2>
                                    <div class="bi-post-card-meta">
                                        <span class="bi-post-card-date"><?php echo esc_html( $rp['date_formatted'] ); ?></span>
                                        <span class="bi-post-card-reading"><?php echo esc_html( $rp['reading_time'] ); ?> Min.</span>
                                    </div>
                                </div>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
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
