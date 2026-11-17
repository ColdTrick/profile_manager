<?php

$tabs = [[
	'text' => elgg_echo('admin:configure_utilities:profile_fields'),
	'href' => elgg_generate_url('admin', [
		'segments' => 'configure_utilities/profile_fields',
	]),
	'selected' => elgg_extract('profile_fields_selected', $vars, false),
]];

if (elgg_is_active_plugin('groups')) {
	$tabs[] = [
		'text' => elgg_echo('admin:configure_utilities:group_fields'),
		'href' => elgg_generate_url('admin', [
			'segments' => 'configure_utilities/group_fields',
		]),
		'selected' => elgg_extract('group_fields_selected', $vars, false),
	];
}
		
$tabs[] = [
	'text' => elgg_echo('settings'),
	'href' => elgg_generate_url('admin:plugin_settings', [
		'plugin_id' => 'profile_manager',
	]),
	'selected' => elgg_extract('settings_selected', $vars, false),
];

echo elgg_view('navigation/tabs', ['tabs' => $tabs]);
