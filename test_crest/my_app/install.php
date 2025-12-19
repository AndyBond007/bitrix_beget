<?php

file_put_contents( $_SERVER[ 'DOCUMENT_ROOT' ] . '/log_my_handler.txt', 
	'Start Install 1' . "\n", FILE_APPEND );

require_once (__DIR__.'/crest.php');


file_put_contents( $_SERVER[ 'DOCUMENT_ROOT' ] . '/log_my_handler.txt', 
	'Start Install 2' . "\n", FILE_APPEND );

$result = CRest::installApp();


// $result = CRest::call(
//     'crm.deal.add',
//     [
//         'FIELDS' => [
//             'TITLE' => 'Новая сделка #1',
//             'TYPE_ID' => 'COMPLEX',
//             'CATEGORY_ID' => 0,
//             'STAGE_ID' => 'PREPARATION',
//             'IS_RECURRING' => 'N',
//             'IS_RETURN_CUSTOMER' => 'Y',
//             'IS_REPEATED_APPROACH' => 'Y',
//             'PROBABILITY' => 99,
//             'CURRENCY_ID' => 'EUR',
//             'OPPORTUNITY' => 1000000,
//             'IS_MANUAL_OPPORTUNITY' => 'Y',
//             'TAX_VALUE' => 0.10,
//             'COMPANY_ID' => 9,
//             'CONTACT_IDS' => [84, 83],
//             'BEGINDATE' => (new DateTime())->format(DateTime::ATOM),
//             'CLOSEDATE' => (new DateTime('+10 days'))->format(DateTime::ATOM),
//             'OPENED' => 'Y',
//             'CLOSED' => 'N',
//             'COMMENTS' => 'Пример комментария',
//             'SOURCE_ID' => 'CALLBACK',
//             'SOURCE_DESCRIPTION' => 'Дополнительно об источнике',
//             'ADDITIONAL_INFO' => 'Дополнительная информация',
//             'UTM_SOURCE' => 'google',
//             'UTM_MEDIUM' => 'CPC',
//             'PARENT_ID_1220' => 22,
//             'UF_CRM_1721244482250' => 'Привет мир!',
//         ],
//         'PARAMS' => [
//             'REGISTER_SONET_EVENT' => 'N',
//         ],
//     ]
// );

file_put_contents( $_SERVER[ 'DOCUMENT_ROOT' ] . '/log_my_handler.txt', 
	'Start Install3' . "\n", FILE_APPEND );

$result = CRest::call(
    'event.unbind',
    [
        'EVENT' => 'ONCRMCONTACTADD',
        // 'event' => 'OnCrmActivityAdd',
        'HANDLER' => 'https://anbprog.ru/test_crest/my_app/handler/handler.php',
        'EVENT_TYPE' => 'online',
        // 'auth_type' => 1
    ]
);

$result = CRest::call(
    'event.bind',
    [
        'EVENT' => 'ONCRMCONTACTADD',
        // 'event' => 'OnCrmActivityAdd',
        'HANDLER' => 'https://anbprog.ru/test_crest/my_app/handler/handler.php',
        'EVENT_TYPE' => 'online',
        // 'auth_type' => 1
    ]
);

file_put_contents( $_SERVER[ 'DOCUMENT_ROOT' ] . '/log_my_handler.txt', 
	'Installed' . "\n", FILE_APPEND );

echo '<PRE>';
print_r($result);
echo '</PRE>';

if($result['rest_only'] === false):?>
<head>
	<script src="//api.bitrix24.com/api/v1/"></script>
	<?if($result['install'] == true):?>
	<script>
		BX24.init(function(){
			BX24.installFinish();
		});
	</script>
	<?endif;?>
</head>
<body>
	<?if($result['install'] == true):?>
		installation has been finished
	<?else:?>
		installation error
	<?endif;?>
</body>
<?endif;