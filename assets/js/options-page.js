/**
 * Options Page JavaScript
 *
 * @package emptytheme
 */

(function($) {
    'use strict';

    // DOM Ready
    $(document).ready(function() {
        initPreloader();
        initMaintenanceMode();
        initOptionsPageFeatures();
    });

    /**
     * Initialize preloader functionality
     */
    function initPreloader() {
        const preloaderEnabled = window.emptythemeOptions && window.emptythemeOptions.preloaderEnabled;

        if (!preloaderEnabled) {
            return;
        }

        // Show preloader on page load
        showPreloader();

        // Hide preloader when page is fully loaded
        $(window).on('load', function() {
            hidePreloader();
        });

        // Fallback: hide preloader after 5 seconds
        setTimeout(function() {
            hidePreloader();
        }, 5000);
    }

    /**
     * Show preloader
     */
    function showPreloader() {
        const $preloader = $('#preloader');

        if ($preloader.length === 0) {
            return;
        }

        $preloader.removeClass('hidden removed').show();

        // Add loading text animation
        const $content = $preloader.find('.preloader-content');
        if ($content.length > 0) {
            $content.attr('data-text', 'Loading...');
        }
    }

    /**
     * Hide preloader
     */
    function hidePreloader() {
        const $preloader = $('#preloader');

        if ($preloader.length === 0) {
            return;
        }

        $preloader.addClass('hidden');

        // Remove from DOM after animation
        setTimeout(function() {
            $preloader.addClass('removed');
        }, 500);
    }

    /**
     * Initialize maintenance mode functionality
     */
    function initMaintenanceMode() {
        const maintenanceMode = window.emptythemeOptions && window.emptythemeOptions.maintenanceMode;

        if (!maintenanceMode) {
            return;
        }

        // Add maintenance mode indicator to admin bar
        addMaintenanceIndicator();

        // Add maintenance mode notice to frontend
        addMaintenanceNotice();
    }

    /**
     * Add maintenance mode indicator to admin bar
     */
    function addMaintenanceIndicator() {
        if (!$('#wpadminbar').length) {
            return;
        }

        const $adminBar = $('#wpadminbar');
        const $maintenanceItem = $(`
            <li id="wp-admin-bar-maintenance-mode">
                <a href="#" class="ab-item">
                    <span class="ab-icon">⚠️</span>
                    <span class="ab-label">Maintenance Mode</span>
                </a>
            </li>
        `);

        $adminBar.find('#wp-admin-bar-top-secondary').prepend($maintenanceItem);

        // Add click handler to show maintenance info
        $maintenanceItem.on('click', function(e) {
            e.preventDefault();
            showMaintenanceInfo();
        });
    }

    /**
     * Add maintenance mode notice to frontend
     */
    function addMaintenanceNotice() {
        if ($('body').hasClass('logged-in')) {
            return;
        }

        const $notice = $(`
            <div class="maintenance-notice" style="
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                background: #f39c12;
                color: #fff;
                text-align: center;
                padding: 10px;
                z-index: 9998;
                font-weight: 500;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            ">
                🚧 Site is currently under maintenance. We'll be back soon!
            </div>
        `);

        $('body').prepend($notice);

        // Auto-hide after 10 seconds
        setTimeout(function() {
            $notice.fadeOut();
        }, 10000);
    }

    /**
     * Show maintenance mode information
     */
    function showMaintenanceInfo() {
        const $modal = $(`
            <div class="maintenance-info-modal" style="
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: #fff;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.3);
                z-index: 100000;
                max-width: 500px;
                text-align: center;
            ">
                <h3>🚧 Maintenance Mode Active</h3>
                <p>Your site is currently in maintenance mode. Visitors will see a "Site under construction" page.</p>
                <p><strong>Only logged-in users and administrators can see the normal site.</strong></p>
                <button type="button" class="button button-primary" aria-label="Close this dialog">Got it!</button>
            </div>
        `);

        const $overlay = $(`
            <div class="maintenance-info-overlay" style="
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 99999;
            "></div>
        `);

        // Add click handlers
        $modal.find('button').on('click', function() {
            $modal.remove();
            $overlay.remove();
        });

        $overlay.on('click', function() {
            $modal.remove();
            $overlay.remove();
        });

        $('body').append($modal).append($overlay);

        // Focus management
        $modal.find('button').focus();
    }

    /**
     * Initialize options page specific features
     */
    function initOptionsPageFeatures() {
        // Add character counters to textareas
        addCharacterCounters();

        // Add field validation
        addFieldValidation();

        // Add field dependencies
        addFieldDependencies();

        // Initialize media library for logo upload
        initMediaLibrary();

        // Sync TinyMCE into the textarea before Settings API save.
        $('.theme-settings form').on('submit', function() {
            if (typeof tinymce !== 'undefined') {
                tinymce.triggerSave();
            }
        });
    }

    /**
     * Add character counters to textareas
     */
    function addCharacterCounters() {
        $('.large-text, .code').each(function() {
            const $textarea = $(this);
            const maxLength = $textarea.attr('maxlength') || 1000;

            const $counter = $(`
                <div class="char-counter" style="
                    font-size: 12px;
                    color: #666;
                    margin-top: 5px;
                    text-align: right;
                ">0 / ${maxLength}</div>
            `);

            $textarea.after($counter);

            $textarea.on('input', function() {
                const length = $(this).val().length;
                const remaining = maxLength - length;

                $counter.text(`${length} / ${maxLength}`);

                if (remaining < 100) {
                    $counter.css('color', remaining < 50 ? '#d63638' : '#f39c12');
                } else {
                    $counter.css('color', '#666');
                }
            });
        });
    }

    /**
     * Add field validation
     */
    function addFieldValidation() {
        $('form').on('submit', function(e) {
            let hasErrors = false;

            // Clear previous errors
            $('.field-error').removeClass('field-error');
            $('.error-message').remove();

            // Validate required fields
            $('input[required], textarea[required]').each(function() {
                const $field = $(this);
                const value = $field.val().trim();

                if (value === '') {
                    $field.addClass('field-error');
                    showFieldError($field, 'This field is required.');
                    hasErrors = true;
                }
            });

            // Validate email format
            const $email = $('#email');
            if ($email.val() && !isValidEmail($email.val())) {
                $email.addClass('field-error');
                showFieldError($email, 'Please enter a valid email address.');
                hasErrors = true;
            }

            // Validate phone format
            const $phone = $('#phone');
            if ($phone.val() && !isValidPhone($phone.val())) {
                $phone.addClass('field-error');
                showFieldError($phone, 'Please enter a valid phone number.');
                hasErrors = true;
            }

            if (hasErrors) {
                e.preventDefault();
                showFormError('Please fix the errors above before saving.');
                return false;
            }
        });
    }

    /**
     * Show field error message
     */
    function showFieldError($field, message) {
        const $error = $(`
            <div class="error-message" style="
                color: #d63638;
                font-size: 12px;
                margin-top: 5px;
                font-style: italic;
            ">${message}</div>
        `);

        $field.after($error);
    }

    /**
     * Show form error message
     */
    function showFormError(message) {
        const $error = $(`
            <div class="form-error" style="
                background: #d63638;
                color: #fff;
                padding: 15px;
                border-radius: 5px;
                margin-bottom: 20px;
                text-align: center;
            ">${message}</div>
        `);

        $('.theme-settings h1').after($error);

        // Auto-hide after 5 seconds
        setTimeout(function() {
            $error.fadeOut();
        }, 5000);
    }

    /**
     * Add field dependencies
     */
    function addFieldDependencies() {
        // Show/hide fields based on maintenance mode
        $('#maintenance_mode').on('change', function() {
            const isChecked = $(this).is(':checked');

            if (isChecked) {
                showMaintenanceFields();
            } else {
                hideMaintenanceFields();
            }
        });

        // Show/hide fields based on preloader toggle
        $('#preloader_enabled').on('change', function() {
            syncPreloaderFieldsVisibility(false);
        });

        $(document).on('change', '.preloader-display-radio', function() {
            syncPreloaderPagesField(false);
        });

        $(document).on('input search', '#preloader_pages_search', function() {
            filterPreloaderPages($(this).val());
        });

        // Initial state
        syncPreloaderFieldsVisibility(true);
        if ($('#maintenance_mode').is(':checked')) {
            $('.maintenance-field').show();
        } else {
            $('.maintenance-field').hide();
        }
    }

    /**
     * Filter preloader page checkboxes by title (does not change checked state).
     *
     * @param {string} query Search string
     */
    function filterPreloaderPages(query) {
        const needle = String(query || '').trim().toLowerCase();
        const $options = $('.preloader-page-option');
        let visible = 0;

        $options.each(function() {
            const title = $(this).find('.preloader-page-option__text').text().toLowerCase();
            const match = !needle || title.indexOf(needle) !== -1;
            // Keep CSS flex: avoid jQuery .show() forcing display:block.
            this.style.display = match ? '' : 'none';
            if (match) {
                visible += 1;
            }
        });

        const $noMatch = $('.preloader-pages-list__no-match');
        if ($noMatch.length) {
            $noMatch.prop('hidden', visible > 0 || !needle);
        }
    }

    /**
     * Sync preloader-related field visibility
     *
     * @param {boolean} instant Skip animation on first paint
     */
    function syncPreloaderFieldsVisibility(instant) {
        const enabled = $('#preloader_enabled').is(':checked');

        if (enabled) {
            showPreloaderFields(instant);
            syncPreloaderPagesField(instant);
        } else {
            hidePreloaderFields(instant);
        }
    }

    /**
     * Show/hide selected-pages multi-select based on display mode
     *
     * @param {boolean} instant Skip animation on first paint
     */
    function syncPreloaderPagesField(instant) {
        const display = $('input[name="emptytheme_preloader_options[preloader_display]"]:checked').val();
        const $row = $('.preloader-pages-field');

        if (display === 'selected_pages' && $('#preloader_enabled').is(':checked')) {
            if (instant) {
                $row.show();
            } else {
                $row.slideDown();
            }
        } else if (instant) {
            $row.hide();
        } else {
            $row.slideUp();
        }
    }

    /**
     * Show maintenance-related fields
     */
    function showMaintenanceFields() {
        $('.maintenance-field').slideDown(400, function() {
            reinitMaintenanceContactEditor();
        });
        showMaintenanceWarning();
    }

    /**
     * Hide maintenance-related fields
     */
    function hideMaintenanceFields() {
        $('.maintenance-field').slideUp();
        hideMaintenanceWarning();
    }

    /**
     * Re-bind TinyMCE after the maintenance row becomes visible.
     */
    function reinitMaintenanceContactEditor() {
        if (typeof tinymce === 'undefined' || !tinymce.get('maintenance_contact')) {
            return;
        }

        tinymce.execCommand('mceRemoveEditor', true, 'maintenance_contact');
        tinymce.execCommand('mceAddEditor', true, 'maintenance_contact');
    }

    /**
     * Show preloader-related fields
     *
     * @param {boolean} instant Skip animation on first paint
     */
    function showPreloaderFields(instant) {
        if (instant) {
            $('.preloader-field').show();
        } else {
            $('.preloader-field').slideDown();
        }
    }

    /**
     * Hide preloader-related fields
     *
     * @param {boolean} instant Skip animation on first paint
     */
    function hidePreloaderFields(instant) {
        if (instant) {
            $('.preloader-field').hide();
        } else {
            $('.preloader-field').slideUp();
        }
    }

    /**
     * Show maintenance mode warning
     */
    function showMaintenanceWarning() {
        const $warning = $(`
            <div class="maintenance-warning" style="
                background: #f39c12;
                color: #fff;
                padding: 15px;
                border-radius: 5px;
                margin: 20px 0;
                border-left: 4px solid #e67e22;
            ">
                <strong>⚠️ Warning:</strong> Enabling maintenance mode will hide your site from visitors.
                Only logged-in users and administrators will be able to see the normal site.
            </div>
        `);

        $('#maintenance_mode').closest('td').after($warning);
    }

    /**
     * Hide maintenance mode warning
     */
    function hideMaintenanceWarning() {
        $('.maintenance-warning').remove();
    }

    /**
     * Utility functions
     */
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function isValidPhone(phone) {
        const phoneRegex = /^[\+]?[0-9\s\-\(\)]{7,}$/;
        return phoneRegex.test(phone);
    }

    /**
     * Initialize media library for logo / preloader image upload
     */
    function initMediaLibrary() {
        let mediaUploader;
        let preloaderMediaUploader;

        // Upload logo button
        $('#upload_logo_button').on('click', function(e) {
            e.preventDefault();

            // If the uploader object has already been created, reopen the dialog
            if (mediaUploader) {
                mediaUploader.open();
                return;
            }

            // Create the media frame
            mediaUploader = wp.media({
                title: emptytheme_admin.strings.upload_title,
                button: {
                    text: emptytheme_admin.strings.upload_button
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            });

            // When a file is selected, run a callback
            mediaUploader.on('select', function() {
                const attachment = mediaUploader.state().get('selection').first().toJSON();

                // Update the hidden input with the attachment ID
                $('#logo_id').val(attachment.id);

                // Update the preview with the selected image
                $('#logo_preview').html(`<img src="${attachment.url}" alt="${attachment.alt}" style="max-width: 100%; max-height: 200px; width: auto; height: auto;" />`);

                // Update button text
                $('#upload_logo_button').text(emptytheme_admin.strings.change_logo);

                // Show remove button
                if (!$('#remove_logo_button').length) {
                    $('#upload_logo_button').after(`<button type="button" class="button button-link-delete" id="remove_logo_button">${emptytheme_admin.strings.remove_logo}</button>`);
                }
            });

            // Open the uploader dialog
            mediaUploader.open();
        });

        // Remove logo button
        $(document).on('click', '#remove_logo_button', function(e) {
            e.preventDefault();

            // Clear the hidden input
            $('#logo_id').val('');

            // Reset preview to default logo
            $('#logo_preview').html(`<img src="${emptytheme_admin.template_url}/assets/images/logo.svg" alt="Default Logo" style="max-width: 100%; max-height: 200px; width: auto; height: auto;" />`);

            // Update button text
            $('#upload_logo_button').text(emptytheme_admin.strings.upload_logo);

            // Hide remove button
            $('#remove_logo_button').remove();
        });

        $('#upload_preloader_image_button').on('click', function(e) {
            e.preventDefault();

            if (preloaderMediaUploader) {
                preloaderMediaUploader.open();
                return;
            }

            preloaderMediaUploader = wp.media({
                title: emptytheme_admin.strings.upload_image_title,
                button: {
                    text: emptytheme_admin.strings.upload_image_button
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            });

            preloaderMediaUploader.on('select', function() {
                const attachment = preloaderMediaUploader.state().get('selection').first().toJSON();

                $('#preloader_image_id').val(attachment.id);
                $('#preloader_image_preview').html(`<img src="${attachment.url}" alt="${attachment.alt}" style="max-width: 100%; max-height: 200px; width: auto; height: auto;" />`);
                $('#upload_preloader_image_button').text(emptytheme_admin.strings.change_image);

                if (!$('#remove_preloader_image_button').length) {
                    $('#upload_preloader_image_button').after(`<button type="button" class="button button-link-delete" id="remove_preloader_image_button">${emptytheme_admin.strings.remove_image}</button>`);
                }
            });

            preloaderMediaUploader.open();
        });

        $(document).on('click', '#remove_preloader_image_button', function(e) {
            e.preventDefault();

            $('#preloader_image_id').val('');
            $('#preloader_image_preview').html(`<img src="${emptytheme_admin.template_url}/assets/images/logo-dark.svg" alt="Default dark logo for preloader" style="max-width: 100%; max-height: 200px; width: auto; height: auto;" />`);
            $('#upload_preloader_image_button').text(emptytheme_admin.strings.upload_image);
            $('#remove_preloader_image_button').remove();
        });

        let maintenanceMediaUploader;

        $('#upload_maintenance_logo_button').on('click', function(e) {
            e.preventDefault();

            if (maintenanceMediaUploader) {
                maintenanceMediaUploader.open();
                return;
            }

            maintenanceMediaUploader = wp.media({
                title: emptytheme_admin.strings.upload_title,
                button: {
                    text: emptytheme_admin.strings.upload_button
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            });

            maintenanceMediaUploader.on('select', function() {
                const attachment = maintenanceMediaUploader.state().get('selection').first().toJSON();

                $('#maintenance_logo_id').val(attachment.id);
                $('#maintenance_logo_preview').html(`<img src="${attachment.url}" alt="${attachment.alt}" style="max-width: 100%; max-height: 200px; width: auto; height: auto;" />`);
                $('#upload_maintenance_logo_button').text(emptytheme_admin.strings.change_logo);

                if (!$('#remove_maintenance_logo_button').length) {
                    $('#upload_maintenance_logo_button').after(`<button type="button" class="button button-link-delete" id="remove_maintenance_logo_button">${emptytheme_admin.strings.remove_logo}</button>`);
                }
            });

            maintenanceMediaUploader.open();
        });

        $(document).on('click', '#remove_maintenance_logo_button', function(e) {
            e.preventDefault();

            $('#maintenance_logo_id').val('');
            $('#maintenance_logo_preview').html(`<img src="${emptytheme_admin.template_url}/assets/images/logo.svg" alt="Default Logo" style="max-width: 100%; max-height: 200px; width: auto; height: auto;" />`);
            $('#upload_maintenance_logo_button').text(emptytheme_admin.strings.upload_logo);
            $('#remove_maintenance_logo_button').remove();
        });
    }

    // Expose functions globally for use in shortcodes
    window.emptythemeOptions = {
        showPreloader: showPreloader,
        hidePreloader: hidePreloader,
        showMaintenanceInfo: showMaintenanceInfo
    };

})(jQuery);