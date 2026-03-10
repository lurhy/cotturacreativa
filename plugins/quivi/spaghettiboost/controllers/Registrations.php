<?php namespace Quivi\Spaghettiboost\Controllers;

use BackendMenu;
use Backend\Classes\Controller;

/**
 * Registrations Backend Controller
 *
 * @link https://docs.octobercms.com/3.x/extend/system/controllers.html
 */
class Registrations extends Controller
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class,
    ];

    /**
     * @var string formConfig file
     */
    public $formConfig = 'config_form.yaml';

    /**
     * @var string listConfig file
     */
    public $listConfig = 'config_list.yaml';


    /**
     * @var array required permissions
     */

    /**
     * __construct the controller
     */
    public function __construct()
    {
        parent::__construct();

        BackendMenu::setContext('Quivi.Spaghettiboost', 'spaghetti-editorial', 'registrations');
    }
}
