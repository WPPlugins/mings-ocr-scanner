<div class="wrap">
    <h1>Mings OCR Scanner</h1>

	<h3>1 - Manual scan using tesseract.js:</h3>
    <div id="smart-ocr-dropzone">
        <p>📷 Drag & Drop image here or click to upload</p>
    </div>

    <input type="file" id="smart-ocr-file" accept="image/*" hidden />
		
    <div id="smart-ocr-preview">
        <img id="smart-ocr-img" style="max-width:400px;display:none;" />
    </div>

    <br>

    <button class="button button-primary" id="smart-ocr-run">
        Run OCR using javascript
    </button>

    <div id="smart-ocr-progress" style="margin-top:15px;display:none;">
        <progress value="0" max="100" id="smart-ocr-bar"></progress>
        <p id="smart-ocr-status">Initializing...</p>
    </div>

    <hr>

    <h3>OCR Output</h3>
    <textarea id="smart-ocr-output" style="width:100%;height:200px;"></textarea>

    <h3>Extracted Fields:</h3>
    <pre id="smart-ocr-json"></pre>
	

	<hr/>
	
	
	
	<h3>2 - Manual scan using API (tesseract executive command must be installed in the server. <a href="https://tesseract-ocr.github.io/tessdoc/Installation.html" target="_blank" rel="noopener noreferrer">Download</a>):</h3>
    <div id="smart-ocr-dropzone-for-api">
        <p>📷 Drag & Drop image here or click to upload</p>
    </div>

    <input type="file" id="smart-ocr-file-for-api" accept="image/*" hidden />
		
    <div id="smart-ocr-preview-for-api">
        <img id="smart-ocr-img-for-api" style="max-width:400px;display:none;" />
    </div>

    <br>

    <button class="button button-primary" id="smart-ocr-run-for-api">
        Run OCR using API
    </button>

    <hr>

    <h3>OCR Output</h3>
    <textarea id="smart-ocr-output-for-api" style="width:100%;height:200px;"></textarea>

    <h3>Extracted Fields:</h3>
    <pre id="smart-ocr-json-for-api"></pre>
	
</div>