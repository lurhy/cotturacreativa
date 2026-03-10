<?php namespace Quivi\Website\Components;

use Cms\Classes\ComponentBase;
use Quivi\Website\Models\Page;

use Input;

class PageSearch extends ComponentBase
{
    private $list;

    public function componentDetails()
    {
        return [
            'name'        => 'PageSearch Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [
            'number' => [
                'title'             => 'Numero risultati',
                'description'       => 'Numero dei risultati paginati',
                'default'           => 24,
                'type'              => 'number',
            ],
        ];
    }

    public function list()
    {
        if (empty($this->list)){
            if (Input::get('q')){
                $q = Input::get('q');
            
                $this->list = Page::where(function($query) use ($q){
                    return $query->isVisible()->where('name', 'LIKE', '%'.$q.'%')
                        ->orWhereHas('blocks', function ($query) use ($q) {
                            return $query->where('data', 'like', '%'.$q.'%');
                        });
                });
                
                $this->list = $this->list->paginate($this->property('number'));
            }
            
        }

        return $this->list;
    }

}
