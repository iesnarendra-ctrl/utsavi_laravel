function rootpath() {
  var root = "/";
  return root;
}

/* reCAPTCHA callbacks (used by data-callback / data-expired-callback on the forms) */
function recaptchaCallback() {
  $('span.g-recaptcha-response_error').text('');
}
function recaptchaExpired() {
  $('span.g-recaptcha-response_error').text('The "I am not a robot" check has expired. Please tick it again.');
}

/* Reset the reCAPTCHA widget that belongs to one form */
function resetFormCaptcha($form) {
  try {
    if (typeof grecaptcha === 'undefined' || !grecaptcha.reset) { return; }
    var $box = $form.find('.g-recaptcha').first();
    if (!$box.length) { return; }
    var idx = $('.g-recaptcha').index($box);
    grecaptcha.reset(idx >= 0 ? idx : undefined);
  } catch (err) {
    try { grecaptcha.reset(); } catch (e2) {}
  }
}

/* Show a message to the visitor: toastr if loaded, otherwise alert */
function enquiryNotify(type, msg) {
  if (window.toastr && typeof toastr[type] === 'function') {
    toastr[type](msg);
  } else {
    alert(msg);
  }
}

$(document).ready(function () {
  /* All enquiry forms: #quickid (contact page / CTA) and #commonid (Quick Enquiry) */
  $(document).on('submit', 'form.contact_form', function (e) {
    e.preventDefault();
    var $form = $(this);
    var $btn = $form.find('button[type=submit]');
    if ($form.data('sending')) { return; }

    $.ajax({
      url: $form.attr('action'),
      method: $form.attr('method') || 'POST',
      data: new FormData(this),
      processData: false,
      dataType: 'json',
      contentType: false,
      timeout: 60000,
      beforeSend: function () {
        $form.data('sending', true);
        $form.find('span.error-text').text('');
        $form.after('<span class="wait"></span>');
        $btn.prop('disabled', true);
      },
      complete: function () {
        $form.data('sending', false);
        $('.wait').remove();
        $btn.prop('disabled', false);
      },
      success: function (data) {
        if (data && data.status == 1) {
          enquiryNotify('success', data.msg || 'Thank you! Your enquiry has been received.');
          $form[0].reset();
          resetFormCaptcha($form);
          return;
        }
        if (data && data.error && typeof data.error === 'object') {
          $.each(data.error, function (prefix, val) {
            var text = $.isArray(val) ? val[0] : val;
            $form.find('span.' + prefix + '_error').text(text);
          });
        }
        enquiryNotify('error', (data && data.msg) ? data.msg : 'Please check the form and submit again.');
        resetFormCaptcha($form);
      },
      error: function (xhr, status) {
        var msg;
        if (xhr.status === 419) {
          msg = 'Your session has expired. Please refresh the page and submit the form again.';
        } else if (xhr.status === 429) {
          msg = 'Too many attempts. Please wait a minute and submit again.';
        } else if (status === 'timeout') {
          msg = 'The server is taking too long to respond. Please try again in a moment.';
        } else if (xhr.responseJSON && xhr.responseJSON.msg) {
          msg = xhr.responseJSON.msg;
        } else {
          msg = 'Sorry, your message could not be sent because of a technical problem. Please try again, or email us at uthsavifurniture@gmail.com.';
        }
        enquiryNotify('error', msg);
        resetFormCaptcha($form);
      }
    });
  });
});
