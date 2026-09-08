jQuery(function ($) {
	jQuery('#smart-ocr-test-webhook').on('click', function () {
        jQuery('#smart-ocr-test-result').text('Sending...');

        jQuery.post(SmartOCRSettings.ajax, {
            action: 'smart_ocr_test_webhook',
            nonce: SmartOCRSettings.nonce
        }, function (res) {
            if (res.success) {
                jQuery('#smart-ocr-test-result').text(
                    JSON.stringify(res.data, null, 2)
                );
            } else {
                jQuery('#smart-ocr-test-result').text(
                    'Error: ' + res.data.message
                );
            }
        });
    });
});