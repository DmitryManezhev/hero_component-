<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arComponentParameters = array(
    // название кастомной группы не обязательный параметр
    "GROUPS" => array(
        "TEST" => array(
            "NAME" => 'Тест'
        ),
    ),
    "PARAMETERS" => array(
        "TITLE" => array(
            "PARENT" => "BASE",
            "NAME" => "Заголовок",
            "TYPE" => "STRING",
            "DEFAULT" => "NAVITEL МОНИТОРИНГ"
        ),
        "SUBTITLE" => array(
            "PARENT" => "BASE",
            "NAME" => "Подзаголовок",
            "TYPE" => "STRING",
            "DEFAULT" => "Система мониторинга транспорта"
        ),
            "TEXT" => array(
            "PARENT" => "BASE",
            "NAME" => "Текст",
            "TYPE" => "STRING",
            "DEFAULT" => "введите текст в блоке"
        ),
		"LINK_FIRST" => array(
            "PARENT" => "BASE",
            "NAME" => "Название первой кнопки",
            "TYPE" => "STRING",
            "DEFAULT" => "Попробовать бесплатно"
        ),
		"HREF_FIRST" => array(
            "PARENT" => "BASE",
            "NAME" => "Ссылка с первой кнопки",
            "TYPE" => "STRING",
			"DEFAULT" => "/consultation"
        ),
		"LINK_SECOND" => array(
            "PARENT" => "BASE",
            "NAME" => "Название второй кнопки",
            "TYPE" => "STRING",
            "DEFAULT" => "Получить консультацию"
        ),
		
        "IMAGE_SRC" => array(
            "PARENT" => "BASE",
            "NAME" => "Изображение",
            "TYPE" => "FILE",
            "FD_TARGET" => "F",
            "FD_EXT" => "jpg,jpeg,png,gif,webp",
            "FD_UPLOAD" => "Y",
            "FD_USE_MEDIALIB" => "Y",
            "FD_MEDIALIB_TYPES" => ["image"],
            "FD_ALLOW_UPLOAD" => "I",
            "DEFAULT" => "/upload/hero.png"
        ),
        "ALT_TEXT" => array(
            "PARENT" => "BASE",
            "NAME" => "Альтернативный текст изображения",
            "TYPE" => "STRING",
            "DEFAULT" => "NAVITEL Monitoring"
        )
    )
);