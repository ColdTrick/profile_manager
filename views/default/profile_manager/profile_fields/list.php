<?php
/**
 * Profile Fields list view
 */

$list = elgg_list_entities([
	'type' => 'object',
	'subtype' => \ColdTrick\ProfileManager\CustomProfileField::SUBTYPE,
	'limit' => false,
	'sort_by' => [
		'property' => 'order',
		'direction' => 'asc',
		'signed' => true,
	],
	'owner_guid' => elgg_get_site_entity()->guid,
	'pagination' => false,
	'full_view' => false,
	'no_results' => elgg_echo('profile_manager:profile_fields:no_fields'),
]);

$menu = elgg_view('output/url', [
	'icon' => 'plus',
	'text' => elgg_echo('add'),
	'href' => elgg_generate_url('ajax', [
		'type' => 'form',
		'segments' => 'profile_manager/fields/profile',
	]),
	'class' => 'elgg-lightbox',
]);
		
$list = elgg_format_element('div', ['id' => 'custom_fields_ordering'], $list);

echo elgg_view_module('info', elgg_echo('profile_manager:profile_fields:list:title'), $list, ['menu' => $menu]);
