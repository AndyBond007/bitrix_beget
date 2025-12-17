<?
require_once (__DIR__.'/crest.php');

$result = CRest::call(
		'crm.contact.get',
		['ID' => '13', ]
	);

echo '<pre>';
	print_r($result);
echo '</pre>';