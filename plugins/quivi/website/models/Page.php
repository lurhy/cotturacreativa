<?php namespace Quivi\Website\Models;

use Model;

use Cms\Classes\Theme;
use Quivi\Contents\Models\Prize;

/**
 * Model
 */
class Page extends Model
{
    use \October\Rain\Database\Traits\Validation;

    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];
    protected $with = ['blocks','parent_page'];

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];
    public $translatable = ['name'];



    /**
     * @var string The database table used by the model.
     */
    public $table = 'quivi_website_pages';

    /**
     * @var array Validation rules
     */
    public $rules = [
        "name"  =>  "required",
        "slug"  =>  "unique:quivi_website_pages"
    ];

    public $belongsTo = [
        'parent_page' => [
            'Quivi\Website\Models\Page',
            'key' =>'page_id',
            'otherKey' => 'id'
        ],
    ];

    public $hasMany = [
        'blocks' => 'Quivi\Website\Models\PageBlock',
    ];

    protected $jsonable = ['structure','document_info'];

    public function scopeIsPublished($query) {
        return $query->where('is_published','=',1);
    }
    public function scopeIsVisible($query) {
        return $query->where('is_visible','=',1);
    }

    public function getChildrenPagesAttribute(){
        if ($this->id){
            return Page::where('page_id', $this->id)->get();
        }
    }

    public function getPartialOptions(){
        $theme = Theme::getActiveTheme();
        $theme_path = $theme->getPath();

        $options = glob($theme_path."/partials/blocks-builder/*.htm");

        $_options = [];
        foreach($options as $index=>$option) {
            $parts = explode("/",$option);
            $option = str_replace($theme_path."/partials/", "", $option);
            $_options[$option] = $parts[count($parts)-1];
        }

        return $_options;
    }

    public function getTemplateOptions(){

        $theme = Theme::getActiveTheme();
        $theme_path = $theme->getPath();
        $options = glob($theme_path."/partials/builder/templates/*.htm");
        $_options = [];

        foreach($options as $index=>$option) {

            $parts = explode("/",$option);
            $option = str_replace(".htm","",str_replace($theme_path."/partials/", "", $option));
            $_options[$option] = $parts[count($parts)-1];

        }

        return $_options;

    }

    public function getTreeAttribute() {

        $page = $this;

        $tree = [$page];

        $parent_page = $page->parent_page;

        while($parent_page != null) {
            array_push($tree, $parent_page);
            $parent_page = $parent_page->parent_page;
        }

        return collect($tree);


    }

    public function getUrlAttribute() {

        $url = "";
        foreach($this->tree as $page) {
            $url = "/".$page->slug.$url;
        }
        return $url;

    }

    public function getBreadcrumbAttribute($show_only_enabled = false) {

        $breadcrumb = [];
        foreach($this->tree as $page) {
            if ($page->breadcrumb_enabled || $show_only_enabled == false) {
                array_unshift($breadcrumb, [
                    "name"    =>  $page->name,
                    "url"    =>  $page->url,
                    "enabled"    =>  $page->breadcrumb_enabled,
                ]);
            }

        }
        return $breadcrumb;
    }

    public function getColorOptions(){
        return [
            '' => 'default',
            'red' => 'Rosso',
            'lightRed' => 'Rosso chiaro',
            'softRed' => 'Rosso alternativo',
            'sand' => 'Sabbia',
            'lightSand' => 'Sabbia chiaro',
            'softSand' => 'Sabbia alternativo',
            'blue' => 'Blu',
            'lightBlue' => 'Blu chiaro',
            'softBlue' => 'Blu alternativo',
            'black' => 'Nero',
            'lightGray' => 'Grigio chiaro',            
        ];
    }

    public function getPrizeOptions(){
        $values = [];
        foreach (Prize::select(['id', 'name'])->get() as $prize){
            $values[$prize['id']] = $prize['name'];
        }
        return $values;
    }
}
