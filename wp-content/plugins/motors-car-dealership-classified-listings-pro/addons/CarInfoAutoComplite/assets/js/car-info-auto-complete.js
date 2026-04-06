"use strict";

// All comments below are now in English as requested

let isChanged = false;
let vinProviderFields = null;

jQuery(document).ready(function($) {
    carInfoAutoCompletePopup();

    initAddCarModal();

    // Modal close/cancel button handler
    jQuery(document).on('click', '.mvl-listing-manager-close-modal,#mvl-cancel-btn-car-info-auto-complete ', function(e) {
        e.preventDefault();
        if (isChanged) {
            let confirmation = initConfirmationPopup(e.currentTarget);
            confirmation.on({
                cancel: function () {
                    closeCarInfoModal();
                    isChanged = false;
                }
            });
            confirmation.open();
        } else {
            closeCarInfoModal();
        }
    });

    // Trim item selection handler
    jQuery(document).on('click', '.mvl-trim-item', function() {
        jQuery('.mvl-trim-item').removeClass('selected');
        jQuery(this).addClass('selected');
        jQuery('#save-car-info-auto-complete').removeClass('disabled');
        isChanged = true;
    });

    // VIN input autocomplete handler
    jQuery(document).on('input', 'input[name="vin_search_auto_complete_vin"]', function() {
        let vinInput = jQuery(this).val();
        let $searchBtn = jQuery('#vin_search_auto_complete_vin_search_btn');
        let $saveBtn = jQuery('#save-car-info-auto-complete');
        
        if (vinInput.length > 0) {
            isChanged = true;
        } else {
            isChanged = false;
        }

        if (vinInput.length === 17) {
            $searchBtn.removeClass('disabled');
        } else {
            $searchBtn.addClass('disabled');
        }
    });

    // VIN field clear button handler
    jQuery(document).on('click', '.mvl-vin-clear-btn', function() {
        jQuery('input[name="vin_search_auto_complete_vin"]').val('');
        clearVinResults();
    });

    // VIN search button handler
    jQuery(document).on('click', '#vin_search_auto_complete_vin_search_btn', function() {
        let vinInput = jQuery('input[name="vin_search_auto_complete_vin"]').val();
        if (vinInput !== '') {
            getVinSearchAutoCompleteVehicle(vinInput);
        }
    });

    // Save add car button handler
    jQuery(document).on('click', '#save-car-info-auto-complete-add-car-modal', function() {
        jQuery('#save-car-info-auto-complete-add-car-modal').addClass('mvl-button-loading');
        // Determine active tab
        let activeTab = jQuery('.modal-body-inner-tab-wrapper-tab.active').data('tab');
        if (activeTab === undefined) {
            activeTab = jQuery('.modal-body-inner-tab-content-item.active').data('tab');
        }

        if (activeTab === 'vin') {
            // VIN tab
            let $vinDataList = jQuery('.mvl-vin-data-list');
            if ($vinDataList.length > 0) {
                let vehicleData = JSON.parse(decodeURIComponent($vinDataList.data('vehicle-data')));
                applyVinDataToAddCarForm(vehicleData);
            }
        }
        else if (activeTab === 'ymmt') {
            // YMMT tab
            let $selectedTrim = jQuery('.mvl-trim-item.selected');
            if ($selectedTrim.length > 0) {
                let vehicleData = JSON.parse(decodeURIComponent($selectedTrim.data('vehicle-data')));
                applyYmmtDataToAddCarForm(vehicleData);
            }
        }
    });

    // Save button handler (applies data from active tab)
    jQuery(document).on('click', '#save-car-info-auto-complete, .mvl-listing-manager-modal-btn.mvl-primary-btn', function() {
        jQuery('#save-car-info-auto-complete').addClass('mvl-button-loading');
        // Determine active tab
        let activeTab = jQuery('.mvl-options-settings-tab.active').data('tab');
        if ( activeTab === undefined ) {
            activeTab = jQuery('.mvl-options-settings-tab-content-item.active').data('tab');
        }

        if (activeTab === 'vin') {
            // VIN tab
            let $vinDataList = jQuery('.mvl-vin-data-list');
            if ($vinDataList.length > 0) {
                let vehicleData = JSON.parse(decodeURIComponent($vinDataList.data('vehicle-data')));

                // Auto-fill title field before applying data
                autoFillTitleField(vehicleData, 'vin');

                // Get VIN from different possible field names
                let vinNumber = vehicleData.VIN || vehicleData.vin || vehicleData.vin_number || '';
                updateVinFields(vinNumber);

                applyVinDataToListing(vehicleData);
            }
        } else if (activeTab === 'ymmt') {
            // YMMT tab
            let $selectedTrim = jQuery('.mvl-trim-item.selected');
            let data          = JSON.parse(decodeURIComponent($selectedTrim.data('vehicle-data')));
            let trimId        = data.trim_id;
            if (trimId) {
                getVehicleDetailsByTrimId(trimId);
            }
            if ($selectedTrim.length > 0) {
                let vehicleData = JSON.parse(decodeURIComponent($selectedTrim.data('vehicle-data')));

                updateVinFields('');

                // Auto-fill title field before applying data
                autoFillTitleField(vehicleData, 'ymmt');
            }

            apply_fields_to_listing(data);
        }
    });

    jQuery(document).on('click', '#add-car-autocomplete-btn', function(e) {
        e.preventDefault();
        jQuery('#add-car-autocomplete-btn').addClass('mvl-button-loading disabled');
        loadAddCarModal();
    });

    jQuery(document).on('click', '#cancel-btn-car-info-auto-complete-add-car-modal, .car-autocomplete-close-modal', function() {
        closeAddCarModal();
    });

});

function carInfoAutoCompletePopup() {
    jQuery(document).on('click', '#mvl-car-info-auto-complete-btn', function() {
        var $btn = jQuery(this);
        
        // Prevent multiple clicks
        if ($btn.hasClass('mvl-button-loading')) {
            return false;
        }
        
        var listingId = typeof stm_vehicles_listing !== 'undefined' ? stm_vehicles_listing.listing_id : 0;
        var body      = jQuery('body');

        // Add loading state
        $btn.addClass('mvl-button-loading');
        
        // Wrap button text in span if not already wrapped
        if ($btn.find('.mvl-btn-text').length === 0) {
            $btn.contents().filter(function() {
                return this.nodeType === 3 && this.textContent.trim();
            }).wrap('<span class="mvl-btn-text"></span>');
        }

        jQuery.ajax({
            url: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.ajaxurl : (typeof ajaxurl !== 'undefined' ? ajaxurl : '/wp-admin/admin-ajax.php'),
            type: 'POST',
            data: {
                action: 'car_info_auto_complete_modal_content',
                nonce: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.nonce : (typeof nonce !== 'undefined' ? nonce : ''),
                listing_id: listingId
            },
            success: function(response) {
                if (response.success) {
                    body.append(response.data.html);
                    body.addClass('mvl-popup-overlay');
                    body.addClass('active');
                    jQuery('.mvl-listing-manager-modal').addClass('active');
                    initTabs();
                } else {
                    console.error('Error:', response.data.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                console.error('Status:', status);
                console.error('Response:', xhr.responseText);
            },
            complete: function() {
                // Remove loading state
                $btn.removeClass('mvl-button-loading');
            }
        });
    });
}

function getVehicleDetailsByTrimId(trimId) {
    jQuery.ajax({
        url: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.ajaxurl : (typeof ajaxurl !== 'undefined' ? ajaxurl : '/wp-admin/admin-ajax.php'),
        type: 'POST',
        data: {
            action: 'get_ymma_vehicle_by_trim_id',
            nonce: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.nonce : (typeof nonce !== 'undefined' ? nonce : ''),
            trim_id: trimId
        }
    });
}


function initTabs() {
    initSelect2();
    initYMMTFields();
    loadVinProviderFields(); // Load provider fields on init

    let $tabs = jQuery('.mvl-options-settings-tab, .modal-body-inner-tab-wrapper-tab');
    let $tabContents = jQuery('.mvl-options-settings-tab-content-item, .modal-body-inner-tab-content-item');

    $tabs.removeClass('active');
    $tabContents.removeClass('active');

    $tabs.on('click', function () {
        const tabId = jQuery(this).data('tab');

        $tabs.removeClass('active');
        $tabContents.removeClass('active');
        jQuery(this).addClass('active');
        jQuery('.mvl-options-settings-tab-content-item[data-tab="' + tabId + '"], .modal-body-inner-tab-content-item[data-tab="' + tabId + '"]').addClass('active');
        jQuery('#save-car-info-auto-complete').addClass('disabled');

        // Reset fields state when switching tabs
        if (tabId === 'vin') {
            // Initialize VIN tab
            initVinTab();
        } else if (tabId === 'ymmt') {
            // Initialize YMMT tab
            initYmmtTab();
        }
    });

    $tabs.first().addClass('active');
    $tabContents.first().addClass('active');

    // Initialize first active tab
    let firstTabId = $tabs.first().data('tab');
    if (firstTabId === 'vin') {
        initVinTab();
    } else if (firstTabId === 'ymmt') {
        initYmmtTab();
    }
}

function initVinTab() {
    clearVinResults();
}

function initYmmtTab() {
    // Reset YMMT selects
    jQuery('#ymmt_make').val('').trigger('change');
    jQuery('#ymmt_model').val('').trigger('change');
    jQuery('#ymmt_year').val('').trigger('change');

    // Clear YMMT results
    let $infoContainer = jQuery('.mvl-options-settings-tab-content-item[data-tab="ymmt"] .mvl-options-settings-tab-content-item-info, .modal-body-inner-tab-content-item[data-tab="ymmt"] .modal-body-inner-tab-content-item-info');
    let $innerContainer = jQuery('.mvl-options-settings-tab-content-item[data-tab="ymmt"] .mvl-options-settings-tab-content-item-info-inner, .modal-body-inner-tab-content-item[data-tab="ymmt"] .modal-body-inner-tab-content-item-info-inner');

    $infoContainer.addClass('empty-info');
    $innerContainer.empty();
}

function loadVinProviderFields() {
    jQuery.ajax({
        url: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.ajaxurl : (typeof ajaxurl !== 'undefined' ? ajaxurl : '/wp-admin/admin-ajax.php'),
        type: 'POST',
        data: {
            action: 'get_vin_provider_fields',
            nonce: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.nonce : (typeof nonce !== 'undefined' ? nonce : '')
        },
        success: function(response) {
            if (response.success && response.data.fields) {
                vinProviderFields = response.data.fields;
            } else {
                console.error('Error loading VIN provider fields:', response.data.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error loading VIN provider fields:', error);
        }
    });
}

function initSelect2() {
    jQuery('#ymmt_make, #ymmt_model, #ymmt_year').select2({
        width: '100%',
        minimumResultsForSearch: 10,
        placeholder: function () {
            return jQuery(this).find('option:first').text();
        },
        templateResult: function (data) {
            if (!data.id) {
                return jQuery('<span class="mvl-placeholder">' + data.text + '</span>');
            }
            return data.text;
        },
        templateSelection: function (data) {
            if (!data.id) {
                return jQuery('<span class="mvl-placeholder">' + data.text + '</span>');
            }
            return data.text;
        }
    });
}

function initYMMTFields() {

    // Make select handler
    jQuery(document).on('select2:select', '#ymmt_make', function() {
        var make         = jQuery(this).val();
        var $modelSelect = jQuery('#ymmt_model');
        var $wrapper     = jQuery('.mvl-options-settings-tab-content-item[data-tab="ymmt"] .mvl-options-settings-tab-content-item-wrapper, .modal-body-inner-tab-content-item[data-tab="ymmt"] .modal-body-inner-tab-content-item-wrapper, .modal-body-inner-tab-content-item-info');
        var modelSelect2 = jQuery('.mvl-listing-manager-select-field[data-field-id="ymmt_model"], .modal-body-inner-tab-content-item[data-tab="ymmt"] .modal-body-inner-tab-content-item-wrapper .mvl-listing-manager-select-field[data-field-id="ymmt_model"]');
        var yearSelect2  = jQuery('.mvl-listing-manager-select-field[data-field-id="ymmt_year"], .modal-body-inner-tab-content-item[data-tab="ymmt"] .modal-body-inner-tab-content-item-wrapper .mvl-listing-manager-select-field[data-field-id="ymmt_year"]');

        if (make) {
            $wrapper.addClass('loading');
            isChanged = true;

            jQuery.ajax({
                url: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.ajaxurl : (typeof ajaxurl !== 'undefined' ? ajaxurl : '/wp-admin/admin-ajax.php'),
                type: 'POST',
                data: {
                    action: 'get_ymma_models',
                    nonce: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.nonce : (typeof nonce !== 'undefined' ? nonce : ''),
                    make: make
                },
                success: function(response) {
                    $wrapper.removeClass('loading');
                    if (response.success && response.data.models) {
                        var options = '<option value="">' + 'Select model' + '</option>';
                        response.data.models.forEach(function(model) {
                            options += '<option value="' + model + '">' + model + '</option>';
                        });
                        $modelSelect.html(options);
                        initSelect2();
                        modelSelect2.removeClass('disabled');
                        isChanged = true;
                    } else {
                        console.error('Error loading models:', response.data.message);
                    }
                },
                error: function(xhr, status, error) {
                    $wrapper.removeClass('loading');
                    console.error('AJAX Error loading models:', error);
                }
            });
        }
    });

    // Model select handler
    jQuery(document).on('select2:select', '#ymmt_model', function() {
        var make = jQuery('#ymmt_make').val();
        var model = jQuery(this).val();
        var $yearSelect = jQuery('#ymmt_year');
        var $wrapper = jQuery('.mvl-options-settings-tab-content-item[data-tab="ymmt"] .mvl-options-settings-tab-content-item-wrapper, .modal-body-inner-tab-content-item[data-tab="ymmt"] .modal-body-inner-tab-content-item-wrapper, .modal-body-inner-tab-content-item-info');
        var yearSelect2  = jQuery('.mvl-listing-manager-select-field[data-field-id="ymmt_year"], .modal-body-inner-tab-content-item[data-tab="ymmt"] .modal-body-inner-tab-content-item-wrapper .mvl-listing-manager-select-field[data-field-id="ymmt_year"]');

        if (make && model) {
            $wrapper.addClass('loading');

            jQuery.ajax({
                url: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.ajaxurl : (typeof ajaxurl !== 'undefined' ? ajaxurl : '/wp-admin/admin-ajax.php'),
                type: 'POST',
                data: {
                    action: 'get_ymma_years',
                    nonce: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.nonce : (typeof nonce !== 'undefined' ? nonce : ''),
                    make: make,
                    model: model
                },
                success: function(response) {
                    $wrapper.removeClass('loading');
                    if (response.success && response.data.years) {
                        var options = '<option value="">' + 'Select year' + '</option>';
                        response.data.years.forEach(function(year) {
                            options += '<option value="' + year + '">' + year + '</option>';
                        });
                        $yearSelect.html(options);
                        initSelect2();
                        yearSelect2.removeClass('disabled');
                        isChanged = true;
                    } else {
                        console.error('Error loading years:', response.data.message);
                    }
                },
                error: function(xhr, status, error) {
                    $wrapper.removeClass('loading');
                    console.error('AJAX Error loading years:', error);
                }
            });
        }
    });

    // Year select handler
    jQuery(document).on('change', '#ymmt_year', function() {
        var make = jQuery('#ymmt_make').val();
        var model = jQuery('#ymmt_model').val();
        var year = jQuery(this).val();
        var $wrapper = jQuery('.mvl-options-settings-tab-content-item[data-tab="ymmt"] .mvl-options-settings-tab-content-item-wrapper, .modal-body-inner-tab-content-item[data-tab="ymmt"] .modal-body-inner-tab-content-item-wrapper, .modal-body-inner-tab-content-item-info');

        if (make && model && year) {
            $wrapper.addClass('loading');

            jQuery.ajax({
                url: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.ajaxurl : (typeof ajaxurl !== 'undefined' ? ajaxurl : '/wp-admin/admin-ajax.php'),
                type: 'POST',
                data: {
                    action: 'get_ymma_vehicle',
                    nonce: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.nonce : (typeof nonce !== 'undefined' ? nonce : ''),
                    make: make,
                    model: model,
                    year: year
                },
                success: function(response) {
                    $wrapper.removeClass('loading');
                    if (response.success && response.data.vehicle) {
                        displayTrims(response.data.vehicle);
                        isChanged = true;
                    } else {
                        console.error('Error loading vehicle data:', response.data.message);
                    }
                },
                error: function(xhr, status, error) {
                    $wrapper.removeClass('loading');
                    console.error('AJAX Error loading vehicle data:', error);
                }
            });
        }
    });
}

function displayTrims(vehicles) {
    var $infoContainer = jQuery('.mvl-options-settings-tab-content-item[data-tab="ymmt"] .mvl-options-settings-tab-content-item-info, .modal-body-inner-tab-content-item[data-tab="ymmt"] .modal-body-inner-tab-content-item-info');
    var $innerContainer = jQuery('.mvl-options-settings-tab-content-item[data-tab="ymmt"] .mvl-options-settings-tab-content-item-info-inner, .modal-body-inner-tab-content-item[data-tab="ymmt"] .modal-body-inner-tab-content-item-info-inner');

    $infoContainer.removeClass('empty-info');
    $innerContainer.empty();

    if (vehicles && vehicles.length > 0) {
        var trimList = '<div class="mvl-trim-list">';

        vehicles.forEach(function(vehicle, index) {
            if (vehicle.trim) {
                trimList += '<div class="mvl-trim-item" data-vehicle-index="' + index + '" data-vehicle-data="' + encodeURIComponent(JSON.stringify(vehicle)) + '">';
                trimList += '<span class="mvl-trim-name">' + vehicle.trim + '</span>';
                trimList += '</div>';
            }
        });

        trimList += '</div>';
        $innerContainer.append(trimList);

        // Handler for trim item selection (rebind for dynamically added elements)
        jQuery(document).off('click', '.mvl-trim-item').on('click', '.mvl-trim-item', function() {
            var vehicleData = JSON.parse(decodeURIComponent(jQuery(this).data('vehicle-data')));
            var vehicleIndex = jQuery(this).data('vehicle-index');
            jQuery('.mvl-trim-item').removeClass('selected');
            jQuery('#save-car-info-auto-complete,#save-car-info-auto-complete-add-car-modal').removeClass('disabled');
            jQuery(this).addClass('selected');
            isChanged = true;
            
            // Show color selection after trim selection only for CarAPI provider
            if (vehicleData.provider_id === 'carapi' && (vehicleData.exterior_colors || vehicleData.interior_colors)) {
                displayColorSelection(vehicleData);
            }
        });
    }
}

function displayColorSelection(vehicleData) {
    var $infoContainer = jQuery('.mvl-options-settings-tab-content-item[data-tab="ymmt"] .mvl-options-settings-tab-content-item-info, .modal-body-inner-tab-content-item[data-tab="ymmt"] .modal-body-inner-tab-content-item-info');
    var $innerContainer = jQuery('.mvl-options-settings-tab-content-item[data-tab="ymmt"] .mvl-options-settings-tab-content-item-info-inner, .modal-body-inner-tab-content-item[data-tab="ymmt"] .modal-body-inner-tab-content-item-info-inner');
    
    // Hide trim list
    $innerContainer.find('.mvl-trim-list').hide();
    
    var colorSelectionHtml = '<div class="mvl-color-selection">';
    colorSelectionHtml += '<div class="mvl-color-selection-header">';
    colorSelectionHtml += '<h4>' + car_info_auto_complete_vars.select_colors + '</h4>';
    colorSelectionHtml += '<a class="mvl-back-to-trims mvl-link-button"><i class="fa fa-arrow-left"></i> ' + car_info_auto_complete_vars.back_to_trims + '</a>';
    colorSelectionHtml += '</div>';
    
    // Exterior colors
    if (vehicleData.exterior_colors && vehicleData.exterior_colors.length > 0) {
        colorSelectionHtml += '<div class="mvl-color-section">';
        colorSelectionHtml += '<h5>' + car_info_auto_complete_vars.exterior_color + '</h5>';
        colorSelectionHtml += '<div class="mvl-color-options">';
        
        vehicleData.exterior_colors.forEach(function(color, index) {
            var rgbArray = color.rgb.split(',');
            var rgbColor = 'rgb(' + rgbArray.join(',') + ')';
            colorSelectionHtml += '<div class="mvl-color-option" data-color-type="exterior" data-color-name="' + color.name + '" data-color-rgb="' + color.rgb + '">';
            colorSelectionHtml += '<div class="mvl-color-swatch" style="background-color: ' + rgbColor + ';"></div>';
            colorSelectionHtml += '<span class="mvl-color-name">' + color.name + '</span>';
            colorSelectionHtml += '</div>';
        });
        
        colorSelectionHtml += '</div>';
        colorSelectionHtml += '</div>';
    }
    
    // Interior colors
    if (vehicleData.interior_colors && vehicleData.interior_colors.length > 0) {
        colorSelectionHtml += '<div class="mvl-color-section">';
        colorSelectionHtml += '<h5>' + car_info_auto_complete_vars.interior_color + '</h5>';
        colorSelectionHtml += '<div class="mvl-color-options">';
        
        vehicleData.interior_colors.forEach(function(color, index) {
            var rgbArray = color.rgb.split(',');
            var rgbColor = 'rgb(' + rgbArray.join(',') + ')';
            colorSelectionHtml += '<div class="mvl-color-option" data-color-type="interior" data-color-name="' + color.name + '" data-color-rgb="' + color.rgb + '">';
            colorSelectionHtml += '<div class="mvl-color-swatch" style="background-color: ' + rgbColor + ';"></div>';
            colorSelectionHtml += '<span class="mvl-color-name">' + color.name + '</span>';
            colorSelectionHtml += '</div>';
        });
        
        colorSelectionHtml += '</div>';
        colorSelectionHtml += '</div>';
    }
    
    colorSelectionHtml += '</div>';
    
    $innerContainer.append(colorSelectionHtml);
    
    // Bind color selection events
    bindColorSelectionEvents();
}

function bindColorSelectionEvents() {
    // Back to trims button
    jQuery(document).off('click', '.mvl-back-to-trims').on('click', '.mvl-back-to-trims', function() {
        var $infoContainer = jQuery('.mvl-options-settings-tab-content-item[data-tab="ymmt"] .mvl-options-settings-tab-content-item-info');
        var $innerContainer = jQuery('.mvl-options-settings-tab-content-item[data-tab="ymmt"] .mvl-options-settings-tab-content-item-info-inner, .modal-body-inner-tab-content-item[data-tab="ymmt"] .modal-body-inner-tab-content-item-info-inner');
        
        $innerContainer.find('.mvl-color-selection').remove();
        $innerContainer.find('.mvl-trim-list').show();
    });
    
    // Color selection
    jQuery(document).off('click', '.mvl-color-option').on('click', '.mvl-color-option', function() {
        var colorType = jQuery(this).data('color-type');
        var colorName = jQuery(this).data('color-name');
        var colorRgb = jQuery(this).data('color-rgb');
        
        // If already selected, unselect it
        if (jQuery(this).hasClass('selected')) {
            jQuery(this).removeClass('selected');
            
            // Remove color from selected trim data
            var $selectedTrim = jQuery('.mvl-trim-item.selected');
            if ($selectedTrim.length > 0) {
                var vehicleData = JSON.parse(decodeURIComponent($selectedTrim.data('vehicle-data')));
                
                if (vehicleData.selected_colors && vehicleData.selected_colors[colorType]) {
                    delete vehicleData.selected_colors[colorType];
                    
                    // If no colors selected, remove the entire selected_colors object
                    if (Object.keys(vehicleData.selected_colors).length === 0) {
                        delete vehicleData.selected_colors;
                    }
                    
                    $selectedTrim.data('vehicle-data', encodeURIComponent(JSON.stringify(vehicleData)));
                }
            }
        } else {
            // Remove previous selection for this color type
            jQuery('.mvl-color-option[data-color-type="' + colorType + '"]').removeClass('selected');
            // Select current color
            jQuery(this).addClass('selected');
            
            // Store selected colors in the selected trim data
            var $selectedTrim = jQuery('.mvl-trim-item.selected');
            if ($selectedTrim.length > 0) {
                var vehicleData = JSON.parse(decodeURIComponent($selectedTrim.data('vehicle-data')));
                
                if (!vehicleData.selected_colors) {
                    vehicleData.selected_colors = {};
                }
                
                vehicleData.selected_colors[colorType] = {
                    name: colorName,
                    rgb: colorRgb
                };
                
                $selectedTrim.data('vehicle-data', encodeURIComponent(JSON.stringify(vehicleData)));
            }
        }
        
        isChanged = true;
    });
}

function displayVinData(vehicleData) {
    let $infoContainer = jQuery('.mvl-options-settings-tab-content-item[data-tab="vin"] .mvl-options-settings-tab-content-item-info, .modal-body-inner-tab-content-item[data-tab="vin"] .modal-body-inner-tab-content-item-info');
    let $innerContainer = jQuery('.mvl-options-settings-tab-content-item[data-tab="vin"] .mvl-options-settings-tab-content-item-info-inner, .modal-body-inner-tab-content-item[data-tab="vin"] .modal-body-inner-tab-content-item-info-inner');

    $infoContainer.removeClass('empty-info');
    $innerContainer.empty();

    if (vehicleData && vehicleData.Results && vehicleData.Results.length > 0) {
        let vehicleInfo = vehicleData.Results[0];
        if (!vinProviderFields) {
            displayVinError('Provider fields not loaded yet. Please try again.');
            return;
        }

        let vinDataList = '<div class="mvl-vin-data-list" data-vehicle-data="' + encodeURIComponent(JSON.stringify(vehicleInfo)) + '">';
        let foundFieldsCount = 0;

        Object.keys(vinProviderFields).forEach(function(fieldKey) {
            let fieldLabel = vinProviderFields[fieldKey];
            // Extract original field name without provider prefix
            let originalFieldKey = fieldKey;
            if (fieldKey.includes('_')) {
                originalFieldKey = fieldKey.split('_').slice(1).join('_');
            }

            if (vehicleInfo[originalFieldKey] && vehicleInfo[originalFieldKey] !== '' && vehicleInfo[originalFieldKey] !== 'Not Applicable') {
                vinDataList += '<div class="mvl-vin-data-item">';
                vinDataList += '<span class="mvl-vin-data-label">' + fieldLabel + ':</span>';
                vinDataList += '<span class="mvl-vin-data-value">' + vehicleInfo[originalFieldKey] + '</span>';
                vinDataList += '</div>';
                foundFieldsCount++;
            }
        });

        vinDataList += '</div>';

        if (foundFieldsCount > 0) {
            $innerContainer.append(vinDataList);
        } else {
            displayVinError('No valid vehicle data found for this VIN. Please try a different VIN.');
        }
    } else {
        displayVinError('No vehicle data found for this VIN. Please check the VIN number and try again.');
    }
}

function updateVinFields(vin) {
    let vinField = jQuery('input[name="other_details[vin_number]"], input[name="stm_vin"]');

    if (vinField.length === 0) {
        return;
    }

    vinField.val(vin);
    vinField.trigger('change');
}

function autoFillTitleField(vehicleData, dataType) {
    let $titleField = jQuery('#title, input[name="stm_car_main_title"]');
    let $titleSidebar = jQuery('.mvl-listing-manager-sidebar-title');
    let $titlePreview = jQuery('.mvl-listing-preview-card-title-value');

    if ($titleField.length === 0 ) {
        return;
    }

    let titleText = '';
    if (dataType === 'ymmt') {
        // For YMMT data use trim name
        if (vehicleData.trim) {
            titleText = vehicleData.trim;
        }
    } else if (dataType === 'vin') {
        // For VIN data use first 5 fields
        let titleParts = [];
        let fieldCount = 0;

        // Collect data from first 5 fields
        Object.keys(vinProviderFields).forEach(function(fieldKey) {
            if (fieldCount >= 5) return; // Limit to 5 fields

            let originalFieldKey = fieldKey;
            if (fieldKey.includes('_')) {
                originalFieldKey = fieldKey.split('_').slice(1).join('_');
            }

            if (vehicleData[originalFieldKey] && vehicleData[originalFieldKey] !== '' && vehicleData[originalFieldKey] !== 'Not Applicable') {
                titleParts.push(vehicleData[originalFieldKey]);
                fieldCount++;
            }
        });

        titleText = titleParts.join(' ');
    }

    if (titleText) {
        $titleField.val(titleText);
        $titleSidebar.html(titleText);
        $titlePreview.html(titleText);
        $titleField.trigger('change'); // Trigger change event to update UI
    }
}

function closeCarInfoModal() {
    jQuery('.mvl-listing-manager-modal').removeClass('active');
    jQuery('body').removeClass('active mvl-popup-overlay');
    jQuery('.mvl-listing-manager-modal').remove();
}

function getVinSearchAutoCompleteVehicle(vin) {
    let $wrapper = jQuery('.mvl-options-settings-tab-content-item-wrapper[data-tab="vin"], .modal-body-inner-tab-content-item-info');
    let $searchBtn = jQuery('#vin_search_auto_complete_vin_search_btn');
    let $vinInput = jQuery('input[name="vin_search_auto_complete_vin"]');
    let $saveBtn = jQuery('#save-car-info-auto-complete, #save-car-info-auto-complete-add-car-modal');

    // Check VIN validity
    if (vin.length < 17) {
        displayVinError('VIN must be at least 17 characters long');
        return;
    }

    $wrapper.addClass('loading');

    // Check if provider fields are loaded
    if (!vinProviderFields) {
        loadVinProviderFields();
        setTimeout(function() {
            if (vinProviderFields) {
                getVinSearchAutoCompleteVehicle(vin);
            } else {
                $wrapper.removeClass('loading');
                displayVinError('Failed to load provider configuration. Please try again.');
            }
        }, 1000);
        return;
    }

    jQuery.ajax({
        url: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.ajaxurl : (typeof ajaxurl !== 'undefined' ? ajaxurl : '/wp-admin/admin-ajax.php'),
        type: 'POST',
        data: {
            action: 'get_vin_search_auto_complete_vehicle',
            nonce: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.nonce : (typeof nonce !== 'undefined' ? nonce : ''),
            vin: vin
        },
        success: function(response) {
            $wrapper.removeClass('loading');
            $saveBtn.removeClass('disabled');

            if (response.success && response.data.vehicle) {
                displayVinData(response.data.vehicle);
                isChanged = true;
            } else {
                console.error('Error loading VIN vehicle data:', response.data.message);
                displayVinError(response.data.message || 'No vehicle data found for this VIN');
            }
        },
        error: function(xhr, status, error) {
            $wrapper.removeClass('loading');
            console.error('AJAX Error loading VIN vehicle data:', error);
            displayVinError('Connection error occurred. Please try again.');
        }
    });
}

function clearVinResults() {
    let $infoContainer = jQuery('.mvl-options-settings-tab-content-item[data-tab="vin"] .mvl-options-settings-tab-content-item-info, .modal-body-inner-tab-content-item[data-tab="vin"] .modal-body-inner-tab-content-item-info');
    let $innerContainer = jQuery('.mvl-options-settings-tab-content-item[data-tab="vin"] .mvl-options-settings-tab-content-item-info-inner, .modal-body-inner-tab-content-item[data-tab="vin"] .modal-body-inner-tab-content-item-info-inner');
    $infoContainer.addClass('empty-info');
    $innerContainer.empty();

    isChanged = false;
}

function displayVinError(message) {
    let $infoContainer = jQuery('.mvl-options-settings-tab-content-item[data-tab="vin"] .mvl-options-settings-tab-content-item-info, .modal-body-inner-tab-content-item[data-tab="vin"] .modal-body-inner-tab-content-item-info');
    let $innerContainer = jQuery('.mvl-options-settings-tab-content-item[data-tab="vin"] .mvl-options-settings-tab-content-item-info-inner, .modal-body-inner-tab-content-item[data-tab="vin"] .modal-body-inner-tab-content-item-info-inner');

    $infoContainer.addClass('empty-info');
    $innerContainer.empty();

    let errorHtml = '<div class="mvl-vin-error">';
    errorHtml += '<p class="mvl-vin-error-text">' + message + '</p>';
    errorHtml += '<div class="mvl-vin-error-icon">';
    errorHtml += '<i class="motors-icons-warning"></i>';
    errorHtml += '</div>';
    errorHtml += '</div>';

    $innerContainer.append(errorHtml);
}

function apply_fields_to_listing(data) {
    let $wrapper = jQuery('.mvl-options-settings-tab-content-item-wrapper[data-tab="ymmt"]');
    let $selectedTrim = $wrapper.find('.mvl-trim-item.selected');

    if ($selectedTrim.length === 0) {
        return;
    }

    let vehicleData = data;
    let listingManagerContent = jQuery('.mvl-listing-manager-content-body-inner');
    if (!vehicleData) {
        return;
    }

    // Add selected colors to vehicle data if they exist (only for CarAPI provider)
    if (vehicleData.provider_id === 'carapi' && vehicleData.selected_colors) {
        if (vehicleData.selected_colors.exterior) {
            vehicleData.exterior_color = vehicleData.selected_colors.exterior.name;
            vehicleData.exterior_color_rgb = vehicleData.selected_colors.exterior.rgb;
        }
        if (vehicleData.selected_colors.interior) {
            vehicleData.interior_color = vehicleData.selected_colors.interior.name;
            vehicleData.interior_color_rgb = vehicleData.selected_colors.interior.rgb;
        }
    }

    // Show loading indicator
    listingManagerContent.addClass('loading');

    jQuery.ajax({
        url: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.ajaxurl : (typeof ajaxurl !== 'undefined' ? ajaxurl : '/wp-admin/admin-ajax.php'),
        type: 'POST',
        data: {
            action: 'apply_fields_to_listing',
            nonce: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.nonce : (typeof nonce !== 'undefined' ? nonce : ''),
            vehicle_data: vehicleData,
            data_type: 'ymmt'
        },
        success: function(response) {

            if (response.success) {
                // Apply fields to listing manager
                applyFieldsToManager(response.data.applied_fields);
                // Also apply default meta fields if present (e.g. city/highway mpg)
                if (response.data.applied_meta) {
                    applyMetaToManager(response.data.applied_meta);
                }
                // Auto-fill title field
                autoFillTitleField(vehicleData, 'ymmt');
                // Close modal
                closeCarInfoModal();
                isChanged = false;
                listingManagerContent.removeClass('loading');
                jQuery('#save-car-info-auto-complete').removeClass('mvl-button-loading');
            }
        },
        error: function(xhr, status, error) {
            listingManagerContent.removeClass('loading');
            console.error('AJAX Error applying fields:', error);
        }
    });
}

function applyVinDataToListing(vehicleData) {
    let listingManagerContent = jQuery('.mvl-listing-manager-content-body-inner');

    if (!vehicleData) {
        return;
    }

    // Show loading indicator
    listingManagerContent.addClass('loading');

    jQuery.ajax({
        url: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.ajaxurl : (typeof ajaxurl !== 'undefined' ? ajaxurl : '/wp-admin/admin-ajax.php'),
        type: 'POST',
        data: {
            action: 'apply_fields_to_listing',
            nonce: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.nonce : (typeof nonce !== 'undefined' ? nonce : ''),
            vehicle_data: vehicleData,
            data_type: 'vin'
        },
        success: function(response) {
            // Auto-fill title field
            autoFillTitleField(vehicleData, 'vin');
            if (response.success) {
                // Apply fields to listing manager
                applyFieldsToManager(response.data.applied_fields);
                // Also apply default meta fields if present (e.g. city/highway mpg)
                if (response.data.applied_meta) {
                    applyMetaToManager(response.data.applied_meta);
                }

                // Close modal
                closeCarInfoModal();
                isChanged = false;
                listingManagerContent.removeClass('loading');
                jQuery('#save-car-info-auto-complete').removeClass('mvl-button-loading');
            } else {
            }
        },
        error: function(xhr, status, error) {
            listingManagerContent.removeClass('loading');
            console.error('AJAX Error applying VIN fields:', error);
        }
    });
}

function applyFieldsToManager(appliedFields) {
    if (!appliedFields || Object.keys(appliedFields).length === 0) {
        return;
    }

    // First, update fields on the server
    let listingId = typeof stm_vehicles_listing !== 'undefined' ? stm_vehicles_listing.listing_id : 0;

    jQuery.ajax({
        url: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.ajaxurl : (typeof ajaxurl !== 'undefined' ? ajaxurl : '/wp-admin/admin-ajax.php'),
        type: 'POST',
        data: {
            action: 'update_options_fields_after_terms',
            nonce: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.nonce : (typeof nonce !== 'undefined' ? nonce : ''),
            listing_id: listingId
        },
        success: function(response) {
            if (response.success) {
                // Update fields HTML
                let $optionsWrapper = jQuery('.mvl-listing-manager-content-body-page-option-wrapper, .modal-body-inner-content-body-page-option-wrapper');
                if ($optionsWrapper.length > 0) {
                    $optionsWrapper.html(response.data.html);
                }

                // Initialize select2 for all select fields
                $optionsWrapper.find('select').each(function() {
                    let $select = jQuery(this);
                    if (!$select.hasClass('select2-hidden-accessible')) {
                        $select.select2({
                            width: '100%',
                            minimumResultsForSearch: 10,
                            placeholder: function () {
                                return $select.find('option:first').text();
                            },
                            templateResult: function (data) {
                                if (!data.id) {
                                    return jQuery('<span class="mvl-placeholder">' + data.text + '</span>');
                                }
                                return data.text;
                            },
                            templateSelection: function (data) {
                                if (!data.id) {
                                    return jQuery('<span class="mvl-placeholder">' + data.text + '</span>');
                                }
                                return data.text;
                            }
                        });
                    }
                });

                // Now apply values to updated fields
                Object.keys(appliedFields).forEach(function(fieldSlug) {
                    let fieldData = appliedFields[fieldSlug];
                    let $field = jQuery('input[name="option[numeric][' + fieldSlug + ']"], select[name="option[terms][' + fieldSlug + ']"], input[name="price[' + fieldSlug + ']"]');

                    if ($field.length > 0) {
                        if (fieldData.type === 'price') {
                            // For price fields - use price input
                            let $priceField = jQuery('input[name="price[' + fieldSlug + ']"], input[name="stm_car_price"]');
                            if ($priceField.length > 0) {
                                $priceField.val(fieldData.value);
                                $priceField.trigger('change');
                            }
                        } else if (fieldData.type === 'numeric') {
                            // For numeric fields
                            $field.val(fieldData.value);
                            $field.trigger('change');
                        } else if (fieldData.type === 'term') {
                            // For term fields
                            // Check if option with this value exists in select
                            let $option = $field.find('option[value="' + fieldData.value + '"]');

                            if ($option.length === 0 && fieldData.is_new) {
                                // If option does not exist and this is a new term, add it
                                $field.append('<option value="' + fieldData.value + '">' + fieldData.term_name + '</option>');
                            }

                            // Set value
                            $field.val(fieldData.value);
                            $field.trigger('change');

                            // If select2, force update
                            if ($field.hasClass('select2-hidden-accessible')) {
                                // Destroy and re-init select2 to update options
                                $field.select2('destroy');
                                $field.select2({
                                    width: '100%',
                                    minimumResultsForSearch: 10,
                                    placeholder: function () {
                                        return $field.find('option:first').text();
                                    },
                                    templateResult: function (data) {
                                        if (!data.id) {
                                            return jQuery('<span class="mvl-placeholder">' + data.text + '</span>');
                                        }
                                        return data.text;
                                    },
                                    templateSelection: function (data) {
                                        if (!data.id) {
                                            return jQuery('<span class="mvl-placeholder">' + data.text + '</span>');
                                        }
                                        return data.text;
                                    }
                                });
                                $field.val(fieldData.value);
                                $field.trigger('change');
                            }
                        }
                    }
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('Error updating fields:', error);
        }
    });
}

// Format date from provider to DD/MM/YYYY (e.g., 2016-04-12 -> 12/04/2016)
function formatDateToDDMMYYYY(value) {
    if (!value) return value;
    if (typeof value === 'string') {
        var isoMatch = value.match(/^(\d{4})[-\/.](\d{2})[-\/.](\d{2})$/);
        if (isoMatch) {
            var y = isoMatch[1];
            var m = isoMatch[2];
            var d = isoMatch[3];
            return d + '/' + m + '/' + y;
        }
        var ddmmyyyy = value.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
        if (ddmmyyyy) {
            return value; // already in desired format
        }
    }
    var parsed = new Date(value);
    if (!isNaN(parsed)) {
        var dd = String(parsed.getDate()).padStart(2, '0');
        var mm = String(parsed.getMonth() + 1).padStart(2, '0');
        var yyyy = parsed.getFullYear();
        return dd + '/' + mm + '/' + yyyy;
    }
    return value;
}

function applyMetaToManager(appliedMeta) {
    if (!appliedMeta || Object.keys(appliedMeta).length === 0) {
        return;
    }

    Object.keys(appliedMeta).forEach(function(metaKey) {
        var value = appliedMeta[metaKey];
        
        // Check if this is a price field by looking at the listing options
        var isPriceField = false;
        var listingOptions = typeof stm_vehicle_listing_options !== 'undefined' ? stm_vehicle_listing_options : [];
        
        for (var i = 0; i < listingOptions.length; i++) {
            if (listingOptions[i].slug === metaKey && listingOptions[i].field_type === 'price') {
                isPriceField = true;
                break;
            }
        }
        
        var $field;
        if (isPriceField) {
            // For price fields, use price input
            $field = jQuery('input[name="price[' + metaKey + ']"]');
        } else {
            // For other fields, use other_details input
            $field = jQuery('input[name="other_details[' + metaKey + ']"]');
        }
        
        if (metaKey === 'registration_date') {
            value = formatDateToDDMMYYYY(value);
        }
        
        if ($field.length > 0) {
            $field.val(value);
            $field.trigger('change');
        }
    });
}

function initAddCarModal() {
    initTabs();
    initYMMTFields();
    initVinTab();
    loadVinProviderFields();
    initSelect2();
}

// ADD CAR FORM FUNCTIONS

/**
 * Apply VIN data to Add Car form fields
 * @param {Object} vehicleData - Vehicle data from VIN lookup
 */
function applyVinDataToAddCarForm(vehicleData) {
    if (!vehicleData) {
        console.error('No vehicle data provided');
        return;
    }


    jQuery.ajax({
        url: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.ajaxurl : (typeof ajaxurl !== 'undefined' ? ajaxurl : '/wp-admin/admin-ajax.php'),
        type: 'POST',
        data: {
            action: 'apply_fields_to_add_car_form',
            nonce: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.nonce : (typeof nonce !== 'undefined' ? nonce : ''),
            vehicle_data: vehicleData,
            data_type: 'vin'
        },
        success: function(response) {
            jQuery('#save-car-info-auto-complete-add-car-modal').removeClass('mvl-button-loading');
            let vinNumber = vehicleData.VIN || vehicleData.vin || vehicleData.vin_number || '';

            if (response.success) {
                // Apply fields to Add Car form
                applyFieldsToAddCarForm(response.data.applied_fields);
                updateVinFields(vinNumber);
                autoFillTitleField(vehicleData, 'vin');
                
                // Close modal
                closeAddCarModal();
            } else {
                console.error('Error applying VIN data to Add Car form:', response.data.message);
            }
        },
        error: function(xhr, status, error) {
            jQuery('#save-car-info-auto-complete-add-car-modal').removeClass('mvl-button-loading');
            console.error('AJAX Error applying VIN data to Add Car form:', error);
        }
    });
}

/**
 * Apply YMMT data to Add Car form fields
 * @param {Object} vehicleData - Vehicle data from YMMT lookup
 */
function applyYmmtDataToAddCarForm(vehicleData) {
    if (!vehicleData) {
        console.error('No vehicle data provided');
        return;
    }


    jQuery.ajax({
        url: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.ajaxurl : (typeof ajaxurl !== 'undefined' ? ajaxurl : '/wp-admin/admin-ajax.php'),
        type: 'POST',
        data: {
            action: 'apply_fields_to_add_car_form',
            nonce: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.nonce : (typeof nonce !== 'undefined' ? nonce : ''),
            vehicle_data: vehicleData,
            data_type: 'ymmt'
        },
        success: function(response) {
            jQuery('#save-car-info-auto-complete-add-car-modal').removeClass('mvl-button-loading');

            if (response.success) {
                // Apply fields to Add Car form
                applyFieldsToAddCarForm(response.data.applied_fields);
                autoFillTitleField(vehicleData, 'ymmt');
                
                // Close modal
                closeAddCarModal();
            } else {
                console.error('Error applying YMMT data to Add Car form:', response.data.message);
            }
        },
        error: function(xhr, status, error) {
            jQuery('#save-car-info-auto-complete-add-car-modal').removeClass('mvl-button-loading');
            console.error('AJAX Error applying YMMT data to Add Car form:', error);
        }
    });
}

/**
 * Apply fields to Add Car form elements
 * @param {Object} appliedFields - Fields to apply
 */
function applyFieldsToAddCarForm(appliedFields) {
    if (!appliedFields || Object.keys(appliedFields).length === 0) {
        return;
    }

    Object.keys(appliedFields).forEach(function(fieldSlug) {
        let fieldData = appliedFields[fieldSlug];
        
        // Handle different field types
        if (fieldData.type === 'numeric') {
            // For numeric fields - try multiple selectors
            let $field = jQuery('input[name="stm_s_s_' + fieldSlug + '"]');
            if ($field.length === 0) {
                $field = jQuery('input[name="stm_f_s[' + fieldSlug + ']"]');
            }
            if ($field.length > 0) {
                $field.val(fieldData.value);
                $field.addClass('stm_has_value');
                $field.trigger('change');
            }
        } else if (fieldData.type === 'price') {
            // For price fields - use price input
            let $priceField = jQuery('input[name="stm_car_price"]');
            if ($priceField.length > 0) {
                $priceField.val(fieldData.value);
                $priceField.trigger('change');
            }
        } else if (fieldData.type === 'term') {
            // For term fields - try multiple selectors with different naming patterns
            let $field = jQuery('select[name="stm_s_s_' + fieldSlug + '"]');
            
            if ($field.length === 0) {
                // Try stm_f_s[field_slug] format
                $field = jQuery('select[name="stm_f_s[' + fieldSlug + ']"]');
            }
            
            if ($field.length === 0) {
                // Try stm_f_s[field_slug] with dash to underscore conversion (like make-model -> make_pre_model)
                let convertedSlug = fieldSlug.replace(/-/g, '_pre_');
                $field = jQuery('select[name="stm_f_s[' + convertedSlug + ']"]');
            }
            
            if ($field.length > 0) {
                // Check if option with this value exists
                let $option = $field.find('option[value="' + fieldData.value + '"]');
                
                if ($option.length === 0) {
                    // Add new option if it doesn't exist
                    $field.append('<option value="' + fieldData.value + '">' + fieldData.term_name + '</option>');
                }
                
                // Set value
                if ($field.hasClass('select2-hidden-accessible')) {
                    // For select2, use the select2 API
                    $field.val(fieldData.value).trigger('change.select2');
                } else {
                    $field.val(fieldData.value);
                    $field.trigger('change');
                }
            }
        }
    });
}

/**
 * Close Add Car modal
 */
function closeAddCarModal() {
    jQuery('#car-autocomplete-modal').removeClass('active');
    jQuery('body').removeClass('modal-open');
    jQuery('#car-autocomplete-modal').remove();
    jQuery('#add-car-autocomplete-btn').removeClass('disabled');
}

function loadAddCarModal() {
    var listingId = typeof stm_vehicles_listing !== 'undefined' ? stm_vehicles_listing.listing_id : 0;
    var body = jQuery('body');

    jQuery.ajax({
        url: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.ajaxurl : (typeof ajaxurl !== 'undefined' ? ajaxurl : '/wp-admin/admin-ajax.php'),
        type: 'POST',
        data: {
            action: 'load_add_car_autocomplete_modal',
            nonce: typeof car_info_auto_complete_vars !== 'undefined' ? car_info_auto_complete_vars.nonce : (typeof nonce !== 'undefined' ? nonce : ''),
            listing_id: listingId
        },
        success: function(response) {
            if (response.success) {
                body.append(response.data.html);
                body.addClass('modal-open');
                jQuery('#car-autocomplete-modal').addClass('active');
                initAddCarModal();
                jQuery('#add-car-autocomplete-btn').removeClass('mvl-button-loading');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error loading add car modal:', error);
        }
    });
}
