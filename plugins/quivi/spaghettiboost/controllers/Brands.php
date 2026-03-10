<?php namespace Quivi\Spaghettiboost\Controllers;

use BackendMenu;
use Offline\Mall\Controllers\Brands as BrandsController;

class Brands extends BrandsController
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class,
        \Backend\Behaviors\RelationController::class,  // Aggiungi questo comportamento
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Quivi.Spaghettiboost', 'spaghetti-ecommerce', 'brands');
    }

    public $requiredPermissions = [
        'quivi.spaghettiboost.manage_brands',
    ];
}
