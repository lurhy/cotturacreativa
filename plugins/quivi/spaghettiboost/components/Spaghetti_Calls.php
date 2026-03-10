<?php namespace Quivi\Spaghettiboost\Components;

use Cms\Classes\ComponentBase;

//use Quivi\Website\Models\Form;
use Quivi\Spaghettiboost\Models\Call;

use Redirect;
use Input;
use System\Models\File;
use Log;
use Flash;
use Lang;
use Carbon\Carbon;

/**
 * Calls Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class Spaghetti_Calls extends ComponentBase
{

    public function __construct($cmsObject = null, $properties = []){
        $localeCode = Lang::getLocale();
        Carbon::setLocale( $localeCode );
        setlocale( LC_TIME, $localeCode . '_' . strtoupper($localeCode) . '.UTF-8' );
        parent::__construct($cmsObject, $properties);
    }

    private $list;

    public function componentDetails()
    {
        return [
            'name' => 'Calls Component',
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
        if (!empty($this->property('call_slug'))) {
            try {
                $this->page['call'] = $this->getCallBySlug($this->property('call_slug'));

                $this->page->call = $this->page['call']->title; //dynamic artist title

            } catch (\Exception $e) {
                return \Redirect::to('/404');
            }

        } else {

            $this->page['available_calls'] = Call::available()->get();


            $this->list = Call::published();

            $filter = Input::get();

            if ($filter) {
                if (!empty ($filter) && isset ($filter['available_calls']) && $filter['available_calls'] == 1 ){
                    $this->list = $this->list->available();
                } else {
                    $this->list = $this->list->expired();
                }
                $this->page["results"] = $this->list->paginate($this->property('filtered_calls'));
                $this->page["search"] = $filter;
            } else{
                $this->page["default"] = 1;
                $this->page["results"] = $this->list->available()->paginate(999);
            }


        }

    }

    public function getCall($call_id)
    {
        return Call::find($call_id);
    }

    public function getCallBypass($call_site_root_id, $site_id)
    {

        return Call::withoutGlobalScopes()
            ->where('site_id', $site_id)
            ->where('site_root_id', $call_site_root_id)
            ->first();
    }

    private function getCallBySlug($call_slug = null)
    {
        $call = Call::where('slug', $call_slug);
        if (!\BackendAuth::check()) {
            $call = $call->published();
        }
        return $call->firstOrFail();
    }

}
