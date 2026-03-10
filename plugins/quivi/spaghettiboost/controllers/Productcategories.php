<?php namespace Quivi\Spaghettiboost\Controllers;

use BackendMenu;
use Offline\Mall\Controllers\Categories as ProductcategoriesController;

class Productcategories extends ProductcategoriesController
{
    public $implement = [
        'Backend\Behaviors\ListController',
        'Backend\Behaviors\FormController',
        'Backend.Behaviors.RelationController'
    ];

    public $listConfig = 'config_list.yaml';
    public $formConfig = 'config_form.yaml';
    public $relationConfig = 'config_relation.yaml';
    
    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Quivi.Spaghettiboost', 'spaghetti-ecommerce', 'categories');
    }
}
