let MotorsEmailManager = {
    settings: [
        'general',
        'header',
        'appearance',
        'footer',
    ],
    kits: [],
    search: false,
    init: function () {
        let clicks = {
            '.mvl-email-manager-menu-item a': 'menu',
            '.mvl-email-manager-submenu-item a': 'submenu',
            '[data-action="test"]': 'test',
            '[data-action="save"]': 'save',
            '[data-action="reset"]': 'reset',
            '[data-mode="mobile"]': 'mobile',
            '[data-mode="desktop"]': 'desktop',
        };

        for (let selector of Object.keys(clicks)) {
            for (let element of document.querySelectorAll(selector)) {
                element.addEventListener('click', this.click.on[clicks[selector]].bind(this));
            }
        }

        MotorsEmailManager.ajax({
            action: 'mvl_email_manager_page_loaded',
            config_group_id: MotorsEmailManager.get.template.config.id(),
        }, function (response) {
            if (response.success) {
                let settingsSlugs = [
                    'general',
                    'header',
                    'appearance',
                    'footer',
                ];
                let iframe = document.querySelector('.mvl-email-manager-preview-iframe');
                let doc = iframe.contentDocument || iframe.contentWindow.document;
                doc.open();
                doc.write(response.data.preview);
                doc.close();
                doc.querySelector('head').insertAdjacentHTML('beforeend', '<link rel="stylesheet" href="' + MotorsEmailManagerData.preview.css + '">');
                for (let kitID of Object.keys(response.data.config)) {
                    MagicAPI.add.kit(response.data.config[kitID]).render();
                    MotorsEmailManager.kits.push(MagicAPI.get.kit(kitID));
                    if (!settingsSlugs.includes(kitID)) {
                        let page = MotorsEmailManager.get.page(kitID);
                        let kit = MagicAPI.get.kit(kitID);
                        kit.data.items[kitID + '_enabled'].remove();
                        page.querySelector('[data-part="page-title"]').insertAdjacentHTML('beforeend', kit.data.items[kitID + '_enabled'].html());
                    }
                    MagicAPI.get.kit(kitID).onchange();
                }
                for (let settingSlug of settingsSlugs) {
                    MagicAPI.get.kit(settingSlug).save();
                }

            } else {
                new MagicMessage({
                    id: 'email-manager-page-loaded',
                    type: 'error',
                    message: response.data,
                }).show();
            }

            if (MagicAPI.get.kit(MotorsEmailManager.get.pageID())) {
                MagicAPI.get.kit(MotorsEmailManager.get.pageID()).onchange();
            }

            MotorsEmailManager.hide.preloader(document.body);
        });
    },
    click: {
        on: {
            mobile: function (e) {
                e.preventDefault();
                let active = document.querySelector('.mvl-email-manager-preview-mode.active');
                if (active) {
                    active.classList.remove('active');
                }
                e.target.classList.add('active');
                let iframe = document.querySelector('.mvl-email-manager-preview-iframe');
                let doc = iframe.contentDocument || iframe.contentWindow.document;

                doc.querySelector('body').setAttribute('data-mode', 'mobile');
            },
            desktop: function (e) {
                e.preventDefault();
                let active = document.querySelector('.mvl-email-manager-preview-mode.active');
                if (active) {
                    active.classList.remove('active');
                }
                e.target.classList.add('active');
                let iframe = document.querySelector('.mvl-email-manager-preview-iframe');
                let doc = iframe.contentDocument || iframe.contentWindow.document;
                doc.querySelector('body').setAttribute('data-mode', 'desktop');
            },
            menu: function (e) {
                e.preventDefault();
                let submenu = jshelper
                    .closest(e.target, '.mvl-email-manager-menu-item')
                    .querySelector('.mvl-email-manager-submenu-item a');
                let link = jshelper.closest(e.target, 'a');
                if (link && link.parentElement.classList.contains('mvl-email-manager-menu-item')) {
                    submenu.click();
                }
            },
            submenu: function (e) {
                e.preventDefault();
                let subMenuItem = jshelper.closest(e.target, '.mvl-email-manager-submenu-item');
                let pageID = subMenuItem.dataset.pageid;
                let currentKit = MagicAPI.get.kit(MotorsEmailManager.get.current.pageID());
                if (pageID !== MotorsEmailManager.get.current.pageID()) {
                    if (currentKit.isChanged()) {
                        let modal = new MagicModal({
                            id: 'leave-page',
                            title: 'Unsaved changes',
                            content: 'You have unsaved changes. Are you want to leave this page?',
                            actions: {
                                leave: {
                                    text: 'Leave without saving',
                                    class: 'mvl-delete-btn',
                                    onclick: function () {
                                        MotorsEmailManager.hide.all();
                                        MotorsEmailManager.show.page(pageID);
                                        MotorsEmailManager.show.submenu(pageID);
                                        currentKit.reset();
                                        currentKit.onchange();
                                        modal.close();
                                    },
                                },
                                cancel: {
                                    text: 'Cancel',
                                    class: 'mvl-secondary-btn',
                                    onclick: function () {
                                        modal.close();
                                    },
                                },
                            },
                        });
                        modal.show();
                    } else {
                        MotorsEmailManager.hide.all();
                        MotorsEmailManager.show.page(pageID);
                        MotorsEmailManager.show.submenu(pageID);
                    }
                }
            },
            test: function (e) {
                e.preventDefault();
                let testButton = jshelper.closest(e.target, '[data-action="test"]');
                MotorsEmailManager.show.preloader(testButton);
                MotorsEmailManager.ajax({
                    action: 'mvl_send_test_email',
                    config_group_id: MotorsEmailManager.get.template.config.id(),
                }, function (response) {
                    MotorsEmailManager.hide.preloader(testButton);
                    new MagicMessage({
                        id: 'test',
                        type: response.success ? 'success' : 'error',
                        message: response.data,
                    }).show();
                });
            },
            save: function (e) {
                e.preventDefault();
                let saveButton = jshelper.closest(e.target, '[data-action="save"]');
                let pageID = saveButton.dataset.pageid;
                let kit = MagicAPI.get.kit(pageID);
                MotorsEmailManager.show.preloader(saveButton);
                MotorsEmailManager.ajax({
                    action: 'mvl_email_manager_save',
                    config_group_id: pageID,
                    values: JSON.stringify(MagicAPI.get.kit(pageID).values()),
                }, function (response) {
                    kit.save();
                    MotorsEmailManager.hide.preloader(saveButton);
                    new MagicMessage({
                        id: 'save',
                        type: response.success ? 'success' : 'error',
                        message: response.data,
                    }).show();
                });
            },
            reset: function (e) {
                e.preventDefault();
                let resetButton = jshelper.closest(e.target, '[data-action="reset"]');
                let pageID = resetButton.dataset.pageid;
                let kit = MagicAPI.get.kit(pageID);
                let modal = new MagicModal({
                    id: 'reset',
                    title: 'Reset ' + kit.data.name + ' Settings',
                    content: 'All settings of current page will be reset to default. Are you want to continue?',
                    actions: {
                        cancel: {
                            text: 'Cancel',
                            class: 'mvl-secondary-btn',
                            onclick: function () {
                                modal.close();
                            },
                        },
                        reset: {
                            text: 'Reset',
                            class: 'mvl-delete-btn',
                            onclick: function () {
                                MotorsEmailManager.ajax({
                                    action: 'mvl_email_manager_reset',
                                    config_group_id: pageID,
                                }, function (response) {
                                    if (response.success) {
                                        kit.values(response.data.values);
                                        kit.save();
                                    }
                                    modal.close();
                                    new MagicMessage({
                                        id: 'reset',
                                        type: response.success ? 'success' : 'error',
                                        message: response.data.message,
                                    }).show();
                                });
                            },
                        },
                    },
                });
                modal.show();
            }
        }
    },
    show: {
        page: function (pageID) {
            let page = MotorsEmailManager.get.page(pageID);
            let kit = MagicAPI.get.kit(pageID);

            if (page) {
                page.classList.add('active');
            }

            kit.onchange();

            window.history.pushState({}, '', MotorsEmailManagerData.url + '?page=' + pageID);
        },
        submenu: function (pageID) {
            let submenu = MotorsEmailManager.get.submenu(pageID);
            if (submenu) {
                submenu.classList.add('active');
                jshelper.closest(submenu, '.mvl-email-manager-menu-item').classList.add('active');
            }
        },
        all: function (pageID) {
            MotorsEmailManager.show.page(pageID);
            MotorsEmailManager.show.submenu(pageID);
        },
        preloader: function (node) {
            node.insertAdjacentHTML('beforeend', '<span data-part="loader"></span>');
            document.querySelector('.mvl-email-manager-wrapper').setAttribute('data-status', 'disabled');
        }
    },
    hide: {
        active: function (itemType) {
            let item = MotorsEmailManager.get[itemType]('active');
            if (item) {
                item.classList.remove('active');
            }
        },
        all: function () {
            MotorsEmailManager.hide.active('menu');
            MotorsEmailManager.hide.active('submenu');
            MotorsEmailManager.hide.active('page');
        },
        preloader: function (node) {
            node.querySelector('[data-part="loader"]').remove();
            document.querySelector('.mvl-email-manager-wrapper').removeAttribute('data-status');
        }
    },
    get: {
        pageID: function () {
            let params = new URLSearchParams(window.location.search);
            return params.get('page') ? params.get('page') : 'welcome';
        },
        page: function (pageID) {
            return document.querySelector('.mvl-email-manager-content-body-page.' + pageID);
        },
        menu: function (pageID) {
            return document.querySelector('.mvl-email-manager-menu-item.' + pageID);
        },
        submenu: function (pageID) {
            return document.querySelector('.mvl-email-manager-submenu-item.' + pageID);
        },
        nonce: function () {
            return MotorsEmailManagerData.nonce;
        },
        current: {
            pageID: function () {
                return document.querySelector('.mvl-email-manager-content-body-page.active').dataset.pageid;
            }
        },
        template: {
            config: {
                id: function () {
                    let id = document.querySelector('.mvl-email-preview').dataset.kitId;
                    return id === undefined || id === null ? document.querySelector('.mvl-email-manager-content-body-page').dataset.pageid : id;
                }
            }
        }
    },
    ajax: function (data, _callback) {
        data.nonce = MotorsEmailManager.get.nonce();
        fetch(MotorsEmailManagerData.ajaxurl, {
            method: 'POST',
            body: new URLSearchParams(data)
        }).then(response => response.json()).then(_callback);
    }
}

MotorsEmailManager.init();