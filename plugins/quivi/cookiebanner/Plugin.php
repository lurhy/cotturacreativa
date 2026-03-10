<?php namespace Quivi\CookieBanner;

use Backend;
use System\Classes\PluginBase;

/**
 * CookieBanner Plugin Information File
 */
class Plugin extends PluginBase
{
    /**
     * Returns information about this plugin.
     *
     * @return array
     */
    public function pluginDetails()
    {
        return [
            'name'        => 'CookieBanner',
            'description' => 'A simple plugin for cookie banner policy',
            'author'      => 'Quivi',
            'icon'        => 'icon-leaf'
        ];
    }

    /**
     * Register method, called when the plugin is first registered.
     *
     * @return void
     */
    public function register()
    {

    }

    /**
     * Boot method, called right before the request route.
     *
     * @return array
     */
    public function boot()
    {

    }

    /**
     * Registers any front-end components implemented in this plugin.
     *
     * @return array
     */
    public function registerComponents()
    {

        return [
            'Quivi\CookieBanner\Components\CookieBanner' => 'cookiebanner',
        ];
    }

    /**
     * Registers any back-end permissions used by this plugin.
     *
     * @return array
     */
    public function registerPermissions()
    {
        return []; // Remove this line to activate

        return [
            'quivi.cookiebanner.some_permission' => [
                'tab' => 'CookieBanner',
                'label' => 'Some permission'
            ],
        ];
    }

    /**
     * Registers back-end navigation items for this plugin.
     *
     * @return array
     */
    public function registerNavigation()
    {
        return []; // Remove this line to activate

        return [
            'cookiebanner' => [
                'label'       => 'CookieBanner',
                'url'         => Backend::url('quivi/cookiebanner/mycontroller'),
                'icon'        => 'icon-leaf',
                'permissions' => ['quivi.cookiebanner.*'],
                'order'       => 500,
            ],
        ];
    }
}
