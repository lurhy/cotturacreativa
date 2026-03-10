<?php namespace Quivi\Spaghettiboost\Models;

use Model;
use System\Models\File;
use OFFLINE\Boxes\Models\Page;

/**
 * Artist Model
 *
 * @link https://docs.octobercms.com/3.x/extend/system/models.html
 */
class Artist extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;
    use \October\Rain\Database\Traits\Sluggable;

    /**
     * @var string table name
     */
    public $table = 'quivi_spaghettiboost_artists';
    protected $slugs = ['slug' => ['firstname', 'lastname']];

    /**
     * @var array rules for validation
     */
    public $rules = [
        'firstname' => 'required'
    ];
    
    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];
    public $translatable = [
        'firstname',
        'lastname',
        'bio',
        'birthplace_city',
        'birthplace_country',
        'cv_entries',
        'spaghetti_meta_title',
        'spaghetti_meta_description',
        'spaghetti_keywords',
        'spaghetti_cover',
    ];

    protected $jsonable = [
        'extra',
        // 'bio',
        'content',
        'cv_entries',
        'cv_articles',
        'cover'
    ];

    protected $fillable = array( // FAKER
        'published',
        'firstname',
        'lastname',
        'slug',
        'gender',
        'birthplace_country',
        'birthplace_city',
        'birthdate',
        'email',
        'bio',
        'content',
        'privacy_policy',
        'newsletter',
    );

    public $attachOne = [
        'cv'                    =>  'System\Models\File',
        'id_card'               =>  'System\Models\File',
        'motivational_letter'   =>  'System\Models\File',
        'portfolio'             =>  'System\Models\File',

        'cover'             =>  'System\Models\File',
        'hovercover'             =>  'System\Models\File',
        'seo_cover'             =>  'System\Models\File',
    ];

    public $belongsTo = [
        'call'  =>  'Quivi\Spaghettiboost\Models\Call',
    ];
    
    public $belongsToMany = [
        'products' => [
            'Offline\Mall\Models\Product',
            'table' => 'quivi_spaghettiboost_artists_products',
            'key' => 'product_id',
            'otherKey' => 'artist_id',
            'order' => 'name asc'
        ],
    ];

    public $morphOne = [
        'boxes_contents' => [    // Any name you want
            \OFFLINE\Boxes\Models\Content::class,
            'name' => 'content' // Has to be called 'content'
        ],
    //     'boxes_bio' => [    // Any name you want
    //         \OFFLINE\Boxes\Models\Content::class,
    //         'name' => 'content' // Has to be called 'content'
    //     ]
    ];

    public function beforeSave() 
    {
        if (empty($this->nickname)) $this->nickname = $this->firstname.' '.$this->lastname;
        
        if (empty($this->spaghetti_meta_title)) $this->spaghetti_meta_title = $this->nickname;
        
        // Force creation of slug
        if (empty($this->slug)) {
            unset($this->slug);
            
            $this->setSluggedValue('slug', $this->nickname);
        }
    }

    public function scopePublished($q) {
        return $q->where('published','=', 1);
    }
    public function scopeHighlighted($q) {
        return $q->where('highlight','=', 1);
    }
    public function scopeNohighlighted($q) {
        return $q->where('highlight','=', 0);
    }
    public function scopeRostered($q) {
        return $q->where('in_roster','=', 1);
    }

}
