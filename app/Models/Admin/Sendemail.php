<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use App\Mail\Sendmail;


class Sendemail extends Model
{
   
    public function sendTestmail_method(){
        $to = 'pkdevteam1@gmail.com';
        $mail_data['template'] = "test1";
        Mail::to($to)->send(new Sendmail($mail_data));
    }

    public function sendmail_method($mail_data){

        $to_name = 'KHPL';
        $to_email = $mail_data['to'];
        $cc_email = $mail_data['toCC'];
        $subject = $mail_data['subject'];
        $template = $mail_data['template'];
        $data = $mail_data['body'];

        if(!empty($mail_data['attachment'])){
            $attachment = $mail_data['attachment'];
            Mail::send('admin/mail/'.$template, $data, function($message) use ($to_name, $to_email, $cc_email, $subject, $attachment) {
                if($cc_email!='unset'){
                    $message->to($to_email, $to_name)
                        ->cc($cc_email)
                        ->subject($subject)
                        ->attach('uploads/adverse/'.$attachment);
                }else{
                    $message->to($to_email, $to_name)
                        ->subject($subject)
                        ->attach('uploads/adverse/'.$attachment);
                }
                
            });
        }else{
            Mail::send('admin/mail/'.$template, $data, function($message) use ($to_name, $to_email, $cc_email, $subject) {
                if($cc_email!='unset'){
                    $message->to($to_email, $to_name)
                        ->cc($cc_email)
                        ->subject($subject);
                }else{
                    $message->to($to_email, $to_name)
                        ->subject($subject);
                }
                
            });
        }
        
        
           
       return 'Email sent Successfully';
    }
    
}
