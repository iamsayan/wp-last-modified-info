/**
 * External dependencies
 */
import { parseISO, endOfMonth, startOfMonth } from 'date-fns';

/**
 * WordPress dependencies
 */
import { __, _x, isRTL, sprintf } from '@wordpress/i18n';
import { useSelect, useDispatch } from '@wordpress/data';
import { useState, useMemo, useEffect } from '@wordpress/element';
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

// ----------------------------------------------------------------------
// Data shared by the summary and the editor
// ----------------------------------------------------------------------

/**
 * The edited post's dates and flags, and the labels of its modified date.
 *
 * @return {Object} Post data and helpers.
 */
const useModifiedData = () => {
	const { timezone = {} } = getSettings() ?? {};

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

	const isTimezoneSameAsSiteTimezone = ( value ) => {
		if ( ! ( value instanceof Date ) || isNaN( value ) ) return false;
		const siteOffset = Number( timezone.offset ) || 0;
		const dateOffset = -1 * ( value.getTimezoneOffset() / 60 );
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

	const getFullLabel = () => {
		const formattedDate = dateI18n(
			// translators: Use a non-breaking space between 'g:i' and 'a' if appropriate.
			_x( 'F j, Y g:i\xa0a', 'post modified full date format', 'wp-last-modified-info' ),
			getDate( modifiedDate )
		);
		const timezoneAbbreviation = getTimezoneAbbreviation();
		return isRTL()
			? `${ timezoneAbbreviation } ${ formattedDate }`
			: `${ formattedDate } ${ timezoneAbbreviation }`;
	};

	const getShortLabel = () => {
		const now = new Date();

		if ( ! isTimezoneSameAsSiteTimezone( now ) ) {
			return getFullLabel();
		}

		const modified = getDate( modifiedDate );

		if ( isSameDay( modified, now ) ) {
			return sprintf(
				// translators: %s: Time of day the post is modified.
				__( 'Today at %s', 'wp-last-modified-info' ),
				// translators: If using a space between 'g:i' and 'a', use a non-breaking space.
				dateI18n( _x( 'g:i\xa0a', 'post modified time format', 'wp-last-modified-info' ), modified )
			);
		}

		if ( modified.getFullYear() === now.getFullYear() ) {
			return dateI18n(
				// translators: If using a space between 'g:i' and 'a', use a non-breaking space.
				_x( 'F j g:i\xa0a', 'post modified date format without year', 'wp-last-modified-info' ),
				modified
			);
		}

		return dateI18n(
			// translators: Use a non-breaking space between 'g:i' and 'a' if appropriate.
			_x( 'F j, Y g:i\xa0a', 'post modified full date format', 'wp-last-modified-info' ),
			modified
		);
	};

	// The two checkboxes are post meta, which the REST API saves only for post
	// types with custom-fields support (see the enable_custom_fields_support filter).
	const settings = typeof wplmiBlockEditor !== 'undefined' ? wplmiBlockEditor : {};
	const metaSupported = false !== settings.metaSupported;
	const frontHidden = postMeta?._lmt_disable === 'yes';
	const updateDisabled = metaSupported && postMeta?._lmt_disableupdate === 'yes';
	const showHideFrontend =
		metaSupported &&
		Array.isArray( settings.postTypes ) &&
		settings.postTypes.includes( postType ) &&
		!! settings.isEnabled;

	return {
		date,
		modifiedDate,
		postStatus,
		postType,
		postId,
		metaSupported,
		frontHidden,
		updateDisabled,
		showHideFrontend,
		getShortLabel,
		getFullLabel,
	};
};

/**
 * Whether the post's modified date can be shown and changed: not for new and
 * scheduled posts, which get theirs when they are published.
 *
 * @param {string} status Post status.
 * @return {boolean} Whether to show it.
 */
const isEditableStatus = ( status ) => ! [ 'auto-draft', 'future' ].includes( status );

// ----------------------------------------------------------------------
// Summary: the date and the lock / hidden icons
// ----------------------------------------------------------------------

/**
 * Lock and hidden icons for the modified date.
 *
 * @param {Object} props
 * @param {Object} props.data Post data from useModifiedData().
 */
const StateIcons = ( { data } ) => (
	<>
		{ data.updateDisabled && (
			<Icon icon={ lockOutline } size={ 18 } className="wplmi-modified-icon" />
		) }
		{ data.showHideFrontend && data.frontHidden && (
			<Icon icon={ unseen } size={ 18 } className="wplmi-modified-icon" />
		) }
	</>
);

// ----------------------------------------------------------------------
// Whether the post summary shows the field
// ----------------------------------------------------------------------

// The server says whether the post summary lists the `modified` field, but the
// editor may still not draw it (a plugin or a Gutenberg version that builds the
// form differently). The summary part says so when it is drawn; until it is,
// the row of PluginPostStatusInfo stands in for it.
let summaryShown = 0;
const summaryListeners = new Set();
const setSummaryShown = ( change ) => {
	summaryShown += change;
	summaryListeners.forEach( ( listener ) => listener( summaryShown > 0 ) );
};

/**
 * Whether the `modified` field of the post summary is drawn now.
 *
 * @return {boolean} Whether it is drawn.
 */
const useSummaryShown = () => {
	const [ shown, setShown ] = useState( summaryShown > 0 );
	useEffect( () => {
		summaryListeners.add( setShown );
		setShown( summaryShown > 0 );
		return () => summaryListeners.delete( setShown );
	}, [] );
	return shown;
};

/**
 * Whether the server expects the post summary to show the field.
 *
 * @return {boolean} Whether it does.
 */
const expectsEntityField = () =>
	typeof wplmiBlockEditor !== 'undefined' && !! wplmiBlockEditor.entityField;

// How long the stand-in row waits for the post summary field, in milliseconds.
const SUMMARY_WAIT = 1500;

/**
 * The value of the Modified row of the post summary (WordPress 7.2 and newer),
 * shown like the publish date next to it.
 */
const ModifiedSummary = () => {
	const data = useModifiedData();

	useEffect( () => {
		setSummaryShown( 1 );
		return () => setSummaryShown( -1 );
	}, [] );

	return (
		<span className="wplmi-modified-summary" title={ data.getFullLabel() }>
			{ data.getShortLabel() }
			<StateIcons data={ data } />
		</span>
	);
};

// ----------------------------------------------------------------------
// Editor: the checkboxes and the date picker
// ----------------------------------------------------------------------

/**
 * Lock and hide checkboxes and the date picker.
 */
const ModifiedEditor = () => {
	const data = useModifiedData();
	const { date, modifiedDate, postType, postId, updateDisabled, frontHidden } = data;
	const { formats = {} } = getSettings() ?? {};
	const is12HourTime = /(^|[^\\])a/i.test( formats.time ?? '' );
	const { editPost } = useDispatch( 'core/editor' );

	const [ previewedMonth, setPreviewedMonth ] = useState( () => {
		const d = getDate( modifiedDate );
		return d instanceof Date && ! isNaN( d ) ? startOfMonth( d ) : startOfMonth( new Date() );
	} );

	// Dots mark other posts modified in the month shown (`after`/`before`
	// would filter by the publish date).
	const eventsByPostType = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords( 'postType', postType, {
				status: 'publish',
				modified_after: startOfMonth( previewedMonth ).toISOString(),
				modified_before: endOfMonth( previewedMonth ).toISOString(),
				exclude: [ postId ],
				per_page: 100,
				_fields: 'id,modified',
			} ),
		[ previewedMonth, postType, postId ]
	);

	const events = useMemo(
		() => ( eventsByPostType || [] ).map( ( { modified } ) => ( { date: new Date( modified ) } ) ),
		[ eventsByPostType ]
	);

	return (
		<div className="wplmi-modified-editor">
			{ data.showHideFrontend && (
				<CheckboxControl
					label={ __( 'Hide on Frontend', 'wp-last-modified-info' ) }
					checked={ frontHidden }
					onChange={ () =>
						editPost( { meta: { _lmt_disable: frontHidden ? 'no' : 'yes' } } )
					}
					help={ __( 'Do not add the modified info to this post automatically. Shortcodes, blocks and template tags still show it.', 'wp-last-modified-info' ) }
				/>
			) }

			{ data.metaSupported && (
				<CheckboxControl
					label={ __( 'Lock Modified Date', 'wp-last-modified-info' ) }
					checked={ updateDisabled }
					onChange={ () =>
						editPost( { meta: { _lmt_disableupdate: updateDisabled ? 'no' : 'yes' } } )
					}
					help={ __( 'Prevents post modified date changes.', 'wp-last-modified-info' ) }
					__nextHasNoMarginBottom
				/>
			) }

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
						// Compare whole days.
						[ current, publish ].forEach( ( d ) => d.setHours( 0, 0, 0, 0 ) );
						return current < publish;
					} }
					dateOrder={ _x( 'dmy', 'modified date order', 'wp-last-modified-info' ) }
					onMonthPreviewed={ ( d ) => setPreviewedMonth( parseISO( d ) ) }
				/>
			) }
		</div>
	);
};

/**
 * The parts of the `modified` field the plugin registers for the post summary
 * on WordPress 7.2 and newer (see BlockEditor::register_entity_field()). Its
 * script module reads them from `window.wplmiEntityFields`.
 */
export const entityFieldParts = {
	render: () => <ModifiedSummary />,
	Edit: () => <ModifiedEditor />,
	isVisible: ( item ) => isEditableStatus( item?.status ),
};

// ----------------------------------------------------------------------
// Row added through PluginPostStatusInfo (before WordPress 7.2)
// ----------------------------------------------------------------------

const PostModifiedField = () => {
	const [ popoverAnchor, setPopoverAnchor ] = useState( null );
	const data = useModifiedData();
	const summaryIsShown = useSummaryShown();
	// When the summary should show the field, give it a moment to appear.
	const [ waited, setWaited ] = useState( ! expectsEntityField() );
	useEffect( () => {
		if ( waited ) {
			return undefined;
		}
		const timer = setTimeout( () => setWaited( true ), SUMMARY_WAIT );
		return () => clearTimeout( timer );
	}, [ waited ] );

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

	// On WordPress 7.2 and newer the post summary shows the field instead, under
	// the publish date. If it does not appear, this row is shown after all.
	if ( summaryIsShown || ! waited ) {
		return null;
	}

	if ( ! isEditableStatus( data.postStatus ) ) {
		return null;
	}

	const shortLabel = data.getShortLabel();
	const fullLabel = data.getFullLabel();

	return (
		<PluginPostStatusInfo className="wplmi-modified-edit">
			<HStack className="editor-post-panel__row" ref={ setPopoverAnchor }>
				<div className="editor-post-panel__row-label">
					{ __( 'Modified', 'wp-last-modified-info' ) }
					<StateIcons data={ data } />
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
								<ModifiedEditor />
							</>
						) }
					/>
				</div>
			</HStack>
		</PluginPostStatusInfo>
	);
};

export default PostModifiedField;
