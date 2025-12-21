<?php

// file_put_contents( $_SERVER[ 'DOCUMENT_ROOT' ] . '/log_my_loader.txt', 
// 	'loadeding...' . "\n", FILE_APPEND );


if ( !defined('B_PROLOG_INCLUDED' ) || B_PROLOG_INCLUDED !== true ) die();

//Подключаем требуемые файлы

if ( file_exists(__DIR__ .'/vendor/autoload.php' ) ) {
    require_once __DIR__.'/vendor/autoload.php';
}

// require_once ('module_loader.php');

// Bitrix\Main\Loader::registerAutoloadClasses(
// 	// имя модуля
// 	"anb.specwork",
// 	array(
// 		"ANB\\SpecWork\\Orm\\SpWorkTable" => "local/modules/anb.specwork/lib/SpWorkTable.php"
// 	)
// );

