<?php namespace Quivi\Website\Models;

use Model;

use Illuminate\Support\Carbon;
/**
 * Model
 */
class Form extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at', 'booking_date'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'quivi_website_forms';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    protected $with = [
        'cover',
    ];

    protected $jsonable = [
        'content',
        'description',
        'fields',
        'extra',
        'categories',
    ];

    public $fillable = [
        'published',
        'categories',
        'name',
        'slug',
        'content',
        'privacy',
        'newsletter',
        'date_from',
        'date_to',
    ];

    public $hasMany = [
        'submissions' => 'Quivi\Website\Models\Submission',
        'messages' => 'Quivi\Website\Models\Message',
    ];

    public $belongsToMany =[
        'courses' => [
            'Quivi\Education\Models\Course',
            'table'=>'quivi_education_courses_forms',
            'key' => 'form_id',
            'otherKey' => 'course_id'
        ],
    ];

    public $attachOne = [
        'cover'         =>  'System\Models\File',
    ];

    public function getFieldTypeOptions(){
        return [
            'firstname' => 'Nome',
            'lastname' => 'Cognome',
            'email' => 'Email',
            'date' => 'Data',
            'file_upload' => 'Caricamento file',
            // 'codfis' => 'Codice Fiscale',
            // 'privacy' => 'Privacy',
            // 'matricola' => 'Numero di Matricola',
            // 'phone' => 'Telefono',
            // 'newsletter' => 'Iscrizione Newsletter',
            // 'text' => 'Testo',
            // 'text_area' => 'Area di testo',
            // 'radio' => 'Radio (selezione singola tra scelte multiple)',
            // 'checkbox' => 'Checkbox (caselle di selezione multipla)',
            // 'select' => 'Select (scelta multipla a tendina)',
            // 'ordine' => 'Ordine di appartenenza',
            // 'consent' => 'Consenso',
        ];
    }
    
    public function getTemplateOptions(){
        return [
            'ordine' => 'Ordine',
            'fondazione' => 'Fondazione',
            'ordine-fondazione' => 'Ordine e Fondazione',
        ];
    }

    public function getKeyAttribute(){
        return md5($this->id.$this->created_at."giassai");
    }

    public function getCourseAttribute(){
        return $this->courses()->first();
    }

    public function getMailTemplateAttribute(){
        return 'quivi.website::mail.message-'. ($this->template  ? $this->template : 'ordine');
    }

    public function getIsStartedAttribute(){
        return $this->date_from && (strtotime($this->date_from) > time());
    }
    public function getIsFinishedAttribute(){
        return $this->date_to && (strtotime($this->date_to) < time());
    }
    public function getIsAvailableAttribute(){
        return $this->date_to && (strtotime($this->date_to) > Carbon::now() );
    }

    public function getIsClosedAttribute(){
        return $this->max_results ? count($this->submissions) >= $this->max_results : false;
    }
    public function getSubmissionsCountAttribute(){
        return count($this->submissions).($this->max_results ? '/'.$this->max_results : '');
    }
    public function getBookingAtAttribute(){
        return $this->booking_date->addMinutes($this->booking_slot * count($this->submissions));
    }
    public function getFieldCodesAttribute(){
        $values = [];

        foreach ($this->fields as $field){
            if (!empty($field['field_code'])){
                $values[] = $field['field_code'];
            }
        }
        return $values;
    }

    public function getThankYouAttribute(){
        if ($this->feedback) {
            return $this->feedback;
        } else {
            return 'La tua richiesta è stata inoltrata con successo.';
        }
    }

    public function scopePublished($q) {
        return $q->where('published','=', 1);
    }   
    public function scopeHighlighted($q) {
        return $q->where('highlight','=', 1);
    }
    public function scopeExpired($q) {
        return $q->where('date_to','<', Carbon::now());
    }
    public function scopeAvailable($q) {
        return $q->where('date_to', '>', Carbon::now());
    }

}
