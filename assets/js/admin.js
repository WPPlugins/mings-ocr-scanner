jQuery(function ($) {
	jQuery('#smart-ocr-test-webhook').on('click', function () {
        jQuery('#smart-ocr-test-result').text('Sending...');

        jQuery.post(SmartOCR.ajax, {
            action: 'smart_ocr_test_webhook',
            nonce: SmartOCR.nonce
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
	
    const fileInput = $('#smart-ocr-file');
    const dropzone = $('#smart-ocr-dropzone');
    const ocrImg = $('#smart-ocr-img');
	
	function handleFile(file) {

        if (!file) return;

        const reader = new FileReader();

        reader.onload = function (e) {
            ocrImg.attr('src', e.target.result).show();
        };

        reader.readAsDataURL(file);

        fileInput.data('file', file);
    }
	
    dropzone.on('click', (e) => fileInput.trigger('click'));
    dropzone.on('dragover', function (e) {
        e.preventDefault();
        dropzone.css('border', '2px dashed #2271b1');
		dropzone.css('background', '#eef5ff');
    });

    dropzone.on('dragleave', function () {
        dropzone.css('background', '#f8f9fb');
    });
	
    dropzone.on('drop', function (e) {
        e.preventDefault();

        const file = e.originalEvent.dataTransfer.files[0];
		if (!file) {
            console.error('No file dropped');
            return;
        }
		
        handleFile(file);
    });

    fileInput.on('change', function () {
		const file = this.files[0];
        if (!file) return;
        handleFile(file);
    });

	function mapFields(text) {
        const lines = text
            .split('\n')
            .map(l => l.trim())
            .filter(Boolean);

        return {
            field_1: lines[0] || '',
            field_2: lines[1] || '',
            field_3: lines[2] || '',
            field_4: lines[3] || '',
            field_5: lines[4] || '',
            field_6: lines[5] || ''
        };
    }

    $('#smart-ocr-run').on('click', async function () {

        const file = fileInput.data('file');

        if (!file) {
            alert('Please upload an image');
            return;
        }

        $('#smart-ocr-progress').show();
        $('#smart-ocr-status').text('Starting OCR...');

        const worker = await Tesseract.createWorker('eng', 1, {
			// 1. Point to your local worker script
            workerPath: WP_Tesseract_Data.workerPath,

			// 2. Point to the folder containing your tesseract-core WebAssembly files
            corePath: WP_Tesseract_Data.corePath,

			// 3. Point to the folder containing eng.traineddata.gz
            langPath: WP_Tesseract_Data.langPath,
			
			gzip: false,

			// 4. IMPORTANT: Prevent Tesseract from trying to fetch worker from a CDN blob
			workerBlobURL: false,
			
            logger: m => {

                if (m.status === 'recognizing text') {
                    const pct = Math.round(m.progress * 100);
                    $('#smart-ocr-bar').val(pct);
                    $('#smart-ocr-status').text(`OCR Progress: ${pct}%`);
                }

                if (m.status === 'loading tesseract core') {
                    $('#smart-ocr-status').text('Loading engine...');
                }
            }
        });

        const result = await worker.recognize(file);

        await worker.terminate();

        const text = result.data.text;
        const confidence = result.data.confidence || 0;

        $('#smart-ocr-output').val(text);

        const fields = mapFields(text);

        $('#smart-ocr-json').text(JSON.stringify(fields, null, 2));

        $.post(SmartOCR.ajax, {
            action: 'smart_ocr_save',
            nonce: SmartOCR.nonce,
            filename: file.name,
            raw_text: text,
            confidence: confidence,
            language: 'eng',
            processing_time: Date.now(),
            ...fields
        });

    });

    $('.view-json').on('click', function () {

        const id = $(this).data('id');

        $.post(SmartOCR.ajax, {
            action: 'smart_ocr_get_scan',
            nonce: SmartOCR.nonce,
            id: id
        }, function (res) {

            if (res.success) {

                alert(
                    JSON.stringify(res.data, null, 2)
                );
            }

        });

    });

    $('.retry-webhook').on('click', function () {

        const id = $(this).data('id');

        $.post(SmartOCR.ajax, {
            action: 'smart_ocr_retry_webhook',
            nonce: SmartOCR.nonce,
            id: id
        }, function (res) {

            alert(res.success
                ? 'Webhook sent'
                : 'Failed: ' + res.data.message
            );

            location.reload();
        });

    });	




    const fileInput2 = $('#smart-ocr-file-for-api');
    const dropzone2 = $('#smart-ocr-dropzone-for-api');
    const img2 = $('#smart-ocr-img-for-api');

    function handleFile2(file) {

        if (!file) return;

        const reader = new FileReader();

        reader.onload = function (e) {
            img2.attr('src', e.target.result).show();
        };

        reader.readAsDataURL(file);

        fileInput2.data('file', file);
    }
	
    dropzone2.on('click', (e) => fileInput2.trigger('click'));

    dropzone2.on('dragover', function (e) {
        e.preventDefault();
        dropzone2.css('border', '2px dashed #2271b1');
		dropzone2.css('background', '#eef5ff');
    });

    dropzone2.on('dragleave', function () {
        dropzone2.css('background', '#f8f9fb');
    });
	
    dropzone2.on('drop', function (e) {
        e.preventDefault();

        const file2 = e.originalEvent.dataTransfer.files[0];
		if (!file2) {
            console.error('No file dropped');
            return;
        }
		
        handleFile2(file2);
    });

    fileInput2.on('change', function () {
		const file3 = this.files[0];
        if (!file3) return;
        handleFile2(file3);
    });

	function mapFields(text) {
        const lines = text
            .split('\n')
            .map(l => l.trim())
            .filter(Boolean);

        return {
            field_1: lines[0] || '',
            field_2: lines[1] || '',
            field_3: lines[2] || '',
            field_4: lines[3] || '',
            field_5: lines[4] || '',
            field_6: lines[5] || ''
        };
    }
	
	function extractFieldsForAutoScan(text) {
		if (!text || typeof text !== "string") {
			return [];
		}
	
		const lines = text
			.split("\n")
			.map(l => l.trim())
			.filter(Boolean);

		return lines.slice(0, 6).map((value, index) => ({
			field: "field_" + (index + 1),
			value
		}));
	}

    $('#smart-ocr-run-for-api').on('click', async function () {
        const file4 = fileInput2.data('file');

        if (!file4) {
            alert('Please upload an image');
            return;
        }
		
		const formData = new FormData();
		formData.append("file", file4);

		const res = await fetch("/wp-json/smart-ocr-autoscan/v1/scan", {
			method: "POST",
			headers: {
				"X-WP-Nonce": SmartOCR.restNonce
			},
			body: formData
		});

		const data = await res.json();

		//console.log("OCR TEXT:", data.text);

		const fields = extractFieldsForAutoScan(data.text);

		//console.log("FIELDS:", fields);
		
		const confidence = data.confidence || 0;
		const text = data.text;
        $('#smart-ocr-output-for-api').val(text);

        const fields2 = mapFields(text);

        $('#smart-ocr-json-for-api').text(JSON.stringify(fields2, null, 2));

		$.post(SmartOCR.ajax, {
            action: 'smart_ocr_save_for_api',
            nonce: SmartOCR.nonce,
            filename: file4.name,
            raw_text: text,
            confidence: confidence,
            language: 'eng',
            processing_time: Date.now(),
            ...fields2
        });		
    });

    $('.view-json-for-api').on('click', function () {
        const id = $(this).data('id');

        $.post(SmartOCR.ajax, {
            action: 'smart_ocr_get_scan_for_api',
            nonce: SmartOCR.nonce,
            id: id
        }, function (res) {
            if (res.success) {
                alert(
                    JSON.stringify(res.data, null, 2)
                );
            }
        });
    });

    $('.retry-webhook-for-api').on('click', function () {
        const id = $(this).data('id');

        $.post(SmartOCR.ajax, {
            action: 'smart_ocr_retry_webhook_for_api',
            nonce: SmartOCR.nonce,
            id: id
        }, function (res) {
            alert(res.success
                ? 'Webhook sent'
                : 'Failed: ' + res.data.message
            );
            location.reload();
        });
    });
});