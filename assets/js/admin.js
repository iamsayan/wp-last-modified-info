( function( $ ) {
    'use strict';

    if ( typeof wplmiAdminL10n === 'undefined' ) {
        return false;
    }

    let highlighting = true,
        wplmi_editor, wplmi_css_editor, wplmi_tag_editor;

    if ( wplmiAdminL10n.highlighting == 'off' ) {
        highlighting = false;
    }

    if ( highlighting ) {
        wplmi_editor = wp.codeEditor.initialize( $( '#wplmi_display_info' ), wplmiAdminL10n.html_editor );
        wplmi_css_editor = wp.codeEditor.initialize( $( '#wplmi_custom_css' ), wplmiAdminL10n.css_editor );
        wplmi_tag_editor = wp.codeEditor.initialize( $( '#wplmi_template_display_info' ), wplmiAdminL10n.html_editor );
    }

    // The CodeMirror instance of each textarea, used to refresh and insert text.
    let editors = {};
    if ( highlighting ) {
        editors = {
            wplmi_display_info: wplmi_editor,
            wplmi_custom_css: wplmi_css_editor,
            wplmi_template_display_info: wplmi_tag_editor,
        };
    }

    let $nav = $( '#wplmi-nav-container' );
    // Tabs renamed in 1.9.8, so a stored or linked old tab still opens the right one.
    let tabAliases = { post: 'display', misc: 'editor' };
    let tabKey = ( key ) => tabAliases[ key ] || key;

    // Find a tab by key without building a selector from the address: a hash
    // such as #tab=1 made jQuery throw, and the page stayed empty.
    let findTab = ( key ) => $nav.find( 'a.wplmi-tab' ).filter( function () {
        return this.id === 'wplmi-tab-' + key;
    } );

    $nav.find( 'a.wplmi-tab:not(.type-link)' ).on( 'click', function ( e ) {
        e.preventDefault();

        let tab_id = $( this ).attr( 'id' ).replace( 'wplmi-tab-', '' );
        // Only the plugin's own tabs: a bare `a.is-active` also matched other links in wp-admin.
        $nav.find( 'a.is-active' ).removeClass( 'is-active' ).removeAttr( 'aria-current' );
        $( this ).addClass( 'is-active' ).attr( 'aria-current', 'page' );
        $( '.wplmi-metabox .wplmi-panel' ).addClass( 'd-none' );
        $( '.wplmi-metabox .wplmi-panel.wplmi-' + tab_id ).removeClass( 'd-none' );
        // Tools and Help have no settings, so the save bar is hidden there.
        $( '.wplmi-savebar' ).toggleClass( 'd-none', [ 'tools', 'help' ].indexOf( tab_id ) !== -1 );

        localStorage.setItem( 'wplmi_active_tab', tab_id );
        if ( window.history && history.replaceState ) {
            history.replaceState( null, '', '#' + tab_id );
        }

        // A CodeMirror editor that was hidden must be refreshed once it is shown.
        $( '.wplmi-metabox .wplmi-' + tab_id ).find( 'textarea' ).each( function() {
            if ( editors[ this.id ] ) {
                editors[ this.id ].codemirror.refresh();
            }
        } );
    } );

    // Hide a section when all of its fields are hidden by a condition.
    let updateSections = () => {
        $( '#wplmi-settings-form .wplmi-section' ).each( function() {
            let $fields = $( this ).find( '.wplmi-field' );
            if ( ! $fields.length ) {
                return;
            }
            let visible = $fields.filter( function() {
                return this.style.display !== 'none' && ! $( this ).hasClass( 'wplmi-c-hide' );
            } ).length;
            $( this ).toggleClass( 'wplmi-section--empty', visible === 0 );
        } );
    };

    // Shared jquery-confirm options and helpers.
    let dialogDefaults = {
        useBootstrap: false,
        draggable: false,
        theme: 'material',
        boxWidth: '25%',
        scrollToPreviousElement: false,
    };

    let showAlert = ( title, content, type, onOk ) => $.alert( $.extend( {}, dialogDefaults, {
        title: title,
        content: content,
        type: type,
        buttons: {
            buttonOK: {
                text: wplmiAdminL10n.ok_button,
                action: onOk || function() {},
            }
        }
    } ) );

    let showProgress = ( title, content ) => $.dialog( $.extend( {}, dialogDefaults, {
        title: title,
        content: content,
        type: 'orange',
        closeIcon: false,
    } ) );

    let errorMessage = ( response ) => ( response && response.data && response.data.error ) ? response.data.error : wplmiAdminL10n.process_failed;

    let opt = ( p1, p2, c ) => {
        switch (c) {
            case '=':
                return p1 == p2;
            case '>':
                return p1 > p2;
            case '<':
                return p1 < p2;
            case '!=':
                return p1 != p2;
            case '>=':
                return p1 >= p2;
            case '<=':
                return p1 <= p2;
        }
    }

    $( '.wplmi-wrap' ).find( '.wplmi-form-el[data-condition]' ).each( function( _index, el ) {
        let condition = $( el ).data( 'condition' );
        $( `#wplmi_${condition[0].replace( 'wplmi_', '' )}` ).on( 'change', function() {
            let value = $(this).val();
            let values = condition[2];
            let isTrue = false;
            if ( Array.isArray( values ) ) {
                values.forEach( function( item ) {
                    if ( opt( value, item, condition[1] ) ) {
                        isTrue = true;
                    }
                } );
            } else {
                isTrue = opt( $(this).val(), values, condition[1] );
            }

            if ( isTrue ) {
                let $field = $( el ).closest( '.wplmi-field' ).removeClass( 'wplmi-c-hide' ).addClass( 'wplmi-c-show' );
                $field.toggle( ! $field.hasClass( 'wplmi-s-hide' ) );
            } else {
                $( el ).closest( '.wplmi-field' ).removeClass( 'wplmi-c-show' ).addClass( 'wplmi-c-hide' ).hide();
            }
            updateSections();
        } ).trigger( 'change' );
    } );

    setTimeout( () => {
        $( '.wplmi-wrap' ).find( '.wplmi-form-el[data-show-if]' ).each( function( _index, el ) {
            let element = $( el ).data( 'show-if' );
            $( `#wplmi_${element.replace( 'wplmi_', '' )}` ).on( 'change', function() {
                let $field = $( el ).closest( '.wplmi-field' );
                $field.toggleClass( 'wplmi-s-hide', ! $( this ).is( ':checked' ) );
                if ( ! $field.hasClass( 'wplmi-c-hide' ) ) {
                    $field.toggle( $( this ).is( ':checked' ) );
                }
                updateSections();
            } ).trigger( 'change' );
        } );

        // Open the tab in the address (#schema), else the last one used, else the first.
        let wanted = tabKey( window.location.hash.replace( '#', '' ) || localStorage.getItem( 'wplmi_active_tab' ) || 'display' );
        let $tab = findTab( wanted );
        if ( ! $tab.length ) {
            $tab = $nav.find( 'a.wplmi-tab' ).first();
        }
        $tab.trigger( 'click' );
    }, 50 );

    // Follow links to another tab (#schema) and the back and forward buttons.
    $( window ).on( 'hashchange', function() {
        let $tab = findTab( tabKey( window.location.hash.replace( '#', '' ) ) );
        if ( $tab.length && ! $tab.hasClass( 'is-active' ) ) {
            $tab.trigger( 'click' );
        }
    } );

    if ( highlighting ) {
        Object.keys( editors ).forEach( function ( key ) {
            let item = editors[ key ];
            $( item.codemirror.getWrapperElement() ).resizable( {
                handles: 's',
                resize: function() {
                    let $this = $( this );
                    item.codemirror.setSize( $this.width(), $this.height() );
                }
            } );
    
            item.codemirror.on( 'change', function( editor ) {
                editor.save();
            } );
        } );

        $( '#wplmi-settings-form .wplmi_el_custom_css' ).find( '.CodeMirror' ).on( 'mousedown.codemirror', function() {
            let $this = $( this );
            $this.addClass( 'large' );
            wplmi_css_editor.codemirror.refresh();
            $this.off( 'mousedown.codemirror' );
        } );
        
        $( '#wplmi_enable_plugin' ).on( 'change', function() {
            let is_enabled = $( this ).prop( 'checked' );
            wplmi_editor.codemirror.setOption( 'readOnly', ! is_enabled );
            $( '#wplmi-settings-form .wplmi_el_display_info' ).find( '.CodeMirror' ).toggleClass( 'disabled', ! is_enabled );
        } ).trigger( 'change' );
    }

    let $form = $( '#wplmi-settings-form' ),
        $status = $( '.wplmi-savebar__status' ),
        saving = false;

    // Show "Unsaved changes" once a setting changes, and warn before leaving.
    let markDirty = () => {
        if ( saving ) {
            return;
        }
        $form.addClass( 'is-dirty' );
        $status.removeClass( 'is-saved is-error' ).text( wplmiAdminL10n.unsaved );
    };
    setTimeout( () => {
        $form.on( 'change input', ':input', markDirty );
        Object.keys( editors ).forEach( ( key ) => editors[ key ].codemirror.on( 'change', markDirty ) );
    }, 100 );

    $( window ).on( 'beforeunload', function() {
        if ( $form.hasClass( 'is-dirty' ) ) {
            return wplmiAdminL10n.unsaved;
        }
    } );

    // Refresh the preview with the saved settings.
    let refreshPreview = () => {
        let $stages = $( '.wplmi-preview__stage' );
        if ( ! $stages.length ) {
            return;
        }
        $stages.addClass( 'is-loading' );
        $.post( wplmiAdminL10n.ajaxurl, { action: 'wplmi_process_preview', security: wplmiAdminL10n.security } )
            .done( function( response ) {
                if ( response.success !== true ) {
                    return;
                }
                $stages.each( function() {
                    let type = $( this ).data( 'preview' );
                    if ( response.data[ type ] !== undefined ) {
                        $( this ).html( response.data[ type ] );
                    }
                } );
                $( '.wplmi-preview__source' ).html( response.data.source );
            } )
            .always( function() {
                $stages.removeClass( 'is-loading' );
            } );
    };

    $form.on( 'submit', function( e ) {
        e.preventDefault();
        if ( saving ) {
            return;
        }
        saving = true;
        $( '.wplmi-save' ).addClass( 'disabled' ).val( wplmiAdminL10n.saving );
        $status.removeClass( 'is-saved is-error' ).text( wplmiAdminL10n.saving );
        $( this ).ajaxSubmit( {
            success: function() {
                $form.removeClass( 'is-dirty' );
                $status.addClass( 'is-saved' ).text( wplmiAdminL10n.save_success );
                refreshPreview();
            },
            error: function() {
                $status.addClass( 'is-error' ).text( wplmiAdminL10n.save_failed );
                showAlert( wplmiAdminL10n.error, wplmiAdminL10n.process_failed, 'red' );
            },
            complete: function() {
                saving = false;
                // Re-enable the button after an error too; it stayed disabled before.
                $( '.wplmi-save' ).removeClass( 'disabled' ).val( wplmiAdminL10n.save_button );
            },
        } );
    } );

    // The shortcut hint shows the key of this computer.
    if ( /Mac|iPhone|iPad/.test( navigator.platform || navigator.userAgent ) ) {
        $( '.wplmi-savebar__hint' ).text( $( '.wplmi-savebar__hint' ).text().replace( 'Ctrl+S', '\u2318S' ) );
    }

    $( 'input.wplmi-reset' ).on( 'click', function( e ) {
        e.preventDefault();
        let el = $( this );
        let mdc = $.confirm( $.extend( {}, dialogDefaults, {
            title: wplmiAdminL10n.warning,
            content: el.data( 'notice' ),
            animation: 'scale',
            type: 'red',
            boxWidth: '30%',
            buttons: {
                confirm: {
                    text: wplmiAdminL10n.confirm_button,
                    action: function () {
                        mdc.close();
                        let cd = showProgress( el.data( 'process' ), wplmiAdminL10n.processing );
                        $.post( wplmiAdminL10n.ajaxurl, { action: el.data( 'action' ), action_type: el.data( 'type' ), security: wplmiAdminL10n.security } )
                            .done( function( response ) {
                                if ( response.success === true ) {
                                    showAlert( wplmiAdminL10n.done, el.data( 'success' ), 'green', function () {
                                        if ( response.data && response.data.reload === true ) {
                                            localStorage.setItem( 'wplmi_active_tab', 'display' );
                                            $form.removeClass( 'is-dirty' );
                                            window.location.hash = '';
                                            location.reload();
                                        }
                                    } );
                                } else {
                                    showAlert( wplmiAdminL10n.error, errorMessage( response ), 'red' );
                                }
                            } )
                            .fail( function() {
                                // The progress dialog used to stay open forever on a failed request.
                                showAlert( wplmiAdminL10n.error, wplmiAdminL10n.process_failed, 'red' );
                            } )
                            .always( function() {
                                cd.close();
                            } );
                    }
                },
                cancel: {
                    text: wplmiAdminL10n.cancel_button,
                }
            }
        } ) );
    } );

    $( 'input.wplmi-copy' ).on( 'click', function( e ) {
        e.preventDefault();

        let el = $( this );
        let value = el.val();
        el.addClass( 'disabled' ).val( wplmiAdminL10n.please_wait );

        $.post( wplmiAdminL10n.ajaxurl, { action: el.data( 'action' ), security: wplmiAdminL10n.security } )
            .done( function( response ) {
                if ( response.success !== true ) {
                    showAlert( wplmiAdminL10n.error, errorMessage( response ), 'red' );
                    return;
                }
                // Show "Copied!" only when the text really reached the clipboard.
                if ( ! navigator.clipboard ) {
                    showAlert( wplmiAdminL10n.error, wplmiAdminL10n.copy_failed, 'red' );
                    return;
                }
                navigator.clipboard.writeText( response.data.elements ).then( function() {
                    $( '.wplmi-copied' ).show().delay( 1000 ).fadeOut();
                }, function() {
                    showAlert( wplmiAdminL10n.error, wplmiAdminL10n.copy_failed, 'red' );
                } );
            } )
            .fail( function() {
                showAlert( wplmiAdminL10n.error, wplmiAdminL10n.process_failed, 'red' );
            } )
            .always( function() {
                el.removeClass( 'disabled' ).val( value );
            } );
    } );

    $( 'input.wplmi-paste' ).on( 'click', function( e ) {
        e.preventDefault();

        let mdc = $.confirm( $.extend( {}, dialogDefaults, {
            title: wplmiAdminL10n.paste_data,
            content: '<textarea id="wplmi-settings-data-import" rows="4" style="width: 100%;"></textarea>',
            animation: 'scale',
            type: 'green',
            boxWidth: '40%',
            buttons: {
                confirm: {
                    text: wplmiAdminL10n.import_btn,
                    action: function () {
                        let settings_data = $.trim( this.$content.find( '#wplmi-settings-data-import' ).val() );
                        if ( ! settings_data ) {
                            alert( wplmiAdminL10n.invalid_data );
                            return false;
                        }
                        mdc.close();
                        let cd = showProgress( wplmiAdminL10n.importing, wplmiAdminL10n.processing );
                        $.post( wplmiAdminL10n.ajaxurl, { action: 'wplmi_process_import_plugin_data', settings_data: settings_data, security: wplmiAdminL10n.security } )
                            .done( function( response ) {
                                if ( response.success === true ) {
                                    localStorage.setItem( 'wplmi_active_tab', 'display' );
                                    $form.removeClass( 'is-dirty' );
                                    window.location.hash = '';
                                    location.reload();
                                    return;
                                }
                                cd.close();
                                showAlert( wplmiAdminL10n.error, errorMessage( response ), 'red' );
                            } )
                            .fail( function() {
                                cd.close();
                                showAlert( wplmiAdminL10n.error, wplmiAdminL10n.process_failed, 'red' );
                            } );
                    }
                },
                close: {
                    text: wplmiAdminL10n.close_btn,
                }
            }
        } ) );
    } );

    $( '#wplmi_post_types, #wplmi_schema_post_types, #wplmi_notification_post_types, #wplmi_archives' ).each( function() {
        $( this ).selectize( {
            plugins: [ 'remove_button' ],
            delimiter: ',',
            placeholder: $( this ).data( 'placeholder' ),
            persist: false,
            create: false
        } );
    } );

    $( '#wplmi_recipients_list' ).selectize( {
        plugins: ['remove_button', 'restore_on_backspace'],
        persist: false,
        create: true,
        createOnBlur: true,
        delimiter: ',',
        placeholder: $( '#wplmi_recipients_list' ).attr( 'placeholder' ),
        createFilter: function(input) {
            let regex = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            return regex.test(String(input).toLowerCase());
        }
    } );

    $( ".coffee-amt" ).on( 'change', function() {
        let btn = $('.buy-coffee-btn');
        btn.attr( 'href', btn.data( 'link' ) + $( this ).val() );
    } );

    $( 'a.share-btn:not(.no-popup)' ).on( 'click', function ( e ) {
        e.preventDefault();
        wplmiOpenPopup( $( this ).attr( 'href' ), 'Share Window', 950, 700 );
    } );

    // The sidebar is sticky. When it is taller than the window, let it scroll
    // until its end is in view, and keep it there.
    const sidebar = document.querySelector( '.wplmi-sidebar' );
    if ( sidebar && window.ResizeObserver ) {
        const placeSidebar = function() {
            sidebar.style.setProperty( '--wplmi-sidebar-top', Math.min( 140, window.innerHeight - sidebar.offsetHeight ) + 'px' );
        };
        new ResizeObserver( placeSidebar ).observe( sidebar );
        window.addEventListener( 'resize', placeSidebar );
    }

    // WordPress measures the page once, to know if the admin menu must stay in
    // view. The tabs open later and differ in height, so let it measure again;
    // else a menu taller than the window scrolled away with the page.
    const main = document.querySelector( '.wplmi-main' );
    if ( main && window.ResizeObserver ) {
        new ResizeObserver( () => $( document ).trigger( 'wp-pin-menu' ) ).observe( main );
    }

    $( window ).keydown( function( e ) {
        if ( e.ctrlKey || e.metaKey ) {
            switch ( String.fromCharCode( e.which ).toLowerCase() ) {
                case 's':
                    e.preventDefault();
                    $( '#wplmi-settings-form' ).trigger( 'submit' );
                    break;
            }
        }
    } );

    $( '.click-to-copy' ).on( 'click', function( e ) {
        e.preventDefault();
        // Insert into the field this tag belongs to (the active tab is not enough:
        // tabs without an editor threw an error).
        let $textarea = $( this ).closest( '.wplmi-field__control, td' ).find( 'textarea' ).first();
        let editor = editors[ $textarea.attr( 'id' ) ];
        if ( editor ) {
            insertText( $( this ).text(), editor );
        } else if ( $textarea.length ) {
            insertAtCursor( $textarea, $( this ).text() );
        }
    } );

    function insertText( data, cme ) {
        let cm = cme.codemirror;
        let doc = cm.getDoc();
        let cursor = doc.getCursor();
        let pos = {
            line: cursor.line,
            ch: cursor.ch
        };
        doc.replaceRange(data, pos);
    }

    function insertAtCursor( myField, myValue ) {
        let cursorPos = myField.prop( 'selectionStart' );
        let v = myField.val();
        let textBefore = v.substring( 0,  cursorPos );
        let textAfter  = v.substring( cursorPos, v.length );
    
        myField.val( textBefore + myValue + textAfter ).trigger( 'change' );
    }
} )( jQuery );

function wplmiOpenPopup( url, title, w, h ) {
    let y = window.outerHeight / 2 + window.screenY - ( h / 2)
    let x = window.outerWidth / 2 + window.screenX - ( w / 2)
    return window.open(url, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + y + ', left=' + x);
}