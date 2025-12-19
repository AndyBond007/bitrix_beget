<?

require_once ( '../crest.php' );
//Для отладки
// file_put_contents( $_SERVER[ 'DOCUMENT_ROOT' ] . '/log_my_handler.txt',  'сработал Обработчик' . "\n", FILE_APPEND );

//Получаем ID созданного дела
$activity_id = intval( $_REQUEST[ 'data' ][ 'FIELDS' ][ 'ID' ] );

//Для отладки
// file_put_contents( 'my_handler.log', 'Activity:' . print_r( $activity_id , true ). PHP_EOL, FILE_APPEND );

//Получаем информацию по созданному делу для получения ID контакта
$result = CRest::call(
	'crm.activity.get',
	[ 
		'ID' => $activity_id, 
	]
);

//Получает ID контакта из данных по делу
$user_id = intval( $result[ 'result' ][ 'OWNER_ID' ] );

//Получает дату и время создания дела из данных по делу
$date_time = ( $result[ 'result' ][ 'CREATED' ] );

//Для отладки
// file_put_contents( 'my_handler.log', 'Date time:' . print_r( $date_time, true ). PHP_EOL, FILE_APPEND );

//Обновляем данные по контакту, в части своего поля
$result = CRest::call(
	'crm.contact.update',
	[
		'ID' => $user_id, 
		'FIELDS' => [ 
			'UF_CRM_1766139726' => $date_time, 
		], 
	]
);

?>