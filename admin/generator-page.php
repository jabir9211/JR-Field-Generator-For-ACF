<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jr_field_gen_generator_page() {
	$settings_url = admin_url( 'admin.php?page=jr-field-generator-api-settings' );
	$howto_url    = admin_url( 'admin.php?page=jr-field-generator-how-to-use' );

	if ( isset( $_GET['page'] ) && 'jr-field-generator' === $_GET['page'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		remove_all_actions( 'admin_notices' );
		remove_all_actions( 'all_admin_notices' );
	}
	?>
	<div class="wrap acf-ai-surface">
		<h1 class="acf-ai-page-h1"><?php esc_html_e( 'JR Field Generator', 'jr-field-generator-for-acf' ); ?></h1>
		<p class="acf-ai-page-sub"><?php esc_html_e( 'Build import-ready ACF field group JSON with Google Gemini.', 'jr-field-generator-for-acf' ); ?></p>

		<?php if ( ! jr_field_gen_is_acf_active() ) : ?>
			<div class="notice notice-error" style="margin:12px 0 20px;">
				<p>
					<strong><?php esc_html_e( 'Advanced Custom Fields required', 'jr-field-generator-for-acf' ); ?></strong>
					<?php esc_html_e( 'Install and activate Advanced Custom Fields (free or Pro) to import generated JSON via Custom Fields -> Tools.', 'jr-field-generator-for-acf' ); ?>
				</p>
			</div>
		<?php endif; ?>

		<div class="acf-ai-hero">
			<div>
				<p class="acf-ai-hero__badge">
					<span class="dashicons dashicons-admin-plugins" style="font-size:16px;width:16px;height:16px;"></span>
					<?php esc_html_e( 'ACF JSON in minutes', 'jr-field-generator-for-acf' ); ?>
				</p>
				<h2 class="acf-ai-hero__title"><?php esc_html_e( 'Your dashboard', 'jr-field-generator-for-acf' ); ?></h2>
				<p class="acf-ai-muted" style="color:rgba(255,255,255,0.88);max-width:520px;margin:0;">
					<?php esc_html_e( 'List the fields you need (label + type). Gemini builds import-ready ACF JSON so you can skip repetitive clicking in the Field Group UI.', 'jr-field-generator-for-acf' ); ?>
				</p>
			</div>
			<div class="acf-ai-hero__actions">
				<a class="button button-secondary" href="<?php echo esc_url( $settings_url ); ?>"><?php esc_html_e( 'API Settings', 'jr-field-generator-for-acf' ); ?></a>
				<a class="button button-primary" href="<?php echo esc_url( $howto_url ); ?>" style="background:#fff;border-color:#fff;color:#1e3a5f;"><?php esc_html_e( 'How to use', 'jr-field-generator-for-acf' ); ?></a>
			</div>
		</div>

		<div class="acf-ai-flow" role="list">
			<div class="acf-ai-flow__item" role="listitem">
				<span class="acf-ai-flow__num" aria-hidden="true">1</span>
				<div class="acf-ai-flow__text">
					<strong><?php esc_html_e( 'Paste your list', 'jr-field-generator-for-acf' ); ?></strong>
					<span><?php esc_html_e( 'One field per line: Label : type (max 70 per run).', 'jr-field-generator-for-acf' ); ?></span>
				</div>
			</div>
			<div class="acf-ai-flow__item" role="listitem">
				<span class="acf-ai-flow__num" aria-hidden="true">2</span>
				<div class="acf-ai-flow__text">
					<strong><?php esc_html_e( 'Generate JSON', 'jr-field-generator-for-acf' ); ?></strong>
					<span><?php esc_html_e( 'We call Gemini and assemble a valid field group for ACF Tools import.', 'jr-field-generator-for-acf' ); ?></span>
				</div>
			</div>
			<div class="acf-ai-flow__item" role="listitem">
				<span class="acf-ai-flow__num" aria-hidden="true">3</span>
				<div class="acf-ai-flow__text">
					<strong><?php esc_html_e( 'Import in ACF', 'jr-field-generator-for-acf' ); ?></strong>
					<span><?php esc_html_e( 'Custom Fields -> Tools -> Import Field Groups. Then tweak location rules.', 'jr-field-generator-for-acf' ); ?></span>
				</div>
			</div>
		</div>

		<div class="acf-ai-layout">
			<div>
				<div class="acf-ai-card acf-ai-card--accent">
					<div class="acf-ai-card__head">
						<div>
							<h3 class="acf-ai-card__title"><?php esc_html_e( 'Your field list', 'jr-field-generator-for-acf' ); ?></h3>
							<p class="acf-ai-muted"><?php esc_html_e( 'Use the exact pattern below so the AI maps each row to an ACF field.', 'jr-field-generator-for-acf' ); ?></p>
						</div>
						<span class="acf-ai-card__step" title="<?php esc_attr_e( 'Main input', 'jr-field-generator-for-acf' ); ?>">1</span>
					</div>

					<form id="acf-ai-form">
						<label class="acf-ai-label" for="jr_field_gen_fields"><?php esc_html_e( 'Enter your fields (one per line)', 'jr-field-generator-for-acf' ); ?></label>
						<textarea
							name="jr_field_gen_fields"
							id="jr_field_gen_fields"
							rows="10"
							class="acf-ai-textarea"
							placeholder="Title : text&#10;Description : textarea&#10;Price : number&#10;Gallery : image"
						></textarea>

						<div class="acf-ai-hint">
							<strong><?php esc_html_e( 'Format:', 'jr-field-generator-for-acf' ); ?></strong>
							<code>Field Label : type</code>
							<?php esc_html_e( '- Examples:', 'jr-field-generator-for-acf' ); ?>
							<code>Product Gallery : image</code>,
							<code>Booking Status : select</code>
						</div>
						<div class="acf-ai-alert">
							<strong><?php esc_html_e( 'Important:', 'jr-field-generator-for-acf' ); ?></strong>
							<?php esc_html_e( 'Keep the colon and space between label and type. Up to 70 fields per generation.', 'jr-field-generator-for-acf' ); ?>
						</div>

						<div class="acf-ai-actions">
							<button type="button" class="button button-primary acf-ai-btn-generate" id="jr_field_gen_generate">
								<?php esc_html_e( 'Generate ACF JSON', 'jr-field-generator-for-acf' ); ?>
							</button>
						</div>
					</form>

					<div id="jr_field_gen_result" style="display:none;">
						<h2><?php esc_html_e( 'Generated JSON', 'jr-field-generator-for-acf' ); ?></h2>
						<p class="acf-ai-muted"><?php esc_html_e( 'Copy or download, then import via ACF -> Tools. Review before production use.', 'jr-field-generator-for-acf' ); ?></p>
						<label class="screen-reader-text" for="jr_field_gen_json"><?php esc_html_e( 'Generated JSON output', 'jr-field-generator-for-acf' ); ?></label>
						<textarea id="jr_field_gen_json" rows="15" readonly></textarea>
						<div class="acf-ai-actions">
							<a id="jr_field_gen_download" class="button button-secondary acf-ai-btn-download" href="#" download="acf-fields.json">
								<span class="dashicons dashicons-download" style="margin-top:3px;"></span>
								<?php esc_html_e( 'Download JSON', 'jr-field-generator-for-acf' ); ?>
							</a>
						</div>
					</div>
				</div>
			</div>

			<aside class="acf-ai-aside-stack" aria-label="<?php esc_attr_e( 'Tips and notes', 'jr-field-generator-for-acf' ); ?>">
				<div class="acf-ai-panel">
					<h3 class="acf-ai-panel__title">
						<span class="dashicons dashicons-info"></span>
						<?php esc_html_e( 'Quick checklist', 'jr-field-generator-for-acf' ); ?>
					</h3>
					<ul class="acf-ai-checklist">
						<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><span><?php esc_html_e( 'Gemini API key saved under API Settings.', 'jr-field-generator-for-acf' ); ?></span></li>
						<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><span><?php esc_html_e( 'Each line: Label : type', 'jr-field-generator-for-acf' ); ?></span></li>
						<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><span><?php esc_html_e( 'Max 70 fields per run', 'jr-field-generator-for-acf' ); ?></span></li>
						<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><span><?php esc_html_e( 'Review JSON before import', 'jr-field-generator-for-acf' ); ?></span></li>
					</ul>
				</div>

				<div class="acf-ai-callout">
					<strong><?php esc_html_e( 'Field-type flexibility', 'jr-field-generator-for-acf' ); ?></strong>
					<?php esc_html_e( 'Generated JSON can include many ACF field types. Always review and adjust settings in ACF after import.', 'jr-field-generator-for-acf' ); ?>
				</div>

				<div class="acf-ai-panel">
					<h3 class="acf-ai-panel__title">
						<span class="dashicons dashicons-privacy"></span>
						<?php esc_html_e( 'Privacy', 'jr-field-generator-for-acf' ); ?>
					</h3>
					<p class="acf-ai-muted" style="margin:0;">
						<?php esc_html_e( 'Field labels and types are sent to Google\'s Gemini API. Do not paste secrets or personal data.', 'jr-field-generator-for-acf' ); ?>
					</p>
				</div>
			</aside>
		</div>
	</div>

	<div class="acf-ai-loader-overlay" id="jr_field_gen_loader" role="status" aria-live="polite" aria-hidden="true">
		<div class="acf-ai-loader-content">
			<div class="acf-ai-spinner" aria-hidden="true"></div>
			<div class="acf-ai-loader-text"><?php esc_html_e( 'Generating your ACF fields...', 'jr-field-generator-for-acf' ); ?></div>
			<div class="acf-ai-loader-sub"><?php esc_html_e( 'This may take a few moments.', 'jr-field-generator-for-acf' ); ?></div>
		</div>
	</div>
	<?php
}

add_action(
	'admin_head',
	function () {
		if ( isset( $_GET['page'] ) && 'jr-field-generator' === $_GET['page'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			remove_all_actions( 'admin_notices' );
			remove_all_actions( 'all_admin_notices' );
			add_action( 'admin_notices', 'jr_field_gen_custom_notice' );
		}
	}
);

function jr_field_gen_custom_notice() {
	$howto = admin_url( 'admin.php?page=jr-field-generator-how-to-use' );
	?>
	<div class="notice notice-info is-dismissible">
		<p>
			<strong><?php esc_html_e( 'JR Field Generator For ACF is ready.', 'jr-field-generator-for-acf' ); ?></strong>
			<?php esc_html_e( 'Paste your list and generate JSON, then review the result before import.', 'jr-field-generator-for-acf' ); ?>
			<a href="<?php echo esc_url( $howto ); ?>"><?php esc_html_e( 'Open the step-by-step guide', 'jr-field-generator-for-acf' ); ?></a>
		</p>
	</div>
	<?php
}

/**
 * Build a prompt for a CHUNK of fields.
 * The model returns ONLY an array of ACF field objects (no group wrapper).
 *
 * @param array $field_lines List of "Label : type" lines.
 * @return string
 */
function jr_field_gen_build_fields_prompt( $field_lines ) {
	$list = implode( "\n", $field_lines );

	$prompt  = 'Act as the best WordPress developer who understands the ACF plugin very deeply. You have to make fields in the ACF plugin using JSON so I can export them and import them in the plugin\'s tools section. The fields creation which usually takes hours should be done in 1 minute.';
	$prompt .= "\n\n";
	$prompt .= 'Here I have listed the field names I would like to create. Review them closely and start creating the JSON for those fields. Before you start, rely on your knowledge of ACF documentation and structure so you can create fields error-free.';
	$prompt .= "\n\n";
	$prompt .= "TECHNICAL RULES (VERY IMPORTANT):\n";
	$prompt .= "- I will provide the fields as one per line, in the format: Label : type.\n";
	$prompt .= "- You must return ONLY a JSON array of ACF field OBJECTS, without the field group wrapper.\n";
	$prompt .= "- For each line create one field object.\n";
	$prompt .= '- "label" = the original label text before :.' . "\n";
	$prompt .= '- "name" = lowercase snake_case of the label (use only a-z, 0-9, and underscores).' . "\n";
	$prompt .= '- "type" = map to valid ACF field types based on the user input and best-fit schema.' . "\n";
	$prompt .= "- Include only essential properties needed for ACF (e.g. choices for select, return_format for date/image if helpful).\n";
	$prompt .= '- Do NOT include the "key" property; it will be added later in PHP.' . "\n";
	$prompt .= "- Do NOT include any group or location data.\n";
	$prompt .= "- Output MUST be a valid JSON array, for example:\n";
	$prompt .= "  [\n";
	$prompt .= '    {"label": "Title", "name": "title", "type": "text"},' . "\n";
	$prompt .= '    {"label": "Price", "name": "price", "type": "number"}' . "\n";
	$prompt .= "  ]\n";
	$prompt .= "- No comments, no markdown, no text outside the JSON.\n\n";
	$prompt .= "Here is the fields list:\n" . $list;

	return $prompt;
}

/**
 * Call Gemini generateContent API.
 *
 * @param string $api_key API key.
 * @param string $prompt  Full prompt text.
 * @return string Response body text, or an error string starting with "Request Error:" / "Gemini API Error:".
 */
function jr_field_gen_get_gemini_models() {
	$models = array(
		'gemini-2.5-flash',
		'gemini-2.5-flash-lite',
	);

	/**
	 * Filter the ordered list of Gemini models used for failover.
	 *
	 * @param string[] $models Model IDs in priority order.
	 */
	$models = apply_filters( 'jr_field_gen_gemini_models', $models );
	$models = is_array( $models ) ? array_values( array_unique( array_filter( array_map( 'trim', $models ) ) ) ) : array();

	if ( empty( $models ) ) {
		return array( 'gemini-2.5-flash' );
	}

	return $models;
}

/**
 * Whether a Gemini/API error looks transient and worth retrying.
 *
 * @param int    $status_code HTTP status code.
 * @param string $message     API error message.
 * @return bool
 */
function jr_field_gen_is_retryable_error( $status_code, $message ) {
	$message_lc = strtolower( (string) $message );

	if ( in_array( (int) $status_code, array( 429, 500, 502, 503, 504 ), true ) ) {
		return true;
	}

	$retry_markers = array(
		'high demand',
		'resource exhausted',
		'temporarily unavailable',
		'try again later',
		'rate limit',
		'quota exceeded',
	);
	foreach ( $retry_markers as $marker ) {
		if ( false !== strpos( $message_lc, $marker ) ) {
			return true;
		}
	}

	return false;
}

function jr_field_gen_call_gemini( $api_key, $prompt ) {

	if ( ! $api_key ) {
		return 'API key is missing.';
	}

	$payload = array(
		'contents'         => array(
			array(
				'role'  => 'user',
				'parts' => array(
					array( 'text' => $prompt ),
				),
			),
		),
		'generationConfig' => array(
			'temperature'        => 0.1,
			'max_output_tokens'  => 4096,
			'response_mime_type' => 'application/json',
			'candidate_count'    => 1,
		),
	);

	$models        = jr_field_gen_get_gemini_models();
	$max_attempts  = 2;
	$last_error    = 'No valid response from Gemini.';
	$total_models  = count( $models );

	foreach ( $models as $model_index => $model_id ) {
		for ( $attempt = 1; $attempt <= $max_attempts; $attempt++ ) {
			$url  = 'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode( $model_id ) . ':generateContent';
			$args = array(
				'headers' => array(
					'Content-Type'   => 'application/json',
					'x-goog-api-key' => $api_key,
				),
				'body'    => wp_json_encode( $payload ),
				'method'  => 'POST',
				'timeout' => 180,
			);

			$response = wp_remote_post( $url, $args );

			if ( is_wp_error( $response ) ) {
				$last_error = 'Request Error (' . $model_id . '): ' . $response->get_error_message();
				$is_last_try = ( $attempt === $max_attempts && $model_index === ( $total_models - 1 ) );
				if ( ! $is_last_try ) {
					usleep( wp_rand( 150000, 450000 ) * $attempt );
					continue;
				}
				return $last_error;
			}

			$status_code = (int) wp_remote_retrieve_response_code( $response );
			$body_raw    = wp_remote_retrieve_body( $response );
			$body        = json_decode( $body_raw, true );

			if ( isset( $body['candidates'][0]['content']['parts'][0]['text'] ) ) {
				return $body['candidates'][0]['content']['parts'][0]['text'];
			}

			$api_message = '';
			if ( is_array( $body ) && ! empty( $body['error']['message'] ) ) {
				$api_message = (string) $body['error']['message'];
			} elseif ( ! empty( $body_raw ) ) {
				$api_message = (string) $body_raw;
			}

			if ( '' === $api_message ) {
				$api_message = 'No valid response from Gemini.';
			}

			$last_error = 'Gemini API Error (' . $model_id . '): ' . $api_message;

			$should_retry = jr_field_gen_is_retryable_error( $status_code, $api_message );
			$is_last_try  = ( $attempt === $max_attempts && $model_index === ( $total_models - 1 ) );

			if ( $should_retry && ! $is_last_try ) {
				usleep( wp_rand( 200000, 700000 ) * $attempt );
				continue;
			}
		}
	}

	return $last_error;
}

/**
 * Build a unique ACF field group title/key for each generation run.
 *
 * @param array $fields Generated field definitions.
 * @return array{title:string,key:string}
 */
function jr_field_gen_build_group_identity( $fields ) {
	$unique_number = wp_date( 'mdHi' ) . wp_rand( 10, 99 );
	$title         = 'Field Group ' . $unique_number;

	$key = 'group_jr_field_gen_' . wp_date( 'YmdHis' ) . '_' . wp_rand( 10000, 99999 );

	return array(
		'title' => $title,
		'key'   => $key,
	);
}

add_action(
	'wp_ajax_jr_field_gen_generate',
	function () {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'jr_field_gen_generate' ) ) {
			status_header( 403 );
			wp_die(
				esc_html__( 'Forbidden: a valid security token is required for this request.', 'jr-field-generator-for-acf' ),
				esc_html__( 'Forbidden', 'jr-field-generator-for-acf' ),
				array( 'response' => 403 )
			);
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			status_header( 403 );
			wp_die(
				esc_html__( 'Forbidden: you do not have permission to run this action.', 'jr-field-generator-for-acf' ),
				esc_html__( 'Forbidden', 'jr-field-generator-for-acf' ),
				array( 'response' => 403 )
			);
		}

		$api_key = jr_field_gen_get_api_key();
		if ( '' === trim( (string) $api_key ) ) {
			wp_send_json(
				array(
					'json'      => __( 'Please connect your API key first. Go to JR Field Generator -> API Settings, paste your Gemini key, and click Save API Key.', 'jr-field-generator-for-acf' ),
					'completed' => false,
				)
			);
		}

		$fields = isset( $_POST['fields'] ) ? sanitize_textarea_field( wp_unslash( $_POST['fields'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing

		$lines = preg_split( '/\r\n|\r|\n/', $fields );
		$lines = array_values( array_filter( array_map( 'trim', $lines ) ) );

		if ( empty( $lines ) ) {
			wp_send_json(
				array(
					'json'      => __( 'No valid fields provided.', 'jr-field-generator-for-acf' ),
					'completed' => false,
				)
			);
		}

		$max_total_fields = 70;
		if ( count( $lines ) > $max_total_fields ) {
			/* translators: 1: number of submitted fields, 2: maximum supported fields per run. */
			$too_many_server = __( 'You entered %1$d fields. Maximum supported per run is %2$d. Please split your list into smaller chunks.', 'jr-field-generator-for-acf' );
			wp_send_json(
				array(
					'json'      => sprintf( $too_many_server, count( $lines ), $max_total_fields ),
					'completed' => false,
				)
			);
		}

		$max_per_chunk = 30;
		$chunks        = array_chunk( $lines, $max_per_chunk );
		$all_fields    = array();
		$field_counter = 0;
		$error_message = '';

		foreach ( $chunks as $index => $chunk_lines ) {
			$prompt   = jr_field_gen_build_fields_prompt( $chunk_lines );
			$response = jr_field_gen_call_gemini( $api_key, $prompt );

			if ( 0 === strpos( $response, 'Request Error:' ) || 0 === strpos( $response, 'Gemini API Error:' ) ) {
				$error_message = $response . ' (chunk ' . ( $index + 1 ) . ')';
				break;
			}

			$decoded = json_decode( $response, true );

			if ( ! is_array( $decoded ) ) {
				$last_bracket = strrpos( $response, ']' );
				if ( false !== $last_bracket ) {
					$fixed   = substr( $response, 0, $last_bracket + 1 );
					$decoded = json_decode( $fixed, true );
				}
			}

			if ( ! is_array( $decoded ) ) {
				$error_message = 'AI returned invalid JSON for chunk ' . ( $index + 1 ) . '. Try fewer fields at once.';
				break;
			}

			foreach ( $decoded as $field_def ) {
				if ( ! is_array( $field_def ) ) {
					continue;
				}

				if ( empty( $field_def['label'] ) && empty( $field_def['name'] ) ) {
					continue;
				}

				if ( empty( $field_def['name'] ) && ! empty( $field_def['label'] ) ) {
					$name              = strtolower( $field_def['label'] );
					$name              = preg_replace( '/[^a-z0-9]+/i', '_', $name );
					$name              = trim( $name, '_' );
					$field_def['name'] = $name;
				}

				++$field_counter;
				$field_def['key'] = sprintf( 'field_jr_field_gen_%03d', $field_counter );

				$all_fields[] = $field_def;
			}
		}

		if ( '' !== $error_message ) {
			wp_send_json(
				array(
					'json'      => $error_message,
					'completed' => false,
				)
			);
		}

		$group_identity = jr_field_gen_build_group_identity( $all_fields );
		$group = array(
			'key'      => $group_identity['key'],
			'title'    => $group_identity['title'],
			'fields'   => $all_fields,
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'post',
					),
				),
			),
		);

		$final_json = wp_json_encode( array( $group ), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );

		wp_send_json(
			array(
				'json'      => $final_json,
				'completed' => true,
			)
		);
	}
);