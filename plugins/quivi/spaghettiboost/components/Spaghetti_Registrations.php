<?php namespace Quivi\Spaghettiboost\Components;

use Cms\Classes\ComponentBase;
use Quivi\Spaghettiboost\Models\Registration as RegistrationModel;
use Quivi\Mailchimp\Components\Signup;
use October\Rain\Exception\ValidationException;
use Illuminate\Support\Facades\Mail;

class Spaghetti_Registrations extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'Spaghetti Registrations Component',
            'description' => 'Formulario de registro para Join Us'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onReceiveRegistration()
    {
        $data = post();

        // --- VALIDACIÓN BÁSICA ---
        $rules = [
            'firstname' => 'required|min:2',
            'lastname'  => 'required|min:2',
            'email'     => 'required|email',
            'tel'       => 'nullable'
        ];
        $validator = \Validator::make($data, $rules);
        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        // --- GUARDAR EN BASE DE DATOS ---
        $registration = new RegistrationModel;
        $registration->firstname  = $data['firstname'];
        $registration->lastname   = $data['lastname'];
        $registration->email      = $data['email'];
        $registration->phone      = $data['tel'] ?? null; // null-safe
        $registration->attitudes  = $data['attitudes'] ?? null;

        if (!empty($data['birthdate']) && strtotime($data['birthdate']) !== false) {
            $registration->datebirth = $data['birthdate'];
        } else {
            $registration->datebirth = null;
        }

        $registration->save();

        if (\Input::hasFile('cv')) {
            $cv = \Input::file('cv');
            $registration->cv = new \System\Models\File;
            $registration->cv->fromPost($cv);
            $registration->cv->save();
        }

        if (\Input::hasFile('portfolio')) {
            $portfolioFile = \Input::file('portfolio');
            $registration->portfolio = new \System\Models\File;
            $registration->portfolio->fromPost($portfolioFile);
            $registration->portfolio->save();
        }

        $registration->save();

        // --- FLASH ---
        \Flash::success('Registrazione completata con successo!');

        // --- MAILCHIMP SIGNUP ---
        $list_id = env('MC_JOINUS_LIST_ID') ?: env('MC_LIST_ID');
        if ($list_id) {
            $signupComponent = new Signup();
            try {
                $signupComponent->onSignup($data, $list_id);
            } catch (\Exception $e) {
                \Log::error('Mailchimp error: '.$e->getMessage());
            }
        }

        // --- ENVÍO DE EMAIL ---
        $fromAddress = env('FROM_MAIL_TICKET_ADMIN')
            ?: config('mail.from.address')
            ?: 'no-reply@cotturacreativa.com';

        $fromName = env('MAIL_FROM_NAME') ?: 'SPAGHETTIBOOST';

        $toAddress = env('MAIL_JOINUS_ADMIN') ?: 'contatto@lurhycontreras.it';
        $toName    = 'SPAGHETTIBOOST';

        try {
            Mail::send('quivi.spaghettiboost::mail.new-join-us', [
                'data' => $data,
            ], function ($message) use ($data, $fromAddress, $fromName, $toAddress, $toName) {
                $message->from($fromAddress, $fromName);
                $message->to($toAddress, $toName);
                $message->replyTo(
                    $data['email'],
                    trim(($data['firstname'] ?? '').' '.($data['lastname'] ?? ''))
                );
                $message->subject('Nueva solicitud Join Us');
            });
        } catch (\Throwable $e) {
            // No rompemos la UX si falla el transporte (Mailgun/SMTP/log).
            \Log::error('Mail send failed: '.$e->getMessage());
            // Opcional: muestra aviso suave si quieres
            // \Flash::warning('Registro guardado, pero hubo un problema enviando el correo.');
        }
    }
}
