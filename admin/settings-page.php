<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jr_field_gen_settings_page() {
	$api_key   = jr_field_gen_get_api_key();
	$studio    = 'https://aistudio.google.com/app/apikey';
	$img_api   = jr_field_gen_plugin_url( 'assets/images/illustration-api.svg' );
	$gen_url   = admin_url( 'admin.php?page=jr-field-generator' );
	$howto_url = admin_url( 'admin.php?page=jr-field-generator-how-to-use' );
	?>
	<div class="wrap acf-ai-surface">
		<h1 class="acf-ai-page-h1"><?php esc_html_e( 'API Settings', 'jr-field-generator-for-acf' ); ?></h1>
		<p class="acf-ai-page-sub"><?php esc_html_e( 'Store your Gemini key securely and keep generation running smoothly.', 'jr-field-generator-for-acf' ); ?></p>

		<div class="acf-ai-hero">
			<div>
				<p class="acf-ai-hero__badge">
					<span class="dashicons dashicons-admin-network" style="font-size:16px;width:16px;height:16px;"></span>
					<?php esc_html_e( 'Gemini API', 'jr-field-generator-for-acf' ); ?>
				</p>
				<h2 class="acf-ai-hero__title"><?php esc_html_e( 'Connect Google Gemini', 'jr-field-generator-for-acf' ); ?></h2>
				<p class="acf-ai-muted" style="color:rgba(255,255,255,0.88);max-width:560px;margin:0;">
					<?php esc_html_e( 'Your key stays in this site’s database and is only used server-side when you click “Generate ACF JSON”. Never share keys in support forums or public repos.', 'jr-field-generator-for-acf' ); ?>
				</p>
			</div>
			<div class="acf-ai-hero__actions">
				<a class="button button-secondary" href="<?php echo esc_url( $studio ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open Google AI Studio', 'jr-field-generator-for-acf' ); ?></a>
				<a class="button button-primary" href="<?php echo esc_url( $gen_url ); ?>" style="background:#fff;border-color:#fff;color:#1e3a5f;"><?php esc_html_e( 'Back to JR Field Generator', 'jr-field-generator-for-acf' ); ?></a>
			</div>
		</div>

		<div class="acf-ai-settings-grid">
			<div>
				<div class="acf-ai-card" style="margin-bottom:24px;">
					<h3 class="acf-ai-card__title" style="margin-bottom:12px;"><?php esc_html_e( 'Your API key', 'jr-field-generator-for-acf' ); ?></h3>
					<p class="acf-ai-muted"><?php esc_html_e( 'Paste the key you copied from Google AI Studio, then save. You can rotate keys anytime from Google’s console.', 'jr-field-generator-for-acf' ); ?></p>

					<form method="post" action="options.php" style="margin-top:18px;">
						<?php settings_fields( 'jr_field_gen_api_options' ); ?>
						<label class="acf-ai-label" for="jr_field_gen_api_key"><?php esc_html_e( 'Gemini API key', 'jr-field-generator-for-acf' ); ?></label>
						<input
							type="text"
							name="jr_field_gen_api_key"
							id="jr_field_gen_api_key"
							class="acf-ai-key-field"
							value="<?php echo esc_attr( $api_key ); ?>"
							autocomplete="off"
							spellcheck="false"
						/>
						<p class="acf-ai-muted" style="margin-top:8px;">
							<?php esc_html_e( 'Stored as the WordPress option', 'jr-field-generator-for-acf' ); ?>
							<code>jr_field_gen_api_key</code>.
						</p>
						<?php
						submit_button(
							__( 'Save API Key', 'jr-field-generator-for-acf' ),
							'primary',
							'submit',
							false,
							array(
								'class' => 'button-large',
								'style' => 'margin-top:16px;border-radius:8px;font-weight:600;',
							)
						);
						?>
					</form>
				</div>

				<div class="acf-ai-card">
					<h3 class="acf-ai-card__title" style="margin-bottom:8px;"><?php esc_html_e( 'How to get your Gemini API key', 'jr-field-generator-for-acf' ); ?></h3>
					<p class="acf-ai-muted" style="margin-bottom:20px;">
						<?php esc_html_e( 'Follow the roadmap below. Each step builds on the previous one.', 'jr-field-generator-for-acf' ); ?>
					</p>

					<div class="acf-ai-track" aria-hidden="true">
						<?php
						$track_labels = array(
							__( 'Open Studio', 'jr-field-generator-for-acf' ),
							__( 'Sign in', 'jr-field-generator-for-acf' ),
							__( 'Get key', 'jr-field-generator-for-acf' ),
							__( 'Accept', 'jr-field-generator-for-acf' ),
							__( 'Create', 'jr-field-generator-for-acf' ),
							__( 'Copy', 'jr-field-generator-for-acf' ),
							__( 'Save here', 'jr-field-generator-for-acf' ),
						);
						$i = 1;
						foreach ( $track_labels as $label ) {
							echo '<div class="acf-ai-track__step"><div class="acf-ai-track__bubble">' . esc_html( (string) $i ) . '</div><div class="acf-ai-track__label">' . esc_html( $label ) . '</div></div>';
							++$i;
						}
						?>
					</div>

					<ol class="acf-ai-roadmap">
						<li class="acf-ai-roadmap__item">
							<p class="acf-ai-roadmap__title"><?php esc_html_e( 'Open Google AI Studio', 'jr-field-generator-for-acf' ); ?></p>
							<p class="acf-ai-roadmap__desc">
								<a class="acf-ai-roadmap__link" href="<?php echo esc_url( $studio ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo esc_html( $studio ); ?>
									<span class="dashicons dashicons-external" style="font-size:14px;width:14px;height:14px;"></span>
								</a>
							</p>
						</li>
						<li class="acf-ai-roadmap__item">
							<p class="acf-ai-roadmap__title"><?php esc_html_e( 'Log in with your Google account', 'jr-field-generator-for-acf' ); ?></p>
							<p class="acf-ai-roadmap__desc"><?php esc_html_e( 'Use the same Google account you want billed/quota-managed under (free tier applies when available).', 'jr-field-generator-for-acf' ); ?></p>
						</li>
						<li class="acf-ai-roadmap__item">
							<p class="acf-ai-roadmap__title"><?php esc_html_e( 'Click “Get API key”', 'jr-field-generator-for-acf' ); ?></p>
							<p class="acf-ai-roadmap__desc"><?php esc_html_e( 'The AI Studio interface highlights the entry point to create or manage keys.', 'jr-field-generator-for-acf' ); ?></p>
						</li>
						<li class="acf-ai-roadmap__item">
							<p class="acf-ai-roadmap__title"><?php esc_html_e( 'Accept the terms', 'jr-field-generator-for-acf' ); ?></p>
							<p class="acf-ai-roadmap__desc"><?php esc_html_e( 'Check both boxes and click “I accept” so Google enables API access for your account.', 'jr-field-generator-for-acf' ); ?></p>
						</li>
						<li class="acf-ai-roadmap__item">
							<p class="acf-ai-roadmap__title"><?php esc_html_e( 'Create a new key', 'jr-field-generator-for-acf' ); ?></p>
							<p class="acf-ai-roadmap__desc"><?php esc_html_e( 'Click “+ Create API key”, then choose “Create API key in new project” (recommended for a clean sandbox).', 'jr-field-generator-for-acf' ); ?></p>
						</li>
						<li class="acf-ai-roadmap__item">
							<p class="acf-ai-roadmap__title"><?php esc_html_e( 'Copy the key', 'jr-field-generator-for-acf' ); ?></p>
							<p class="acf-ai-roadmap__desc"><?php esc_html_e( 'Once generated, use “Copy” and paste it into the field above, then click “Save API Key”.', 'jr-field-generator-for-acf' ); ?></p>
						</li>
						<li class="acf-ai-roadmap__item">
							<p class="acf-ai-roadmap__title"><?php esc_html_e( 'Keep it confidential', 'jr-field-generator-for-acf' ); ?></p>
							<p class="acf-ai-roadmap__desc"><?php esc_html_e( 'Never share your API key publicly, in tickets, or in Git. Rotate it if it is ever exposed.', 'jr-field-generator-for-acf' ); ?></p>
						</li>
					</ol>

					<div class="acf-ai-security" style="margin-top:8px;">
						<strong><?php esc_html_e( 'Security reminder:', 'jr-field-generator-for-acf' ); ?></strong>
						<?php esc_html_e( 'Treat API keys like passwords. Anyone with the key can use your quota.', 'jr-field-generator-for-acf' ); ?>
					</div>
				</div>

				<div class="acf-ai-card" style="margin-top:24px;">
					<h3 class="acf-ai-card__title" style="margin-bottom:8px;"><?php esc_html_e( 'External service disclosure', 'jr-field-generator-for-acf' ); ?></h3>
					<p class="acf-ai-muted" style="margin-bottom:12px;">
						<?php esc_html_e( 'This plugin connects to Google Gemini (Generative Language API) to generate ACF field group JSON from your field descriptions.', 'jr-field-generator-for-acf' ); ?>
					</p>
					<p class="acf-ai-muted" style="margin-bottom:8px;">
						<strong><?php esc_html_e( 'Data sent:', 'jr-field-generator-for-acf' ); ?></strong>
						<?php esc_html_e( 'field descriptions entered by the user and the API key for authentication.', 'jr-field-generator-for-acf' ); ?>
					</p>
					<p class="acf-ai-muted" style="margin-bottom:8px;">
						<strong><?php esc_html_e( 'When sent:', 'jr-field-generator-for-acf' ); ?></strong>
						<?php esc_html_e( 'only when you click "Generate ACF JSON".', 'jr-field-generator-for-acf' ); ?>
					</p>
					<p class="acf-ai-muted" style="margin-bottom:10px;">
						<?php esc_html_e( 'No data is stored on our servers.', 'jr-field-generator-for-acf' ); ?>
					</p>
					<p class="acf-ai-muted" style="margin:0;">
						<strong><?php esc_html_e( 'Terms of Service:', 'jr-field-generator-for-acf' ); ?></strong>
						<a href="https://ai.google.dev/terms" target="_blank" rel="noopener noreferrer">https://ai.google.dev/terms</a><br />
						<strong><?php esc_html_e( 'Privacy Policy:', 'jr-field-generator-for-acf' ); ?></strong>
						<a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">https://policies.google.com/privacy</a>
					</p>
				</div>
			</div>

			<div>
				<figure class="acf-ai-figure acf-ai-panel" style="padding:20px;">
					<img src="<?php echo esc_url( $img_api ); ?>" width="280" height="180" alt="" loading="lazy" />
					<figcaption><?php esc_html_e( 'Illustration: connect your site to Gemini with a private API key.', 'jr-field-generator-for-acf' ); ?></figcaption>
				</figure>
				<div class="acf-ai-panel" style="margin-top:16px;">
					<h3 class="acf-ai-panel__title">
						<span class="dashicons dashicons-book-alt"></span>
						<?php esc_html_e( 'Next steps', 'jr-field-generator-for-acf' ); ?>
					</h3>
					<ul class="acf-ai-checklist" style="padding:0;">
						<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><span><a href="<?php echo esc_url( $gen_url ); ?>"><?php esc_html_e( 'Generate your first field group JSON', 'jr-field-generator-for-acf' ); ?></a></span></li>
						<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><span><a href="<?php echo esc_url( $howto_url ); ?>"><?php esc_html_e( 'Read the full import walkthrough', 'jr-field-generator-for-acf' ); ?></a></span></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<?php
}
