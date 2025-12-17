<?php
require_once (__DIR__.'/crest.php');

$result = CRest::installApp();

$result = CRest::call(
    'crm.deal.userfield.add',
    [
        'fields' => [
            'LABEL' => "Поле 'Привет, мир!'",
            'USER_TYPE_ID' => "string",
            'FIELD_NAME' => "HELLO_WORLD",
            'MULTIPLE' => "Y",
            'MANDATORY' => "Y",
            'SHOW_FILTER' => "Y",
            'SETTINGS' => [
                'DEFAULT_VALUE' => "Привет, мир! Значение по умолчанию",
                'ROWS' => 3,
            ],
            'SORT' => 1000,
            'EDIT_IN_LIST' => "Y",
            'LIST_FILTER_LABEL' => "Привет, мир! Фильтр",
            'LIST_COLUMN_LABEL' => [
                'en' => "Hello, World! Column",
                'ru' => "Привет, мир! Колонка",
                'de' => "Hallo, Welt! Spalte"
            ],
            'EDIT_FORM_LABEL' => [
                'en' => "Hello, World! Edit",
                'ru' => "Привет, мир! Редактировать",
                'de' => "Hallo, Welt! Bearbeiten"
            ],
            'ERROR_MESSAGE' => [
                'en' => "Hello, World! Error",
                'ru' => "Привет, мир! Ошибка",
                'de' => "Hallo, Welt! Fehler"
            ],
            'HELP_MESSAGE' => [
                'en' => "Hello, World! Help",
                'ru' => "Привет, мир! Помощь",
                'de' => "Hallo, Welt! Hilfe"
            ],
        ]
    ]
);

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