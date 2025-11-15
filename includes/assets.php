<?php
/**
 * Frontend assets for Resources.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Simple responsive styles for the resources grid.
 */
function rcp_enqueue_resources_styles() {

	wp_register_style(
		'rcp-resources-styles',
		false,
		array(),
		RCP_PLUGIN_VERSION
	);

	wp_enqueue_style( 'rcp-resources-styles' );

	$css = '
		.rcp-latest-resources {
			display: flex;
			flex-wrap: wrap;
			gap: 20px;
			margin: 0;
			padding: 0;
			list-style: none;
		}
		.rcp-resource-item {
			box-sizing: border-box;
			flex: 1 1 calc(33.333% - 20px);
			background: #fff;
			border: 1px solid #eee;
			border-radius: 4px;
			padding: 16px;
			display: flex;
			flex-direction: column;
		}
		.rcp-resource-thumb {
			margin-bottom: 12px;
			text-align: center;
		}
		.rcp-resource-thumb img {
			max-width: 100%;
			height: auto;
			display: block;
			margin: 0 auto;
		}
		.rcp-resource-title {
			font-size: 1.05rem;
			margin: 0 0 8px;
		}
		.rcp-resource-title a {
			text-decoration: none;
		}
		.rcp-resource-title a:hover,
		.rcp-resource-title a:focus {
			text-decoration: underline;
		}
		.rcp-resource-excerpt {
			font-size: 0.95rem;
			margin: 0 0 12px;
			flex: 1 0 auto;
		}
		.rcp-resource-link {
			margin-top: auto;
			font-size: 0.9rem;
			font-weight: 600;
		}
		.rcp-resource-link a {
			text-decoration: none;
		}
		.rcp-resource-link a:hover,
		.rcp-resource-link a:focus {
			text-decoration: underline;
		}
		@media (max-width: 900px) {
			.rcp-resource-item {
				flex: 1 1 calc(50% - 20px);
			}
		}
		@media (max-width: 600px) {
			.rcp-resource-item {
				flex: 1 1 100%;
			}
		}
	';

	wp_add_inline_style( 'rcp-resources-styles', $css );
}
add_action( 'wp_enqueue_scripts', 'rcp_enqueue_resources_styles' );
