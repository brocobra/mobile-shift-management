/**
 * Admin JavaScript for Car Listing Plugin
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

(function($) {
	'use strict';

	/**
	 * Initialize admin functionality when document is ready
	 */
	$(document).ready(function() {
		initImageGallery();
		initFormValidation();
		initTabNavigation();
		initTooltips();
		initConfirmDialogs();
	});

	/**
	 * Initialize image gallery functionality
	 */
	function initImageGallery() {
		// Initialize sortable if jQuery UI is available
		if ($.fn.sortable) {
			$('#car-image-gallery').sortable({
				items: '.car-image-item',
				cursor: 'move',
				opacity: 0.7,
				placeholder: 'car-image-placeholder',
				update: function() {
					updateImageOrder();
				}
			});
		}

		// Image upload area click handler
		$(document).on('click', '#car-image-upload-area', function(e) {
			e.preventDefault();
			openMediaUploader();
		});

		// Remove image handler
		$(document).on('click', '.remove-image', function(e) {
			e.preventDefault();
			if (confirm(carListingAdmin.strings.confirmDelete || 'Are you sure you want to remove this image?')) {
				$(this).closest('.car-image-item').remove();
				updateImageOrder();
			}
		});

		// Drag and drop functionality
		initDragAndDrop();
	}

	/**
	 * Open WordPress media uploader
	 */
	function openMediaUploader() {
		var frame = wp.media({
			title: 'Select Car Images',
			button: {
				text: 'Add to Gallery'
			},
			multiple: true,
			library: {
				type: 'image'
			}
		});

		frame.on('select', function() {
			var selection = frame.state().get('selection');
			var gallery = $('#car-image-gallery');
			var currentCount = gallery.find('.car-image-item').length;
			var maxImages = 100;

			selection.map(function(attachment) {
				if (currentCount >= maxImages) {
					alert('Maximum of ' + maxImages + ' images allowed.');
					return;
				}

				attachment = attachment.toJSON();
				
				// Check if image already exists
				if (gallery.find('[data-id="' + attachment.id + '"]').length > 0) {
					return;
				}

				// Use appropriate image size
				var imageUrl = attachment.sizes && attachment.sizes['car-admin-thumb'] ? 
							  attachment.sizes['car-admin-thumb'].url :
							  (attachment.sizes && attachment.sizes.medium ? 
							  attachment.sizes.medium.url : 
							  (attachment.sizes && attachment.sizes.thumbnail ? 
							  attachment.sizes.thumbnail.url : attachment.url));
				
				var imageHtml = '<div class="car-image-item" data-id="' + attachment.id + '">' +
					'<img src="' + imageUrl + '" alt="' + (attachment.alt || '') + '" loading="lazy">' +
					'<button type="button" class="remove-image" title="画像を削除">&times;</button>' +
					'<input type="hidden" name="car_gallery_images[]" value="' + attachment.id + '">' +
					'<div class="image-order-handle"><span class="dashicons dashicons-move"></span></div>' +
					'</div>';
				
				gallery.append(imageHtml);
				currentCount++;
			});
			
			updateImageOrder();
		});

		frame.open();
	}

	/**
	 * Initialize drag and drop functionality
	 */
	function initDragAndDrop() {
		var uploadArea = $('#car-image-upload-area');
		
		if (uploadArea.length === 0) return;

		uploadArea.on('dragover', function(e) {
			e.preventDefault();
			$(this).addClass('dragover');
		});

		uploadArea.on('dragleave', function(e) {
			e.preventDefault();
			$(this).removeClass('dragover');
		});

		uploadArea.on('drop', function(e) {
			e.preventDefault();
			$(this).removeClass('dragover');
			
			var files = e.originalEvent.dataTransfer.files;
			if (files.length > 0) {
				handleFileUpload(files);
			}
		});
	}

	/**
	 * Handle file upload via drag and drop
	 */
	function handleFileUpload(files) {
		var currentCount = $('#car-image-gallery .car-image-item').length;
		var maxImages = 100;
		
		if (currentCount >= maxImages) {
			alert('Maximum of ' + maxImages + ' images allowed.');
			return;
		}

		var validFiles = [];
		for (var i = 0; i < files.length; i++) {
			var file = files[i];
			if (file.type.match(/^image\//)) {
				validFiles.push(file);
			}
		}

		if (validFiles.length === 0) {
			alert('Please select valid image files.');
			return;
		}

		if (currentCount + validFiles.length > maxImages) {
			alert('Maximum of ' + maxImages + ' images allowed. You can add ' + (maxImages - currentCount) + ' more images.');
			return;
		}

		// Show upload progress
		var uploadArea = $('#car-image-upload-area');
		var originalContent = uploadArea.html();
		uploadArea.html('<p>Uploading ' + validFiles.length + ' images...</p>');

		// Create form data
		var formData = new FormData();
		for (var i = 0; i < validFiles.length; i++) {
			formData.append('files[]', validFiles[i]);
		}
		formData.append('action', 'car_listing_upload_images');
		formData.append('nonce', carListingAdmin.nonce);

		// Upload files
		$.ajax({
			url: carListingAdmin.ajaxUrl,
			type: 'POST',
			data: formData,
			processData: false,
			contentType: false,
			success: function(response) {
				if (response.success && response.data.images) {
					var gallery = $('#car-image-gallery');
					$.each(response.data.images, function(index, image) {
						var imageHtml = '<div class="car-image-item" data-id="' + image.id + '">' +
							'<img src="' + image.thumbnail + '" alt="' + (image.alt || '') + '">' +
							'<button type="button" class="remove-image" title="Remove Image">&times;</button>' +
							'<input type="hidden" name="car_gallery_images[]" value="' + image.id + '">' +
							'<div class="image-order-handle"><span class="dashicons dashicons-move"></span></div>' +
							'</div>';
						gallery.append(imageHtml);
					});
					updateImageOrder();
				} else {
					alert('Upload failed: ' + (response.data || 'Unknown error'));
				}
			},
			error: function() {
				alert('Upload failed. Please try again.');
			},
			complete: function() {
				// Restore upload area
				uploadArea.html(originalContent);
			}
		});
	}

	/**
	 * Update image order and count
	 */
	function updateImageOrder() {
		var imageIds = [];
		$('#car-image-gallery .car-image-item').each(function() {
			imageIds.push($(this).data('id'));
		});
		$('#car_gallery_images_data').val(imageIds.join(','));
		updateImageCount();
	}

	/**
	 * Update image count display
	 */
	function updateImageCount() {
		var count = $('#car-image-gallery .car-image-item').length;
		$('.current-count').text('現在の画像数: ' + count + ' / 100');
	}

	/**
	 * Initialize form validation
	 */
	function initFormValidation() {
		// Add validation for required fields
		$('form').on('submit', function(e) {
			var hasErrors = false;
			var requiredFields = $(this).find('[required]');
			
			requiredFields.each(function() {
				var $field = $(this);
				var value = $field.val().trim();
				
				if (value === '') {
					$field.addClass('error');
					hasErrors = true;
				} else {
					$field.removeClass('error');
				}
			});
			
			if (hasErrors) {
				e.preventDefault();
				alert('Please fill in all required fields.');
				return false;
			}
		});

		// Remove error class on input
		$('input, select, textarea').on('input change', function() {
			$(this).removeClass('error');
		});
	}

	/**
	 * Initialize tab navigation
	 */
	function initTabNavigation() {
		$('.nav-tab').on('click', function(e) {
			e.preventDefault();
			
			var $tab = $(this);
			var target = $tab.attr('href');
			
			// Update active tab
			$('.nav-tab').removeClass('nav-tab-active');
			$tab.addClass('nav-tab-active');
			
			// Show/hide content
			$('.tab-content').hide();
			$(target).show();
			
			// Save active tab in localStorage
			localStorage.setItem('carListingActiveTab', target);
		});
		
		// Restore active tab
		var activeTab = localStorage.getItem('carListingActiveTab');
		if (activeTab && $(activeTab).length) {
			$('.nav-tab[href="' + activeTab + '"]').click();
		}
	}

	/**
	 * Initialize tooltips
	 */
	function initTooltips() {
		$('[data-tooltip]').each(function() {
			var $element = $(this);
			var tooltip = $element.data('tooltip');
			
			$element.attr('title', tooltip);
		});
	}

	/**
	 * Initialize confirm dialogs
	 */
	function initConfirmDialogs() {
		$('[data-confirm]').on('click', function(e) {
			var message = $(this).data('confirm');
			if (!confirm(message)) {
				e.preventDefault();
				return false;
			}
		});
	}

	/**
	 * Show loading state
	 */
	function showLoading($element) {
		$element.addClass('car-loading');
	}

	/**
	 * Hide loading state
	 */
	function hideLoading($element) {
		$element.removeClass('car-loading');
	}

	/**
	 * Show message
	 */
	function showMessage(message, type) {
		type = type || 'info';
		var $message = $('<div class="car-message ' + type + '">' + message + '</div>');
		
		$('.car-listing-admin-page').prepend($message);
		
		setTimeout(function() {
			$message.fadeOut(function() {
				$message.remove();
			});
		}, 5000);
	}

	/**
	 * AJAX helper function
	 */
	function ajaxRequest(action, data, callback) {
		data = data || {};
		data.action = action;
		data.nonce = carListingAdmin.nonce;
		
		$.ajax({
			url: carListingAdmin.ajaxUrl,
			type: 'POST',
			data: data,
			success: function(response) {
				if (typeof callback === 'function') {
					callback(response);
				}
			},
			error: function() {
				showMessage(carListingAdmin.strings.error || 'An error occurred. Please try again.', 'error');
			}
		});
	}

	// Make functions available globally
	window.carListingAdmin = window.carListingAdmin || {};
	window.carListingAdmin.showLoading = showLoading;
	window.carListingAdmin.hideLoading = hideLoading;
	window.carListingAdmin.showMessage = showMessage;
	window.carListingAdmin.ajaxRequest = ajaxRequest;

})(jQuery);