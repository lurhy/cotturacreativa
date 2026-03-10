<?php namespace Quivi\Spaghettiboost\Components;

use Cms\Classes\ComponentBase;

use Quivi\Spaghettiboost\Models\Settings as SettingsModel;
use Quivi\Spaghettiboost\Models\Post as PostModel;
use Quivi\Spaghettiboost\Models\Call as CallModel;

/**
 * GetSettings Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class Spaghetti_Settings extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'Spaghetti_Settings Component',
            'description' => 'No description provided yet...'
        ];
    }

    /**
     * @link https://docs.octobercms.com/3.x/element/inspector-types.html
     */
    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $settings = SettingsModel::instance();
        
        if (isset($settings->call_panel_isEnabled) && $settings->call_panel_isEnabled) {
            // dd(123); {# quivimd: Lorenzo che lascia i dd in produzioni #}
            $call_panel = [];
            $call_panel['type'] = $settings->call_panel_type ?? null;
            $call_panel['call_panel_bar_title'] = $settings->call_panel_bar_title ?? null;
            $call_panel['call_panel_bar_abstract'] = $settings->call_panel_bar_abstract ?? null;
            $call_panel['call_panel_call_site_root_id'] = $settings->call_panel_call_site_root_id ?? null;
            $call_panel['call_panel_checkAvailable'] = $settings->call_panel_checkAvailable ?? null;
            $this->page['call_panel'] = $call_panel;
        }

        if (isset($settings->engage_bar_isEnabled) && $settings->engage_bar_isEnabled) {
            $engage_bar = [];
            $engage_bar['engage_bar_pages'] = $settings->engage_bar_pages ?? null;
            $engage_bar['engage_bar_title'] = $settings->engage_bar_title ?? null;
            $engage_bar['engage_bar_subtitle'] = $settings->engage_bar_subtitle ?? null;
            $engage_bar['engage_bar_link'] = $settings->engage_bar_link ?? null;
            $this->page['engage_bar'] = $engage_bar;
        }

        if (isset($settings->highlights) && count($settings->highlights) > 0) {
            if (count($settings->highlights) == 3) {
                $this->page['highlights_items'] = array_slice($settings->highlights, 0, 2);
            }
            elseif (count($settings->highlights) >= 4) {
                $this->page['highlights_items'] = array_slice($settings->highlights, 0, 4);
            }
            else {
                $this->page['highlights_items'] = $settings->highlights;
            }
        }

        if (isset($settings->homepage_hero_type)) {
            $this->page['homepage_hero_type'] = $settings->homepage_hero_type;
            switch ($settings->homepage_hero_type) {
                case 1: // Immagine
                    $this->page['homepage_hero_image'] = $settings->homepage_hero_image;
                    break;
                case 2: // Video
                    $this->page['homepage_hero_video'] = isset($settings->homepage_hero_video) ? $settings->homepage_hero_video : null;
                    break;
                case 3: // Slider
                    $this->page['homepage_hero_slider'] = isset($settings->homepage_hero_slider) ? $settings->homepage_hero_slider : [];
                    break;
                default:
                    break;
            }
        }
        if (isset($settings->privacy_content)) {
            $this->page['privacy_content'] = $settings->privacy_content;
        }

        if (isset($settings->terms_content)) {
            $this->page['terms_content'] = $settings->terms_content;
        }

        if (isset($settings->cookie_content)) {
            $this->page['cookie_content'] = $settings->cookie_content;
        }

        $this->page['call_placeholder'] = $settings->call_placeholder ?? null;

        $this->page['default_meta_title'] = $settings->default_meta_title ?? null;
        $this->page['default_meta_description'] = $settings->default_meta_description ?? null;

        // dd($this->page['default_meta_description']);
        $this->page['default_keywords'] = $settings->default_keywords ?? null;
        $this->page['seo_cover_placeholder_path'] = $settings->default_seo_cover->path ?? null;

        $this->page['enable_artsy'] = $settings->enable_artsy ?? null;

        $this->page['services_logo'] = $settings->services_logo ?? null;

    }

    private function getSettings() 
    {
        $settings = SettingsModel::where('item', 'quivi_spaghettiboost_settings')->firstOrFail();
            return $settings->value;
    }

}
