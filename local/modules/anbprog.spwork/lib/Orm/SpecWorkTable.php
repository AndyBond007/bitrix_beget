<?php

namespace AnbProg\SpWork\Orm;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

class SpecWorkTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'anbprog_spec_work';
    }

    public static function getMap(): array
    {
        return [
            //Первичный ключ - Идентификатор
            ( new IntegerField( 'ID' ) )->configurePrimary()->configureAutocomplete(),

            //Название спец.работ
            ( new StringField( 'TITLE' ) )->configureRequired(),

            //Дата создания
            ( new DatetimeField( 'CREATED_AT' ) )->configureRequired(),

            //Кем создано - Идентификатор пользователя
            ( new IntegerField( 'CREATED_BY' ) ),

            //Дата время обновления
            ( new DatetimeField( 'UPDATED_AT' ) ),

            //Кем обновлено
            ( new IntegerField( 'UPDATED_BY' ) ),

            //Планируемая дата выполнения работ
            ( new DatetimeField( 'ESTIMATED_COMPLETION_DATE' ) ),

            //Фактическая дата завершения
            ( new DatetimeField( 'COMPLETION_DATE' ) ),

            //Описание спец.работ
            ( new TextField( 'DESCRIPTION' ) ),

            //Идентификатор ответственного
            ( new IntegerField( 'RESPONSIBLE_ID' ) )->configureRequired(),
            
            //Идентификатор сделки
            ( new IntegerField( 'DEAL_ID' ) )->configureRequired(),

            //Коментарий
            ( new TextField( 'COMMENT' ) ),

            //Доход...
            ( new StringField( 'INCOME' ) ),
        ];
    }
}