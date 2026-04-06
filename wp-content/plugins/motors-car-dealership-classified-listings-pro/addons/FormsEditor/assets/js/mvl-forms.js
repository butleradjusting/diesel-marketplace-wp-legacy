(function($) {
	'use strict';

	$(document).ready(function() {
		initStepsNavigation();
		initFileUploads();
		releaseUniformForModalForms();
		initDateTimePickers();
		
		// Initialize select2 with retry mechanism in case library loads asynchronously
		function tryInitSelect2(retries) {
			retries = retries || 0;
			if (typeof $.fn.select2 !== 'undefined') {
				initSelect2Dropdowns();
			} else if (retries < 10) {
				setTimeout(function() {
					tryInitSelect2(retries + 1);
				}, 100);
			}
		}
		tryInitSelect2();
		
		initValidation();
		initAjaxSubmit();
		initSingleFeForm({
			containerSelector: '.mvl-test-drive-form',
			action: 'mvl-test-drive-form',
			formSlug: 'test_drive',
			nonceKey: 'stm_add_test_drive_nonce',
		});
		initSingleFeForm({
			containerSelector: '.mvl-offer-price-form',
			action: 'mvl-offer-price-form',
			formSlug: 'offer_price',
			nonceKey: 'stm_security_nonce',
		});
		initSingleFeForm({
			containerSelector: '.mvl-request-car-price-form',
			action: 'mvl-request-car-price-form',
			formSlug: 'request_car_price',
			nonceKey: 'stm_car_price_nonce',
		});
		initSingleFeForm({
			containerSelector: '.mvl-contact-dealer-form',
			action: 'mvl-contact-dealer-form',
			formSlug: 'contact_dealer',
			nonceKey: 'stm_security_nonce',
		});
	});

	const uploadSettings = window.mvlFormsSettings || {};
	const uploadMessages = uploadSettings.errors || {};
	const uploadLabels = uploadSettings.labels || {};
	const uiMessages = uploadSettings.messages || {};
	const fillRequiredText = uiMessages.required || 'Fill Required fields';
	const privacyMessage = uiMessages.privacy || 'Privicy policy';
	const emptyFormMessage = uiMessages.empty || fillRequiredText;

	function initStepsNavigation() {
		const $form = $('.mvl-sell-your-car-form, .mvl-trade-in-form');
		
		if (!$form.length) {
			return;
		}

		$form.on('click', '.mvl-step-next', function(e) {
			const $button = $(this);
			const $currentStep = $button.closest('.mvl-form-step');
			const currentStepIndex = parseInt($currentStep.data('step'), 10);
			const $rootForm = $button.closest('form.mvl-form');
			if ($rootForm.length && !validateStep($rootForm, currentStepIndex)) {
				e.preventDefault();
				return;
			}
			
			if ($button.attr('type') !== 'submit') {
				e.preventDefault();
				goToStep(currentStepIndex + 1);
			}
		});

		$form.on('click', '.mvl-step-back', function(e) {
			e.preventDefault();
			const $currentStep = $(this).closest('.mvl-form-step');
			const currentStepIndex = parseInt($currentStep.data('step'), 10);
			goToStep(currentStepIndex - 1);
		});

		$form.on('click', '.mvl-forms-editor-steps-wizard-step', function(e) {
			e.preventDefault();
			const stepIndex = parseInt($(this).data('step'), 10);
			const $rootForm = $(this).closest('form.mvl-form');
			if ($rootForm.length) {
				const $active = $rootForm.find('.mvl-form-step.active');
				const activeIndex = parseInt($active.data('step'), 10) || 0;
				if (stepIndex > activeIndex && !validateStep($rootForm, activeIndex)) {
					return;
				}
			}
			goToStep(stepIndex);
		});
	}

	function goToStep(stepIndex) {
		const $form = $('.mvl-sell-your-car-form, .mvl-trade-in-form');
		const $steps = $form.find('.mvl-form-step');
		const $wizardSteps = $form.find('.mvl-forms-editor-steps-wizard-step');
		const $activeStep = $steps.filter('.active');
		const $targetStep = $steps.filter('[data-step="' + stepIndex + '"]');

		$wizardSteps.each(function() {
			const $wizardStep = $(this);
			const currentStep = parseInt($wizardStep.data('step'), 10);
			const $inner = $wizardStep.find('.mvl-forms-editor-steps-wizard-step-inner');
			if (currentStep < stepIndex) {
				$inner.addClass('filled');
			} else if (currentStep === stepIndex) {
				$inner.addClass('filled');
			} else {
				$inner.removeClass('filled');
			}
		});

		if ($activeStep.length > 0 && $activeStep[0] !== $targetStep[0]) {
			$targetStep.addClass('active').hide();
			
			$activeStep.slideUp(400, function() {
				$activeStep.removeClass('active');
			});
			
			$targetStep.slideDown(400);
		} else if (!$targetStep.hasClass('active')) {
			$steps.removeClass('active');
			$targetStep.addClass('active');
		}

	}

	function getWrapper($form) {
		const $wrapper = $form.closest('.mvl-modal-form');
		return $wrapper.length ? $wrapper : $(document);
	}

	function getFormContext($container) {
		let $wrapper = $container.closest('.mvl-modal-form');
		if (!$wrapper.length) {
			$wrapper = $container.closest('.mvl-fe-form-container');
		}
		const $loader = $wrapper.length ? $wrapper.find('.stm-sell-a-car-loader') : $container.find('.stm-sell-a-car-loader');
		const $successBox = $wrapper.length ? $wrapper.find('.mvl-form-success, .wpcf7-mail-sent-ok').first() : $container.find('.mvl-form-success').first();
		const $errorBoxes = $wrapper.length ? $wrapper.find('.mvl-form-error, .wpcf7-validation-errors') : $container.find('.mvl-form-error, .wpcf7-validation-errors');
		const $errorBox = $errorBoxes.length ? $errorBoxes.first() : $([]);
		const $body = $container;
		return { $wrapper, $loader, $successBox, $errorBox, $body };
	}

	function requiredSelector() {
	return '.mvl-required, [required], [aria-required="true"], [data-required="true"], [data-need]';
	}

	function getRequiredSpan($field) {
		const $span = $field.closest('.mvl-form-field').find('span.required');
		return $span.length ? $span : $([]);
	}

function markRequiredError($field) {
	const $span = getRequiredSpan($field);
	if ($span.length) {
		$span.addClass('mvl-form-field-error');
	}
	$field.addClass('mvl-form-field-error');
	const $wrap = $field.closest('.mvl-required');
	if ($wrap.length) {
		$wrap.addClass('mvl-form-field-error');
	} else {
		$field.addClass('mvl-form-field-error');
	}
	
	if ($field.is('select') && $field.hasClass('select2-hidden-accessible')) {
		const $select2Container = $field.next('.select2-container');
		if ($select2Container.length) {
			$select2Container.closest('.mvl-form-field').addClass('mvl-form-field-error');
		}
	}
}

function clearRequiredError($field) {
	const $span = getRequiredSpan($field);
	if ($span.length) {
		$span.removeClass('mvl-form-field-error');
	}
	$field.removeClass('mvl-form-field-error');
	const $wrap = $field.closest('.mvl-required');
	if ($wrap.length) {
		$wrap.removeClass('mvl-form-field-error');
	} else {
		$field.removeClass('mvl-form-field-error');
	}
	
	if ($field.is('select') && $field.hasClass('select2-hidden-accessible')) {
		const $select2Container = $field.next('.select2-container');
		if ($select2Container.length) {
			$select2Container.closest('.mvl-form-field').removeClass('mvl-form-field-error');
		}
	}
}

	function getRequiredErrorBox($wrapper) {
		return $wrapper.find('.mvl-form-error').first();
	}

	function isControl($el) {
		const tag = ($el.prop('tagName') || '').toLowerCase();
		return tag === 'input' || tag === 'textarea' || tag === 'select';
	}

	function escapeName(name) {
		return name ? name.replace(/([.*+?^${}()|[\]\\])/g, '\\$1') : '';
	}

	function isValidPhone(phone) {
		if (!phone || typeof phone !== 'string') {
			return false;
		}
		const trimmed = phone.trim();
		if (!trimmed.length) {
			return false;
		}
		return /^[\d\+\-\.\(\)\s]{7,}$/.test(trimmed);
	}

	function validateTelFields($form, $errorBox) {
		const settings = window.mvlFormsSettings || {};
		const invalidPhoneMsg = (settings.errors && settings.errors.invalidPhone) || '';
		
		let hasErrors = false;
		const $telFields = $form.find('input[type="tel"]');
		
		$telFields.each(function() {
			const $field = $(this);
			const value = ($field.val() || '').toString().trim();
			
			if ($field.is(':hidden')) {
				return;
			}
			
			if (value.length > 0 && !isValidPhone(value)) {
				hasErrors = true;
				markRequiredError($field);
			}
		});
		
		if (hasErrors && $errorBox.length && invalidPhoneMsg) {
			$errorBox.removeClass('hidden').html(invalidPhoneMsg);
		}
		
		return !hasErrors;
	}

	function validateStep($form, stepIndex) {
		let hasErrors = false;
		const $step = $form.find('.mvl-form-step[data-step="' + stepIndex + '"]');
		const $wrapper = getWrapper($form);
		const $errorBox = getRequiredErrorBox($wrapper);

		$errorBox.addClass('hidden').html('');
		$step.find('.required.mvl-form-field-error').removeClass('mvl-form-field-error');
	$step.find('.mvl-required.mvl-form-field-error').removeClass('mvl-form-field-error');

		$step.find(requiredSelector()).each(function() {
			const $item = $(this);
			let $controls = isControl($item) ? $item : $item.find('input, textarea, select');

			if (!$controls.length) {
				return;
			}

			$controls.each(function() {
				const $field = $(this);
				if ($field.is(':hidden') || $field.attr('type') === 'hidden') {
					return;
				}

				if ($field.is(':checkbox') || $field.is(':radio')) {
					const name = $field.attr('name');
					const escName = escapeName(name);
					const $group = escName ? $step.find('[name="' + escName + '"]') : $field;
					if (!$group.filter(':checked').length) {
						hasErrors = true;
						markRequiredError($field);
					}
					return;
				}

				const val = ($field.val() || '').toString().trim();
				if (!val.length) {
					hasErrors = true;
					markRequiredError($field);
				}
			});
		});

		if (hasErrors) {
			const settings = window.mvlFormsSettings || {};
			const errorMessage = (settings.errors && settings.errors.fillRequiredFields) || '';
			$errorBox.removeClass('hidden').html(errorMessage);
		}

		return !hasErrors;
	}

	function validateWholeForm($form) {
		let hasErrors = false;
		const $wrapper = getWrapper($form);
		const $errorBox = getRequiredErrorBox($wrapper);
		const requiredNodes = $form.find(requiredSelector());
		$errorBox.addClass('hidden').html('');
		$form.find('.required.mvl-form-field-error').removeClass('mvl-form-field-error');
	$form.find('.mvl-required.mvl-form-field-error').removeClass('mvl-form-field-error');

		$form.find(requiredSelector()).each(function() {
			const $item = $(this);
			let $controls = isControl($item) ? $item : $item.find('input, textarea, select');

			if (!$controls.length) {
				return;
			}

			$controls.each(function() {
				const $field = $(this);

				if ($field.is(':hidden') || $field.attr('type') === 'hidden') {
					return;
				}

				if ($field.is(':checkbox') || $field.is(':radio')) {
					const name = $field.attr('name');
					const escName = escapeName(name);
					const $group = escName ? $form.find('[name="' + escName + '"]') : $field;
					if (!$group.filter(':checked').length) {
						hasErrors = true;
						markRequiredError($field);
					}
					return;
				}

				const val = ($field.val() || '').toString().trim();
				if (!val.length) {
					hasErrors = true;
					markRequiredError($field);
				}
			});
		});

		if (hasErrors) {
			const settings = window.mvlFormsSettings || {};
			const errorMessage = (settings.errors && settings.errors.fillRequiredFields) || '';
			$errorBox.removeClass('hidden').html(errorMessage);
		}

		return !hasErrors;
	}

	function bindClearErrors($form) {
		const $wrapper = getWrapper($form);
		$form.on('input change', 'input, textarea, select', function() {
		clearRequiredError($(this));
			getRequiredErrorBox($wrapper).addClass('hidden').html('');
		});
	}

	function initValidation() {
		const $forms = $('.mvl-sell-your-car-form form.mvl-form, .mvl-trade-in-form form.mvl-form');
		if (!$forms.length) {
			return;
		}

		$forms.each(function() {
			const $form = $(this);
			bindClearErrors($form);
		});

	document.addEventListener(
		'invalid',
		function(event) {
			const target = event.target;
			if (!target || !target.closest || !target.closest('form.mvl-form')) {
				return;
			}
			const $field = $(target);
			markRequiredError($field);
			const $form = $field.closest('form.mvl-form');
			const $wrapper = getWrapper($form);
			const $errorBox = getRequiredErrorBox($wrapper);
			const settings = window.mvlFormsSettings || {};
			const errorMessage = (settings.errors && settings.errors.fillRequiredFields) || '';
			$errorBox.removeClass('hidden').html(errorMessage);
		},
		true
	);

		$forms.on('submit', function(e) {
			const $form = $(this);
			if (!validateWholeForm($form)) {
				e.preventDefault();
			}
		});
	}

	function initFileUploads() {
		const $containers = $('.mvl-file-upload');

		if (!$containers.length) {
			return;
		}

		$containers.each(function() {
			const $container = $(this);
			const $input = $container.find('.mvl-file-upload-input');
			const $dropzone = $container.find('.mvl-file-upload-dropzone');
			const $error = $container.find('.mvl-file-upload-error');
			const $list = $container.find('.mvl-file-upload-files');
			const $status = $container.find('.mvl-file-upload-status');
			let currentFiles = [];

			if (!$input.length) {
				return;
			}

			const maxSizeMb = parseFloat($container.data('maxSize')) || 0;
			const maxSizeBytes = maxSizeMb ? maxSizeMb * 1024 * 1024 : 0;
			const acceptedRules = parseRules(($container.data('acceptedRules') || '').toString());
			const acceptedLabels = ($container.data('acceptedLabels') || '').toString();
			const maxFiles = parseInt($container.data('maxFiles'), 10) || 0;
			const allowMultiple = String($container.data('allowMultiple')) === 'true';
			const removeLabelTemplate = uploadLabels.removeFile || 'Remove %s';
			
			const savedFilesAttr = $container.attr('data-saved-files');
			if (savedFilesAttr) {
				try {
					const savedFilesData = JSON.parse(savedFilesAttr);
					if (savedFilesData && Array.isArray(savedFilesData) && savedFilesData.length > 0) {
						savedFilesData.forEach(function(fileData) {
							if (fileData && fileData.url && fileData.name) {
								const fileObj = {
									name: fileData.name,
									size: fileData.size || 0,
									url: fileData.url,
									isSaved: true
								};
								currentFiles.push(fileObj);
							}
						});
						
						if (currentFiles.length > 0) {
							updateFilesList(currentFiles);
							syncInputFiles();
						}
					}
				} catch (e) {
					console.warn('Failed to parse saved files data:', e);
				}
			}
			
			if (currentFiles.length === 0) {
				clearFilesState();
			}

			$container.on('click', '.mvl-file-upload-remove', function(e) {
				e.preventDefault();
				const index = parseInt($(this).data('index'), 10);
				if (Number.isNaN(index) || index < 0 || index >= currentFiles.length) {
					return;
				}

				currentFiles.splice(index, 1);
				syncInputFiles();
				if (!currentFiles.length) {
					clearFilesState();
					return;
				}

				updateFilesList(currentFiles);
			});

			$input.on('change', function(event) {
				handleFiles(Array.from(event.target.files || []));
			});

			if ($dropzone.length) {
				$dropzone.on('dragenter dragover', function(event) {
					event.preventDefault();
					event.stopPropagation();
					$dropzone.addClass('is-dragover');
				});

				$dropzone.on('dragleave', function(event) {
					event.preventDefault();
					event.stopPropagation();
					$dropzone.removeClass('is-dragover');
				});

				$dropzone.on('drop', function(event) {
					event.preventDefault();
					event.stopPropagation();
					$dropzone.removeClass('is-dragover');

					const dt = event.originalEvent && event.originalEvent.dataTransfer ? event.originalEvent.dataTransfer : null;
					if (!dt || !dt.files || !dt.files.length) {
						return;
					}

					const droppedFiles = Array.from(dt.files);
					if (!allowMultiple && droppedFiles.length > 1) {
						droppedFiles.splice(1);
					}

					setInputFiles($input[0], droppedFiles);
					handleFiles(Array.from($input[0].files || []));
				});
			}

			function handleFiles(files) {
				console.log('handleFiles', files);
				clearError();

				if (!files.length) {
					if (!currentFiles.length) {
						clearFilesState();
					}
					return;
				}

				const incomingFiles = files.slice();

				if (!allowMultiple && incomingFiles.length > 1) {
					return setError(getMessage('singleFile'));
				}

				let combinedFiles;
				if (allowMultiple) {
					combinedFiles = currentFiles.concat(incomingFiles);
					if (maxFiles && combinedFiles.length > maxFiles) {
						return setError(getMessage('maxFiles', [maxFiles]));
					}
				} else {
					combinedFiles = [ incomingFiles[0] ];
				}

				const errors = [];

				combinedFiles.forEach(function(file) {
					if (maxSizeBytes && file.size > maxSizeBytes) {
						errors.push(getMessage('maxSize', [file.name, maxSizeMb]));
					}

					if (!isFileAllowed(file, acceptedRules)) {
						const acceptedText = acceptedLabels || acceptedRules.join(', ');
						errors.push(getMessage('invalidType', [file.name, acceptedText || '*']));
					}
				});

				if (errors.length) {
					return setError(errors.join(' '));
				}

				currentFiles = combinedFiles;
				syncInputFiles();
				updateFilesList(currentFiles);
			}

			function clearError() {
				if ($error.length) {
					$error.text('');
				}
				if ($dropzone.length) {
					$dropzone.removeClass('has-error');
				}
				updateStatusVisibility();
			}

			function setError(message, options) {
				if ($error.length) {
					$error.text(message || '');
				}
				if ($dropzone.length) {
					$dropzone.addClass('has-error');
				}
				const opts = options || {};
				if (opts.clearAll) {
					clearFilesState();
				} else {
					resetInput();
					updateStatusVisibility();
				}
				return false;
			}

			function clearFilesState() {
				currentFiles = [];
				syncInputFiles();
				resetFilesList();
			}

			function resetInput() {
				if ($input && $input.length) {
					$input.val('');
				}
			}

			function resetFilesList() {
				if ($list.length) {
					$list.removeClass('has-files').empty();
				}
				updateStatusVisibility();
			}

			function updateFilesList(files) {
				if (!$list.length) {
					return;
				}

				if (!files.length) {
					resetFilesList();
					return;
				}

				$list.addClass('has-files').empty();

				files.forEach(function(file, index) {
					const removeLabel = getRemoveLabel(removeLabelTemplate, file.name);
					$list.append(
						'<li>' +
							'<span class="mvl-file-upload-file-name">' + escapeHtml(file.name) + '</span>' +
							'<span class="mvl-file-upload-file-size">' + formatFileSize(file.size) + '</span>' +
							'<button type="button" class="mvl-file-upload-remove" data-index="' + index + '" aria-label="' + escapeHtml(removeLabel) + '"><span aria-hidden="true">&times;</span></button>' +
						'</li>'
					);
				});

				updateStatusVisibility();
			}

			function updateStatusVisibility() {
				if (!$status.length) {
					return;
				}

				const hasError = $error.length && $error.text().trim().length > 0;
				const hasFiles = $list.length && $list.hasClass('has-files');

				$status.toggleClass('is-visible', hasError || hasFiles);
			}

			function syncInputFiles() {
				const realFiles = currentFiles.filter(function(file) {
					return file instanceof File;
				});
				setInputFiles($input[0], realFiles);
				
				const savedFiles = currentFiles.filter(function(file) {
					return file.isSaved && file.url;
				});
				
				const inputName = $input.attr('name') || '';
				const baseName = inputName.replace('[]', '');
				const hiddenFieldName = baseName + '_saved_files';
				let $hiddenField = $container.find('input[name="' + hiddenFieldName + '"]');
				
				if (savedFiles.length > 0) {
					const savedFilesData = savedFiles.map(function(file) {
						return {
							url: file.url,
							name: file.name,
							size: file.size || 0
						};
					});
					
					const jsonValue = JSON.stringify(savedFilesData);
					
					if ($hiddenField.length) {
						$hiddenField.val(jsonValue);
					} else {
						$container.append($('<input>', {
							type: 'hidden',
							name: hiddenFieldName,
							value: jsonValue
						}));
					}
				} else {
					if ($hiddenField.length) {
						$hiddenField.remove();
					}
				}
			}
		});
	}

	function releaseUniformForModalForms() {
		if (typeof $.uniform !== 'object' || typeof $.uniform.restore !== 'function') {
			return;
		}

		const $modalForms = $('.mvl-modal-form');

		if (!$modalForms.length) {
			return;
		}

		$modalForms.each(function() {
			const $inputs = $(this).find(':checkbox, :radio');

			if (!$inputs.length) {
				return;
			}

			$inputs.each(function() {
				try {
					$.uniform.restore(this);
				} catch (error) {
				}
			});
		});
	}

	function initDateTimePickers() {
		if (typeof $.datetimepicker !== 'object') {
			return;
		}

		$('.stm-date-timepicker').each(function() {
			const $input = $(this);
			const $container = $input.closest('.stm-datepicker-input-icon');
			
			const pastDates = $container.data('past-dates');
			const mode = $container.data('mode') || 'date';
			let excludedWeekdays = [];
			
			// Get excluded weekdays from data attribute
			// Try both data() and attr() methods for compatibility
			const excludedWeekdaysAttr = $container.attr('data-excluded-weekdays');
			if (excludedWeekdaysAttr) {
				try {
					const parsed = JSON.parse(excludedWeekdaysAttr);
					if (Array.isArray(parsed)) {
						excludedWeekdays = parsed.map(function(day) {
							const dayNum = parseInt(day, 10);
							// Ensure valid day of week (0-6: Sunday-Saturday)
							return (!isNaN(dayNum) && dayNum >= 0 && dayNum <= 6) ? dayNum : null;
						}).filter(function(day) {
							return day !== null;
						});
					}
				} catch (e) {
					// If JSON.parse fails, try jQuery data() which auto-parses
					const dataValue = $container.data('excluded-weekdays');
					if (Array.isArray(dataValue)) {
						excludedWeekdays = dataValue.map(function(day) {
							const dayNum = parseInt(day, 10);
							return (!isNaN(dayNum) && dayNum >= 0 && dayNum <= 6) ? dayNum : null;
						}).filter(function(day) {
							return day !== null;
						});
					}
				}
			}
			
			const options = {
				lang: typeof stm_lang_code !== 'undefined' ? stm_lang_code : 'en',
				format: 'd/m/Y H:i',
				closeOnDateSelect: false,
			};
			
			if (mode === 'date') {
				options.timepicker = false;
				options.format = 'd/m/Y';
				options.closeOnDateSelect = true;
			} else if (mode === 'time') {
				options.datepicker = false;
				options.timepicker = true;
				options.format = 'H:i';
			} else if (mode === 'datetime' || mode === 'datetime-local') {
				options.datepicker = true;
				options.timepicker = true;
				options.format = 'd/m/Y H:i';
			}
			
			if (pastDates === 'true' || pastDates === true) {
				options.minDate = 0;
			}
			
			// Exclude selected weekdays (holidays)
			// XDSoft datetimepicker uses disabledWeekDays array option
			if (excludedWeekdays.length > 0 && (mode === 'date' || mode === 'datetime' || mode === 'datetime-local')) {
				options.disabledWeekDays = excludedWeekdays;
			}
			
			// Get working hours range from data attributes (only times within this range will be available)
			const workingHoursStartAttr = $container.attr('data-working-hours-start');
			const workingHoursEndAttr = $container.attr('data-working-hours-end');
			let workingHoursStart = null;
			let workingHoursEnd = null;
			
			if (workingHoursStartAttr && workingHoursEndAttr) {
				// Validate time format HH:mm
				const timeFormatRegex = /^([01]?[0-9]|2[0-3]):[0-5][0-9]$/;
				if (timeFormatRegex.test(workingHoursStartAttr) && timeFormatRegex.test(workingHoursEndAttr)) {
					workingHoursStart = workingHoursStartAttr;
					workingHoursEnd = workingHoursEndAttr;
				}
			}
			
			// Set working hours (only times within this range will be available)
			if (workingHoursStart && workingHoursEnd && (mode === 'time' || mode === 'datetime' || mode === 'datetime-local')) {
				// Parse start and end times
				const startParts = workingHoursStart.split(':');
				const endParts = workingHoursEnd.split(':');
				const startHour = parseInt(startParts[0], 10);
				const startMin = parseInt(startParts[1], 10);
				const endHour = parseInt(endParts[0], 10);
				const endMin = parseInt(endParts[1], 10);
				
				// Validate parsed values
				if (!isNaN(startHour) && !isNaN(startMin) && !isNaN(endHour) && !isNaN(endMin)) {
					// Convert to minutes for comparison
					const startMinutes = startHour * 60 + startMin;
					const endMinutes = endHour * 60 + endMin;
					
					// Generate array of allowed times with 30-minute intervals
					const allowedTimes = [];
					let currentMinutes = startMinutes;
					
					// Generate times until we reach or exceed end time
					while (currentMinutes <= endMinutes) {
						const hours = Math.floor(currentMinutes / 60);
						const minutes = currentMinutes % 60;
						// Format as HH:mm (e.g., "10:00", "10:30")
						const timeString = (hours < 10 ? '0' : '') + hours + ':' + (minutes < 10 ? '0' : '') + minutes;
						allowedTimes.push(timeString);
						
						// Increment by 30 minutes
						currentMinutes += 30;
						
						// Safety check to prevent infinite loop
						if (currentMinutes > 1440) { // 24 hours in minutes
							break;
						}
					}
					
					// Use allowTimes option to restrict available times
					// This will show ONLY the times in the array (not exclude them)
					if (allowedTimes.length > 0) {
						options.allowTimes = allowedTimes;
						// Also set step to match our interval (30 minutes)
						options.step = 30;
					}
				}
			}
			
			$input.datetimepicker(options);
		});
	}

	function initSelect2Dropdowns(container) {
		if (typeof $.fn.select2 === 'undefined') {
			console.warn('Select2 library is not loaded');
			return;
		}

		const $container = container ? $(container) : $(document);
		// Extended selector to catch all select elements in forms
		const selector = '.mvl-form-field select.form-control, .mvl-form select.form-control, ' +
			'.mvl-fe-form-container select.form-control, .mvl-fe-form select.form-control, ' +
			'.mvl-modal-form select.form-control';
		
		$container.find(selector).addBack(selector).each(function() {
			const $select = $(this);
			
			// Skip if already initialized
			if ($select.hasClass('select2-hidden-accessible') || $select.data('select2')) {
				return;
			}

			// Find the appropriate parent for dropdown
			const $form = $select.closest('form');
			const $modal = $select.closest('.mvl-modal-form');
			const $feContainer = $select.closest('.mvl-fe-form-container');
			const dropdownParent = $modal.length ? $modal : 
				($feContainer.length ? $feContainer : 
				($form.length ? $form : $('body')));

			try {
				$select.select2({
					width: '100%',
					dropdownParent: dropdownParent,
					minimumResultsForSearch: Infinity,
					dropdownCssClass: 'mvl-forms-editor-select2-dropdown',
					language: {
						noResults: function() {
							return typeof noFoundSelect2 !== 'undefined' ? noFoundSelect2 : 'No results found';
						}
					}
				});

				$select.off('change.select2-init').on('change.select2-init', function() {
					const $field = $(this);
					clearRequiredError($field);
					const $wrapper = $field.closest('.mvl-form');
					if ($wrapper.length) {
						getRequiredErrorBox(getWrapper($wrapper)).addClass('hidden').html('');
					}
				});
			} catch (e) {
				console.warn('Error initializing Select2:', e);
			}
		});
	}

	// Reinitialize select2 when modal is opened (Bootstrap modal)
	$(document).on('shown.bs.modal', '.mvl-modal-form', function() {
		initSelect2Dropdowns(this);
	});

	// Reinitialize select2 for dynamically added forms using MutationObserver
	if (typeof MutationObserver !== 'undefined') {
		let initTimeout = null;
		const observer = new MutationObserver(function(mutations) {
			let shouldInit = false;
			mutations.forEach(function(mutation) {
				if (mutation.addedNodes.length) {
					Array.prototype.forEach.call(mutation.addedNodes, function(node) {
						if (node.nodeType === 1) {
							const $node = $(node);
							if ($node.is('.mvl-modal-form, .mvl-form, .mvl-fe-form-container') || 
							    $node.find('.mvl-modal-form, .mvl-form, .mvl-fe-form-container').length ||
							    $node.find('select.form-control').length) {
								shouldInit = true;
							}
						}
					});
				}
			});
			
			if (shouldInit) {
				// Debounce initialization to avoid multiple calls
				clearTimeout(initTimeout);
				initTimeout = setTimeout(function() {
					initSelect2Dropdowns();
				}, 150);
			}
		});

		observer.observe(document.body, {
			childList: true,
			subtree: true
		});
	}

	// Also listen for custom events that might be triggered when forms are loaded
	$(document).on('mvl:form:loaded mvl:modal:opened', function(e) {
		if (e.target) {
			initSelect2Dropdowns(e.target);
		}
	});

	function parseRules(rulesString) {
		if (!rulesString) {
			return [];
		}

		return rulesString.split(',').map(function(rule) {
			return rule.trim();
		}).filter(function(rule) {
			return rule.length;
		});
	}

	function isFileAllowed(file, rules) {
		if (!rules.length) {
			return true;
		}

		const fileType = (file.type || '').toLowerCase();
		const fileName = (file.name || '').toLowerCase();
		const dotIndex = fileName.lastIndexOf('.');
		const fileExtension = dotIndex !== -1 ? fileName.substring(dotIndex).toLowerCase() : '';

		return rules.some(function(rule) {
			const normalized = rule.toLowerCase();

			if (normalized === '*/*') {
				return true;
			}

			if (normalized.indexOf('/*') === normalized.length - 2) {
				const baseType = normalized.substring(0, normalized.length - 2);
				if (fileType && fileType.indexOf(baseType + '/') === 0) {
					return true;
				}
				const extensionMap = {
					'image': ['.jpg', '.jpeg', '.png', '.gif', '.bmp', '.webp', '.svg'],
					'video': ['.mp4', '.avi', '.mov', '.wmv', '.flv', '.webm', '.mkv'],
					'document': ['.pdf', '.doc', '.docx', '.xls', '.xlsx', '.ppt', '.pptx', '.txt'],
				};
				if (extensionMap[baseType] && fileExtension && extensionMap[baseType].indexOf(fileExtension) !== -1) {
					return true;
				}
				return false;
			}

			if (normalized.indexOf('.') === 0) {
				return fileExtension === normalized;
			}

			return fileType === normalized;
		});
	}

	function setInputFiles(input, files) {
		if (!input) {
			return;
		}

		if (!files || !files.length) {
			input.value = '';
			return;
		}

		if (typeof DataTransfer !== 'undefined') {
			const dataTransfer = new DataTransfer();
			files.forEach(function(file) {
				if (file instanceof File) {
					dataTransfer.items.add(file);
				}
			});
			input.files = dataTransfer.files;
		}
	}

	function escapeHtml(str) {
		return (str || '').replace(/[&<>"']/g, function(char) {
			const map = {
				'&': '&amp;',
				'<': '&lt;',
				'>': '&gt;',
				'"': '&quot;',
				"'": '&#039;'
			};
			return map[char] || char;
		});
	}

	function formatFileSize(bytes) {
		if (!bytes && bytes !== 0) {
			return '';
		}

		const kb = 1024;
		const mb = kb * 1024;

		if (bytes >= mb) {
			return (bytes / mb).toFixed(2) + ' ' + (uploadSettings.bytesLabel && uploadSettings.bytesLabel.mb ? uploadSettings.bytesLabel.mb : 'MB');
		}

		return (bytes / kb).toFixed(1) + ' ' + (uploadSettings.bytesLabel && uploadSettings.bytesLabel.kb ? uploadSettings.bytesLabel.kb : 'KB');
	}

	function getMessage(key, replacements) {
		const template = uploadMessages[key];

		if (!template) {
			return '';
		}

		const values = Array.isArray(replacements) ? replacements.slice() : [];

		return template.replace(/%((\d+)\$)?s/g, function(match, position, index) {
			if (position && index) {
				const idx = parseInt(index, 10) - 1;
				return typeof values[idx] !== 'undefined' ? values[idx] : '';
			}

			return values.length ? values.shift() : '';
		});
	}

	function getRemoveLabel(template, fileName) {
		if (!template) {
			return 'Remove';
		}

		return template.replace('%s', fileName || '');
	}

	function initAjaxSubmit() {
		const $forms = $('.mvl-sell-your-car-form form.mvl-form, .mvl-trade-in-form form.mvl-form');
		if (!$forms.length) {
			return;
		}

		$forms.on('submit', function(e) {
			e.preventDefault();

			const $form = $(this);
			const $container = $form.closest('.mvl-sell-your-car-form, .mvl-trade-in-form');

			if (!validateWholeForm($form)) {
				return;
			}

			const formData = new FormData(this);
			const nonce = $form.find('input[name="trade_in_wpnonce"]').val();
			const formType =
				$form.find('input[name="form_type"]').val() ||
				($container.hasClass('mvl-sell-your-car-form') ? 'sell_your_car' : 'trade_in');
			const formSlug =
				$form.find('input[name="form_slug"]').val() ||
				($container.data('form-slug') ? $container.data('form-slug') : formType);

			if (!formData.has('action')) {
				formData.append('action', 'stm_trade_in_form');
			}
			if (!formData.has('trade_in_wpnonce') && nonce) {
				formData.append('trade_in_wpnonce', nonce);
			}
			if (!formData.has('form_type')) {
				formData.append('form_type', formType);
			}
			if (!formData.has('form_slug')) {
				formData.append('form_slug', formSlug);
			}

			let ajaxUrl = '';
			if (uploadSettings.ajax && uploadSettings.ajax.url) {
				ajaxUrl = uploadSettings.ajax.url;
			} else if (typeof ajaxurl !== 'undefined' && ajaxurl) {
				ajaxUrl = ajaxurl;
			} else {
				const origin = window.location.origin || '';
				ajaxUrl = origin ? origin + '/wp-admin/admin-ajax.php' : '/wp-admin/admin-ajax.php';
			}

			let $wrapper = $container.closest('.mvl-modal-form');
			if (!$wrapper.length) {
				$wrapper = $container.closest('.mvl-fe-form-container');
			}
			const $loader = $wrapper.length ? $wrapper.find('.stm-sell-a-car-loader') : $container.find('.stm-sell-a-car-loader');
			const $body = $container;
			const $successBox = $wrapper.length ? $wrapper.find('.mvl-form-success, .wpcf7-mail-sent-ok').first() : $container.find('.mvl-form-success').first();
			const $errorBoxes = $wrapper.length ? $wrapper.find('.mvl-form-error, .wpcf7-validation-errors') : $container.find('.mvl-form-error, .wpcf7-validation-errors');
			const $errorRequired = $errorBoxes.length ? $errorBoxes.first() : $([]);
			const $errorBox = $errorBoxes.length > 1 ? $errorBoxes.last() : $errorRequired;

			if (!validateTelFields($form, $errorBox)) {
				if ($body.length) {
					$body.removeClass('hidden');
				}
				return;
			}

			if ($successBox.length) {
				$successBox.addClass('hidden').html('');
			}
			if ($errorBox.length) {
				$errorBox.addClass('hidden').html('');
			}
			if ($errorRequired.length) {
				$errorRequired.addClass('hidden').html('');
			}
			if ($body.length) {
				$body.addClass('hidden');
			}
			if ($loader.length) {
				$loader.addClass('active');
			}

			$.ajax({
				url: ajaxUrl,
				type: 'POST',
				data: formData,
				processData: false,
				contentType: false,
				dataType: 'json',
				success: function(response) {
					const isError = response && response.success === false;
					const message = response && response.message ? response.message : '';
					
					const settings = window.mvlFormsSettings || {};
					const errorFallback = (settings.errors && settings.errors.fillRequiredFields) || '';
					const successFallback = (settings.success && settings.success.mailSent) || '';

					if (isError) {
						if ($successBox.length) {
							$successBox.addClass('hidden').html('');
						}
						if ($errorBox.length) {
							const errorMessage = message || errorFallback;
							$errorBox.removeClass('hidden').html(errorMessage);
						}
						if ($body.length) {
							$body.removeClass('hidden');
						}
					} else {
						if ($errorBox.length) {
							$errorBox.addClass('hidden').html('');
						}
						if ($successBox.length) {
							const successMessage = message || successFallback;
							$successBox.removeClass('hidden').html(successMessage);
						}
					}
				},
				error: function(jqXHR, textStatus, errorThrown) {
					const settings = window.mvlFormsSettings || {};
					const errorFallback = (settings.errors && settings.errors.fillRequiredFields) || '';
					
					if ($successBox.length) {
						$successBox.addClass('hidden').html('');
					}
					if ($errorBox.length) {
						$errorBox.removeClass('hidden').html(errorFallback);
					}
					if ($body.length) {
						$body.removeClass('hidden');
					}
				},
				complete: function() {
					if ($loader.length) {
						$loader.removeClass('active');
					}
				},
			});
		});
	}

	function initSingleFeForm(options) {
		const { containerSelector, action, formSlug, nonceKey } = options;
		const $containers = $(containerSelector);
		if (!$containers.length) {
			return;
		}

		const eventNs = '.mvlSingleForm_' + formSlug;
		const formSelector = containerSelector + ' form.mvl-form, ' + containerSelector + '.mvl-form';
		$(document)
			.off('submit' + eventNs)
			.on('submit' + eventNs, formSelector, function(e) {
				e.preventDefault();
				const $form = $(this);
				let $container = $form.closest(containerSelector);
				if ($container.length && ($container[0] === $form[0] || $container.is('form'))) {
					$container = $form.parent();
				}
				if (!$container.length) {
					$container = $form;
				}

				const $wrapper = $form.closest('.mvl-modal-form');
				const { $loader, $successBox, $errorBox, $body } = getFormContext($container);
				const isModalForm = $wrapper.length > 0;

				const formData = new FormData(this);
				if (!formData.has('action')) {
					formData.append('action', action);
				}
				if (nonceKey && typeof window[nonceKey] !== 'undefined' && !formData.has('security')) {
					formData.append('security', window[nonceKey]);
				}
				if (!formData.has('form_slug')) {
					formData.append('form_slug', formSlug);
				}

				let ajaxUrl = '';
				if (uploadSettings.ajax && uploadSettings.ajax.url) {
					ajaxUrl = uploadSettings.ajax.url;
				} else if (typeof ajaxurl !== 'undefined' && ajaxurl) {
					ajaxUrl = ajaxurl;
				} else {
					const origin = window.location.origin || '';
					ajaxUrl = origin ? origin + '/wp-admin/admin-ajax.php' : '/wp-admin/admin-ajax.php';
				}

				if ($successBox.length) {
					$successBox.addClass('hidden').html('');
				}
				if ($errorBox.length) {
					$errorBox.addClass('hidden').html('');
				}

				if (!validateWholeForm($form)) {
					if (isModalForm && $body.length) {
						$body.removeClass('hidden');
					}
					return;
				}

				if (!validateTelFields($form, $errorBox)) {
					if (isModalForm && $body.length) {
						$body.removeClass('hidden');
					}
					return;
				}

				if (isModalForm && $body.length) {
					$body.addClass('hidden');
				}
				if ($loader.length) {
					$loader.addClass('active');
				}
				$.ajax({
					url: ajaxUrl,
					type: 'POST',
					data: formData,
					processData: false,
					contentType: false,
					dataType: 'json',
					success: function(response) {
						const isError = (response && response.success === false) || (response && response.status && response.status !== 'success');
						const message = response && (response.message || response.response) ? (response.message || response.response) : '';
						
						const settings = window.mvlFormsSettings || {};
						const errorFallback = (settings.errors && settings.errors.fillRequiredFields) || 'Error';
						const successFallback = (settings.success && settings.success.mailSent) || 'Mail successfully sent';

						if (isError) {
							if ($successBox.length) {
								$successBox.addClass('hidden').html('');
							}
							if ($errorBox.length) {
								const errorMessage = message || errorFallback;
								$errorBox.removeClass('hidden').html(errorMessage);
							}
							if (isModalForm && $body.length) {
								$body.removeClass('hidden');
							}
						} else {
							if ($errorBox.length) {
								$errorBox.addClass('hidden').html('');
							}
							if ($successBox.length) {
								const successMessage = message || successFallback;
								$successBox.removeClass('hidden').html(successMessage);
							}
						}
					},
					error: function(jqXHR, textStatus) {
						const settings = window.mvlFormsSettings || {};
						const errorFallback = (settings.errors && settings.errors.fillRequiredFields) || '';
						
						if ($successBox.length) {
							$successBox.addClass('hidden').html('');
						}
						if ($errorBox.length) {
							$errorBox.removeClass('hidden').html(errorFallback);
						}
						if (isModalForm && $body.length) {
							$body.removeClass('hidden');
						}
					},
					complete: function() {
						if ($loader.length) {
							$loader.removeClass('active');
						}
					},
				});
			});
	}

})(jQuery);
