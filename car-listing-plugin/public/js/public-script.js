/**
 * Car Listing Plugin - Frontend JavaScript
 *
 * @package CarListingPlugin
 * @since   1.0.0
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        
        // Initialize search functionality
        initializeSearch();
        
        // Initialize gallery functionality for single car pages
        initializeGallery();
        
    });

    /**
     * Initialize search and filter functionality
     */
    function initializeSearch() {
        
        // Search button click
        $('.car-listing-search-button').on('click', function(e) {
            e.preventDefault();
            performSearch();
        });
        
        // Clear button click
        $('.car-listing-clear-button').on('click', function(e) {
            e.preventDefault();
            clearFilters();
        });
        
        // Enter key in search inputs
        $('#car-management-number, #car-model-type, #car-keyword-search').on('keypress', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                performSearch();
            }
        });
        
        // Auto-search on filter change (optional)
        $('.car-listing-filters select, .car-listing-filters input').on('change', function() {
            // Uncomment the line below for auto-search on filter change
            // performSearch();
        });
        
    }

    /**
     * Perform search with current filter values
     */
    function performSearch() {
        
        // Get all filter values
        var searchData = {
            action: 'car_listing_advanced_search',
            nonce: carListingPublic.nonce,
            car_class: $('#car-class-filter').val(),
            management_number: $('#car-management-number').val(),
            model_type: $('#car-model-type').val(),
            manufacturer: $('#car-brand-filter').val(),
            body_shape: $('#car-body-shape-filter').val(),
            transmission_type: $('#car-transmission-filter').val(),
            displacement_min: $('#car-displacement-min').val(),
            displacement_max: $('#car-displacement-max').val(),
            year_from: $('#car-year-from').val(),
            year_to: $('#car-year-to').val(),
            keyword: $('#car-keyword-search').val()
        };
        
        // Debug: Log search data
        console.log('Search data:', searchData);
        console.log('AJAX URL:', carListingPublic.ajaxUrl);
        
        // Show loading state
        $('.car-listing-results').html('<div class="car-listing-loading">検索中...</div>');
        
        // Perform AJAX search
        $.ajax({
            url: carListingPublic.ajaxUrl,
            type: 'POST',
            data: searchData,
            success: function(response) {
                console.log('AJAX Success:', response);
                if (response.success) {
                    $('.car-listing-results').html(response.data.html);
                } else {
                    console.log('Search failed:', response);
                    $('.car-listing-results').html('<div class="car-listing-error">検索エラーが発生しました。</div>');
                }
            },
            error: function(xhr, status, error) {
                console.log('AJAX Error:', xhr, status, error);
                $('.car-listing-results').html('<div class="car-listing-error">検索エラーが発生しました。</div>');
            }
        });
        
    }

    /**
     * Clear all filters
     */
    function clearFilters() {
        $('#car-class-filter').val('');
        $('#car-management-number').val('');
        $('#car-model-type').val('');
        $('#car-brand-filter').val('');
        $('#car-body-shape-filter').val('');
        $('#car-transmission-filter').val('');
        $('#car-displacement-min').val('');
        $('#car-displacement-max').val('');
        $('#car-year-from').val('');
        $('#car-year-to').val('');
        $('#car-keyword-search').val('');
        
        // Perform search with cleared filters
        performSearch();
    }

    /**
     * Initialize gallery functionality for single car pages
     */
    function initializeGallery() {
        
        // Thumbnail click to change main image
        $('.gallery-thumbnail').on('click', function(e) {
            e.preventDefault();
            
            var imageId = $(this).data('image-id');
            var newImageHtml = $(this).find('img').clone();
            
            // Remove active class from all thumbnails
            $('.gallery-thumbnail').removeClass('active');
            
            // Add active class to clicked thumbnail
            $(this).addClass('active');
            
            // Update main image
            $('.car-main-image').html(newImageHtml);
            
            // Scale up the new main image
            $('.car-main-image img').css({
                'width': '100%',
                'height': 'auto',
                'max-height': '500px',
                'object-fit': 'cover',
                'border-radius': '8px'
            });
        });
        
    }

})(jQuery);

// Add loading styles
jQuery(document).ready(function($) {
    
    // Add loading CSS if not already present
    if (!$('#car-listing-loading-styles').length) {
        $('head').append(`
            <style id="car-listing-loading-styles">
                .car-listing-loading {
                    text-align: center;
                    padding: 40px 20px;
                    font-size: 16px;
                    color: #6c757d;
                }
                
                .car-listing-loading:before {
                    content: '';
                    display: inline-block;
                    width: 20px;
                    height: 20px;
                    border: 2px solid #f3f3f3;
                    border-top: 2px solid #0073aa;
                    border-radius: 50%;
                    animation: car-listing-spin 1s linear infinite;
                    margin-right: 10px;
                    vertical-align: middle;
                }
                
                @keyframes car-listing-spin {
                    0% { transform: rotate(0deg); }
                    100% { transform: rotate(360deg); }
                }
                
                .car-listing-error {
                    text-align: center;
                    padding: 20px;
                    background-color: #f8d7da;
                    color: #721c24;
                    border: 1px solid #f5c6cb;
                    border-radius: 4px;
                    margin: 20px 0;
                }
            </style>
        `);
    }
    
});
/**

 * Truck Search Handler Class
 */
class TruckSearchHandler {
    constructor() {
        this.form = document.getElementById('truck-search-form');
        this.resultsContainer = document.getElementById('truck-search-results');
        this.loadingContainer = document.getElementById('search-loading');
        this.errorContainer = document.getElementById('search-error');
        this.resultsCount = document.getElementById('search-results-count');
        
        if (this.form) {
            this.init();
        }
    }
    
    init() {
        // Form submission handler
        this.form.addEventListener('submit', this.handleSearch.bind(this));
        
        // Real-time search on field change (optional)
        const searchFields = this.form.querySelectorAll('select, input[type="text"]');
        searchFields.forEach(field => {
            field.addEventListener('change', this.handleRealTimeSearch.bind(this));
        });
        
        // Clear form handler
        const clearBtn = document.getElementById('clear-search-form');
        if (clearBtn) {
            clearBtn.addEventListener('click', this.clearForm.bind(this));
        }
        
        // Initial search if there are URL parameters
        if (this.hasUrlParameters()) {
            this.handleSearch(null);
        }
    }
    
    async handleSearch(e) {
        if (e) {
            e.preventDefault();
        }
        
        const formData = new FormData(this.form);
        const searchParams = Object.fromEntries(formData);
        
        try {
            this.showLoading();
            const response = await this.performSearch(searchParams);
            this.displayResults(response);
        } catch (error) {
            console.error('Search error:', error);
            this.showError('検索中にエラーが発生しました。もう一度お試しください。');
        }
    }
    
    async handleRealTimeSearch() {
        // Debounce real-time search
        clearTimeout(this.searchTimeout);
        this.searchTimeout = setTimeout(() => {
            this.handleSearch(null);
        }, 500);
    }
    
    async performSearch(params) {
        // Check if carListingPublic is available
        if (typeof carListingPublic === 'undefined') {
            throw new Error('AJAX configuration not found');
        }
        
        const response = await fetch(carListingPublic.ajaxUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'truck_search',
                nonce: carListingPublic.nonce,
                ...params
            })
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (!data.success) {
            throw new Error(data.data || 'Search failed');
        }
        
        return data.data;
    }
    
    displayResults(results) {
        this.hideLoading();
        this.hideError();
        
        if (results.count === 0) {
            this.showNoResults();
            this.updateResultsCount(0);
        } else {
            this.resultsContainer.innerHTML = results.html;
            this.updateResultsCount(results.count);
        }
    }
    
    showNoResults() {
        this.resultsContainer.innerHTML = `
            <div class="no-results">
                <h3>該当するトラックが見つかりませんでした</h3>
                <p>検索条件を変更してもう一度お試しください。</p>
            </div>
        `;
    }
    
    updateResultsCount(count) {
        if (this.resultsCount) {
            const countText = this.resultsCount.querySelector('.count-text');
            if (countText) {
                countText.textContent = `検索結果: ${count}件`;
                this.resultsCount.style.display = count > 0 ? 'block' : 'none';
            }
        }
    }
    
    showLoading() {
        if (this.loadingContainer) {
            this.loadingContainer.style.display = 'block';
        }
        
        if (this.resultsContainer) {
            this.resultsContainer.style.display = 'none';
        }
        
        // Update search button state
        const searchBtn = this.form.querySelector('.search-btn');
        if (searchBtn) {
            searchBtn.classList.add('loading');
            searchBtn.disabled = true;
        }
    }
    
    hideLoading() {
        if (this.loadingContainer) {
            this.loadingContainer.style.display = 'none';
        }
        
        if (this.resultsContainer) {
            this.resultsContainer.style.display = 'block';
        }
        
        // Reset search button state
        const searchBtn = this.form.querySelector('.search-btn');
        if (searchBtn) {
            searchBtn.classList.remove('loading');
            searchBtn.disabled = false;
        }
    }
    
    showError(message) {
        this.hideLoading();
        
        if (this.errorContainer) {
            const errorMessage = this.errorContainer.querySelector('.error-message');
            if (errorMessage) {
                errorMessage.textContent = message;
            }
            this.errorContainer.style.display = 'block';
        }
    }
    
    hideError() {
        if (this.errorContainer) {
            this.errorContainer.style.display = 'none';
        }
    }
    
    clearForm() {
        // Clear all select elements
        const selects = this.form.querySelectorAll('select');
        selects.forEach(select => {
            select.value = '';
        });
        
        // Clear all text inputs
        const textInputs = this.form.querySelectorAll('input[type="text"]');
        textInputs.forEach(input => {
            input.value = '';
        });
        
        // Clear results
        if (this.resultsContainer) {
            this.resultsContainer.innerHTML = '';
        }
        
        // Hide results count
        if (this.resultsCount) {
            this.resultsCount.style.display = 'none';
        }
        
        // Perform search with cleared form (show all results)
        this.handleSearch(null);
    }
    
    hasUrlParameters() {
        const urlParams = new URLSearchParams(window.location.search);
        const searchParams = ['truck_class', 'truck_manufacturer', 'body_type', 'payload_capacity', 'keyword'];
        return searchParams.some(param => urlParams.has(param));
    }
}

// Initialize truck search when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize truck search handler
    const truckSearch = new TruckSearchHandler();
    
    // Make it globally available for debugging
    window.truckSearchHandler = truckSearch;
});

// jQuery compatibility for truck search
jQuery(document).ready(function($) {
    // Additional jQuery-based enhancements can be added here
    
    // Smooth scroll to results when search is performed
    $(document).on('click', '.search-btn', function() {
        setTimeout(function() {
            const resultsContainer = $('#truck-search-results');
            if (resultsContainer.length && resultsContainer.is(':visible')) {
                $('html, body').animate({
                    scrollTop: resultsContainer.offset().top - 100
                }, 500);
            }
        }, 100);
    });
    
    // Enhanced hover effects for truck cards
    $(document).on('mouseenter', '.truck-card', function() {
        $(this).find('.view-details').addClass('hover-effect');
    }).on('mouseleave', '.truck-card', function() {
        $(this).find('.view-details').removeClass('hover-effect');
    });
});