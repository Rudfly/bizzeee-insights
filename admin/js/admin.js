/**
 * Bizzeee Insights - Admin JavaScript
 */
(function($) {
    'use strict';

    // Featured Image Upload
    $('#bi-select-image').on('click', function(e) {
        e.preventDefault();

        var frame = wp.media({
            title: 'Beitragsbild auswaehlen',
            button: { text: 'Verwenden' },
            multiple: false,
            library: { type: 'image' }
        });

        frame.on('select', function() {
            var attachment = frame.state().get('selection').first().toJSON();
            $('#bi-featured-image-id').val(attachment.id);

            var imgUrl = attachment.sizes && attachment.sizes.medium
                ? attachment.sizes.medium.url
                : attachment.url;

            $('#bi-featured-image-preview').html('<img src="' + imgUrl + '" alt="">').show();
            $('#bi-remove-image').show();
        });

        frame.open();
    });

    // Featured Image entfernen
    $('#bi-remove-image').on('click', function(e) {
        e.preventDefault();
        $('#bi-featured-image-id').val('');
        $('#bi-featured-image-preview').hide().html('');
        $(this).hide();
    });

    // Kategorie loeschen
    $(document).on('click', '.bi-delete-category', function(e) {
        e.preventDefault();
        if (!confirm('Kategorie wirklich loeschen?')) return;

        var $row = $(this).closest('tr');
        var id = $(this).data('id');

        $.post(biAdmin.ajaxUrl, {
            action: 'bi_delete_category',
            nonce: biAdmin.nonce,
            id: id
        }, function(response) {
            if (response.success) {
                $row.fadeOut(300, function() { $(this).remove(); });
            }
        });
    });

    // Tag loeschen
    $(document).on('click', '.bi-delete-tag', function(e) {
        e.preventDefault();
        if (!confirm('Tag wirklich loeschen?')) return;

        var $row = $(this).closest('tr');
        var id = $(this).data('id');

        $.post(biAdmin.ajaxUrl, {
            action: 'bi_delete_tag',
            nonce: biAdmin.nonce,
            id: id
        }, function(response) {
            if (response.success) {
                $row.fadeOut(300, function() { $(this).remove(); });
            }
        });
    });

})(jQuery);
