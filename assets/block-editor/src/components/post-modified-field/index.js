/**
 * External dependencies
 */
import { parseISO, endOfMonth, startOfMonth } from 'date-fns';

/**
 * WordPress dependencies
 */
import { __, _x, isRTL, sprintf } from '@wordpress/i18n';
import { useSelect, useDispatch } from '@wordpress/data';
import { useState, useMemo } from '@wordpress/element';
import * as editor from '@wordpress/editor';
import * as wpDate from '@wordpress/date';
import {
	DateTimePicker,
	Dropdown,
	Button,
	__experimentalHStack as HStack,
	CheckboxControl,
} from '@wordpress/components';
import * as blockEditor from '@wordpress/block-editor';
import { store as coreStore } from '@wordpress/core-data';
import { Icon, close, lockOutline, unseen } from '@wordpress/icons';

import './style.css';

// Older WordPress versions (the control supports 5.8 and newer) name or place
// some of these elsewhere, or lack them.
const { dateI18n, getDate } = wpDate;
// WordPress 6.2 renamed __experimentalGetSettings to getSettings.
const getSettings = wpDate.getSettings || wpDate.__experimentalGetSettings;
// In @wordpress/editor from WordPress 6.6; in @wordpress/edit-post before. Read at
// run time, so the script does not depend on wp-edit-post where it is not needed.
const PluginPostStatusInfo =
	editor.PluginPostStatusInfo || window.wp?.editPost?.PluginPostStatusInfo;

/**
 * Popover title with a close button; WordPress 6.2 and newer have their own.
 *
 * @param {Object}   props
 * @param {string}   props.title   Title.
 * @param {Function} props.onClose Close the popover.
 */
const PopoverHeaderFallback = ( { title, onClose } ) => (
	<HStack className="wplmi-popover-header" alignment="center" justify="space-between">
		<h2 className="wplmi-popover-header__title">{ title }</h2>
		<Button
			icon={ close }
			label={ __( 'Close', 'wp-last-modified-info' ) }
			onClick={ onClose }
		/>
	</HStack>
);

const InspectorPopoverHeader =
	blockEditor.__experimentalInspectorPopoverHeader || PopoverHeaderFallback;

const PostModifiedField = () => {
	const [ popoverAnchor, setPopoverAnchor ] = useState( null );

	// ------------------------------------------------------------------
	// Settings & helpers
	// ------------------------------------------------------------------
	const { timezone = {}, formats = {} } = getSettings() ?? {};

	// Simpler 12-hour test: look for an unescaped 'a' in the time format.
	const is12HourTime = useMemo( () => /(^|[^\\])a/i.test( formats.time ?? '' ), [ formats.time ] );

	// ------------------------------------------------------------------
	// Data
	// ------------------------------------------------------------------
	const { date, modifiedDate, postStatus, postType, postMeta, postId } = useSelect(
		( select ) => ( {
			date: select( 'core/editor' ).getEditedPostAttribute( 'date' ),
			modifiedDate: select( 'core/editor' ).getEditedPostAttribute( 'modified' ),
			postStatus: select( 'core/editor' ).getEditedPostAttribute( 'status' ),
			postType: select( 'core/editor' ).getCurrentPostType(),
			postMeta: select( 'core/editor' ).getEditedPostAttribute( 'meta' ),
			postId: select( 'core/editor' ).getCurrentPostId(),
		} ),
		[]
	);

	// ------------------------------------------------------------------
	// Date helpers
	// ------------------------------------------------------------------
	const isTimezoneSameAsSiteTimezone = ( date ) => {
		if ( ! ( date instanceof Date ) || isNaN( date ) ) return false;
		const siteOffset = Number( timezone.offset ) || 0;
		const dateOffset = -1 * ( date.getTimezoneOffset() / 60 );
		return siteOffset === dateOffset;
	};

	const getTimezoneAbbreviation = () => {
		if ( timezone.abbr && isNaN( Number( timezone.abbr ) ) ) return timezone.abbr;
		const symbol = Number( timezone.offset ) < 0 ? '' : '+';
		return `UTC${ symbol }${ timezone.offsetFormatted ?? timezone.offset }`;
	};

	const isSameDay = ( left, right ) =>
		left instanceof Date &&
		right instanceof Date &&
		left.getDate() === right.getDate() &&
		left.getMonth() === right.getMonth() &&
		left.getFullYear() === right.getFullYear();

	// ------------------------------------------------------------------
	// Labels
	// ------------------------------------------------------------------
	const getFullPostScheduleLabel = () => {
        const date = getDate( modifiedDate );

        const timezoneAbbreviation = getTimezoneAbbreviation();
        const formattedDate = dateI18n(
            // translators: Use a non-breaking space between 'g:i' and 'a' if appropriate.
            _x( 'F j, Y g:i\xa0a', 'post modified full date format', 'wp-last-modified-info' ),
            date
        );
        return isRTL()
            ? `${ timezoneAbbreviation } ${ formattedDate }`
            : `${ formattedDate } ${ timezoneAbbreviation }`;
    }

    const getPostScheduleLabel = () => {
        const now = new Date();

        if ( ! isTimezoneSameAsSiteTimezone( now ) ) {
            return getFullPostScheduleLabel();
        }

        const date = getDate( modifiedDate );
        
        if ( isSameDay( date, now ) ) {
            return sprintf(
                // translators: %s: Time of day the post is modified.
                __( 'Today at %s', 'wp-last-modified-info' ),
                // translators: If using a space between 'g:i' and 'a', use a non-breaking space.
                dateI18n( _x( 'g:i\xa0a', 'post modified time format', 'wp-last-modified-info' ), date )
            );
        }       

        if ( date.getFullYear() === now.getFullYear() ) {
            return dateI18n(
                // translators: If using a space between 'g:i' and 'a', use a non-breaking space.
                _x( 'F j g:i\xa0a', 'post modified date format without year', 'wp-last-modified-info' ),
                date
            );
        }

        return dateI18n(
            // translators: Use a non-breaking space between 'g:i' and 'a' if appropriate.
            _x( 'F j, Y g:i\xa0a', 'post modified full date format', 'wp-last-modified-info' ),
            date
        );
    }

	// ------------------------------------------------------------------
	// Month-preview logic
	// ------------------------------------------------------------------
	const [ previewedMonth, setPreviewedMonth ] = useState( () => {
		const d = getDate( modifiedDate );
		return d instanceof Date && ! isNaN( d ) ? startOfMonth( d ) : startOfMonth( new Date() );
	} );

	const popoverProps = useMemo(
		() => ( {
			anchor: popoverAnchor,
			'aria-label': __( 'Change modified date', 'wp-last-modified-info' ),
			placement: 'left-middle',
			offset: 36,
			shift: true,
		} ),
		[ popoverAnchor ]
	);

	// ------------------------------------------------------------------
	// Events for calendar dots
	// ------------------------------------------------------------------
	const eventsByPostType = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords( 'postType', postType, {
				status: 'publish',
				// Dots mark other posts modified in this month, so filter by the
				// modified date (`after`/`before` filter by the publish date).
				modified_after: startOfMonth( previewedMonth ).toISOString(),
				modified_before: endOfMonth( previewedMonth ).toISOString(),
				exclude: [ postId ],
				per_page: 100,
				_fields: 'id,modified',
			} ),
		[ previewedMonth, postType, postId ]
	);

	const events = useMemo(
		() =>
			( eventsByPostType || [] ).map( ( { modified } ) => ( {
				date: new Date( modified ),
			} ) ),
		[ eventsByPostType ]
	);

	// ------------------------------------------------------------------
	// Edit post
	// ------------------------------------------------------------------
	const { editPost } = useDispatch( 'core/editor' );
	
	// ------------------------------------------------------------------
	// Early return
	// ------------------------------------------------------------------
	if ( [ 'auto-draft', 'future' ].includes( postStatus ) ) {
		return null;
	}

	// ------------------------------------------------------------------
	// UI flags
	// ------------------------------------------------------------------
	// The two checkboxes are post meta, which the REST API saves only for post
	// types with custom-fields support (see the enable_custom_fields_support filter).
	const metaSupported = typeof wplmiBlockEditor === 'undefined' || false !== wplmiBlockEditor.metaSupported;
	const frontHidden = postMeta?._lmt_disable === 'yes';
	const updateDisabled = metaSupported && postMeta?._lmt_disableupdate === 'yes';
	const showHideFrontend =
		metaSupported &&
		typeof wplmiBlockEditor !== 'undefined' &&
		Array.isArray( wplmiBlockEditor.postTypes ) &&
		wplmiBlockEditor.postTypes.includes( postType ) &&
		wplmiBlockEditor.isEnabled;

	const shortLabel = getPostScheduleLabel();
    const fullLabel = getFullPostScheduleLabel();

	// ------------------------------------------------------------------
	// Render
	// ------------------------------------------------------------------
	return (
		<PluginPostStatusInfo className="wplmi-modified-edit">
			<HStack className="editor-post-panel__row" ref={ setPopoverAnchor }>
				<div className="editor-post-panel__row-label">
					{ __( 'Modified', 'wp-last-modified-info' ) }
					{ updateDisabled && <Icon icon={ lockOutline } size={ 18 } /> }
					{ showHideFrontend && frontHidden && <Icon icon={ unseen } size={ 18 } /> }
				</div>

				<div className="editor-post-panel__row-control">
					<Dropdown
						popoverProps={ popoverProps }
						focusOnMount
						className="editor-post-schedule__panel-dropdown"
						contentClassName="editor-post-schedule__dialog"
						renderToggle={ ( { onToggle, isOpen } ) => (
							<Button
								size="compact"
								className="editor-post-schedule__dialog-toggle"
								variant="tertiary"
								tooltipPosition="middle left"
								onClick={ onToggle }
								aria-label={ sprintf(
									// translators: %s: Current modified date.
									__( 'Change modified date: %s', 'wp-last-modified-info' ),
									shortLabel
								) }
								label={ fullLabel }
								showTooltip={ shortLabel !== fullLabel }
								aria-expanded={ isOpen }
							>
								{ shortLabel }
							</Button>
						) }
						renderContent={ ( { onClose } ) => (
							<>
								<InspectorPopoverHeader
									title={ __( 'Modified', 'wp-last-modified-info' ) }
									onClose={ onClose }
								/>

								{ showHideFrontend && (
									<CheckboxControl
										label={ __( 'Hide on Frontend', 'wp-last-modified-info' ) }
										checked={ frontHidden }
										onChange={ () =>
											editPost( { meta: { _lmt_disable: frontHidden ? 'no' : 'yes' } } )
										}
										help={ __( 'Do not add the modified info to this post automatically. Shortcodes, blocks and template tags still show it.', 'wp-last-modified-info' ) }
									/>
								) }

								{ metaSupported && <CheckboxControl
									label={ __( 'Lock Modified Date', 'wp-last-modified-info' ) }
									checked={ updateDisabled }
									onChange={ () =>
										editPost( { meta: { _lmt_disableupdate: updateDisabled ? 'no' : 'yes' } } )
									}
									help={ __( 'Prevents post modified date changes.', 'wp-last-modified-info' ) }
									__nextHasNoMarginBottom
								/> }

								{ ! updateDisabled && (
									<DateTimePicker
										currentDate={ modifiedDate }
										onChange={ ( modified ) => {
											// Not earlier than the publish date (the calendar can only
											// block whole days): the server would move it there anyway.
											const chosen = new Date( modified );
											const publish = new Date( date );
											editPost( { modified: ! isNaN( publish ) && chosen < publish ? date : modified } );
										} }
										is12Hour={ is12HourTime }
										events={ events }
										isInvalidDate={ ( currentDate ) => {
											const current = new Date( currentDate );
											const publish = new Date( date );
											// Reset to midnight for clean comparison
											[ current, publish ].forEach( ( d ) => d.setHours( 0, 0, 0, 0 ) );
											return current < publish;
										} }
										dateOrder={ _x( 'dmy', 'modified date order', 'wp-last-modified-info' ) }
										onMonthPreviewed={ ( d ) => setPreviewedMonth( parseISO( d ) ) }
									/>
								) }
							</>
						) }
					/>
				</div>
			</HStack>
		</PluginPostStatusInfo>
	);
};

export default PostModifiedField;