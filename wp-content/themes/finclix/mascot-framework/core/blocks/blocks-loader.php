<?php

/* Loads all blocks located in blocks folder
================================================== */
if( !function_exists('finclix_load_all_template_parts') ) {
	function finclix_load_all_template_parts() {
		foreach( glob(FINCLIX_FRAMEWORK_DIR.'/core/blocks/*/loader.php') as $each_template_part_loader ) {
			require_once $each_template_part_loader;
		}
	}
	add_action('finclix_before_custom_action', 'finclix_load_all_template_parts');
}