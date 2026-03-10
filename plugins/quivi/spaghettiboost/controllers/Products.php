<?php namespace Quivi\Spaghettiboost\Controllers;

use BackendMenu;
use Offline\Mall\Controllers\Products as ProductsController;

class Products extends ProductsController
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class,
        \Backend\Behaviors\RelationController::class,  // Aggiungi questo comportamento
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';
    public $relationConfig = 'config_relation.yaml';  // Configurazione delle relazioni

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Quivi.Spaghettiboost', 'spaghetti-ecommerce', 'products');
    }
}
