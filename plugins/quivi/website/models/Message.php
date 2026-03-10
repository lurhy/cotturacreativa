<?php namespace Quivi\Website\Models;

use Model;

use Carbon\Carbon;

/**
 * Model
 */
class Message extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'quivi_website_forms_messages';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsTo = [
        'form' => 'Quivi\Website\Models\Form',
    ];

    public function scopeSendable($query) {
        return $query->where('status', '=', 'pending')
            ->whereHas('form')
            ->where('send_at', '<=', Carbon::now());        
    }

    public function getStatusOptions(){
        return [
            'draft' => 'Bozza',
            'pending' => 'Pianifica Invio',
            'sent' => 'Inviata'
        ];
    }
}
