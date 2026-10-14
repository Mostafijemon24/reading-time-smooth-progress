/**
 * Reading Progress Bar block registration.
 */
import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit';
import './style.scss';
import './editor.scss';

registerBlockType( metadata.name, {
	edit: Edit,
	// Dynamic block: markup + frontend engine are provided server-side.
	save: () => null,
} );
