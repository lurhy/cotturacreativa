<?php namespace Quivi\Website\Console;

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

use Carbon\Carbon;
use System\Models\File;
use Db;
use Mail;

use RainLab\User\Models\User;

use Quivi\Website\Models\Message;
use Quivi\Website\Models\Submission;
use Quivi\Website\Models\SubmissionMessage;

// $ php artisan Quivi.Website:Send messages

class Send extends Command
{
    /**
     * @var string The console command name.
     */
    protected $name = 'Quivi.Website:Send';

    /**
     * @var string The console command description.
     */
    protected $description = 'Form mailer';

    /**
     * Execute the console command.
     * @return void
     */
    public function handle()
    {
        if (method_exists($this, 'send_'.$this->argument('type'))){
            $this->{'send_'.$this->argument('type')}();
        } else {
            $this->output->writeln('SEND TYPE not found');
        }

    }

    protected function send_messages(){


        $messages = Message::sendable()->get();

        foreach ($messages as $message){
            
            foreach ($message->form->submissions as $submission){

                $submission_message = SubmissionMessage::firstOrCreate([
                    'form_id' => $message->form->id,
                    'submission_id' => $submission->id,
                    'message_id' => $message->id
                ]);

                if (!$submission_message->sent_at && !$submission_message->error_at){
                    
                    if($submission->email && $message->form->email &&
                        filter_var($submission->email, FILTER_VALIDATE_EMAIL) && 
                        filter_var($message->form->email, FILTER_VALIDATE_EMAIL)
                    ) {

                        try {
                            Mail::send($message->form->mail_template, ['text' => $message->message], function($mail) use ($submission, $message) {

                                $mail->from($message->form->email, $message->form->sender);
                                $mail->to($submission->email, $submission->firstname.' '.$submission->lastname);
                                $mail->subject($message->subject);
                    
                            });
                            $this->output->writeln('Form: '.$message->form->id.' Message: '.$message->id.' - '.$message->subject.' - Email inviata: '.$submission->email);
                            $submission_message->sent_at = Carbon::now();

                        } catch (Swift_TransportException $e) {

                            $this->output->writeln('Form: '.$message->form->id.' Message: '.$message->id.' - '.$message->subject.' - Email errore: '.$submission->email.' Errore: '.$e->getMessage());
                            $submission_message->error_at = Carbon::now();

                        }
                        

                    } else {
                        $this->output->writeln('Form: '.$message->form->id.' Message: '.$message->id.' - '.$message->subject.' - Email errore: '.$submission->email.' Errore: indirizzi non validi');
                        $submission_message->error_at = Carbon::now();
                    }

                    $submission_message->save();
                    sleep(2);

                }

                
            }

            $message->status = 'sent';
            $message->sent_at = Carbon::now();
            $message->save();
            $this->output->writeln('Form: '.$message->form->id.' Message: '.$message->id.' - '.$message->subject.' - SENT ');

        }

        

    }

    protected function send_none(){}


    /**
     * Get the console command arguments.
     * @return array
     */
    protected function getArguments()
    {
        return [
            ['type', InputArgument::OPTIONAL, 'Send type', 'none'],
        ];
    }

    /**
     * Get the console command options.
     * @return array
     */
    protected function getOptions()
    {
        return [
            ['all', null, InputOption::VALUE_NONE, 'send all (optional)', null],
        ];
    }

}