<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jr_field_gen_how_to_use_page() {
	$api_url   = admin_url( 'admin.php?page=jr-field-generator-api-settings' );
	$gen_url   = admin_url( 'admin.php?page=jr-field-generator' );
	$img_imp   = jr_field_gen_plugin_url( 'assets/images/illustration-import.svg' );
	$studio    = 'https://aistudio.google.com/app/apikey';
	?>
	<div class="wrap acf-ai-surface">
		<h1 class="acf-ai-page-h1"><?php esc_html_e( 'How to use JR Field Generator For ACF', 'jr-field-generator-for-acf' ); ?></h1>
		<p class="acf-ai-page-sub"><?php esc_html_e( 'Follow these steps once, then revisit anytime you need a refresher.', 'jr-field-generator-for-acf' ); ?></p>

		<div class="acf-ai-hero">
			<div>
				<p class="acf-ai-hero__badge">
					<span class="dashicons dashicons-welcome-learn-more" style="font-size:16px;width:16px;height:16px;"></span>
					<?php esc_html_e( 'Step-by-step', 'jr-field-generator-for-acf' ); ?>
				</p>
				<h2 class="acf-ai-hero__title"><?php esc_html_e( 'From idea to ACF field group', 'jr-field-generator-for-acf' ); ?></h2>
				<p class="acf-ai-muted" style="color:rgba(255,255,255,0.88);max-width:620px;margin:0;">
					<?php esc_html_e( 'This guide walks through API setup, writing your field list, generating JSON, and importing into Advanced Custom Fields.', 'jr-field-generator-for-acf' ); ?>
				</p>
			</div>
			<div class="acf-ai-hero__actions">
				<a class="button button-secondary" href="<?php echo esc_url( $api_url ); ?>"><?php esc_html_e( 'API Settings', 'jr-field-generator-for-acf' ); ?></a>
				<a class="button button-primary" href="<?php echo esc_url( $gen_url ); ?>" style="background:#fff;border-color:#fff;color:#1e3a5f;"><?php esc_html_e( 'Open Generator', 'jr-field-generator-for-acf' ); ?></a>
			</div>
		</div>

		<div class="acf-ai-guide">
			<section class="acf-ai-guide__section">
				<div class="acf-ai-guide__icon" aria-hidden="true">
					<span class="dashicons dashicons-admin-plugins"></span>
				</div>
				<div class="acf-ai-guide__body">
					<h2><?php esc_html_e( 'Before you start', 'jr-field-generator-for-acf' ); ?></h2>
					<ol>
						<li><?php esc_html_e( 'Install and activate the Advanced Custom Fields (ACF) plugin.', 'jr-field-generator-for-acf' ); ?></li>
						<li>
							<?php
							printf(
								/* translators: %s: submenu link text */
								wp_kses_post( __( 'Open <strong>%s</strong> and paste your Gemini API key.', 'jr-field-generator-for-acf' ) ),
								'<a href="' . esc_url( $api_url ) . '">' . esc_html__( 'JR Field Generator → API Settings', 'jr-field-generator-for-acf' ) . '</a>'
							);
							echo ' ';
							esc_html_e( 'New to keys?', 'jr-field-generator-for-acf' );
							echo ' ';
							?>
							<a href="<?php echo esc_url( $studio ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Create one in Google AI Studio', 'jr-field-generator-for-acf' ); ?></a>
						</li>
						<li><?php esc_html_e( 'Return to this guide whenever you need the import path or format reminders.', 'jr-field-generator-for-acf' ); ?></li>
					</ol>
				</div>
			</section>

			<section class="acf-ai-guide__section">
				<div class="acf-ai-guide__icon" aria-hidden="true">
					<span class="dashicons dashicons-edit"></span>
				</div>
				<div class="acf-ai-guide__body">
					<h2><?php esc_html_e( 'Step 1 — Write your field list', 'jr-field-generator-for-acf' ); ?></h2>
					<p>
						<?php
						printf(
							/* translators: %s: JR Field Generator menu name */
							wp_kses_post( __( 'Go to <strong>%s</strong> and use the large textarea.', 'jr-field-generator-for-acf' ) ),
							esc_html__( 'JR Field Generator', 'jr-field-generator-for-acf' )
						);
						?>
					</p>
					<h3 style="margin:16px 0 8px;font-size:15px;"><?php esc_html_e( 'Input format (required)', 'jr-field-generator-for-acf' ); ?></h3>
					<p><?php esc_html_e( 'One field per line, exactly like this:', 'jr-field-generator-for-acf' ); ?></p>
					<pre>Field Label : type</pre>
					<p><strong><?php esc_html_e( 'Important:', 'jr-field-generator-for-acf' ); ?></strong> <?php esc_html_e( 'Include the colon and the space between label and type.', 'jr-field-generator-for-acf' ); ?></p>
					<pre>Title : text
Description : textarea
Price : number
Product Gallery : image
Booking Status : select
Date of Birth : date_picker</pre>
					<p>
						<?php esc_html_e( 'The left side is the human-readable label; the right side is the ACF field type (text, textarea, number, image, select, true_false, date_picker, etc.).', 'jr-field-generator-for-acf' ); ?>
					</p>
					<p>
						<strong><?php esc_html_e( 'Common supported types include:', 'jr-field-generator-for-acf' ); ?></strong>
						<?php esc_html_e( 'text, textarea, number, email, url, password, wysiwyg, oembed, image, file, gallery, select, checkbox, radio, button_group, true_false, date_picker, date_time_picker, time_picker, color_picker, message, accordion, tab, group, repeater, and flexible_content.', 'jr-field-generator-for-acf' ); ?>
					</p>
					<p class="acf-ai-muted"><?php esc_html_e( 'Limit: 70 fields per generation. Split larger projects into multiple runs.', 'jr-field-generator-for-acf' ); ?></p>
				</div>
			</section>

			<section class="acf-ai-guide__section">
				<div class="acf-ai-guide__icon" aria-hidden="true">
					<span class="dashicons dashicons-cloud"></span>
				</div>
				<div class="acf-ai-guide__body">
					<h2><?php esc_html_e( 'Step 2 — Generate JSON', 'jr-field-generator-for-acf' ); ?></h2>
					<ol>
						<li><?php esc_html_e( 'Click “Generate ACF JSON”.', 'jr-field-generator-for-acf' ); ?></li>
						<li><?php esc_html_e( 'Wait while the plugin sends your list to Gemini and rebuilds a valid ACF field group structure.', 'jr-field-generator-for-acf' ); ?></li>
						<li><?php esc_html_e( 'When finished, review the output in the “Generated JSON” area.', 'jr-field-generator-for-acf' ); ?></li>
						<li><?php esc_html_e( 'Copy the JSON or use “Download JSON” to save a .json file.', 'jr-field-generator-for-acf' ); ?></li>
					</ol>
					<div class="acf-ai-callout" style="margin-top:16px;">
						<strong><?php esc_html_e( 'Default group details:', 'jr-field-generator-for-acf' ); ?></strong>
						<?php esc_html_e( 'Imports as a group titled “Generated Fields”, located on post type “post”. Adjust title, location, and fields inside ACF after import.', 'jr-field-generator-for-acf' ); ?>
					</div>
				</div>
			</section>

			<section class="acf-ai-guide__section">
				<div class="acf-ai-guide__icon" aria-hidden="true">
					<span class="dashicons dashicons-migrate"></span>
				</div>
				<div class="acf-ai-guide__body">
					<div class="acf-ai-guide__split">
						<div>
							<h2><?php esc_html_e( 'Step 3 — Import into ACF', 'jr-field-generator-for-acf' ); ?></h2>
							<ol>
								<li><?php esc_html_e( 'In WordPress admin, open Custom Fields → Tools.', 'jr-field-generator-for-acf' ); ?></li>
								<li><?php esc_html_e( 'Find “Import Field Groups”.', 'jr-field-generator-for-acf' ); ?></li>
								<li><?php esc_html_e( 'Upload your downloaded JSON file, or paste JSON into a file and upload it.', 'jr-field-generator-for-acf' ); ?></li>
								<li><?php esc_html_e( 'Click Import and confirm the new group appears under Field Groups.', 'jr-field-generator-for-acf' ); ?></li>
							</ol>
						</div>
						<figure class="acf-ai-figure">
							<img src="<?php echo esc_url( $img_imp ); ?>" width="280" height="180" alt="" loading="lazy" />
							<figcaption><?php esc_html_e( 'Visual hint: WordPress → ACF Tools → JSON import.', 'jr-field-generator-for-acf' ); ?></figcaption>
						</figure>
					</div>
				</div>
			</section>

			<section class="acf-ai-guide__section">
				<div class="acf-ai-guide__icon" aria-hidden="true">
					<span class="dashicons dashicons-warning"></span>
				</div>
				<div class="acf-ai-guide__body">
					<h2><?php esc_html_e( 'Limitations & good practice', 'jr-field-generator-for-acf' ); ?></h2>
					<ul>
						<li><strong><?php esc_html_e( 'Review output:', 'jr-field-generator-for-acf' ); ?></strong> <?php esc_html_e( 'Complex layouts may need manual adjustments after import.', 'jr-field-generator-for-acf' ); ?></li>
						<li><strong><?php esc_html_e( 'AI variance:', 'jr-field-generator-for-acf' ); ?></strong> <?php esc_html_e( 'Always review JSON and imported fields before shipping to production.', 'jr-field-generator-for-acf' ); ?></li>
						<li><strong><?php esc_html_e( 'Privacy:', 'jr-field-generator-for-acf' ); ?></strong> <?php esc_html_e( 'Labels and types are sent to Google. Avoid secrets or personal data in the list.', 'jr-field-generator-for-acf' ); ?></li>
						<li><strong><?php esc_html_e( 'Quota:', 'jr-field-generator-for-acf' ); ?></strong> <?php esc_html_e( 'Generation depends on Gemini availability and your Google project limits.', 'jr-field-generator-for-acf' ); ?></li>
					</ul>
				</div>
			</section>
		</div>

		<p class="acf-ai-footer-credit">
			<?php
			printf(
				/* translators: 1: author name, 2: URL */
				wp_kses_post( __( 'Built by <strong>%1$s</strong> — <a href="%2$s" target="_blank" rel="noopener noreferrer">mohammedjabir.com</a>', 'jr-field-generator-for-acf' ) ),
				'Mohammed Jabir',
				'https://mohammedjabir.com/'
			);
			?>
		</p>
	</div>
	<?php
}
