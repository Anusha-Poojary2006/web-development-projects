(function ($) {
    'use strict';

    if (!$) {
        return;
    }

    var $form = $('#registration-form');
    if (!$form.length) {
        return;
    }

    var $required = $form.find(':input[required]');
    var $phone = $('#phone');
    var $fill = $('.progress-fill');
    var $label = $('#progress-label');
    var $track = $('.progress-track');

    function updateProgress() {
        var complete = 0;

        $required.each(function () {
            var $field = $(this);
            if ($field.is(':checkbox') ? $field.is(':checked') : $.trim($field.val()) !== '') {
                complete += 1;
            }
        });

        var percent = Math.round((complete / $required.length) * 100);
        $fill.css('width', percent + '%');
        $label.text(percent + '% complete');
        $track.attr('aria-valuenow', percent);
    }

    $phone.on('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });

    $form.on('input change', ':input', updateProgress);
    $form.on('reset', function () {
        window.setTimeout(updateProgress, 0);
    });

    updateProgress();
}(window.jQuery));
