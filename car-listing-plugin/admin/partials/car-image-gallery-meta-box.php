<?php
/**
 * Image gallery meta box template
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Get existing gallery images
$gallery_images = get_post_meta( $post->ID, '_car_gallery_images', true );
$gallery_images = $gallery_images ? explode( ',', $gallery_images ) : array();
?>

<div class="car-image-gallery-meta-box">
	<div class="car-image-upload-area" id="car-image-upload-area">
		<p>画像を選択するかここにドラッグ&ドロップしてください</p>
		<p class="description">最大100枚まで可能。対応形式：JPEG、PNG、WebP</p>
	</div>

	<div class="car-image-gallery" id="car-image-gallery">
		<?php if ( ! empty( $gallery_images ) ) : ?>
			<?php foreach ( $gallery_images as $image_id ) : ?>
				<?php if ( $image_id && wp_attachment_is_image( $image_id ) ) : ?>
				<div class="car-image-item" data-id="<?php echo esc_attr( $image_id ); ?>">
					<?php 
					// Use custom admin thumbnail size for better quality
					echo wp_get_attachment_image( $image_id, 'car-admin-thumb', false, array(
						'loading' => 'lazy',
						'style' => 'width: 100%; height: 120px; object-fit: cover;'
					) ); 
					?>
					<button type="button" class="remove-image" title="画像を削除">&times;</button>
					<input type="hidden" name="car_gallery_images[]" value="<?php echo esc_attr( $image_id ); ?>">
					<div class="image-order-handle">
						<span class="dashicons dashicons-move"></span>
					</div>
				</div>
				<?php endif; ?>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>

	<div class="car-gallery-info">
		<p class="current-count">
			<?php
			printf(
				'現在の画像数: %d / 100',
				count( array_filter( $gallery_images ) )
			);
			?>
		</p>
	</div>

	<input type="hidden" name="car_gallery_images_data" id="car_gallery_images_data" value="<?php echo esc_attr( implode( ',', array_filter( $gallery_images ) ) ); ?>">
</div>

<style>
.car-image-gallery-meta-box {
	padding: 10px 0;
}

.car-image-upload-area {
	border: 2px dashed #ddd;
	border-radius: 4px;
	padding: 40px 20px;
	text-align: center;
	background: #fafafa;
	cursor: pointer;
	transition: all 0.3s ease;
	margin-bottom: 20px;
}

.car-image-upload-area:hover {
	border-color: #0073aa;
	background: #f0f8ff;
}

.car-image-upload-area.dragover {
	border-color: #0073aa;
	background: #e6f3ff;
}

.car-image-gallery {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
	gap: 12px;
	margin-bottom: 15px;
	max-height: 500px;
	overflow-y: auto;
	border: 1px solid #ddd;
	padding: 15px;
	border-radius: 6px;
	background: #fafafa;
}

.car-image-item {
	position: relative;
	border: 1px solid #ddd;
	border-radius: 4px;
	overflow: hidden;
	background: #f9f9f9;
	cursor: move;
}

.car-image-item img {
	width: 100%;
	height: 120px;
	object-fit: cover;
	display: block;
	border-radius: 4px;
}

.car-image-item .remove-image {
	position: absolute;
	top: 5px;
	right: 5px;
	background: rgba(255, 0, 0, 0.8);
	color: white;
	border: none;
	border-radius: 50%;
	width: 24px;
	height: 24px;
	cursor: pointer;
	font-size: 12px;
	line-height: 1;
	display: none;
}

.car-image-item:hover .remove-image {
	display: block;
}

.car-image-item .remove-image:hover {
	background: rgba(255, 0, 0, 1);
}

.image-order-handle {
	position: absolute;
	bottom: 5px;
	right: 5px;
	background: rgba(0, 0, 0, 0.7);
	color: white;
	padding: 2px;
	border-radius: 3px;
	font-size: 12px;
	display: none;
}

.car-image-item:hover .image-order-handle {
	display: block;
}

.car-gallery-info {
	font-size: 13px;
	color: #666;
	margin-top: 10px;
}

.current-count {
	margin: 0;
	font-weight: 600;
}

/* Sortable placeholder */
.car-image-placeholder {
	border: 2px dashed #0073aa;
	background: #f0f8ff;
	opacity: 0.5;
}
</style>

<script>
jQuery(document).ready(function($) {
	// Initialize sortable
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

	// Update image order
	function updateImageOrder() {
		var imageIds = [];
		$('#car-image-gallery .car-image-item').each(function() {
			imageIds.push($(this).data('id'));
		});
		$('#car_gallery_images_data').val(imageIds.join(','));
		updateImageCount();
	}

	// Update image count
	function updateImageCount() {
		var count = $('#car-image-gallery .car-image-item').length;
		$('.current-count').text('Current images: ' + count + ' / 100');
	}

	// Image upload area click
	$('#car-image-upload-area').on('click', function(e) {
		e.preventDefault();
		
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

				// Use custom admin thumbnail size for better quality, fallback to medium, then thumbnail
				var imageUrl = attachment.sizes['car-admin-thumb'] ? attachment.sizes['car-admin-thumb'].url :
							  (attachment.sizes.medium ? attachment.sizes.medium.url : 
							  (attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url));
				
				var imageHtml = '<div class="car-image-item" data-id="' + attachment.id + '">' +
					'<img src="' + imageUrl + '" alt="' + attachment.alt + '" loading="lazy">' +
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
	});

	// Remove image
	$(document).on('click', '.remove-image', function(e) {
		e.preventDefault();
		if (confirm('Are you sure you want to remove this image?')) {
			$(this).closest('.car-image-item').remove();
			updateImageOrder();
		}
	});

	// Drag and drop functionality
	var uploadArea = $('#car-image-upload-area');
	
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

	// Handle file upload via drag and drop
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
		uploadArea.html('<p>Uploading ' + validFiles.length + ' images...</p>');

		// Use WordPress media uploader for drag and drop files
		var formData = new FormData();
		for (var i = 0; i < validFiles.length; i++) {
			formData.append('files[]', validFiles[i]);
		}
		formData.append('action', 'car_listing_upload_images');
		formData.append('nonce', '<?php echo wp_create_nonce( "car_listing_upload_nonce" ); ?>');

		$.ajax({
			url: ajaxurl,
			type: 'POST',
			data: formData,
			processData: false,
			contentType: false,
			success: function(response) {
				if (response.success && response.data.images) {
					var gallery = $('#car-image-gallery');
					$.each(response.data.images, function(index, image) {
						var imageHtml = '<div class="car-image-item" data-id="' + image.id + '">' +
							'<img src="' + image.thumbnail + '" alt="' + image.alt + '">' +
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
				uploadArea.html('<p>Click to select images or drag and drop here</p><p class="description">Maximum 100 images allowed. Supported formats: JPEG, PNG, WebP</p>');
			}
		});
	}
});
</script>