<?php

namespace SmartOCR;

defined('ABSPATH') || exit;

class Admin {

    public static function instance() {
        return new self();
    }

    public function __construct() {
        add_action('admin_menu', [$this, 'menu']);
        add_action('admin_enqueue_scripts', [$this, 'assets']);
    }
	
	public function settings_page() {
		?>
		<div class="wrap">
			<h1>Mings OCR Scanner Settings</h1>

			<form method="post" action="options.php">
				<?php
					settings_fields('smart_ocr_settings_group');
					do_settings_sections('smart-ocr-settings');
					submit_button();
				?>
			</form>

			<hr>

			<h2>Test Webhook</h2>

			<button class="button button-primary" id="smart-ocr-test-webhook">
				Send Test Payload
			</button>

			<pre id="smart-ocr-test-result"></pre>
		</div>
		<?php
	}
	
	public function history_page() {	
		// Export form
		if (isset($_POST['action']) &&
			sanitize_text_field(wp_unslash($_POST['action'])) === 'export'
		) {
			check_admin_referer('export_csv');

			$search2 = isset($_POST['s'])
				? sanitize_text_field(wp_unslash($_POST['s']))
				: '';

            Database::get_scans_for_export($search2);						
			exit;
		}
	
		$page = intval($_GET['paged'] ?? 1);
		$search = sanitize_text_field($_GET['s'] ?? '');

		$limit = 10;
		$offset = ($page - 1) * $limit;

		$scans = Database::get_scans_paginated($limit, $offset, $search);
		$total = Database::get_scans_count($search);
		$total_pages = ceil($total / $limit);
		?>

		<div class="wrap">
			<h1>Smart OCR Scanner Dashboard</h1>

			<form method="get">
				<input type="hidden" name="page" value="smart-ocr-history" />
				<input type="text" name="s" value="<?php echo esc_attr($search); ?>" placeholder="Search filename or fields..." />

				<button type="submit" name="action" value="search" class="button button-primary" id="smart-ocr-history-export">
					Search
				</button>
			</form><br/>

			<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
			    <?php wp_nonce_field('export_csv'); ?>
				<input type="hidden" name="action" value="smart_ocr_export">
				<input type="hidden" name="s" value="<?php echo esc_attr($search); ?>" />

				<button type="submit" class="button button-primary" id="smart-ocr-history-export">
					Export search result as csv file
				</button>
			</form>
			
			<br/>
			<span>Total items: <?php echo $total; ?></span><br/><br/>	
			<?php if ($total_pages > 1): ?>

			<div class="tablenav">
				<div class="tablenav-pages">
                    <div class="smart-ocr-pagination">
						<?php
						echo paginate_links([
							'base' => add_query_arg('paged', '%#%'),
							'format' => '',
							'current' => max(1, $page),
							'total' => $total_pages,
							'prev_text' => __('&laquo;'),
							'next_text' => __('&raquo;'),
						]);
						?>
                    </div>
				</div>
			</div>

			<?php endif; ?>
			
			
			
			<table class="widefat striped">
				<thead>
					<tr>
						<th>ID</th>
						<th>File</th>
						<th>Field 1</th>
						<th>Field 2</th>
						<th>Field 3</th>
						<th>Field 4</th>
						<th>Field 5</th>
						<th>Field 6</th>																														
						<th>Confidence</th>
						<th>Webhook Status</th>
						<th>Date</th>
						<!-- <th>Actions</th>  -->
					</tr>
				</thead>

				<tbody>

				<?php foreach ($scans as $s): ?>
					<tr>
						<td><?php echo esc_html($s['id']); ?></td>
						<td><?php echo esc_html($s['filename']); ?></td>
						<td><?php echo esc_html($s['field_1']); ?></td>
						<td><?php echo esc_html($s['field_2']); ?></td>
						<td><?php echo esc_html($s['field_3']); ?></td>
						<td><?php echo esc_html($s['field_4']); ?></td>
						<td><?php echo esc_html($s['field_5']); ?></td>
						<td><?php echo esc_html($s['field_6']); ?></td>
						<td><?php echo esc_html($s['confidence']); ?></td>
						<td>
							<span style="color:<?php echo $s['webhook_status'] === 'sent' ? 'green' : 'red'; ?>">
								<?php echo esc_html($s['webhook_status']); ?>
							</span>
						</td>
						<td><?php echo esc_html($s['created_at']); ?></td>

						<td>
							<!-- <button class="button view-json" data-id="<?php //echo $s['id']; ?>">View</button>
							<button class="button retry-webhook" data-id="<?php //echo $s['id']; ?>">Retry</button>  -->
						</td>
					</tr>
				<?php endforeach; ?>

				</tbody>
			</table>
			<?php if ($total_pages > 1): ?>

			<div class="tablenav">
				<div class="tablenav-pages">
                    <div class="smart-ocr-pagination">
						<?php
						echo paginate_links([
							'base' => add_query_arg('paged', '%#%'),
							'format' => '',
							'current' => max(1, $page),
							'total' => $total_pages,
							'prev_text' => __('&laquo;'),
							'next_text' => __('&raquo;'),
						]);
						?>
                    </div>
				</div>
			</div>

			<?php endif; ?>
		</div>

		<?php
	}
	
	public function gopro_page() {	
		?>

		<div class="wrap">
			<h1>Go Pro</h1>
            <h2>
            Ming's OCR Scanner Pro can do two things. First, scan documents using Tesseract.js or server-side Tesseract OCR, extract text, convert it into structured JSON, save scanned data to WordPress, or send it to a webhook. Second, every 300ms, camera scans objects to extract text, save to database, send to webhook. It can also find typo from the extracted text and give suggestions.
			</h2>
			<h2>
			The plugin supports both browser-based OCR using Tesseract.js and server-side OCR using the Tesseract executable. Extracted text can be saved into the WordPress database or sent to an external application through a webhook.
			</h2>
			
			<h2>
			Typical use cases:<br/>
            1. Expiration Date Validation:<br/>
               Automatically verify product expiration dates on labels as products move along a conveyor belt.<br/><br/>

            2. Product Label Spell Checking:<br/>
               Automatically detect spelling errors and typos on product labels during conveyor belt inspection.<br/>
            </h2>
			
			<h2>
			Features include:<br/>
			
            * Use Webcam or cellphone camera to scan product labels to check if expiration date is correct. If not correct, you can choose to show alert, send email, text messaging, save to database, save to log file.<br/>
            * Find typo from the extracted text and give suggestions. If not correct, you can choose to show alert, send email, text messaging, save to database, save to log file.<br/>
			* Browser-based OCR powered by Tesseract.js<br/>
			* Optional server-side OCR using Tesseract<br/>
			* Image upload support<br/>
			* Automatic document detection<br/>
			* Convert OCR text into structured JSON<br/>
			* Save scan history in WordPress<br/>
			* Send OCR results to any webhook<br/>
			* REST API for custom integrations<br/>
			* Mobile-friendly scanning interface<br/>
			</h2>
			
			<h2>
			Perfect for:<br/>

            * Plant product label expiration date monitoring. If date is wrong, you can choose to show alert, send email, text messaging, save to database, save to log file<br/>
			* Registration forms<br/>
			* Receipts<br/>
			* Invoices<br/>
			* Business cards<br/>
			* Paper forms<br/>
			* Printed documents<br/>
			</h2>
            <hr/>
			<p>
            <h2 style="color:red;">Demo URL:</h2>


			<a class="button button-primary" id="demo" href="https://mingsitservicesfree.infinityfreeapp.com/wp-admin/admin.php?page=mings-ocr-scanner-pro" target="_blank">
			https://mingsitservicesfree.infinityfreeapp.com/wp-admin/admin.php?page=mings-ocr-scanner-pro
			</a>
			<br/>username: test
			<br/>password: test
			</p>			
			<br/>
			
			<a class="button button-primary" id="go_pro" href="https://www.codester.com/items/79815/ocr-scanner-pro" target="_blank" style="padding:0px;">				
				  <img
					src="<?php echo esc_url(plugins_url('../assets/images/banner_pro.png', __FILE__)); ?>"
					alt="Ming's OCR Scanner Pro"
					width="600"><br/>
					<p>Know more about the pro version plugin: OCR Scanner Pro</p>
			</a>
		</div>

		<?php
	}

    public function menu() {

        add_menu_page(
            'Mings OCR Scanner',
            'Mings OCR Scanner',
            'manage_options',
            'mings-ocr-scanner',
            [$this, 'page'],
            'dashicons-media-document',
            58
        );
		
		add_submenu_page(
			'mings-ocr-scanner',
			'Settings',
			'Settings',
			'manage_options',
			'mings-ocr-scanner-settings',
			[$this, 'settings_page']
		);
		
		add_submenu_page(
			'mings-ocr-scanner',
			'Scan History',
			'History',
			'manage_options',
			'mings-ocr-scanner-history',
			[$this, 'history_page']
		);
		
		add_submenu_page(
			'mings-ocr-scanner',
			'Go Pro',
			'Go Pro',
			'manage_options',
			'mings-ocr-scanner-gopro',
			[$this, 'gopro_page']
		);
    }

    public function page() {
        include SMART_OCR_PATH . 'templates/upload.php';
    }

    public function assets($hook) {

		$allowed_pages = [
			'toplevel_page_mings-ocr-scanner',
			'mings-ocr-scanner_page_mings-ocr-scanner-settings',
			'mings-ocr-scanner_page_mings-ocr-scanner-history',
		];

		if (!in_array($hook, $allowed_pages, true)) {
			return;
		}
		
		if($hook === 'toplevel_page_mings-ocr-scanner') {
			wp_enqueue_script(
				'tesseract',
				SMART_OCR_URL . 'assets/js/tesseract.min.js',
				[],
				null,
				true
			);
			
			wp_enqueue_script(
				'smart-ocr-js',
				SMART_OCR_URL . 'assets/js/admin.min.js',
				['jquery', 'tesseract'], // IMPORTANT dependency
				SMART_OCR_VERSION,
				true
			);
			
			// Pass absolute URLs directly to JavaScript
			wp_localize_script( 'smart-ocr-js', 'WP_Tesseract_Data', array(
				'workerPath' => plugin_dir_url( dirname( __FILE__ ) ) . 'assets/js/worker.min.js',
				'corePath'   => plugin_dir_url( dirname( __FILE__ ) ) . 'assets/js/',
				'langPath'   => plugin_dir_url( dirname( __FILE__ ) ) . 'assets/js/',
			));

			/*wp_enqueue_script(
				'smart-ocr-js',
				SMART_OCR_URL . 'assets/js/scanner.js',
				['jquery', 'tesseract'],
				SMART_OCR_VERSION,
				true
			);*/
			
			wp_enqueue_script(
				'opencv',
				SMART_OCR_URL . 'assets/js/opencv.js',
				[],
				SMART_OCR_VERSION,
				true
			);
			
			wp_localize_script('smart-ocr-js', 'SmartOCR', [
				'ajax' => admin_url('admin-ajax.php'),
				'nonce' => wp_create_nonce('smart_ocr_nonce'),
				'restNonce'  => wp_create_nonce('wp_rest'),
			]);
		}elseif($hook === 'mings-ocr-scanner_page_mings-ocr-scanner-settings') {
			wp_enqueue_script(
				'smart-ocr-js-settings',
				SMART_OCR_URL . 'assets/js/setting.js',
				['jquery'],
				SMART_OCR_VERSION,
				true
			);
			
			wp_localize_script('smart-ocr-js-settings', 'SmartOCRSettings', [
				'ajax' => admin_url('admin-ajax.php'),
				'nonce' => wp_create_nonce('smart_ocr_settings_nonce'),		
			]);
		}		

		wp_enqueue_style(
			'smart-ocr-admin',
			SMART_OCR_URL . 'assets/css/admin.css',
			[],
			SMART_OCR_VERSION
		);

        
    }
}