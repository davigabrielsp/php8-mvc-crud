<?php

use App\Controllers\UserController;

$controller = new UserController();

$action = $_GET['action'] ?? 'index';

switch($action){

    case 'create':
        $controller->create();
        break;
    
    case 'store':
        $controller->store();
        break;
    
    case 'edit':
        $controller->edit();
        break;

    case 'update':
        $controller->update();
        break;
    
    case 'delete':
        $controller->delete();
        break;
    
    default:
        $controller->index();
}