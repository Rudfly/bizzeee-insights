/**
 * Bizzeee Insights - Public JavaScript
 */
(function() {
    'use strict';

    // Social Share: Links in neuem Fenster oeffnen (zentriert)
    document.querySelectorAll('.bi-share-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var url = this.href;
            var w = 600, h = 500;
            var left = (screen.width - w) / 2;
            var top = (screen.height - h) / 2;
            window.open(url, 'share', 'width=' + w + ',height=' + h + ',left=' + left + ',top=' + top + ',toolbar=no,menubar=no');
        });
    });

})();
