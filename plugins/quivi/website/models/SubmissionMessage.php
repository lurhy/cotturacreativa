<?php namespace Quivi\Website\Models;

use Model;

/**
 * Model
 */
class SubmissionMessage extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'quivi_website_forms_submissions_messages';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsTo = [
        'form' => 'Quivi\Website\Models\Form',
        'submission' => 'Quivi\Website\Models\Submission',
        'message' => 'Quivi\Website\Models\Message',
    ];
}
