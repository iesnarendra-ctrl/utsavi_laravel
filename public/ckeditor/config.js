document.addEventListener("DOMContentLoaded", function() {

    document.querySelectorAll('.ckeditor').forEach(function(el) {

        CKEDITOR.replace(el, {

            // Toolbar (limited options)
            toolbar: [
                { name: 'styles', items: ['Format'] },
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList'] },
                { name: 'links', items: ['Link', 'Unlink'] },
                { name: 'clipboard', items: ['Undo', 'Redo'] }
            ],

            // ONLY allowed tags
            allowedContent:
                'h1 h2 h3 h4 h5 h6 ' +
                'p ' +
                'ul ol li ' +
                'strong em i u ' +
                'a[!href] ' +
                'br hr',

            // emove style & class
            removeFormatAttributes: 'style',

            // clean paste
            pasteFromWordRemoveStyles: true,
            pasteFromWordRemoveFontStyles: true,
            pasteFromWordRemoveStylesDefinitions: true,

            pasteFilter:
                'h1;h2;h3;h4;h5;h6;' +
                'p;' +
                'ul;ol;li;' +
                'strong;em;i;u;' +
                'a[!href];' +
                'br hr',

            height: 300,

            // IMPORTANT: paste cleaning inside instance
            on: {
                paste: function(evt) {

                    var data = evt.data.dataValue;

                    // remove unwanted tags
                    data = data.replace(/<\/?(div|span|font)[^>]*>/gi, '');

                    // remove style & class
                    data = data.replace(/ style="[^"]*"/gi, '');
                    data = data.replace(/ class="[^"]*"/gi, '');

                    // convert tags
                    data = data.replace(/<b>/gi, '<strong>').replace(/<\/b>/gi, '</strong>');
                    data = data.replace(/<i>/gi, '<em>').replace(/<\/i>/gi, '</em>');

                    evt.data.dataValue = data;
                }
            }

        });

    });

});