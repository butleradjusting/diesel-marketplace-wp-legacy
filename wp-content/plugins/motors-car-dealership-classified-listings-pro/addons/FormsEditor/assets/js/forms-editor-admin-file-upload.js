(function($) {
	'use strict';

	var AdminFileUpload = {
		init: function() {
			var $form = $('#your-profile');
			if (!$form.length) {
				$form = $('form[action*="user-edit"], form[action*="profile.php"]');
			}
			if ($form.length && !$form.attr('enctype')) {
				$form.attr('enctype', 'multipart/form-data');
			}

			$('.mvl-admin-file-upload-wrapper').each(function() {
				AdminFileUpload.initField($(this));
			});

			$(document).on('change', '.mvl-admin-file-upload-input', function() {
				AdminFileUpload.handleFileSelect($(this));
			});

			$(document).on('click', '.mvl-admin-file-upload-remove', function(e) {
				e.preventDefault();
				AdminFileUpload.removeFile($(this));
			});
		},

		initField: function($wrapper) {
			var savedFilesData = $wrapper.data('saved-files');
			var $list = $wrapper.find('.mvl-admin-file-upload-list');
			var $hiddenInput = $wrapper.find('.mvl-admin-file-upload-saved-files');

			var savedFiles = (savedFilesData && Array.isArray(savedFilesData) && savedFilesData.length > 0) ? savedFilesData : [];
			
			$wrapper.data('saved-files-data', savedFiles);
			$wrapper.data('new-files-data', []);

			AdminFileUpload.updateFileList($wrapper);
		},

		updateFileList: function($wrapper) {
			var $list = $wrapper.find('.mvl-admin-file-upload-list');
			var $hiddenInput = $wrapper.find('.mvl-admin-file-upload-saved-files');
			var $savedContainer = $wrapper.find('.mvl-admin-file-upload-saved');
			var savedFiles = $wrapper.data('saved-files-data') || [];
			var newFiles = $wrapper.data('new-files-data') || [];

			$list.empty();

			var totalFiles = savedFiles.length + newFiles.length;

			if (totalFiles === 0) {
				$savedContainer.hide();
				$hiddenInput.val('');
				return;
			}

			$savedContainer.show();

			var itemIndex = 0;

			$.each(savedFiles, function(index, file) {
				var $item = $('<li>', {
					class: 'mvl-admin-file-upload-item mvl-admin-file-upload-item-saved'
				});

				var $link = $('<a>', {
					href: file.url,
					target: '_blank',
					text: file.name || AdminFileUpload.getFileNameFromUrl(file.url)
				});

				var $removeBtn = $('<button>', {
					type: 'button',
					class: 'button button-small mvl-admin-file-upload-remove',
					'data-file-type': 'saved',
					'data-file-index': index,
					text: AdminFileUpload.getRemoveText()
				});

				$item.append($link);
				$item.append($removeBtn);
				$list.append($item);
				itemIndex++;
			});

			$.each(newFiles, function(index, fileInfo) {
				var $item = $('<li>', {
					class: 'mvl-admin-file-upload-item'
				});

				var fileName = fileInfo.file.name;
				var fileSize = AdminFileUpload.formatFileSize(fileInfo.file.size);
				var fileText = fileName + ' (' + fileSize + ')';

				var $link = $('<span>', {
					text: fileText
				});

				var $removeBtn = $('<button>', {
					type: 'button',
					class: 'button button-small mvl-admin-file-upload-remove',
					'data-file-type': 'new',
					'data-file-index': index,
					text: AdminFileUpload.getRemoveText()
				});

				$item.append($link);
				$item.append($removeBtn);
				$list.append($item);
				itemIndex++;
			});

			$hiddenInput.val(JSON.stringify(savedFiles));
		},

		handleFileSelect: function($input) {
			var $wrapper = $input.closest('.mvl-admin-file-upload-wrapper');
			var files = $input[0].files;
			
			if (files.length === 0) {
				return;
			}

			var existingNewFiles = $wrapper.data('new-files-data') || [];
			
			var dt = new DataTransfer();
			
			$.each(existingNewFiles, function(index, fileInfo) {
				if (fileInfo && fileInfo.file) {
					dt.items.add(fileInfo.file);
				}
			});
			
			var newFiles = existingNewFiles.slice();
			for (var i = 0; i < files.length; i++) {
				var file = files[i];
				var isDuplicate = false;
				for (var j = 0; j < newFiles.length; j++) {
					if (newFiles[j].file.name === file.name && newFiles[j].file.size === file.size) {
						isDuplicate = true;
						break;
					}
				}
				
				if (!isDuplicate) {
					newFiles.push({
						file: file,
						id: Date.now() + '-' + i + '-' + Math.random().toString(36).substr(2, 9)
					});
					dt.items.add(file);
				}
			}

			$input[0].files = dt.files;
			
			$wrapper.data('new-files-data', newFiles);

			AdminFileUpload.updateFileList($wrapper);
		},

		removeFile: function($button) {
			if (!confirm(AdminFileUpload.getConfirmRemoveText())) {
				return;
			}

			var $wrapper = $button.closest('.mvl-admin-file-upload-wrapper');
			var fileType = $button.data('file-type');
			var fileIndex = parseInt($button.data('file-index'), 10);
			var $input = $wrapper.find('.mvl-admin-file-upload-input');

			if (fileType === 'saved') {
				var savedFiles = $wrapper.data('saved-files-data') || [];
				if (fileIndex >= 0 && fileIndex < savedFiles.length) {
					savedFiles.splice(fileIndex, 1);
					$wrapper.data('saved-files-data', savedFiles);
				}
			} else if (fileType === 'new') {
				var newFiles = $wrapper.data('new-files-data') || [];
				if (fileIndex >= 0 && fileIndex < newFiles.length) {
					newFiles.splice(fileIndex, 1);
					$wrapper.data('new-files-data', newFiles);
					
					AdminFileUpload.updateFileInput($input, newFiles);
				}
			}

			AdminFileUpload.updateFileList($wrapper);
		},

		updateFileInput: function($input, newFiles) {
			var dt = new DataTransfer();
			
			$.each(newFiles, function(index, fileInfo) {
				if (fileInfo && fileInfo.file) {
					dt.items.add(fileInfo.file);
				}
			});

			$input[0].files = dt.files;
		},

		formatFileSize: function(bytes) {
			if (bytes === 0) {
				return '0 Bytes';
			}
			var k = 1024;
			var sizes = ['Bytes', 'KB', 'MB', 'GB'];
			var i = Math.floor(Math.log(bytes) / Math.log(k));
			return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
		},

		getFileNameFromUrl: function(url) {
			if (!url) {
				return '';
			}
			var parts = url.split('/');
			return parts[parts.length - 1];
		},

		getRemoveText: function() {
			return typeof mvlAdminFileUpload !== 'undefined' && mvlAdminFileUpload.labels && mvlAdminFileUpload.labels.remove
				? mvlAdminFileUpload.labels.remove
				: 'Remove';
		},

		getConfirmRemoveText: function() {
			return typeof mvlAdminFileUpload !== 'undefined' && mvlAdminFileUpload.labels && mvlAdminFileUpload.labels.confirmRemove
				? mvlAdminFileUpload.labels.confirmRemove
				: 'Are you sure you want to remove this file?';
		}
	};

	$(document).ready(function() {
		AdminFileUpload.init();
	});

	$(document).on('mvl_admin_file_upload_init', function() {
		AdminFileUpload.init();
	});

})(jQuery);
