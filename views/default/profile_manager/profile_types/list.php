<?php
/**
 * Profile Types list view
 */

use ColdTrick\ProfileManager\CustomProfileType;

$list = elgg_list_entities([
	'type' => 'object',
	'subtype' => CustomProfileType::SUBTYPE,
	'limit' => false,
	'owner_guid' => elgg_get_site_entity()->guid,
	'pagination' => false,
	'full_view' => false,
	'no_results' => elgg_echo('profile_manager:profile_types:list:no_types'),
]);

$menu = elgg_view('output/url', [
	'icon' => 'plus',
	'text' => elgg_echo('add'),
	'href' => elgg_generate_url('ajax', [
		'type' => 'form',
		'segments' => 'profile_manager/profile_types/add',
	]),
	'class' => 'elgg-lightbox',
]);

$title = elgg_echo('profile_manager:profile_types:list:title');
$title .= elgg_view('output/pm_hint', [
	'id' => 'more_info_profile_type_list',
	'text' => elgg_echo('profile_manager:tooltips:profile_type_list'),
]);
		
$list = elgg_format_element('div', ['id' => 'custom_fields_profile_types_list_custom'], $list);

echo elgg_view_module('info', $title, $list, ['menu' => $menu]);
