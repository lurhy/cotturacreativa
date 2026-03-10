<?php namespace Quivi\Spaghettiboost\Models;

use Model;
use Quivi\Spaghettiboost\Models\Post as PostModel;
use Quivi\Spaghettiboost\Models\Call as CallModel;

use System\Model\File;

class Settings extends Model
{
    public $settingsFields = 'fields.yaml';

    public function initSettingsData() {
    }
    
    public $settingsCode = 'quivi_spaghettiboost_settings';
    
    public $implement = [
        '@RainLab.Translate.Behaviors.TranslatableModel',
        '\System\Behaviors\SettingsModel'
    ];
    
    public $translatable = [
        'call_panel_bar_title',
        
        'engage_bar_title',
        'engage_bar_subtitle',
        'privacy_content',
        'terms_content',
        'cookie_content',
        'call_placeholder',
        'default_seo_cover'
    ];

    public $attachOne = [
        'homepage_hero_image'   =>  '\System\Models\File',
        'homepage_hero_video'   =>  '\System\Models\File',
        'default_seo_cover'   =>  '\System\Models\File',
    ];

    public $attachMany = [
        'homepage_hero_slider'   =>  '\System\Models\File',
    ];

    public $belongsTo = [
        'call' => [ // usata dallo slider nella home
            'Quivi\Spaghettiboost\Models\Call',
            'scope' => 'published'
        ],
        'post' => [
            'Quivi\Spaghettiboost\Models\Post',
            'scope' => 'published'
        ]
    ];


    public function getCallsItOptions()
    {
        return CallModel::withoutGlobalScopes()
            ->published()
            ->where('site_id', 1)
            ->pluck('title', 'site_root_id')
            ->map(function ($title) {
                return strtoupper($title);
            })->toArray();
    }

    public function getPostsItOptions()
    {
        return PostModel::withoutGlobalScopes()
            ->published()
            ->where('site_id', 1)
            ->pluck('title', 'site_root_id')->map(function ($title) {
                return strtoupper($title);
            })->toArray();
    }

}
