/**
 * @license Copyright (c) 2003-2020, CKSource - Frederico Knabben. All rights reserved.
 * For licensing, see https://ckeditor.com/legal/ckeditor-oss-license
 */

CKEDITOR.editorConfig = function( config ) {
	// Define changes to default configuration here.
	// For complete reference see:
	// https://ckeditor.com/docs/ckeditor4/latest/api/CKEDITOR_config.html

	// Full toolbar for article editing (WordPress/Blogger style)
	config.toolbar = [
		{ name: 'document', items: [ 'Source', '-', 'Preview' ] },
		{ name: 'clipboard', items: [ 'Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo' ] },
		{ name: 'editing', items: [ 'Find', 'Replace', '-', 'SelectAll' ] },
		'/',
		{ name: 'basicstyles', items: [ 'Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat' ] },
		{ name: 'paragraph', items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock' ] },
		{ name: 'links', items: [ 'Link', 'Unlink', 'Anchor' ] },
		{ name: 'insert', items: [ 'Image', 'Table', 'HorizontalRule', 'SpecialChar' ] },
		'/',
		{ name: 'styles', items: [ 'Styles', 'Format', 'Font', 'FontSize' ] },
		{ name: 'colors', items: [ 'TextColor', 'BGColor' ] },
		{ name: 'tools', items: [ 'Maximize', 'ShowBlocks' ] }
	];

	// Allow all content (don't filter HTML)
	config.allowedContent = true;
	
	// Image upload URL - for CKEditor file browser
	config.filebrowserUploadUrl = '/api/upload/image?CKEditor=text&CKEditorFuncNum=1';
	config.filebrowserImageUploadUrl = '/api/upload/image?CKEditor=text&CKEditorFuncNum=1';
	
	// Image settings
	config.image_previewText = ' ';
	
	// Editor height
	config.height = 450;
	
	// Enable browser spell checking
	config.disableNativeSpellChecker = false;
	
	// Enter mode - use <p> tags
	config.enterMode = CKEDITOR.ENTER_P;
	
	// Content CSS for better preview
	config.contentsCss = ['/css/ckeditor-content.css'];
	
	// Font names
	config.font_names = 
		'Arial/Arial, Helvetica, sans-serif;' +
		'Comic Sans MS/Comic Sans MS, cursive;' +
		'Courier New/Courier New, Courier, monospace;' +
		'Georgia/Georgia, serif;' +
		'Lucida Sans Unicode/Lucida Sans Unicode, Lucida Grande, sans-serif;' +
		'Tahoma/Tahoma, Geneva, sans-serif;' +
		'Times New Roman/Times New Roman, Times, serif;' +
		'Trebuchet MS/Trebuchet MS, Helvetica, sans-serif;' +
		'Verdana/Verdana, Geneva, sans-serif;' +
		'Poppins/Poppins, sans-serif;' +
		'Open Sans/Open Sans, sans-serif;' +
		'Roboto/Roboto, sans-serif;';
	
	// Font sizes
	config.fontSize_sizes = '8/8px;9/9px;10/10px;11/11px;12/12px;14/14px;16/16px;18/18px;20/20px;22/22px;24/24px;26/26px;28/28px;36/36px;48/48px;72/72px;';
	
	// Format tags
	config.format_tags = 'p;h1;h2;h3;h4;h5;h6;pre;address;div';
	
	// Remove dialog tabs
	config.removeDialogTabs = 'link:advanced';
};

