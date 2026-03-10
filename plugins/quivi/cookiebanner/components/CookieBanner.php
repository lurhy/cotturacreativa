<?php namespace Quivi\CookieBanner\Components;

use Cms\Classes\ComponentBase;

class CookieBanner extends ComponentBase
{

    public $time_expiration = 2592000; // 30d

    public function componentDetails()
    {
        return [
            'name' => 'CookieBanner Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $this->addJs('/plugins/quivi/cookiebanner/components/assets/quivi_cookiebanner.js');
        $this->addCss('/plugins/quivi/cookiebanner/components/assets/quivi_cookiebanner.css');
        if (!isset($_COOKIE['cookies_analytics_enabled'])) {
            //setcookie('cookies_analytics_enabled', 0, time() + ($this->time_expiration), "/"); // 86400 = 1 day

            $this->page["cookies_analytics_enabled"] = 0;

        } else {

            $this->page["cookies_analytics_enabled"] = $_COOKIE['cookies_analytics_enabled'];
        }
    }

    public function is_cookies_consent_setted()
    {

        return isset($_COOKIE['cookies_analytics_enabled']);

    }


    public function are_analytics_enabled()
    {
        return isset($_COOKIE['cookies_analytics_enabled']) && $_COOKIE['cookies_analytics_enabled'] == 1;
    }

    public function are_analytics_disabled()
    {
        return isset($_COOKIE['cookies_analytics_enabled']) && $_COOKIE['cookies_analytics_enabled'] == 0;
    }





    public function onEnableAnalytics()
    {
            setcookie('cookies_analytics_enabled', 1, time() + ($this->time_expiration), "/"); // 86400 = 1 day

    }

    public function onDisableAnalytics()
    {
        setcookie('cookies_analytics_enabled', 0, time() + ($this->time_expiration), "/"); // 86400 = 1 day

    }


}
