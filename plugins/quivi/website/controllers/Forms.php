<?php namespace Quivi\Website\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

use Quivi\Website\Models\Form;

use Input;

class Forms extends Controller
{
    public $implement = [
        'Backend\Behaviors\ListController',
        'Backend\Behaviors\FormController',
        'Backend.Behaviors.RelationController',
    ];

    public $listConfig = 'config_list.yaml';
    public $formConfig = 'config_form.yaml';
    public $relationConfig = 'config_relation.yaml';
    
    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Quivi.Spaghettiboost', 'spaghetti-editorial', 'calls');
    }

    public function onSubmissionsExport(){
        return \Redirect('/api/v1/forms/export/'.Input::get('_id'));
    }

    public function onDuplicate()
    {
        $data = Input::get("Form");

        $data['name'] = "Copia di ".$data['name'];

        if (!$data['max_results']){
            unset($data['max_results']);
        }
        if (!$data['date_from']){
            unset($data['date_from']);
        }
        if (!$data['date_to']){
            unset($data['date_to']);
        }
        if (!$data['booking_date']){
            unset($data['booking_date']);
        }
        if (!$data['booking_slot']){
            unset($data['booking_slot']);
        }
        
        $form = Form::create($data);
        $form->save();

        return \Redirect('/backend/quivi/website/forms');
    }
}
