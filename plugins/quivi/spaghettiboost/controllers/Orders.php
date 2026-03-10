<?php namespace Quivi\Spaghettiboost\Controllers;

use BackendMenu;
use Offline\Mall\Controllers\Orders as OrdersController;

class Orders extends OrdersController
{
    public function __construct()
    {
        BackendMenu::setContext('Quivi.Spaghettiboost', 'spaghetti-ecommerce', 'orders');
    }
}
