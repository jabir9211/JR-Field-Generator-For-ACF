/**
 * Generator screen — same behavior as legacy inline script (IDs unchanged).
 */
(function ($) {
	'use strict';

	$(function () {
		if (typeof jrFieldGenerator === 'undefined') {
			return;
		}

		var maxFields = parseInt(jrFieldGenerator.maxFields, 10) || 70;
		var siteName = jrFieldGenerator.siteName || 'site';
		var ajaxUrl = jrFieldGenerator.ajaxUrl || (typeof ajaxurl !== 'undefined' ? ajaxurl : '');
		var $btn = $('#jr_field_gen_generate');
		var defaultBtnText = $btn.length ? $btn.text() : '';

		$('#jr_field_gen_download').on('click', function (e) {
			var href = $(this).attr('href');
			if (!href || href === '#') {
				e.preventDefault();
			}
		});

		$btn.on('click', function () {
			var fields = $('#jr_field_gen_fields').val();

			if ($.trim(fields) === '') {
				window.alert(jrFieldGenerator.i18n.empty);
				return;
			}

			if (!jrFieldGenerator.hasApiKey) {
				window.alert(jrFieldGenerator.i18n.needApiKey);
				return;
			}

			var lines = fields
				.split(/\r?\n/)
				.map(function (line) {
					return line.trim();
				})
				.filter(function (line) {
					return line !== '';
				});

			if (lines.length > maxFields) {
				window.alert(
					jrFieldGenerator.i18n.tooMany
						.replace('%d', String(lines.length))
						.replace('%m', String(maxFields))
				);
				return;
			}

			$btn.text(jrFieldGenerator.i18n.generating).prop('disabled', true);
			$('#jr_field_gen_loader').addClass('active');

			$.post(ajaxUrl, {
				action: 'jr_field_gen_generate',
				nonce: jrFieldGenerator.nonce,
				fields: fields,
			})
				.done(function (response) {
					$('#jr_field_gen_loader').removeClass('active');
					$btn.text(defaultBtnText).prop('disabled', false);

					$('#jr_field_gen_result').show();
					$('#jr_field_gen_json').val(response.json);

					if (response.completed === true) {
						$('#jr_field_gen_fields').val('');
					}

					var now = new Date();
					var dateStr =
						now.getFullYear() +
						'-' +
						String(now.getMonth() + 1).padStart(2, '0') +
						'-' +
						String(now.getDate()).padStart(2, '0') +
						'_' +
						String(now.getHours()).padStart(2, '0') +
						String(now.getMinutes()).padStart(2, '0') +
						String(now.getSeconds()).padStart(2, '0');
					var filename = 'acf-fields_' + (siteName || 'site') + '_' + dateStr + '.json';

					$('#jr_field_gen_download')
						.attr('href', 'data:application/json;charset=utf-8,' + encodeURIComponent(response.json))
						.attr('download', filename);
				})
				.fail(function () {
					$('#jr_field_gen_loader').removeClass('active');
					$btn.text(defaultBtnText).prop('disabled', false);
					window.alert(jrFieldGenerator.i18n.error);
				});
		});
	});
})(jQuery);
