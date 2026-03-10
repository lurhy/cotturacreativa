<?php namespace Quivi\Website;

// TODO - PLUGIN DA RIMUOVERE

use Quivi\Website\Models\Page;
use System\Classes\PluginBase;

use Rainlab\User\Models\User as UserModel;

class Plugin extends PluginBase
{

    public function register()
    {
        $this->registerConsoleCommand('Quivi.Website:Send', 'Quivi\Website\Console\Send');
    }

    public function registerSettings()
    {
    }

    public function registerComponents()
    {
        return [
            'Quivi\Website\Components\PageBuilder' => 'pagebuilder',
            'Quivi\Website\Components\FormBuilder' => 'formbuilder',
            'Quivi\Website\Components\PageSearch' => 'pagesearch',
        ];
    }

    public function registerMarkupTags()
    {
        return [
            'filters' => [
                'quivi_page_url' => [$this, 'quivi_page_url'],
            ],
        ];
    }




    public function quivi_page_url($slug){

        $current_model = Page::where('slug','=',$slug)->first();
        $url = "";

        while($current_model != null) {

            $url = "/".$current_model->slug.$url;
            $current_model = $current_model->parent_page;

        }

        return $url;
    }

    public function registerMailLayouts()
    {
        return [
            'ordine'    => 'quivi.website::mail.layout-ordine',
            'fondazione' => 'quivi.website::mail.layout-fondazione',
            'fondazione-formazione' => 'quivi.website::mail.layout-fondazione-formazione',
            'ordine-fondazione' => 'quivi.website::mail.layout-ordine-fondazione',
        ];
    }

    public function registerSchedule($schedule)
    {
        $schedule->command('Quivi.Website:Send messages')->hourly()->emailOutputTo('gionatan@quivi.it');
    }

    public function boot()
    {

        UserModel::extend(function($model){
            $model->hasMany['submissions'] = [
                'Quivi\Website\Models\Submission',
            ];
        });
    }

}
