<?php
/**
 * QR Studio Pro Shortcode
 *
 * Renders an interactive QR code generator with custom colors, fonts,
 * center logo upload, print view, and PNG download via [sqn_qr_studio].
 *
 * @package devnahian
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register QR Studio external scripts and fonts so they can be enqueued on demand.
 */
function devnahian_register_qr_studio_assets() {
	wp_register_script(
		'devnahian-qrcodejs',
		'https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js',
		array(),
		'1.0.0',
		true
	);

	wp_register_script(
		'devnahian-html2canvas',
		'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js',
		array(),
		'1.4.1',
		true
	);

	// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_register_style(
		'devnahian-qr-studio-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;800&family=Plus+Jakarta+Sans:wght@700;800&family=Montserrat:wght@700;900&family=Playfair+Display:wght@700;900&family=Oswald:wght@500;700&display=swap',
		array(),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'devnahian_register_qr_studio_assets' );

/**
 * Render the [sqn_qr_studio] shortcode.
 *
 * @return string
 */
function devnahian_qr_studio_shortcode_handler() {
	wp_enqueue_script( 'devnahian-qrcodejs' );
	wp_enqueue_script( 'devnahian-html2canvas' );
	wp_enqueue_style( 'devnahian-qr-studio-fonts' );

	ob_start();
	?>
	<div class="sqn-wp-root">
		<style>
			.sqn-wp-root {
				--sqn-prim: #0077b7;
				--sqn-txt: #0f172a;
				--sqn-mut: #64748b;
				all: initial;
				font-family: 'Inter', sans-serif;
				display: flex;
				justify-content: center;
				padding: 40px 10px;
			}

			.sqn-app-box {
				width: 100%;
				border-radius: 24px;
				display: grid;
				grid-template-columns: 1fr 440px;
				overflow: hidden;
			}

			.sqn-side {
				padding: 30px;
				border-right: 1px solid #eef2f6;
				background: #fff;
				display: flex;
				flex-direction: column;
				gap: 18px;
			}

			.sqn-brand {
				font-family: 'Plus Jakarta Sans', sans-serif;
				font-size: 22px;
				font-weight: 800;
				color: var(--sqn-prim);
				margin-bottom: 5px;
			}

			.sqn-tag {
				font-size: 10px;
				font-weight: 800;
				text-transform: uppercase;
				color: var(--sqn-mut);
				letter-spacing: 1px;
				display: block;
				margin-bottom: 5px;
			}

			.sqn-field {
				width: 100% !important;
				padding: 12px !important;
				border: 1px solid #e2e8f0 !important;
				border-radius: 10px !important;
				font-size: 14px !important;
				margin-bottom: 5px !important;
				box-sizing: border-box !important;
			}

			.sqn-row {
				display: grid;
				grid-template-columns: 1fr 1fr;
				gap: 12px;
			}

			.sqn-preview {
				background: #f8fafc;
				display: flex;
				flex-direction: column;
				align-items: center;
				justify-content: center;
				padding: 40px;
			}

			#sqn-printable-card {
				background: #fff;
				padding: 45px;
				border-radius: 35px;
				box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
				text-align: center;
				width: 320px;
				display: flex;
				flex-direction: column;
				align-items: center;
			}

			.sqn-qr-frame {
				position: relative;
				background: #fff;
				line-height: 0;
				overflow: hidden;
				display: inline-block;
			}

			#sqn-qr-code canvas,
			#sqn-qr-code img {
				width: 210px !important;
				height: 210px !important;
			}

			.sqn-logo-overlay {
				position: absolute;
				top: 50%;
				left: 50%;
				transform: translate(-50%, -50%);
				background: #fff;
				border-radius: 8px;
				padding: 4px;
				box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
				z-index: 5;
				display: none;
			}

			.sqn-logo-overlay img {
				width: 100%;
				height: 100%;
				object-fit: contain;
			}

			.sqn-name-view {
				font-size: 26px;
				font-weight: 900;
				margin-top: 25px;
				line-height: 1.1;
			}

			.sqn-hint-view {
				font-size: 11px;
				font-weight: 700;
				color: var(--sqn-mut);
				margin-top: 10px;
				letter-spacing: 2px;
			}

			.sqn-btns {
				display: flex;
				gap: 10px;
				width: 100%;
				max-width: 320px;
				margin-top: 25px;
			}

			.sqn-btn {
				flex: 1;
				padding: 14px;
				border-radius: 12px;
				font-weight: 700;
				cursor: pointer;
				border: none;
				font-size: 13px;
				transition: 0.2s;
			}

			.sqn-btn-full {
				width: 100%;
				text-align: center;
			}

			.sqn-btn-p {
				background: var(--sqn-txt);
				color: #fff;
			}

			.sqn-btn-s {
				background: #fff;
				border: 1px solid #ddd;
				color: var(--sqn-txt);
			}

			@media print {
				body * {
					visibility: hidden;
				}
				#sqn-printable-card,
				#sqn-printable-card * {
					visibility: visible;
				}
				#sqn-printable-card {
					position: absolute;
					left: 50%;
					top: 50%;
					transform: translate(-50%, -50%);
					box-shadow: none !important;
					border: 1px solid #eee !important;
				}
			}

			@media (max-width: 850px) {
				.sqn-app-box {
					grid-template-columns: 1fr;
				}
				.sqn-side {
					border-right: none;
					border-bottom: 1px solid #eee;
				}
			}
		</style>

		<div class="sqn-app-box">
			<div class="sqn-side">
				<div class="sqn-brand"><?php esc_html_e( 'QR Studio Pro', 'devnahian' ); ?></div>

				<div>
					<label for="sqnInName" class="sqn-tag"><?php esc_html_e( '1. Store Details', 'devnahian' ); ?></label>
					<input type="text" id="sqnInName" class="sqn-field" placeholder="<?php esc_attr_e( 'Store Name', 'devnahian' ); ?>" oninput="sqnDraw()" value="<?php esc_attr_e( 'MY BOUTIQUE', 'devnahian' ); ?>">
					<label for="sqnInLink" class="screen-reader-text"><?php esc_html_e( 'UPI or URL', 'devnahian' ); ?></label>
					<input type="text" id="sqnInLink" class="sqn-field" placeholder="<?php esc_attr_e( 'UPI or URL', 'devnahian' ); ?>" oninput="sqnDraw()" value="https://google.com">
				</div>

				<div class="sqn-row">
					<div>
						<label for="sqnInCol" class="sqn-tag"><?php esc_html_e( 'Color', 'devnahian' ); ?></label>
						<input type="color" id="sqnInCol" value="#0077b7" class="sqn-field" style="height:45px; padding:2px" oninput="sqnDraw()">
					</div>
					<div>
						<label for="sqnInFont" class="sqn-tag"><?php esc_html_e( 'Font Variation', 'devnahian' ); ?></label>
						<select id="sqnInFont" class="sqn-field" onchange="sqnDraw()">
							<option value="'Plus Jakarta Sans'"><?php esc_html_e( 'Jakarta', 'devnahian' ); ?></option>
							<option value="'Montserrat'"><?php esc_html_e( 'Montserrat', 'devnahian' ); ?></option>
							<option value="'Playfair Display'"><?php esc_html_e( 'Playfair', 'devnahian' ); ?></option>
							<option value="'Oswald'"><?php esc_html_e( 'Oswald', 'devnahian' ); ?></option>
							<option value="'Inter'"><?php esc_html_e( 'Inter', 'devnahian' ); ?></option>
						</select>
					</div>
				</div>

				<div class="sqn-row">
					<div>
						<label for="sqnInShape" class="sqn-tag"><?php esc_html_e( 'QR Shape', 'devnahian' ); ?></label>
						<select id="sqnInShape" class="sqn-field" onchange="sqnDraw()">
							<option value="0px"><?php esc_html_e( 'Square', 'devnahian' ); ?></option>
							<option value="25px"><?php esc_html_e( 'Rounded', 'devnahian' ); ?></option>
							<option value="50px"><?php esc_html_e( 'Extra Round', 'devnahian' ); ?></option>
							<option value="110px"><?php esc_html_e( 'Circle', 'devnahian' ); ?></option>
						</select>
					</div>
					<div>
						<label for="sqnInPad" class="sqn-tag"><?php esc_html_e( 'Padding', 'devnahian' ); ?></label>
						<input type="number" id="sqnInPad" class="sqn-field" min="0" max="40" value="10" oninput="sqnDraw()">
					</div>
				</div>

				<div>
					<span class="sqn-tag"><?php esc_html_e( '2. Center Logo', 'devnahian' ); ?></span>
					<button type="button" class="sqn-btn-s sqn-btn sqn-btn-full" onclick="document.getElementById('sqnFile').click()">
						<?php esc_html_e( 'Choose Image', 'devnahian' ); ?>
					</button>
					<input type="file" id="sqnFile" hidden accept="image/*" onchange="sqnUp(this)">
					<div style="margin-top:10px">
						<label for="sqnInSize" class="sqn-tag"><?php esc_html_e( 'Logo Size', 'devnahian' ); ?></label>
						<input type="range" id="sqnInSize" min="30" max="80" value="50" oninput="sqnDraw()" style="width:100%">
					</div>
				</div>

				<div>
					<label for="sqnInHint" class="sqn-tag"><?php esc_html_e( '3. Caption', 'devnahian' ); ?></label>
					<input type="text" id="sqnInHint" class="sqn-field" placeholder="<?php esc_attr_e( 'Scan to Pay', 'devnahian' ); ?>" oninput="sqnDraw()" value="<?php esc_attr_e( 'SCAN TO PAY', 'devnahian' ); ?>">
				</div>
			</div>

			<div class="sqn-preview">
				<div id="sqn-printable-card">
					<div class="sqn-qr-frame" id="sqn-frame">
						<div id="sqn-qr-code"></div>
						<div class="sqn-logo-overlay" id="sqn-logo-box">
							<img id="sqn-logo-img" src="" alt="<?php esc_attr_e( 'Center Logo Preview', 'devnahian' ); ?>">
						</div>
					</div>
					<div class="sqn-name-view" id="sqn-view-name"><?php esc_html_e( 'MY BOUTIQUE', 'devnahian' ); ?></div>
					<div class="sqn-hint-view" id="sqn-view-hint"><?php esc_html_e( 'SCAN TO PAY', 'devnahian' ); ?></div>
				</div>

				<div class="sqn-btns">
					<button type="button" class="sqn-btn sqn-btn-s" onclick="window.print()"><?php esc_html_e( 'Print', 'devnahian' ); ?></button>
					<button type="button" class="sqn-btn sqn-btn-p" onclick="sqnDl()"><?php esc_html_e( 'Download', 'devnahian' ); ?></button>
				</div>
			</div>
		</div>

		<script>
			let sqnImg = null;

			function sqnUp( input ) {
				if ( input.files && input.files[0] ) {
					const reader = new FileReader();
					reader.onload = function( e ) {
						sqnImg = e.target.result;
						sqnDraw();
					};
					reader.readAsDataURL( input.files[0] );
				}
			}

			function sqnDraw() {
				if ( typeof QRCode === 'undefined' ) {
					return;
				}

				const name  = document.getElementById( 'sqnInName' ).value || '<?php echo esc_js( __( 'SHOP', 'devnahian' ) ); ?>';
				const link  = document.getElementById( 'sqnInLink' ).value || ' ';
				const col   = document.getElementById( 'sqnInCol' ).value;
				const font  = document.getElementById( 'sqnInFont' ).value;
				const hint  = document.getElementById( 'sqnInHint' ).value;
				const shape = document.getElementById( 'sqnInShape' ).value;
				const pad   = document.getElementById( 'sqnInPad' ).value;
				const size  = document.getElementById( 'sqnInSize' ).value;

				const qrc = document.getElementById( 'sqn-qr-code' );
				qrc.innerHTML = '';
				new QRCode(
					qrc,
					{
						text: link,
						width: 210,
						height: 210,
						colorDark: col,
						colorLight: '#ffffff',
						correctLevel: QRCode.CorrectLevel.H
					}
				);

				const frame = document.getElementById( 'sqn-frame' );
				frame.style.borderRadius = shape;
				frame.style.padding = pad + 'px';

				const box = document.getElementById( 'sqn-logo-box' );
				if ( sqnImg ) {
					box.style.display = 'block';
					box.style.width = size + 'px';
					box.style.height = size + 'px';
					document.getElementById( 'sqn-logo-img' ).src = sqnImg;
				}

				const nv = document.getElementById( 'sqn-view-name' );
				nv.innerText = name.toUpperCase();
				nv.style.color = col;
				nv.style.fontFamily = font;
				document.getElementById( 'sqn-view-hint' ).innerText = hint.toUpperCase();
			}

			async function sqnDl() {
				if ( typeof html2canvas === 'undefined' ) {
					return;
				}
				const card   = document.getElementById( 'sqn-printable-card' );
				const canvas = await html2canvas( card, { scale: 3, useCORS: true, backgroundColor: '#ffffff' } );
				const link   = document.createElement( 'a' );
				link.download = 'StoreQR.png';
				link.href = canvas.toDataURL();
				link.click();
			}

			window.addEventListener( 'load', sqnDraw );
		</script>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'sqn_qr_studio', 'devnahian_qr_studio_shortcode_handler' );