<?php
defined('_JEXEC') or die;

// Получаем объект пользователя
$user = JFactory::getUser();


// Получаем параметр из настроек модуля
$displayType = $params->get('display_type', 'userinfo');


// Формируем выводимое имя
switch ($displayType) {
    case 'username':
        $displayName = $user->username;
        break;
    case 'name':
        $displayName = $user->name;
        break;
    default:
        $displayName = $user->username;
}

// Подключаем шаблон
require JModuleHelper::getLayoutPath('mod_userinfo', $params->get('layout', 'default')); ?>