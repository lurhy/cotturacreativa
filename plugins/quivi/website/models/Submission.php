<?php namespace Quivi\Website\Models;

use Model;

/**
 * Model
 */
class Submission extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at','booking_at'];
    protected $fillable = [
        'form_id',
        'email',
        'phone',
        'matricola',
        'codfis',
        'firstname',
        'lastname',
        'privacy',
        'newsletter',
        'ordine'
    ];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'quivi_website_forms_submissions';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsTo = [
        'form' => 'Quivi\Website\Models\Form',
        'user' => 'RainLab\User\Models\User'
    ];

    public $attachMany = [
        'uploads' => 'System\Models\File'
    ];
    
    public function checkFillable($field){
        return in_array($field, $this->fillable);
    }

    public function getDataFormattedAttribute(){
        return json_decode($this->data, 1);
    }

    public function beforeSave(){
        if (!is_numeric($this->matricola)){
            $this->matricola = NULL;
        }
    }
}
