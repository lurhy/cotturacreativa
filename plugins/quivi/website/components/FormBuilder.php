<?php namespace Quivi\Website\Components;

use Cms\Classes\ComponentBase;
use Quivi\Website\Models\Form;
use Quivi\Website\Models\Submission;

use System\Models\File as File;

use Input;
use Auth;
use Mail;
use Flash;
use Log;

class FormBuilder extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'FormBuilder Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function get_form(){
        return Form::where('slug', $this->property('call_slug'))->first();
    }

    // public function onFormLoad()
    // {
    //     // $data = Input::all();

    //     $data['form'] = Form::where('slug', $this->property('call_slug'))->first();
    //     // $data['user'] = Auth::getUser();

        
    //         return [
    //             '#'.Input::get('target') => $this->renderPartial('formbuilder::default', $data)
    //         ];

    // }

    public function onFormSave(){

        $data = Input::all();
        
        $formdata = $data[$data['form_name']];

        $files = [];

        // $user = Auth::getUser();

        $form = Form::find($formdata['form_id']);

        if ($form->key != $data['form_key']){
            return false;
        }

        if (!empty($data['target'])){
            $target = $data['target'];
        } else {
            $target = 'form-'.$form->id;
        }

        $submission = new Submission;

        // if ($user){
        //     $submission->user_id = $user->id;
        // }

        foreach ($formdata as $key => $value){

            if ($submission->checkFillable($key)){
                $submission->{$key} = $value;
                unset($formdata[$key]);
            }
        }

        if (!empty($data[$data['form_name']]['files'])) {
            foreach ($data[$data['form_name']]['files'] as $key => $uploaded_file){
                $file = (new File())->fromPost($uploaded_file);
                $file->save();
                $submission->uploads()->add($file);
                $formdata[$key] = $file->getPath();
            }
            unset($formdata['files']);
        }

        $submission->data = json_encode($formdata);
        $submission->ip = \Request::ip();

        // // Gestione prenotazione sportello
        // if ($form->is_booking && !empty($form->booking_date)){
        //     $submission->booking_at = $form->booking_at;
        // }
        
        if (isset($data['newsletter'])) {
            $submission->newsletter = $data['newsletter'] == 'on' ? true : false;
        }
        
        if (isset($data['privacy'])) {
            $submission->privacy = $data['privacy'] == 'on' ? true : false;
        }
        

        $submission->save();

        // if ($form->send_email && $form->email){
            
        //     Mail::send($form->mail_template, [
        //         'text' => $form->message,
        //         'booking_id' => $submission->id,
        //         'booking_at' => $submission->booking_at
        //     ], function($mail) use ($submission, $form) {

        //         $mail->from($form->email, $form->sender);
        //         $mail->to($submission->email, $submission->firstname.' '.$submission->lastname);

        //         if ($form->cc_email) {
        //             $mail->cc($form->email, $form->sender);
        //         }
                
        //         $mail->subject($form->name);

        //     });
        // }

        // if ($form->send_report && $form->email){

        //     $submission_data = [];

        //     foreach ($submission->getAttributes() as $key => $value){

        //         switch ($key){
        //             case 'user_id':
        //                 $submission_data['utente'] = "{$submission->user->name} {$submission->user->surname} ({$submission->user->email}) [{$submission->user->id}]";
        //                 break;
        //             case 'form_id':
        //                 $submission_data['form'] = "{$submission->form->name} [{$submission->form->id}]";
        //             case 'deleted_at':
        //                 break;
        //             case 'data':
        //                 foreach (json_decode($value,true) as $k => $v){
        //                     if (in_array($k, $submission->form->field_codes)){
        //                         $submission_data[$k] = str_replace('"','""', $v);
        //                     }
        //                 }
        //                 break;
        //             default:
        //                 $submission_data[$key] = $value;
        //         }
        //     }
            
        //     Mail::send('quivi.website::mail.submission-report', [
        //         'submission_data' => $submission_data
        //     ], function($mail) use ($submission, $form) {

        //         $mail->from($form->email, $form->sender);
        //         $mail->to($form->email, $form->sender);;

        //         $mail->subject('[REPORT] '.$form->name);

        //     });
            
        // }

        // return [
        //     '#'.$target => '<p data-control="flash-message" data-interval="8" class="success text-center lead p-5">
        //     <span class="h2 d-block color-green">Grazie!</span>
        //     <span class="lead font-weight-400">'.$form->thank_you.'</span>
        //     </p>'
        // ];

            $sub_name = $data[$data['form_name']]['firstname']. ' ' . $data[$data['form_name']]['lastname'];
        Log::info($sub_name .'( '. $data['form1']['email'] .' ) registered w/ '. $form->name);

        $flashMessage = $data[$data['form_name']]['firstname'].' grazie per esserti registrato!';
        Flash::success($flashMessage);
    }

    public function onRun()
    {
        $this->page['form'] = $this->get_form();
        $this->addJs('/plugins/quivi/website/assets/javascript/form-builder.js');
    }

    // public function getOrdini(){

    //     return [
    //         'APPC Ordine Agrigento',
    //         'APPC Ordine Alessandria',
    //         'APPC Ordine Ancona',
    //         'APPC Ordine Aosta',
    //         'APPC Ordine Arezzo',
    //         'APPC Ordine Ascoli Piceno',
    //         'APPC Ordine Asti',
    //         'APPC Ordine Avellino',
    //         'APPC Ordine Bari',
    //         'APPC Ordine Barletta-Andria-Trani',
    //         'APPC Ordine Belluno',
    //         'APPC Ordine Benevento',
    //         'APPC Ordine Bergamo',
    //         'APPC Ordine Biella',
    //         'APPC Ordine Bologna',
    //         'APPC Ordine Bolzano',
    //         'APPC Ordine Brescia',
    //         'APPC Ordine Brindisi',
    //         'APPC Ordine Cagliari',
    //         'APPC Ordine Caltanissetta',
    //         'APPC Ordine Campobasso',
    //         'APPC Ordine Caserta',
    //         'APPC Ordine Catania',
    //         'APPC Ordine Catanzaro',
    //         'APPC Ordine Chieti',
    //         'APPC Ordine Como',
    //         'APPC Ordine Cosenza',
    //         'APPC Ordine Cremona',
    //         'APPC Ordine Crotone',
    //         'APPC Ordine Cuneo',
    //         'APPC Ordine Enna',
    //         'APPC Ordine Fermo',
    //         'APPC Ordine Ferrara',
    //         'APPC Ordine Firenze',
    //         'APPC Ordine Foggia',
    //         'APPC Ordine Forlì-Cesena',
    //         'APPC Ordine Frosinone',
    //         'APPC Ordine Genova',
    //         'APPC Ordine Gorizia',
    //         'APPC Ordine Grosseto',
    //         'APPC Ordine Imperia',
    //         'APPC Ordine Isernia',
    //         'APPC Ordine La Spezia',
    //         'APPC Ordine L\'Aquila',
    //         'APPC Ordine Latina',
    //         'APPC Ordine Lecce',
    //         'APPC Ordine Lecco',
    //         'APPC Ordine Livorno',
    //         'APPC Ordine Lodi',
    //         'APPC Ordine Lucca',
    //         'APPC Ordine Macerata',
    //         'APPC Ordine Mantova',
    //         'APPC Ordine Massa-Carrara',
    //         'APPC Ordine Matera',
    //         'APPC Ordine Messina',
    //         'APPC Ordine Milano',
    //         'APPC Ordine Modena',
    //         'APPC Ordine Monza e Brianza',
    //         'APPC Ordine Napoli',
    //         'APPC Ordine Novara e Verbano Cusio Ossola',
    //         'APPC Ordine Nuoro-Ogliastra',
    //         'APPC Ordine Oristano',
    //         'APPC Ordine Padova',
    //         'APPC Ordine Palermo',
    //         'APPC Ordine Parma',
    //         'APPC Ordine Pavia',
    //         'APPC Ordine Perugia',
    //         'APPC Ordine Pesaro e Urbino',
    //         'APPC Ordine Pescara',
    //         'APPC Ordine Piacenza',
    //         'APPC Ordine Pisa',
    //         'APPC Ordine Pistoia',
    //         'APPC Ordine Pordenone',
    //         'APPC Ordine Potenza',
    //         'APPC Ordine Prato',
    //         'APPC Ordine Ragusa',
    //         'APPC Ordine Ravenna',
    //         'APPC Ordine Reggio di Calabria',
    //         'APPC Ordine Reggio nell\'Emilia',
    //         'APPC Ordine Rieti',
    //         'APPC Ordine Rimini',
    //         'APPC Ordine Roma',
    //         'APPC Ordine Rovigo',
    //         'APPC Ordine Salerno',
    //         'APPC Ordine Sassari',
    //         'APPC Ordine Savona',
    //         'APPC Ordine Siena',
    //         'APPC Ordine Siracusa',
    //         'APPC Ordine Sondrio',
    //         'APPC Ordine Taranto',
    //         'APPC Ordine Teramo',
    //         'APPC Ordine Terni',
    //         'APPC Ordine Torino',
    //         'APPC Ordine Trapani',
    //         'APPC Ordine Trento',
    //         'APPC Ordine Treviso',
    //         'APPC Ordine Trieste',
    //         'APPC Ordine Udine',
    //         'APPC Ordine Varese',
    //         'APPC Ordine Venezia',
    //         'APPC Ordine Vercelli',
    //         'APPC Ordine Verona',
    //         'APPC Ordine Vibo Valentia',
    //         'APPC Ordine Vicenza',
    //         'APPC Ordine Viterbo',
    //     ];
    // }



}
