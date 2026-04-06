(function() {
    'use strict';

    class MVL_FormsEditor {
        constructor() {
            this.draggedElement = null;
            this.draggedType = null;
            
            this.dropZone = null;
            this.placeholder = null;
            this.fieldCounter = 0;
            
            this.currentEditingField = null;
            this.originalModalData = null;
            this.editModalInitialized = false;
            
            this.saveProgress = null;
            this.saveProgressText = null;
            this.saveProgressTimeout = null;

            this.previewContainer = null;
            this.currentPreviewMode = 'desktop';
            this.currentFormSlug = null;

            this.init();
        }

        init() {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => this.initEditor());
            } else {
                this.initEditor();
            }
        }

        initEditor() {
            this.saveProgress = document.querySelector('.mvl-forms-editor-save-progress');
            this.saveProgressText = document.querySelector('.mvl-forms-editor-save-progress-text');
            
            this.initDraggableElements();
            this.initDropZones();
            this.initFormFields();
            this.initStepFields();
            this.initIconPicker();
            this.createPlaceholder();
            this.initPreview();
        }

        initDraggableElements() {
            const elements = document.querySelectorAll('.mvl-forms-editor-element-item');
            
            elements.forEach(element => {
                element.setAttribute('draggable', 'true');
                
                element.addEventListener('dragstart', (e) => {
                    this.cleanupDragStates();
                    
                    this.draggedType = element.dataset.elementType;
                    this.draggedElement = null;
                    
                    e.dataTransfer.effectAllowed = 'copy';
                    e.dataTransfer.setData('text/html', element.innerHTML);
                    
                    element.classList.add('dragging');
                    
                    this.resetPlaceholderWidth();
                    
                    this.showDropZoneHints();
                });

                element.addEventListener('dragend', (e) => {
                    element.classList.remove('dragging');
                    this.cleanupDragStates();
                });
            });
        }

        initDropZones() {
            const dropZones = document.querySelectorAll('.editable-zone');
            
            dropZones.forEach(zone => {
                zone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    if (this.draggedElement) {
                        e.dataTransfer.dropEffect = 'move';
                    } else {
                    e.dataTransfer.dropEffect = 'copy';
                    }
                    
                    this.handleDragOver(e, zone);
                });

                zone.addEventListener('dragleave', (e) => {
                    if (!zone.contains(e.relatedTarget)) {
                        zone.classList.remove('drag-over');
                        this.removePlaceholder();
                    }
                });

                zone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    zone.classList.remove('drag-over');
                    this.handleDrop(e, zone);
                });
            });
        }

        initFormFields() {
            const editableZones = document.querySelectorAll('.editable-zone');
            
            editableZones.forEach(zone => {
                this.initializeZoneChildren(zone);
            });
            
            document.querySelectorAll('.form-editable-field').forEach(field => {
                if (!field.dataset.draggableInitialized && !field.dataset.buttonsInitialized) {
                    this.prepareFieldForDragging(field);
                }
            });
            
            this.observeNewFields();
        }
        
        initializeZoneChildren(zone) {
            const children = Array.from(zone.children);
            
            children.forEach(child => {
                if (this.shouldMakeDraggable(child)) {
                    this.prepareFieldForDragging(child);
                }
            });
        }
        
        shouldMakeDraggable(element) {
            const excludedClasses = [
                'editable-zone-empty',
                'placeholder',
                'field-loading-wrapper',
                'field-error'
            ];
            
            return !excludedClasses.some(className => element.classList.contains(className));
        }
        
        prepareFieldForDragging(field) {
            field.setAttribute('data-editable', 'true');
            
            if (!field.classList.contains('form-field')) {
                field.classList.add('form-field');
            }
            
            const fieldType = field.dataset.fieldType;
            if (fieldType !== 'button') {
                    this.makeFieldDraggable(field);
            } else {
                this.initButtonField(field);
            }
        }
        
        observeNewFields() {
            const editableZones = document.querySelectorAll('.editable-zone');
            
            editableZones.forEach(zone => {
                const observer = new MutationObserver((mutations) => {
                    mutations.forEach((mutation) => {
                        mutation.addedNodes.forEach((node) => {
                            if (node.nodeType === Node.ELEMENT_NODE && this.shouldMakeDraggable(node)) {
                                this.prepareFieldForDragging(node);
                            }
                        });
                    });
                });
                
                observer.observe(zone, {
                    childList: true,
                    subtree: false
                });
            });
        }

        makeFieldDraggable(field) {
            if (field.dataset.draggableInitialized === 'true') {
                return;
            }
            
            field.setAttribute('draggable', 'true');
            field.dataset.draggableInitialized = 'true';
            
            field.addEventListener('dragstart', (e) => {
                this.handleFieldDragStart(e, field);
            });

            field.addEventListener('dragend', (e) => {
                this.handleFieldDragEnd(e, field);
            });
            
            field.addEventListener('dragover', (e) => {
                e.preventDefault();
                e.stopPropagation();
            });
            
            field.addEventListener('drop', (e) => {
                e.stopPropagation();
            });

            this.addDeleteButton(field);
        }
        
        initButtonField(field) {
            if (field.dataset.buttonsInitialized === 'true') {
                return;
            }
            
            field.dataset.buttonsInitialized = 'true';
            
            const editBtn = field.querySelector('.form-editable-edit-btn');
            const controlsWrapper = field.querySelector('.form-editable-controls');
            
            this.preventDragOnControls(controlsWrapper);
            this.attachEditHandler(editBtn);
        }
        
        handleFieldDragStart(e, field) {
                this.draggedElement = field;
                this.draggedType = field.dataset.fieldType || 'existing';
                
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/html', field.innerHTML);
                
                field.classList.add('dragging');
            
            this.copyWidthClassesToPlaceholder(field);
                
                setTimeout(() => {
                    field.style.opacity = '0.4';
                }, 0);
                
                this.showDropZoneHints();
        }

        handleFieldDragEnd(e, field) {
                field.classList.remove('dragging');
                field.style.opacity = '1';
            this.cleanupDragStates();
        }

        handleDragOver(e, zone) {
            zone.classList.add('drag-over');
            
            if (!this.placeholder.parentNode) {
                zone.appendChild(this.placeholder);
            }
            
            const afterElement = this.getDragAfterElement(zone, e.clientX, e.clientY);
            
            if (afterElement == null) {
                if (this.placeholder.parentNode !== zone || this.placeholder.nextSibling !== null) {
                zone.appendChild(this.placeholder);
                }
            } else {
                if (this.placeholder.nextSibling !== afterElement) {
                zone.insertBefore(this.placeholder, afterElement);
                }
            }
        }

        async handleDrop(e, zone) {
            const afterElement = this.getDragAfterElement(zone, e.clientX, e.clientY);
            
            if (this.draggedElement) {
                if (afterElement == null) {
                    zone.appendChild(this.draggedElement);
                } else {
                    zone.insertBefore(this.draggedElement, afterElement);
                }
            } else if (this.draggedType) {
                await this.createNewField(this.draggedType, zone, afterElement);
            }
            
            this.cleanupDragStates();
            this.draggedElement = null;
            this.draggedType = null;
        }

        getDragAfterElement(container, x, y) {
            const draggableElements = [...container.querySelectorAll('.form-field[data-editable="true"]:not(.dragging):not(.placeholder)')];
            
            const rows = [];
            draggableElements.forEach(child => {
                const box = child.getBoundingClientRect();
                const rowIndex = rows.findIndex(row => {
                    return Math.abs(row.top - box.top) < 10;
                });
                
                if (rowIndex === -1) {
                    rows.push({ top: box.top, bottom: box.bottom, elements: [{ element: child, box }] });
                } else {
                    rows[rowIndex].elements.push({ element: child, box });
                }
            });
            
            const currentRow = rows.find(row => y >= row.top && y <= row.bottom);
            
            if (currentRow) {
                for (const item of currentRow.elements) {
                    const centerX = item.box.left + item.box.width / 2;
                    if (x < centerX) {
                        return item.element;
                    }
                }
            }
            
            return draggableElements.reduce((closest, child) => {
                const box = child.getBoundingClientRect();
                const offset = y - box.top - box.height / 2;
                
                if (offset < 0 && offset > closest.offset) {
                    return { offset: offset, element: child };
                } else {
                    return closest;
                }
            }, { offset: Number.NEGATIVE_INFINITY }).element;
        }

        createPlaceholder() {
            this.placeholder = document.createElement('div');
            this.placeholder.className = 'form-field placeholder';
            this.placeholder.innerHTML = '<div class="placeholder-inner">Drag element here to build your form</div>';
        }

        copyWidthClassesToPlaceholder(sourceElement) {
            const widthClasses = ['field-half-width', 'field-one-third-width', 'field-two-thirds-width', 'field-full-width'];
            
            widthClasses.forEach(cls => this.placeholder.classList.remove(cls));
            
            widthClasses.forEach(cls => {
                if (sourceElement.classList.contains(cls)) {
                    this.placeholder.classList.add(cls);
                }
            });
        }

        resetPlaceholderWidth() {
            const widthClasses = ['field-half-width', 'field-one-third-width', 'field-two-thirds-width'];
            widthClasses.forEach(cls => this.placeholder.classList.remove(cls));
            this.placeholder.classList.add('field-full-width');
        }

        removePlaceholder() {
            if (this.placeholder && this.placeholder.parentNode) {
                this.placeholder.parentNode.removeChild(this.placeholder);
            }
        }

        async createNewField(type, zone, afterElement) {
            this.fieldCounter++;
            const fieldId = `new_${type}_${this.fieldCounter}_${Date.now()}`;
            
            const draggedElement = document.querySelector('.mvl-forms-editor-element-item[data-element-type="' + type + '"]');
            const fieldName = draggedElement ? draggedElement.dataset.elementName || type : type;
            const fieldIcon = draggedElement ? draggedElement.dataset.elementIcon || '' : '';
            
            const loadingPlaceholder = document.createElement('div');
            loadingPlaceholder.className = 'form-field field-loading-wrapper';
            loadingPlaceholder.innerHTML = '<div class="field-loading">Loading...</div>';
            
            if (afterElement == null) {
                zone.appendChild(loadingPlaceholder);
            } else {
                zone.insertBefore(loadingPlaceholder, afterElement);
            }
            
            try {
            const fieldHTML = await this.loadTemplateViaAjax(type, fieldName, fieldIcon);
                
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = fieldHTML.trim();
                
                const fieldElement = tempDiv.firstElementChild;
                
                if (fieldElement) {
                    fieldElement.setAttribute('data-editable', 'true');
                    fieldElement.classList.add('form-field');
                    
                    fieldElement.setAttribute('data-field-id', fieldId);
                    fieldElement.setAttribute('data-field-name', fieldName);
                    fieldElement.setAttribute('data-field-icon', fieldIcon);
                    
                    zone.replaceChild(fieldElement, loadingPlaceholder);
            
                    this.makeFieldDraggable(fieldElement);
                } else {
                    throw new Error('Invalid template structure');
                }
            } catch (error) {
                console.error('Failed to create field:', error);
                loadingPlaceholder.innerHTML = '<div class="field-error">Failed to load field</div>';
            }
        }

        async loadTemplateViaAjax(type, name = '', icon = '') {
            const formData = new FormData();
            formData.append('action', 'mvl_forms_editor_get_field_template');
            formData.append('field_type', type);
            formData.append('field_name', name);
            formData.append('field_icon', icon);
            formData.append('nonce', mvlFormsEditorConfig.nonce);

            const response = await fetch(mvlFormsEditorConfig.ajaxurl, {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                return data.data.template;
            } else {
                throw new Error(data.data.message || 'Failed to load template');
            }
        }

        addDeleteButton(field) {
            if (field.dataset.buttonsInitialized === 'true') {
                return;
            }
            
            field.dataset.buttonsInitialized = 'true';
            
            const deleteBtn = field.querySelector('.form-editable-delete-btn');
            const editBtn = field.querySelector('.form-editable-edit-btn');
            const controlsWrapper = field.querySelector('.form-editable-controls');
            
            this.preventDragOnControls(controlsWrapper);
            this.attachDeleteHandler(deleteBtn, field);
            this.attachEditHandler(editBtn);
        }
        
        preventDragOnControls(controlsWrapper) {
            if (!controlsWrapper) return;
            
            controlsWrapper.addEventListener('mousedown', (e) => e.stopPropagation());
            controlsWrapper.addEventListener('dragstart', (e) => {
                e.preventDefault();
                e.stopPropagation();
            });
        }
        
        attachDeleteHandler(deleteBtn, field) {
            if (!deleteBtn) return;
            
            deleteBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                const popup = initConfirmationPopup(deleteBtn);
                if (popup) {
                    popup.on({
                        accept: () => {
                            popup.close();
                        },
                        cancel: () => {
                            popup.close();
                            this.deleteField(field);
                        }
                    });
                    popup.open();
                }
            });
        }
        
        deleteField(field) {
                        field.style.transition = 'all 0.3s ease';
                        field.style.opacity = '0';
                        field.style.transform = 'translateX(20px)';
                        
            setTimeout(() => field.remove(), 300);
        }
        
        attachEditHandler(editBtn) {
            if (!editBtn) return;
            
            editBtn.addEventListener('click', (e) => {
                e.preventDefault();
                    e.stopPropagation();
                
                const field = editBtn.closest('.form-editable-field');
                this.openEditModal(field);
            });
        }

        async openEditModal(field) {
            if (!this.editModalInitialized) {
                this.initEditModal();
            }
            
            const modal = document.querySelector('.mvl-edit-modal');
            if (!modal) {
                console.error('Modal not found');
                return;
            }
            
            const fieldType = field.dataset.fieldType || 'input';
            const fieldSlug = field.dataset.fieldSlug || '';
            
            let fieldName;
            if (fieldType === 'button') {
                const buttonElement = field.querySelector('.form-editable-content-inner button');
                fieldName = buttonElement?.textContent.trim() || '';
            } else {
                fieldName = field.querySelector('.form-editable-title')?.textContent.trim() || '';
            }
            
            let fieldWidth = '1/1';
            if (field.classList.contains('field-half-width')) fieldWidth = '1/2';
            else if (field.classList.contains('field-one-third-width')) fieldWidth = '1/3';
            else if (field.classList.contains('field-two-thirds-width')) fieldWidth = '2/3';
            
            this.currentEditingField = field;
            
            const configInput = field.querySelector('input[type="hidden"][name$="_config"]');
            let savedConfig = {};
            if (configInput && configInput.value) {
                try {
                    savedConfig = JSON.parse(configInput.value);
                } catch (e) {
                    console.error('Failed to parse field config:', e);
                }
            }
            
            const fieldData = {
                type: fieldType,
                label: fieldName,
                slug: fieldSlug,
                width: fieldWidth,
                ...savedConfig
            };
            
            this.renderModalFields(fieldType, fieldData);
            
            setTimeout(() => {
                this.originalModalData = this.getModalFormData();
            }, 100);
            
            modal.classList.add('active');
            document.body.classList.add('mvl-modal-open');
        }

        renderModalFields(fieldType, fieldData) {
            const form = document.querySelector('#mvl-edit-field-form');
            if (!form) return;
            
            form.innerHTML = '';
            
            const schema = mvlFormsEditorConfig.fieldSchemas[fieldType] || mvlFormsEditorConfig.fieldSchemas['input'];
            
            // Get hidden parameters from field config
            const hideParams = Array.isArray(fieldData.hide_parametrs) ? fieldData.hide_parametrs : [];
            
            // Helper function to check if field should be hidden
            const shouldHideField = (fieldName) => {
                if (fieldName === 'slug') {
                    return hideParams.includes('slug') || hideParams.includes('field_id');
                }
                if (fieldName === 'field_id') {
                    return hideParams.includes('field_id') || hideParams.includes('slug');
                }
                return hideParams.includes(fieldName);
            };
            
            if (fieldType === 'button') {
                const i18n = mvlFormsEditorConfig.editModalStrings;
                const modalTitle = document.querySelector('.mvl-edit-modal-title');
                if (modalTitle) {
                    modalTitle.textContent = i18n.edit_button || 'Edit button';
                }
                
                const buttonTextField = this.createFormGroup(
                    'mvl-field-label',
                    i18n.button_text?.label || 'Button Text',
                    'text',
                    fieldData.label || '',
                    '',
                    i18n.button_text?.description || 'Enter button text'
                );
                form.appendChild(buttonTextField);
            } else {
                const i18n = mvlFormsEditorConfig.editModalStrings;
                const modalTitle = document.querySelector('.mvl-edit-modal-title');
                if (modalTitle) {
                    modalTitle.textContent = i18n.edit_field || 'Edit field';
                }
                
                // Render type field only if not hidden
                if (!shouldHideField('type')) {
                    form.appendChild(this.renderFieldTypeSelect(fieldData.type));
                }
                
                // Render width field only if not hidden
                if (!shouldHideField('width')) {
                    form.appendChild(this.renderWidthSelect(fieldData.width));
                }
                
                if (schema.fields) {
                    schema.fields.forEach(fieldName => {
                        // Skip hidden fields
                        if (shouldHideField(fieldName)) {
                            return;
                        }
                        const fieldElement = this.renderCommonField(fieldName, fieldData);
                        if (fieldElement) {
                            form.appendChild(fieldElement);
                        }
                    });
                }
                
                if (schema.settings) {
                    Object.keys(schema.settings).forEach(settingKey => {
                        // Skip hidden settings
                        if (shouldHideField(settingKey)) {
                            return;
                        }
                        const settingConfig = schema.settings[settingKey];
                        const settingElement = this.renderSettingField(settingKey, settingConfig, fieldData);
                        if (settingElement) {
                            form.appendChild(settingElement);
                        }
                    });
                }
                
                this.setupFieldTypeChangeListener();
                
                this.initSelect2();
                
                this.setupConditionalFields();
                
                this.setupTaxonomyBinding();
                
                this.setupSlugField();
            }
        }

        initSelect2(selector = '.mvl-edit-modal select.mvl-form-control') {
            const modal = document.querySelector('.mvl-edit-modal');
            if (!modal || typeof jQuery === 'undefined' || typeof jQuery.fn.select2 === 'undefined') {
                console.warn('Select2 not available or modal not found');
                return;
            }
            
            jQuery(selector).each(function() {
                if (jQuery(this).data('select2')) {
                    jQuery(this).select2('destroy');
                }
            });
            
            jQuery(selector).each(function() {
                const $select = jQuery(this);
                const isMultiple = $select.prop('multiple');
                
                const config = {
                    dropdownParent: jQuery('.mvl-edit-modal'),
                    minimumResultsForSearch: Infinity,
                    width: '100%',
                    placeholder: $select.data('placeholder') || ($select.find('option:first').text() || ''),
                    allowClear: $select.data('allow-clear') === true,
                    closeOnSelect: !isMultiple,
                };
                
                $select.select2(config);
            });
        }

        renderFieldTypeSelect(selectedType) {
            const wrapper = document.createElement('div');
            wrapper.className = 'mvl-form-group';
            
            const availableElements = mvlFormsEditorConfig.availableElements || {};
            let optionsHTML = '';
            
            Object.keys(availableElements).forEach(type => {
                const elementInfo = availableElements[type];
                const selected = selectedType === type ? 'selected' : '';
                optionsHTML += `<option value="${type}" ${selected}>${elementInfo.name}</option>`;
            });
            
            const i18n = mvlFormsEditorConfig.editModalStrings;
            wrapper.innerHTML = `
                ${this.createLabelWithTooltip('mvl-field-type', i18n.type.label, i18n.type.description)}
                <select id="mvl-field-type" name="field_type" class="mvl-form-control">
                    ${optionsHTML}
                </select>
            `;
            return wrapper;
        }

        renderWidthSelect(selectedWidth) {
            const wrapper = document.createElement('div');
            wrapper.className = 'mvl-form-group';
            const i18n = mvlFormsEditorConfig.editModalStrings;
            wrapper.innerHTML = `
                ${this.createLabelWithTooltip('mvl-field-width', i18n.width.label, i18n.width.description)}
                <select id="mvl-field-width" name="field_width" class="mvl-form-control">
                    <option value="1/1" ${selectedWidth === '1/1' ? 'selected' : ''}>1/1</option>
                    <option value="1/2" ${selectedWidth === '1/2' ? 'selected' : ''}>1/2</option>
                    <option value="1/3" ${selectedWidth === '1/3' ? 'selected' : ''}>1/3</option>
                    <option value="2/3" ${selectedWidth === '2/3' ? 'selected' : ''}>2/3</option>
                </select>
            `;
            return wrapper;
        }

        renderCommonField(fieldName, fieldData) {
            const value = fieldData[fieldName] || '';
            const i18n = mvlFormsEditorConfig.editModalStrings;
            
            switch(fieldName) {
                case 'label':
                    return this.createFormGroup('mvl-field-label', i18n.label.label, 'text', value, '', i18n.label.description);
                case 'placeholder':
                    return this.createFormGroup('mvl-field-placeholder', i18n.placeholder.label, 'text', value, '', i18n.placeholder.description);
                case 'slug':
                    return this.createFormGroup('mvl-field-slug', i18n.field_id.label, 'text', value, '', i18n.field_id.description, null, null, i18n.field_id.info || '');
                case 'description':
                    return this.createFormGroup('mvl-field-description', i18n.description.label, 'textarea', value, '', i18n.description.description);
                case 'required':
                    return this.createToggleField('mvl-field-required', i18n.required.label, value);
                case 'value':
                    return this.createFormGroup('mvl-field-value', i18n.value.label, 'text', value, '', i18n.value.description);
                case 'alignment':
                    return this.createSelectField('mvl-field-alignment', i18n.alignment.label, i18n.alignment.options, value || 'start');
                case 'width':
                    return null;
                default:
                    return null;
            }
        }

        renderSettingField(settingKey, settingConfig, fieldData) {
            const value = (fieldData.settings && fieldData.settings[settingKey] !== undefined) 
                ? fieldData.settings[settingKey] 
                : (fieldData[settingKey] !== undefined ? fieldData[settingKey] : (settingConfig.default || ''));
            
            let fieldElement = null;
            
            switch(settingConfig.type) {
                case 'text':
                    fieldElement = this.createFormGroup(`mvl-setting-${settingKey}`, settingConfig.label, 'text', value, settingConfig.placeholder || '');
                    break;
                case 'number':
                    fieldElement = this.createFormGroup(`mvl-setting-${settingKey}`, settingConfig.label, 'number', value, '', '', settingConfig.min, settingConfig.max);
                    break;
                case 'time':
                    fieldElement = this.createTimeInputField(`mvl-setting-${settingKey}`, settingConfig.label, value, settingConfig.placeholder || 'HH:mm');
                    break;
                case 'textarea':
                    fieldElement = this.createFormGroup(`mvl-setting-${settingKey}`, settingConfig.label, 'textarea', value, settingConfig.placeholder || '');
                    break;
                case 'code_editor':
                    fieldElement = this.createFormGroup(`mvl-setting-${settingKey}`, settingConfig.label, 'textarea', value, settingConfig.placeholder || '', 'Code editor (basic)');
                    break;
                case 'toggle':
                    fieldElement = this.createToggleField(`mvl-setting-${settingKey}`, settingConfig.label, value);
                    break;
                case 'select':
                    fieldElement = this.createSelectField(`mvl-setting-${settingKey}`, settingConfig.label, settingConfig.options, value);
                    break;
                case 'multiselect':
                    fieldElement = this.createMultiSelectField(`mvl-setting-${settingKey}`, settingConfig.label, settingConfig.options, value);
                    break;
                case 'options_builder':
                    fieldElement = this.createOptionsBuilderField(`mvl-setting-${settingKey}`, settingConfig.label, value);
                    break;
                default:
                    return null;
            }
            
            if (fieldElement && settingConfig.conditional) {
                this.applyConditionalAttributes(fieldElement, settingConfig.conditional, settingKey);
            }
            
            return fieldElement;
        }

        createFormGroup(id, label, type, value, placeholder = '', helpText = '', min = null, max = null, infoText = '') {
            const wrapper = document.createElement('div');
            wrapper.className = 'mvl-form-group';
            
            const labelHTML = helpText ? this.createLabelWithTooltip(id, label, helpText) : `<label for="${id}"><div class="mvl-form-label">${label}</div></label>`;
            const infoHTML = infoText ? `<span class="mvl-form-help">${String(infoText)}</span>` : '';
            
            if (type === 'textarea') {
                // Create textarea programmatically to preserve HTML content as text
                wrapper.innerHTML = labelHTML;
                
                const textarea = document.createElement('textarea');
                textarea.id = id;
                textarea.name = id.replace('mvl-', '');
                textarea.className = 'mvl-form-control no-resize';
                textarea.placeholder = placeholder || '';
                textarea.value = value || ''; // Set value via JS property to preserve HTML tags
                
                wrapper.appendChild(textarea);
                if (infoHTML) {
                    wrapper.insertAdjacentHTML('beforeend', infoHTML);
                }
            } else {
                // For input fields, escape HTML entities in value and placeholder attributes
                const escapedValue = String(value || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                const escapedPlaceholder = String(placeholder || '').replace(/"/g, '&quot;');
                const minAttr = min !== null ? `min="${min}"` : '';
                const maxAttr = max !== null ? `max="${max}"` : '';
                
                wrapper.innerHTML = `
                    ${labelHTML}
                    <input type="${type}" id="${id}" name="${id.replace('mvl-', '')}" class="mvl-form-control" value="${escapedValue}" placeholder="${escapedPlaceholder}" ${minAttr} ${maxAttr}>
                    ${infoHTML}
                `;
            }
            
            return wrapper;
        }

        createTimeInputField(id, label, value, placeholder = 'HH:mm') {
            const wrapper = document.createElement('div');
            wrapper.className = 'mvl-form-group';
            
            const input = document.createElement('input');
            input.type = 'text';
            input.id = id;
            input.name = id.replace('mvl-', '');
            input.className = 'mvl-form-control mvl-time-input';
            input.value = value || '';
            input.placeholder = placeholder;
            input.maxLength = 5;
            
            // Add time format validation and auto-formatting
            input.addEventListener('input', (e) => {
                let val = e.target.value.replace(/[^\d:]/g, ''); // Remove non-digit and non-colon characters
                
                // Auto-insert colon after 2 digits
                if (val.length === 2 && !val.includes(':')) {
                    val = val + ':';
                }
                
                // Limit to HH:mm format
                if (val.length > 5) {
                    val = val.substring(0, 5);
                }
                
                e.target.value = val;
            });
            
            input.addEventListener('blur', (e) => {
                const val = e.target.value.trim();
                const timeRegex = /^([01]?[0-9]|2[0-3]):([0-5][0-9])$/;
                
                if (val && !timeRegex.test(val)) {
                    // Invalid format, show error
                    e.target.classList.add('mvl-input-error');
                    // Reset to empty or show placeholder
                    if (val.length > 0) {
                        e.target.value = '';
                    }
                } else {
                    e.target.classList.remove('mvl-input-error');
                    // Format to HH:mm if valid
                    if (val && timeRegex.test(val)) {
                        const parts = val.split(':');
                        const hours = parts[0].padStart(2, '0');
                        const minutes = parts[1] || '00';
                        e.target.value = `${hours}:${minutes}`;
                    }
                }
            });
            
            input.addEventListener('keypress', (e) => {
                // Allow only digits and colon
                const char = String.fromCharCode(e.which);
                if (!/[0-9:]/.test(char)) {
                    e.preventDefault();
                }
            });
            
            const labelHTML = `<label for="${id}"><div class="mvl-form-label">${label}</div></label>`;
            
            wrapper.innerHTML = labelHTML;
            wrapper.appendChild(input);
            
            return wrapper;
        }

        createToggleField(id, label, checked) {
            const wrapper = document.createElement('div');
            wrapper.className = 'mvl-form-group';
            wrapper.innerHTML = `
                <input type="checkbox" id="${id}" name="${id.replace('mvl-', '')}" class="mvl-toggle-input" ${checked ? 'checked' : ''}>
                <label for="${id}" class="mvl-toggle-label">
                    <span class="mvl-toggle-slider"></span>
                    <span class="mvl-toggle-text">${label}</span>
                </label>
            `;
            return wrapper;
        }

        createSelectField(id, label, options, selectedValue) {
            const wrapper = document.createElement('div');
            wrapper.className = 'mvl-form-group';
            
            let optionsHTML = '';
            if (typeof options === 'string' && options === 'get_custom_fields') {
                options = mvlFormsEditorConfig.customFields || {};
            }
            
            // Convert selectedValue to string for comparison
            const selectedValueStr = selectedValue !== null && selectedValue !== undefined ? String(selectedValue) : '';
            
            if (typeof options === 'object') {
                optionsHTML = Object.keys(options).map(key => {
                    const isSelected = selectedValueStr === String(key);
                    return `<option value="${key}" ${isSelected ? 'selected' : ''}>${options[key]}</option>`;
                }).join('');
            }
            
            wrapper.innerHTML = `
                <label for="${id}">${label}</label>
                <select id="${id}" name="${id.replace('mvl-', '')}" class="mvl-form-control" data-selected-value="${selectedValueStr}">
                    ${optionsHTML}
                </select>
            `;
            return wrapper;
        }

        createMultiSelectField(id, label, options, selectedValues) {
            const wrapper = document.createElement('div');
            wrapper.className = 'mvl-form-group';
            
            const selected = Array.isArray(selectedValues) ? selectedValues : [];
            let optionsHTML = '';
            
            if (typeof options === 'object') {
                optionsHTML = Object.keys(options).map(key => {
                    const isSelected = selected.includes(key) ? 'selected' : '';
                    return `<option value="${key}" ${isSelected}>${options[key]}</option>`;
                }).join('');
            }
            
            wrapper.innerHTML = `
                <label for="${id}">${label}</label>
                <select id="${id}" name="${id.replace('mvl-', '')}[]" class="mvl-form-control" multiple>
                    ${optionsHTML}
                </select>
            `;
            return wrapper;
        }

    createOptionsBuilderField(id, label, options) {
        const wrapper = document.createElement('div');
        wrapper.className = 'mvl-form-group mvl-options-builder';
        const i18n = mvlFormsEditorConfig.editModalStrings;
        
        let optionsList = [];
        if (Array.isArray(options)) {
            optionsList = options;
        } else if (options && typeof options === 'object') {
            optionsList = Object.values(options);
        }
        
        let optionsHTML = optionsList.map((option) => {
            const optionText = typeof option === 'string' ? option : (option.label || option.value || '');
            return `
                <div class="mvl-option-item">
                    <div class="mvl-option-label">
                        <span>${i18n.option_label || 'Option'}</span>
                    </div>
                    <div class="mvl-option-item-wrapper">
                        <span class="mvl-option-text">${optionText}</span>
                        <button type="button" class="mvl-remove-option" title="${i18n.remove_option || 'Remove'}"><i class="motors-icons-close-times"></i></button>
                    </div>
                </div>
            `;
        }).join('');
        
        wrapper.innerHTML = `
            <div class="mvl-options-list ${optionsHTML.length > 0 ? '' : 'empty-options'}" id="${id}-list">
                ${optionsHTML}
            </div>
            <label>${label}</label>
            <div class="mvl-add-option-wrapper">
                <input type="text" 
                       class="mvl-new-option-input mvl-form-control" 
                       placeholder="${i18n.option_placeholder || 'Enter option name...'}">
                <button type="button" class="mvl-add-option-btn mvl-secondary-btn"><i class="motors-icons-plus"></i>${i18n.add_option || 'Add'}</button>
            </div>
        `;
        
        setTimeout(() => {
            const addBtn = wrapper.querySelector('.mvl-add-option-btn');
            const newOptionInput = wrapper.querySelector('.mvl-new-option-input');
            const list = wrapper.querySelector('.mvl-options-list');
            
            const addOption = () => {
                const optionValue = newOptionInput.value.trim();
                if (!optionValue) {
                    return;
                }
                
                const newOption = document.createElement('div');
                newOption.className = 'mvl-option-item';
                list.classList.remove('empty-options');
                newOption.innerHTML = `
                <div class="mvl-option-label">
                    <span>${i18n.option_label || 'Option'}</span>
                </div>
                <div class="mvl-option-item-wrapper">
                    <div class="mvl-option-text">${optionValue}</div>
                    <button type="button" class="mvl-remove-option" title="${i18n.remove_option || 'Remove'}"><i class="motors-icons-close-times"></i></button>
                </div>
                `;
                
                list.appendChild(newOption);
                this.setupOptionRemoveHandlers(newOption);
                
                newOptionInput.value = '';
                newOptionInput.focus();
            };
            
            addBtn?.addEventListener('click', addOption);
            
            newOptionInput?.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    addOption();
                }
            });
            
            this.setupOptionRemoveHandlers(wrapper);
        }, 0);
        
        return wrapper;
    }

        setupOptionRemoveHandlers(container) {
            const removeButtons = container.querySelectorAll('.mvl-remove-option');
            removeButtons.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const optionItem = e.target.closest('.mvl-option-item');
                    const list = e.target.closest('.mvl-options-builder').querySelector('.mvl-options-list');
                    
                    optionItem.remove();
                    
                    if (list && list.querySelectorAll('.mvl-option-item').length === 0) {
                        list.classList.add('empty-options');
                    }
                });
            });
        }

        setupFieldTypeChangeListener() {
            const fieldTypeSelect = document.querySelector('#mvl-field-type');
            if (!fieldTypeSelect) return;
            
            if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
                const $select = jQuery('#mvl-field-type');
                
                $select.off('select2:select.fieldTypeChange change.fieldTypeChange');
                
                $select.on('select2:select.fieldTypeChange', (e) => {
                    const newType = e.params.data.id;
                    
                    const modalBody = document.querySelector('.mvl-edit-modal-body');
                    const scrollTop = modalBody ? modalBody.scrollTop : 0;
                    
                    const currentData = this.getModalFormData();
                    currentData.type = newType;
                    
                    this.renderModalFields(newType, currentData);
                    
                    requestAnimationFrame(() => {
                        if (modalBody) {
                            modalBody.scrollTop = scrollTop;
                        }
                    });
                });
            } else {
                fieldTypeSelect.addEventListener('change', (e) => {
                    const newType = e.target.value;
                    
                    const modalBody = document.querySelector('.mvl-edit-modal-body');
                    const scrollTop = modalBody ? modalBody.scrollTop : 0;
                    
                    const currentData = this.getModalFormData();
                    currentData.type = newType;
                    
                    this.renderModalFields(newType, currentData);
                    
                    requestAnimationFrame(() => {
                        if (modalBody) {
                            modalBody.scrollTop = scrollTop;
                        }
                    });
                });
            }
        }

        applyConditionalAttributes(fieldElement, conditional, fieldKey) {
            if (typeof conditional === 'string') {
                const isNegated = conditional.startsWith('!');
                const fieldName = isNegated ? conditional.substring(1) : conditional;
                
                fieldElement.dataset.conditionalField = fieldName;
                fieldElement.dataset.conditionalType = 'boolean';
                fieldElement.dataset.conditionalNegate = isNegated ? 'true' : 'false';
            } else if (typeof conditional === 'object') {
                const dependencyField = Object.keys(conditional)[0];
                const dependencyValue = conditional[dependencyField];
                
                fieldElement.dataset.conditionalField = dependencyField;
                fieldElement.dataset.conditionalNegate = 'false';
                
                if (Array.isArray(dependencyValue)) {
                    fieldElement.dataset.conditionalType = 'in_array';
                    fieldElement.dataset.conditionalValue = JSON.stringify(dependencyValue);
                } else {
                    fieldElement.dataset.conditionalType = 'equals';
                    fieldElement.dataset.conditionalValue = dependencyValue;
                }
            }
            
            fieldElement.classList.add('mvl-conditional-field');
        }

        setupConditionalFields() {
            const conditionalFields = document.querySelectorAll('.mvl-conditional-field');
            
            conditionalFields.forEach(field => {
                const dependencyFieldName = field.dataset.conditionalField;
                const conditionalType = field.dataset.conditionalType;
                
                const dependencyField = this.findFormField(dependencyFieldName);
                
                if (!dependencyField) {
                    console.warn(`Dependency field not found: ${dependencyFieldName}`);
                    return;
                }
                
                this.updateConditionalFieldVisibility(field, dependencyField);
                
                this.attachConditionalListener(dependencyField, field);
            });
        }

        findFormField(fieldName) {
            if (!fieldName) return null;
            
            const sanitizedName = fieldName.replace(/[^a-zA-Z0-9_-]/g, '_');
            
            let field = document.getElementById(`mvl-setting-${sanitizedName}`);
            
            if (!field) {
                field = document.getElementById(`mvl-field-${sanitizedName}`);
            }
            
            if (!field) {
                try {
                    field = document.querySelector(`[name="${fieldName}"]`);
                } catch (e) {
                    console.warn(`Invalid field name selector: ${fieldName}`);
                    return null;
                }
            }
            
            return field;
        }

        attachConditionalListener(dependencyField, conditionalField) {
            const eventType = dependencyField.type === 'checkbox' ? 'change' : 'change';
            
            dependencyField.addEventListener(eventType, () => {
                this.updateConditionalFieldVisibility(conditionalField, dependencyField);
            });
            
            if (jQuery && jQuery(dependencyField).data('select2')) {
                jQuery(dependencyField).on('select2:select select2:unselect', () => {
                    this.updateConditionalFieldVisibility(conditionalField, dependencyField);
                });
            }
        }

        updateConditionalFieldVisibility(conditionalField, dependencyField) {
            const conditionalType = conditionalField.dataset.conditionalType;
            const isNegated = conditionalField.dataset.conditionalNegate === 'true';
            let shouldShow = false;
            
            let currentValue;
            if (dependencyField.type === 'checkbox') {
                currentValue = dependencyField.checked;
            } else {
                currentValue = dependencyField.value;
            }
            
            switch (conditionalType) {
                case 'boolean':
                    shouldShow = !!currentValue;
                    break;
                case 'equals':
                    const expectedValue = conditionalField.dataset.conditionalValue;
                    shouldShow = currentValue == expectedValue;
                    break;
                case 'in_array':
                    const allowedValues = JSON.parse(conditionalField.dataset.conditionalValue);
                    shouldShow = allowedValues.includes(currentValue);
                    break;
            }
            
            if (isNegated) {
                shouldShow = !shouldShow;
            }
            
            const wasHidden = conditionalField.classList.contains('mvl-field-hidden');
            
            if (shouldShow) {
                conditionalField.classList.remove('mvl-field-hidden');
                
                // Refresh Select2 when field becomes visible to ensure correct value display
                if (wasHidden && typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
                    const $select = jQuery(conditionalField).find('select.mvl-form-control');
                    if ($select.length && $select.data('select2')) {
                        // Get the saved value from data attribute
                        const savedValue = $select.data('selected-value');
                        if (savedValue) {
                            $select.val(savedValue).trigger('change.select2');
                        }
                    }
                }
            } else {
                conditionalField.classList.add('mvl-field-hidden');
            }
        }

        setupTaxonomyBinding() {
            // Taxonomy terms are automatically loaded via PHP get_options() method
            // when bind_custom_field is enabled, so no JavaScript action needed here
            // This method is kept for potential future enhancements
        }

        setupSlugField() {
            const slugField = document.getElementById('mvl-field-slug');
            if (!slugField) return;
            
            slugField.addEventListener('blur', (e) => {
                const originalValue = e.target.value;
                const slugifiedValue = this.slugify(originalValue);
                
                if (originalValue !== slugifiedValue) {
                    e.target.value = slugifiedValue;
                }
            });
        }

        slugify(text) {
            return text
                .toLowerCase()
                .replace(/\s+/g, '_')
                .replace(/[^\p{L}\p{N}_\-]+/gu, '')
                .replace(/\-+/g, '_')
                .replace(/_+/g, '_')
                .replace(/^_+|_+$/g, '');
        }

        getModalFormData() {
            const modal = document.querySelector('.mvl-edit-modal');
            if (!modal) return {};
            
            const data = {};
            const settings = {};
            
            const formElements = modal.querySelectorAll('#mvl-edit-field-form input, #mvl-edit-field-form select, #mvl-edit-field-form textarea, #mvl-field-settings input, #mvl-field-settings select, #mvl-field-settings textarea');
            
            formElements.forEach(element => {
                const name = element.name;
                if (!name) return;
                
                const isSetting = name.startsWith('setting-') || name.startsWith('setting_');
                
                const cleanName = name
                    .replace(/^field-/, '')
                    .replace(/^field_/, '')
                    .replace(/^setting-/, '')
                    .replace(/^setting_/, '')
                    .replace('[]', '');
                
                let value;
                if (element.type === 'checkbox') {
                    value = element.checked;
                } else if (element.type === 'radio') {
                    if (element.checked) {
                        value = element.value;
                    } else {
                        return;
                    }
                } else if (element.tagName === 'SELECT' && element.multiple) {
                    value = Array.from(element.selectedOptions).map(opt => opt.value);
                } else {
                    value = element.value;
                }
                
                if (isSetting) {
                    settings[cleanName] = value;
                } else {
                    data[cleanName] = value;
                }
            });
            
            if (Object.keys(settings).length > 0) {
                data.settings = settings;
            }
            
            const optionsBuilder = modal.querySelector('.mvl-options-builder');
            if (optionsBuilder) {
                const optionItems = optionsBuilder.querySelectorAll('.mvl-option-item .mvl-option-text');
                const options = Array.from(optionItems).map(item => item.textContent.trim());
                if (options.length > 0) {
                    data['options'] = options;
                }
            }
            
            return data;
        }

        hasModalChanges() {
            if (!this.originalModalData) return false;
            
            const currentData = this.getModalFormData();
            
            const originalKeys = Object.keys(this.originalModalData);
            const currentKeys = Object.keys(currentData);
            
            if (originalKeys.length !== currentKeys.length) {
                return true;
            }
            
            for (const key of originalKeys) {
                const originalValue = this.originalModalData[key];
                const currentValue = currentData[key];
                
                if (Array.isArray(originalValue) && Array.isArray(currentValue)) {
                    if (originalValue.length !== currentValue.length) {
                        return true;
                    }
                    for (let i = 0; i < originalValue.length; i++) {
                        if (originalValue[i] !== currentValue[i]) {
                            return true;
                        }
                    }
                } else if (originalValue !== currentValue) {
                    return true;
                }
            }
            
            return false;
        }

        createLabelWithTooltip(forId, labelText, tooltipText) {
            return `
                <label for="${forId}">
                    <div class="mvl-form-label">${labelText}</div>
                    <div class="mvl-form-description" data-mvl-tooltip-text="${tooltipText}" data-mvl-tooltip-position="top" data-mvl-tooltip-toggle="${forId}-description">
                        <i class="motors-icons-mvl-info"></i>
                    </div>
                </label>
            `;
        }

        closeEditModal() {
            const modal = document.querySelector('.mvl-edit-modal');
            if (!modal) return;
            
            if (typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
                jQuery('.mvl-edit-modal select.mvl-form-control').each(function() {
                    if (jQuery(this).data('select2')) {
                        jQuery(this).select2('destroy');
                    }
                });
            }
            
            modal.classList.remove('active');
            document.body.classList.remove('mvl-modal-open');
            this.currentEditingField = null;
            this.originalModalData = null;
        }

        initEditModal() {
            const modal = document.querySelector('.mvl-edit-modal');
            if (!modal) return;
            
            this.editModalInitialized = true;
            
            const overlay = modal.querySelector('.mvl-edit-modal-overlay');
            if (overlay) {
                overlay.addEventListener('click', () => {
                    this.closeEditModal();
                });
            }
            
            const closeBtn = modal.querySelector('.mvl-edit-modal-close');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    this.closeEditModal();
                });
            }
            
            const cancelBtn = modal.querySelector('.mvl-edit-modal-cancel');
            if (cancelBtn) {
                cancelBtn.addEventListener('click', () => {
                    if (this.hasModalChanges()) {
                        const popup = initConfirmationPopup(cancelBtn);
                        if (popup) {
                            popup.on({
                                accept: () => {
                                    popup.close();
                                },
                                cancel: () => {
                                    popup.close();
                                    this.closeEditModal();
                                }
                            });
                            popup.open();
                        }
                    } else {
                        this.closeEditModal();
                    }
                });
            }
            
            const saveBtn = modal.querySelector('.mvl-edit-modal-save');
            if (saveBtn) {
                saveBtn.addEventListener('click', () => {
                    this.saveFieldChanges();
                });
            }
            
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal.classList.contains('active')) {
                    this.closeEditModal();
                }
            });
        }

        saveFieldChanges() {
            if (!this.currentEditingField) return;
            
            const formData = this.getModalFormData();
            
            // Get original config to preserve fields like hide_parametrs
            const configInput = this.currentEditingField.querySelector('input[type="hidden"][name$="_config"]');
            let originalConfig = {};
            if (configInput && configInput.value) {
                try {
                    originalConfig = JSON.parse(configInput.value);
                } catch (e) {
                    console.error('Failed to parse original config:', e);
                }
            }
            
            // Deep merge for settings to preserve all settings values
            const mergedSettings = Object.assign({}, originalConfig.settings || {}, formData.settings || {});
            
            // Merge original config with form data (form data takes precedence)
            const mergedConfig = Object.assign({}, originalConfig, formData);
            
            // Apply deep merged settings
            if (Object.keys(mergedSettings).length > 0) {
                mergedConfig.settings = mergedSettings;
            }
            
            const fieldType = this.currentEditingField.dataset.fieldType;
            
            if (fieldType === 'button') {
                if (formData.label) {
                    const buttonElement = this.currentEditingField.querySelector('.form-editable-content-inner button');
                    if (buttonElement) {
                        buttonElement.textContent = formData.label;
                    }
                }
                
                if (configInput) {
                    configInput.value = JSON.stringify(mergedConfig);
                }
            } else {
                if (formData.width) {
                    const widthClassMap = {
                        '1/2': 'field-half-width',
                        '1/3': 'field-one-third-width',
                        '2/3': 'field-two-thirds-width',
                        '1/1': 'field-full-width'
                    };
                    
                    Object.values(widthClassMap).forEach(className => {
                        this.currentEditingField.classList.remove(className);
                    });
                    
                    const newWidthClass = widthClassMap[formData.width] || 'field-full-width';
                    this.currentEditingField.classList.add(newWidthClass);
                }
                
                if (formData.type) {
                    this.currentEditingField.dataset.fieldType = formData.type;
                }
                
                if (formData.slug) {
                    this.currentEditingField.dataset.fieldSlug = formData.slug;
                    const inputField = this.currentEditingField.querySelector('input[data-field-slug]');
                    if (inputField) {
                        inputField.dataset.fieldSlug = formData.slug;
                    }
                }
                
                if (formData.label) {
                    const titleElement = this.currentEditingField.querySelector('.form-editable-title');
                    
                    if (titleElement) {
                        const icon = titleElement.querySelector('i');
                        if (icon) {
                            const iconClone = icon.cloneNode(true);
                            titleElement.textContent = ' ' + formData.label;
                            titleElement.insertBefore(iconClone, titleElement.firstChild);
                        } else {
                            titleElement.textContent = formData.label;
                        }
                    }
                    
                    const inputField = this.currentEditingField.querySelector('.form-editable-content-inner input');
                    
                    if (inputField) {
                        inputField.placeholder = formData.label;
                    }
                }
                
                if (configInput) {
                    configInput.value = JSON.stringify(mergedConfig);
                }
            }
            
            this.closeEditModal();
        }

        toggleDropZoneHints(show) {
            const dropZones = document.querySelectorAll('.editable-zone');
            dropZones.forEach(zone => {
                zone.classList.toggle('show-hint', show);
            });
        }

        showDropZoneHints() {
            this.toggleDropZoneHints(true);
            
            const editableZones = document.querySelectorAll('.editable-zone');
            editableZones.forEach(zone => {
                const hasContent = Array.from(zone.children).some(child => {
                    return !child.classList.contains('editable-zone-empty') &&
                           !child.classList.contains('placeholder');
                });
                
                if (!hasContent && !this.placeholder.parentNode) {
                    zone.appendChild(this.placeholder);
                }
            });
        }

        hideDropZoneHints() {
            this.toggleDropZoneHints(false);
        }

        cleanupDragStates() {
            const zones = document.querySelectorAll('.editable-zone');
            zones.forEach(zone => {
                zone.classList.remove('drag-over');
            });
            
            this.removePlaceholder();
            
            this.hideDropZoneHints();
        }

        initStepFields() {
            const handleStepInput = (e) => {
                const input = e.target;
                if (input.id && /_step_\d+_(header|description)$/.test(input.id)) {
                    this.updateWizardStep(input);
                }
            };
            
            document.addEventListener('input', handleStepInput);
            document.addEventListener('change', handleStepInput);
            
            const allInputs = document.querySelectorAll('input[id*="_step_"], textarea[id*="_step_"]');
            allInputs.forEach(input => {
                const match = input.id.match(/_step_(\d+)_(header|description)$/);
                if (match) {
                    const stepNumber = match[1];
                    const fieldType = match[2];
                    
                    if (!input.dataset.stepNumber) {
                        input.dataset.stepNumber = stepNumber;
                        input.dataset.stepFieldType = fieldType;
                    }
                }
            });
        }

        updateWizardStep(inputElement) {
            let stepNumber = inputElement.dataset.stepNumber;
            let fieldType = inputElement.dataset.stepFieldType;
            
            if (!stepNumber || !fieldType) {
                const match = inputElement.id.match(/_step_(\d+)_(header|description)$/);
                if (match) {
                    stepNumber = match[1];
                    fieldType = match[2];
                } else {
                    return;
                }
            }
            
            const value = inputElement.value.trim();

            const wizardStep = document.querySelector(`.mvl-forms-editor-steps-wizard-step[data-step="${stepNumber}"]`);
            if (!wizardStep) {
                return;
            }

            if (fieldType === 'header') {
                const titleElement = wizardStep.querySelector('.steps-wizard-step-title');
                if (titleElement) {
                    titleElement.textContent = value || '';
                }
            } else if (fieldType === 'description') {
                const descElement = wizardStep.querySelector('.steps-wizard-step-description');
                if (descElement) {
                    descElement.textContent = value || '';
                }
            }
        }

        collectFormData(pageId) {
            const pageElement = document.querySelector(`.mvl-forms-editor-content-body-page[data-pageid="${pageId}"]`);
            if (!pageElement) {
                return null;
            }

            const formData = {
                pageId: pageId,
                zones: [],
                systemFields: {}
            };

            const editableZones = pageElement.querySelectorAll('.editable-zone');
            editableZones.forEach((zone, zoneIndex) => {
                const zoneId = zone.dataset.zoneId || zone.dataset.zoneName || `zone_${zoneIndex}`;
                const fields = [];

                const zoneFields = Array.from(zone.children).filter(child => 
                    child.classList.contains('form-editable-field') && 
                    !child.classList.contains('editable-zone-empty') &&
                    child.dataset.fieldType !== 'button'
                );

                zoneFields.forEach((fieldElement) => {
                    const fieldData = this.collectFieldData(fieldElement, pageId);
                    if (fieldData) {
                        fields.push(fieldData);
                    }
                });

                formData.zones.push({
                    zoneId: zoneId,
                    fields: fields
                });
            });

            const systemFields = pageElement.querySelectorAll('.form-field[data-field-id]:not(.form-editable-field)');
            systemFields.forEach(field => {
                const fieldId = field.dataset.fieldId;
                if (!fieldId) return;

                const fieldType = field.dataset.fieldType || 'input';
                
                const input = field.querySelector('input, textarea');
                if (input) {
                    const fieldValue = input.value || '';
                    
                    if (fieldType === 'header') {
                        const iconInput = field.querySelector('.mvl-field-icon-input');
                        const iconValue = iconInput ? iconInput.value || '' : '';
                        
                        const configInput = field.querySelector('input[type="hidden"][name$="_config"]');
                        let savedOptions = {};
                        
                        if (configInput && configInput.value) {
                            try {
                                const savedConfig = JSON.parse(configInput.value);
                                if (savedConfig.options && typeof savedConfig.options === 'object') {
                                    savedOptions = { ...savedConfig.options };
                                }
                            } catch (e) {
                            }
                        }
                        
                        const options = { ...savedOptions };
                        if (iconValue) {
                            options.icon = iconValue;
                        }
                        
                        formData.systemFields[fieldId] = {
                            value: fieldValue,
                            options: options
                        };
                    } else {
                        formData.systemFields[fieldId] = fieldValue;
                    }
                }
            });

            const buttonFields = pageElement.querySelectorAll('.form-editable-field[data-field-type="button"]');
            buttonFields.forEach(field => {
                const buttonElement = field.querySelector('.form-editable-content-inner button');
                if (!buttonElement) return;

                const configInput = field.querySelector('input[type="hidden"][name$="_config"]');
                let fieldId = null;
                
                if (configInput && configInput.name) {
                    const nameMatch = configInput.name.match(/^(.+)_config$/);
                    if (nameMatch) {
                        fieldId = nameMatch[1];
                    }
                }
                
                if (!fieldId) {
                    const savedConfig = configInput?.value ? JSON.parse(configInput.value) : {};
                    fieldId = savedConfig.id || savedConfig.field_id || buttonElement.id;
                }
                
                if (fieldId) {
                    const buttonText = buttonElement.textContent.trim() || '';
                    formData.systemFields[fieldId] = buttonText;
                }
            });

            const stepsWizardData = this.collectStepsWizardData(pageElement);
            if (stepsWizardData && stepsWizardData.steps) {
                const formFields = pageElement.querySelectorAll('.form-field[data-field-type]');
                let stepsWizardFieldId = null;
                
                formFields.forEach(field => {
                    if (field.dataset.fieldType === 'steps_wizard') {
                        stepsWizardFieldId = field.dataset.fieldId;
                    }
                });
                
                if (!stepsWizardFieldId) {
                    const config = mvlFormsEditorConfig.customFields || {};
                    for (const [id, fieldConfig] of Object.entries(config)) {
                        if (fieldConfig && fieldConfig.type === 'steps_wizard') {
                            stepsWizardFieldId = id;
                            break;
                        }
                    }
                }
                
                if (stepsWizardFieldId) {
                    formData.systemFields[stepsWizardFieldId] = stepsWizardData;
                }
            }

            return formData;
        }

        collectStepsWizardData(pageElement) {
            const steps = {};
            
            const stepInputs = pageElement.querySelectorAll('input[id*="_step_"], textarea[id*="_step_"]');
            
            stepInputs.forEach(input => {
                const match = input.id.match(/_step_(\d+)_(header|description)$/);
                if (match) {
                    const stepNumber = match[1];
                    const fieldType = match[2];
                    const stepKey = `step_${stepNumber}`;
                    
                    if (!steps[stepKey]) {
                        steps[stepKey] = {};
                    }
                    
                    if (fieldType === 'header') {
                        steps[stepKey].title = input.value.trim() || '';
                    } else if (fieldType === 'description') {
                        steps[stepKey].description = input.value.trim() || '';
                    }
                }
            });
            
            return Object.keys(steps).length > 0 ? { steps: steps } : null;
        }

        collectFieldData(fieldElement, pageId) {
            const fieldType = fieldElement.dataset.fieldType || 'input';
            
            const fieldSlug = fieldElement.dataset.fieldSlug || '';
            
            let width = '1/1';
            if (fieldElement.classList.contains('field-half-width')) width = '1/2';
            else if (fieldElement.classList.contains('field-one-third-width')) width = '1/3';
            else if (fieldElement.classList.contains('field-two-thirds-width')) width = '2/3';
            
            let alignment = 'start';
            if (fieldElement.classList.contains('align-item-end')) alignment = 'end';
            else if (fieldElement.classList.contains('align-item-center')) alignment = 'center';
            
            let label = '';
            if (fieldType === 'button') {
                const buttonElement = fieldElement.querySelector('.form-editable-content-inner button');
                label = buttonElement?.textContent.trim() || '';
            } else {
                const titleElement = fieldElement.querySelector('.form-editable-title');
                if (titleElement) {
                    const clonedTitle = titleElement.cloneNode(true);
                    const iconElement = clonedTitle.querySelector('i');
                    if (iconElement) {
                        iconElement.remove();
                    }
                    label = clonedTitle.textContent.trim();
                }
            }
            
            let placeholder = '';
            if (fieldType !== 'button') {
                const inputElement = fieldElement.querySelector('.form-editable-content-inner input, .form-editable-content-inner textarea, .form-editable-content-inner select');
                if (inputElement) {
                    placeholder = inputElement.getAttribute('placeholder') || '';
                }
            }
            
            const configInput = fieldElement.querySelector('input[type="hidden"][name$="_config"]');
            let savedConfig = {};
            if (configInput && configInput.value) {
                try {
                    savedConfig = JSON.parse(configInput.value);
                } catch (e) {
                    console.error('Failed to parse field config:', e);
                }
            }
            
            let fieldId = savedConfig.id || savedConfig.field_id;
            if (!fieldId) {
                if (configInput && configInput.name) {
                    fieldId = configInput.name.replace('_config', '');
                } else {
                    fieldId = fieldSlug ? `${pageId}_${fieldSlug}` : `${pageId}_field_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;
                }
            }
            
            const fieldData = {
                id: fieldId,
                type: fieldType,
                label: (savedConfig.label && savedConfig.label.trim()) ? savedConfig.label : label,
                slug: (savedConfig.slug && savedConfig.slug.trim()) ? savedConfig.slug : fieldSlug,
                width: savedConfig.width || width,
                alignment: savedConfig.alignment || alignment,
                editable: savedConfig.editable !== undefined ? savedConfig.editable : true,
            };

            Object.keys(savedConfig).forEach(key => {
                if (key === 'id' || key === 'type' || key === 'editable' || key === 'settings' || key === 'options') {
                    return;
                }
                
                if (key === 'label' || key === 'slug') {
                    if (savedConfig[key] && savedConfig[key].trim()) {
                        fieldData[key] = savedConfig[key];
                    } else if (!fieldData[key] || !fieldData[key].trim()) {
                        fieldData[key] = savedConfig[key];
                    }
                } else {
                    fieldData[key] = savedConfig[key];
                }
            });

            if (savedConfig.settings) {
                fieldData.settings = savedConfig.settings;
            }

            if (['dropdown', 'radio', 'checkbox'].includes(fieldType)) {
                if (savedConfig.options) {
                    fieldData.options = savedConfig.options;
                }
            }

            if (fieldType === 'header') {
                if (savedConfig.options && typeof savedConfig.options === 'object') {
                    fieldData.options = { ...savedConfig.options };
                } else {
                    fieldData.options = {};
                }
                
                const iconInput = fieldElement.querySelector('.mvl-field-icon-input');
                if (iconInput) {
                    const iconValue = iconInput.value || '';
                    fieldData.options.icon = iconValue;
                }
            }

            return fieldData;
        }

        showProgress(message = 'Save in progress...') {
            if (!this.saveProgress || !this.saveProgressText) {
                return;
            }
            
            this.saveProgress.setAttribute('data-show', 'true');
            this.saveProgress.setAttribute('data-status', 'progress');
            this.saveProgressText.textContent = message;
        }

        hideProgress(message = 'Form saved successfully', status = 'saved') {
            if (!this.saveProgress || !this.saveProgressText) {
                return;
            }
            
            this.saveProgress.setAttribute('data-status', status);
            this.saveProgressText.textContent = message;

            if (this.saveProgressTimeout) {
                clearTimeout(this.saveProgressTimeout);
            }

            this.saveProgressTimeout = setTimeout(() => {
                if (this.saveProgress) {
                    this.saveProgress.setAttribute('data-show', 'false');
                }
            }, 3000);
        }

        initSaveButtons() {
            const saveButtons = document.querySelectorAll('[data-action="save"]');
            const resetButtons = document.querySelectorAll('[data-action="reset"]');
            
            saveButtons.forEach(button => {
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.handleSave(e);
                });
            });

            resetButtons.forEach(button => {
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.handleReset(e);
                });
            });
        }

        async handleSave(e) {
            const button = e.target.closest('[data-action="save"]');
            const pageId = button.dataset.pageid;

            if (!pageId) {
                this.showProgress('Error: Page ID not found');
                setTimeout(() => this.hideProgress('Error: Page ID not found', 'error'), 3000);
                return;
            }

            button.disabled = true;
            this.showProgress(mvlFormsEditorConfig.strings.saveInProgress);

            try {
                const formData = this.collectFormData(pageId);
                
                if (!formData) {
                    throw new Error('Failed to collect form data');
                }

                const response = await fetch(mvlFormsEditorConfig.ajaxurl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        action: 'mvl_forms_editor_save',
                        nonce: mvlFormsEditorConfig.nonce,
                        page_id: pageId,
                        form_data: JSON.stringify(formData)
                    })
                });

                const result = await response.json();

                if (result.success) {
                    this.hideProgress(result.data.message || mvlFormsEditorConfig.strings.saveSuccess, 'saved');
                } else {
                    throw new Error(result.data?.message || 'Failed to save form');
                }
            } catch (error) {
                this.hideProgress(error.message || mvlFormsEditorConfig.strings.saveError, 'error');
            } finally {
                button.disabled = false;
            }
        }

        async handleReset(e) {
            const button = e.target.closest('[data-action="reset"]');
            const pageId = button.dataset.pageid;

            if (!pageId) {
                this.showProgress('Error: Page ID not found');
                setTimeout(() => this.hideProgress('Error: Page ID not found', 'error'), 3000);
                return;
            }

            const popup = initConfirmationPopup(button);
            if (!popup) {
                return;
            }

            popup.on({
                accept: () => {
                    popup.close();
                },
                cancel: () => {
                    popup.close();
                    this.performReset(button, pageId);
                }
            });
            popup.open();
        }

        async performReset(button, pageId) {
            button.disabled = true;
            this.showProgress(mvlFormsEditorConfig.strings.resetInProgress);

            try {
                const response = await fetch(mvlFormsEditorConfig.ajaxurl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        action: 'mvl_forms_editor_reset',
                        nonce: mvlFormsEditorConfig.nonce,
                        page_id: pageId
                    })
                });

                const result = await response.json();

                if (result.success) {
                    this.hideProgress(result.data.message || mvlFormsEditorConfig.strings.resetSuccess, 'saved');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    throw new Error(result.data?.message || 'Failed to reset form');
                }
            } catch (error) {
                this.hideProgress(error.message || mvlFormsEditorConfig.strings.resetError, 'error');
            } finally {
                button.disabled = false;
            }
        }

        initIconPicker() {
            document.addEventListener('click', (e) => {
                let button = e.target.closest('.mvl-open-icons-modal');
                
                if (!button) {
                    const clickedElement = e.target;
                    const parent = clickedElement.parentElement;
                    
                    if (parent && parent.classList.contains('mvl-open-icons-modal')) {
                        button = parent;
                    } else if (clickedElement.closest) {
                        button = clickedElement.closest('.mvl-open-icons-modal');
                    }
                }
                
                if (!button) return;

                e.preventDefault();
                e.stopPropagation();
                
                e.stopImmediatePropagation();

                const fieldId = button.dataset.fieldId;
                if (!fieldId) return;

                const iconModal = document.querySelector('.mvl-forms-editor-icons-popup');
                if (!iconModal) {
                    setTimeout(() => {
                        const retryModal = document.querySelector('.mvl-forms-editor-icons-popup');
                        if (retryModal) {
                            retryModal.dataset.targetFieldId = fieldId;
                            retryModal.classList.add('active');
                            document.body.classList.add('mvl-modal-open', 'mvl-icons-modal-open');
                        }
                    }, 100);
                    return;
                }

                iconModal.dataset.targetFieldId = fieldId;

                iconModal.classList.add('active');
                document.body.classList.add('mvl-modal-open', 'mvl-icons-modal-open');
            }, true);

            document.addEventListener('click', (e) => {
                const closeBtn = e.target.closest('.mvl-forms-editor-icons-popup-close, #mvl-cancel-icons-modal');
                if (!closeBtn) return;

                e.preventDefault();

                const iconModal = document.querySelector('.mvl-forms-editor-icons-popup');
                if (!iconModal) return;

                iconModal.classList.remove('active');
                document.body.classList.remove('mvl-modal-open', 'mvl-icons-modal-open');
                delete iconModal.dataset.targetFieldId;
            });

            document.addEventListener('click', (e) => {
                const iconModal = document.querySelector('.mvl-forms-editor-icons-popup');
                if (!iconModal || !iconModal.classList.contains('active')) return;

                if (!iconModal.contains(e.target)) {
                    iconModal.classList.remove('active');
                    document.body.classList.remove('mvl-modal-open', 'mvl-icons-modal-open');
                    delete iconModal.dataset.targetFieldId;
                }
            });

            document.addEventListener('click', (e) => {
                const tab = e.target.closest('.mvl-options-settings-tab');
                if (!tab || !tab.closest('.mvl-forms-editor-icons-popup')) return;

                e.preventDefault();

                const tabName = tab.dataset.tab;
                if (!tabName) return;

                const tabs = tab.closest('.mvl-options-settings-tabs').querySelectorAll('.mvl-options-settings-tab');
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                const tabContents = tab.closest('.mvl-forms-editor-icons-popup').querySelectorAll('.mvl-options-settings-tab-content-item');
                tabContents.forEach(content => {
                    if (content.dataset.tab === tabName) {
                        content.classList.add('active');
                    } else {
                        content.classList.remove('active');
                    }
                });
            });

            document.addEventListener('click', (e) => {
                const iconItem = e.target.closest('.mvl-icon-item');
                if (!iconItem) return;

                const iconModal = document.querySelector('.mvl-forms-editor-icons-popup');
                if (!iconModal || !iconModal.dataset.targetFieldId) return;

                e.preventDefault();

                const iconElement = iconItem.querySelector('i');
                if (!iconElement) return;

                const iconClass = iconElement.getAttribute('class');
                const fieldId = iconModal.dataset.targetFieldId;

                const fieldContainer = document.querySelector(`[data-field-id="${fieldId}"]`);
                if (!fieldContainer) return;

                const iconInput = fieldContainer.querySelector('.mvl-field-icon-input');

                if (iconInput) {
                    iconInput.value = iconClass;

                    const configInput = fieldContainer.querySelector('input[type="hidden"][name$="_config"]');
                    if (configInput && configInput.value) {
                        try {
                            const config = JSON.parse(configInput.value);
                            if (!config.options) {
                                config.options = {};
                            }
                            config.options.icon = iconClass;
                            configInput.value = JSON.stringify(config);
                        } catch (e) {
                        }
                    }
                }

                iconModal.classList.remove('active');
                document.body.classList.remove('mvl-modal-open', 'mvl-icons-modal-open');
                delete iconModal.dataset.targetFieldId;
            });
        }

        initPreview() {
            this.previewContainer = document.querySelector('.mvl-forms-editor-preview-content');
            if (!this.previewContainer) {
                return;
            }

            const activePage = document.querySelector('.mvl-forms-editor-content-body-page.active');
            if (activePage) {
                this.currentFormSlug = activePage.dataset.pageid;
                this.updatePreview(this.currentFormSlug);
            }

            const menuItems = document.querySelectorAll('.mvl-forms-editor-menu-item');
            menuItems.forEach(item => {
                item.addEventListener('click', (e) => {

                });
            });

            const pageElements = document.querySelectorAll('.mvl-forms-editor-content-body-page');
            pageElements.forEach(page => {
                const observer = new MutationObserver((mutations) => {
                    mutations.forEach((mutation) => {
                        if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                            if (page.classList.contains('active') && page.dataset.pageid !== this.currentFormSlug) {
                                this.currentFormSlug = page.dataset.pageid;
                                this.updatePreview(this.currentFormSlug);
                            }
                        }
                    });
                });
                observer.observe(page, { attributes: true, attributeFilter: ['class'] });
            });

            const refreshButton = document.querySelector('.mvl-form-preview-header-reset');
            if (refreshButton) {
                refreshButton.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.handleRefresh();
                });
            }

            const modeButtons = document.querySelectorAll('.mvl-form-preview-mode');
            modeButtons.forEach(button => {
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    const mode = button.dataset.mode;
                    this.handleModeSwitch(mode);
                });
            });

            this.handleModeSwitch('desktop');
        }

        async updatePreview(formSlug, useCurrentData = true) {
            if (!formSlug || !this.previewContainer) {
                return;
            }

            this.previewContainer.innerHTML = '<div class="mvl-preview-loading"><div class="mvl-preview-loader"></div></div>';

            try {
                const formData = new FormData();
                formData.append('action', 'mvl_forms_editor_get_preview');
                formData.append('nonce', mvlFormsEditorConfig.nonce);
                formData.append('form_slug', formSlug);

                if (useCurrentData) {
                    const currentFormData = this.collectFormData(formSlug);
                    if (currentFormData) {
                        formData.append('form_data', JSON.stringify(currentFormData));
                    }
                }

                const response = await fetch(mvlFormsEditorConfig.ajaxurl, {
                    method: 'POST',
                    body: formData
                });

                if (!response.ok) {
                    throw new Error('Failed to load preview');
                }

                const html = await response.text();
                
                this.previewContainer.innerHTML = html;
                
                this.initPreviewStepsNavigation();

                this.disablePreviewInteractivity();
                
                this.disablePreviewTooltips();
                
                setTimeout(() => {
                    this.previewContainer.style.opacity = '1';
                }, 300);

            } catch (error) {
                console.error('Error loading preview:', error);
                this.previewContainer.innerHTML = '<div style="padding: 20px; color: #999;">Failed to load preview</div>';
                this.previewContainer.style.opacity = '1';
            }
        }

        handleRefresh() {
            if (this.currentFormSlug) {
                this.updatePreview(this.currentFormSlug);
            }
        }

        handleModeSwitch(mode) {
            this.currentPreviewMode = mode;
            
            const modeButtons = document.querySelectorAll('.mvl-form-preview-mode');
            modeButtons.forEach(button => {
                if (button.dataset.mode === mode) {
                    button.classList.add('active');
                } else {
                    button.classList.remove('active');
                }
            });

            const previewBody = document.querySelector('.mvl-form-preview-body');
            if (previewBody) {
                if (mode === 'mobile') {
                    previewBody.classList.add('mobile-mode');
                } else {
                    previewBody.classList.remove('mobile-mode');
                }
            }

            const previewBodyInner = document.querySelector('.mvl-form-preview-body-inner');
            if (previewBodyInner) {
                if (mode === 'mobile') {
                    previewBodyInner.style.maxWidth = '375px';
                    previewBodyInner.style.margin = '0 auto';
                } else {
                    previewBodyInner.style.maxWidth = '100%';
                    previewBodyInner.style.margin = '0';
                }
            }
        }

        initPreviewStepsNavigation() {
            if (!this.previewContainer) {
                return;
            }

            const form = this.previewContainer.querySelector('.mvl-sell-your-car-form, .mvl-trade-in-form');
            if (!form) {
                return;
            }

            form.addEventListener('click', (e) => {
                const nextButton = e.target.closest('.mvl-step-next');
                if (nextButton) {
                    const currentStep = nextButton.closest('.mvl-form-step');
                    if (currentStep) {
                        const currentStepIndex = parseInt(currentStep.dataset.step, 10);
                        if (nextButton.type !== 'submit') {
                            e.preventDefault();
                            this.goToPreviewStep(currentStepIndex + 1, form);
                        }
                    }
                }
            });

            form.addEventListener('click', (e) => {
                const backButton = e.target.closest('.mvl-step-back');
                if (backButton) {
                    e.preventDefault();
                    const currentStep = backButton.closest('.mvl-form-step');
                    if (currentStep) {
                        const currentStepIndex = parseInt(currentStep.dataset.step, 10);
                        this.goToPreviewStep(currentStepIndex - 1, form);
                    }
                }
            });

            form.addEventListener('click', (e) => {
                const wizardStep = e.target.closest('.mvl-forms-editor-steps-wizard-step');
                if (wizardStep) {
                    e.preventDefault();
                    const stepIndex = parseInt(wizardStep.dataset.step, 10);
                    this.goToPreviewStep(stepIndex, form);
                }
            });
        }

        goToPreviewStep(stepIndex, form) {
            if (!form) {
                return;
            }

            const steps = form.querySelectorAll('.mvl-form-step');
            const wizardSteps = form.querySelectorAll('.mvl-forms-editor-steps-wizard-step');
            const activeStep = form.querySelector('.mvl-form-step.active');
            const targetStep = form.querySelector(`.mvl-form-step[data-step="${stepIndex}"]`);

            if (!targetStep) {
                return;
            }

            wizardSteps.forEach((wizardStep) => {
                const currentStep = parseInt(wizardStep.dataset.step, 10);
                const inner = wizardStep.querySelector('.mvl-forms-editor-steps-wizard-step-inner');
                
                if (inner) {
                    if (currentStep < stepIndex) {
                        inner.classList.add('filled');
                    } else if (currentStep === stepIndex) {
                        inner.classList.add('filled');
                    } else {
                        inner.classList.remove('filled');
                    }
                }
            });

            if (activeStep && activeStep !== targetStep) {
                targetStep.classList.add('active');
                targetStep.style.display = 'none';
                
                this.slideUp(activeStep, 400, () => {
                    activeStep.classList.remove('active');
                });
                
                this.slideDown(targetStep, 400);
            } else if (!targetStep.classList.contains('active')) {
                steps.forEach(step => step.classList.remove('active'));
                targetStep.classList.add('active');
            }
        }

        slideUp(element, duration, callback) {
            element.style.transition = `height ${duration}ms ease, opacity ${duration}ms ease`;
            element.style.height = element.offsetHeight + 'px';
            element.style.overflow = 'hidden';
            
            element.offsetHeight;
            
            element.style.height = '0';
            element.style.opacity = '0';
            
            setTimeout(() => {
                element.style.display = 'none';
                if (callback) callback();
            }, duration);
        }

        slideDown(element, duration) {
            element.style.display = 'flex';
            element.style.height = '0';
            element.style.opacity = '0';
            element.style.overflow = 'hidden';
            element.style.transition = `height ${duration}ms ease, opacity ${duration}ms ease`;
            
            element.offsetHeight;
            
            const height = element.scrollHeight;
            element.style.height = height + 'px';
            element.style.opacity = '1';
            
            setTimeout(() => {
                element.style.height = '';
                element.style.overflow = '';
            }, duration);
        }

        disablePreviewInteractivity() {
            if (!this.previewContainer) {
                return;
            }

            const forms = this.previewContainer.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                }, true);
            });

            const fileInputs = this.previewContainer.querySelectorAll('input[type="file"]');
            fileInputs.forEach(input => {
                input.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                }, true);
                
                input.addEventListener('mousedown', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                }, true);
                
                input.addEventListener('focus', (e) => {
                    e.preventDefault();
                    input.blur();
                    return false;
                }, true);
                
                input.disabled = true;
                input.style.pointerEvents = 'none';
            });

            const submitButtons = this.previewContainer.querySelectorAll('button[type="submit"], input[type="submit"]');
            submitButtons.forEach(button => {
                if (button.classList.contains('mvl-step-next') || 
                    button.classList.contains('mvl-step-back') ||
                    button.closest('.mvl-forms-editor-steps-wizard-step')) {
                    return;
                }
                
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                }, true);
                button.disabled = true;
            });
        }

        disablePreviewTooltips() {
            if (!this.previewContainer) {
                return;
            }

            const tooltipElements = this.previewContainer.querySelectorAll('[data-mvl-tooltip-text]');
            tooltipElements.forEach(element => {
                element.removeAttribute('data-mvl-tooltip-text');
                element.removeAttribute('data-mvl-tooltip-position');
                element.removeAttribute('data-mvl-tooltip-toggle');
                
                element.addEventListener('mouseenter', (e) => {
                    e.stopPropagation();
                }, true);
                element.addEventListener('mouseleave', (e) => {
                    e.stopPropagation();
                }, true);
                element.addEventListener('click', (e) => {
                    e.stopPropagation();
                }, true);
                
                element.style.pointerEvents = 'none';
                element.style.cursor = 'default';
            });

            const existingTooltips = this.previewContainer.querySelectorAll('.mvl-tooltip, .mvl-tooltip-image');
            existingTooltips.forEach(tooltip => {
                tooltip.style.display = 'none';
            });
        }

        showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `mvl-forms-editor-notification mvl-forms-editor-notification-${type}`;
            notification.textContent = message;
            
            if (!document.getElementById('mvl-forms-editor-notification-styles')) {
                const style = document.createElement('style');
                style.id = 'mvl-forms-editor-notification-styles';
                style.textContent = `
                    .mvl-forms-editor-notification {
                        position: fixed;
                        top: 20px;
                        right: 20px;
                        padding: 15px 20px;
                        border-radius: 4px;
                        color: white;
                        font-weight: 500;
                        z-index: 10000;
                        animation: slideIn 0.3s ease-out;
                    }
                    .mvl-forms-editor-notification-success {
                        background-color: #4CAF50;
                    }
                    .mvl-forms-editor-notification-error {
                        background-color: #f44336;
                    }
                    .mvl-forms-editor-notification-info {
                        background-color: #2196F3;
                    }
                    @keyframes slideIn {
                        from {
                            transform: translateX(100%);
                            opacity: 0;
                        }
                        to {
                            transform: translateX(0);
                            opacity: 1;
                        }
                    }
                `;
                document.head.appendChild(style);
            }

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }
    }

    const editor = new MVL_FormsEditor();
    
    document.addEventListener('DOMContentLoaded', () => {
        editor.initSaveButtons();
    });

})();
