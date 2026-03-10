<?php namespace Quivi\Website\Models;

use Cms\Classes\Theme;
use Model;
use \Backend\Classes\Controller;

use Quivi\Contents\Models\Tag;
use Quivi\Contents\Models\Prize;

/**
 * Model
 */
class PageBlock extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];

    protected $appends = ['info'];

    protected $jsonable = ['data','aspect'];

    protected $fillable = ['sort_order'];

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = ['data[text]', 'data[accordion_classic_slider][titolo]'];



    private function getBuilderPath($filename = null) {
        $theme = Theme::getActiveTheme();
        $theme_path = $theme->getPath();

        return $theme_path.'/builder'.$filename;
    }

    /**
     * @var string The database table used by the model.
     */
    public $table = 'quivi_website_page_blocks';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public function getInfoAttribute()
    {
        if (is_dir($this->getBuilderPath('/' . $this->partial))) {

            $controller= new Controller();

            $info = $controller->makeConfig($this->getBuilderPath('/' . $this->partial . '/info.yaml'));

            return $info;

        }
    }

    public function getFormOptions(){
        $values = [];
        foreach (Form::select(['id', 'name'])->get() as $form){
            $values[$form['id']] = $form['name'];
        }
        return $values;
    }

    public function getBlockSlideOptions(){
        $values = [];
        foreach (PageBlock::select(['id', 'description'])->where('partial','block-slide')->get() as $block_slide){
            $values[$block_slide['id']] = $block_slide['description'];
        }
        return $values;
    }

    public function getTagOptions(){
        $values = [];
        foreach (Tag::select(['id', 'name'])->get() as $tag){
            $values[$tag['id']] = $tag['name'];
        }
        return $values;
    }
    
    public function getPrizeOptions(){
        $values = [];
        foreach (Prize::select(['id', 'name'])->get() as $prize){
            $values[$prize['id']] = $prize['name'];
        }
        return $values;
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
}
