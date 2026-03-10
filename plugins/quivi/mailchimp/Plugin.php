<?php namespace Quivi\Mailchimp;

use App;
use System\Classes\PluginBase;
use Illuminate\Foundation\AliasLoader;

/**
 * Plugin class
 */
class Plugin extends PluginBase
{
    /**
     * register method, called when the plugin is first registered.
     */
    public function register()
    {
    }

    /**
     * boot method, called right before the request route.
     */
    public function boot()
    {
        App::register(\NZTim\Mailchimp\MailchimpServiceProvider::class);
        $alias = AliasLoader::getInstance();
        $alias->alias('Mailchimp', \NZTim\Mailchimp\MailchimpFacade::class);
    }

    /**
     * registerComponents used by the frontend.
     */
    public function registerComponents()
    {
        return [
            'Quivi\MailChimp\Components\Signup' => 'mailchimpSignup'
        ];
    }

    public function registerPermissions()
    {
        return [
            'quivi.mailchimp.configure' => [
                'tab'   => 'MailChimp',
                'label' => 'Configure MailChimp API access.',
            ],
        ];
    }

    /**
     * registerSettings used by the backend.
     */
    public function registerSettings()
    {
    }
}
