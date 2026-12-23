<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\CareerMail;
use App\Models\FormCarrer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mail;

class FormCareerController extends Controller
{
    //use Common;
    public function indexAction(Request $request)
    {

        DB::beginTransaction();
        try {

            request()->validate([
                                    'name' => 'required',
                                    'phone' => 'required|numeric',
                                    'job' => 'required',
                                    'file'=>'required|max:5120|mimes:xlsx,doc,docx,pdf,png', // max:10240 = max 10 MB. max:1 = max 1024 bytes.
                                    'g-recaptcha-response' => ['required', new \App\Rules\ValidRecaptcha],
                                ],[
                                'name.required' => 'Vui lòng nhập Tên!',
                                'phone.required' => 'Vui lòng nhập Phone!',
                                'job.required' => 'Vui lòng nhập Vị trí',
                                'file.required' => 'Vui lòng nhập File!',
                                'file.max' => 'File vượt quá giới hạn!',
                                'file.mimes' => 'File không đúng định [xlsx,doc,docx,pdf,png] !',
                                'g-recaptcha-response.required' => 'Vui lòng chọn Captcha!',
                        ]);


            $file = $request->file('file');
//            $result = $file->move(storage_path('app/public').'/file-career-tmp', time().'-'.$file->getClientOriginalName());
            $result = $file->move(storage_path('app/public').'/file-career', time().'-'.$file->getClientOriginalName());
            $imageName = "/storage/file-career/".$result->getFilename();

            $data = $request->all();
            unset($data['_token']);
            $data['file'] = $imageName;

            $this->createCol('form_career', 'current_url');

            foreach ($data as $k => $val){
                $data[$k] = trim(strip_tags($val));
            }

            $formCareer = new FormCarrer();
            $formCareer->create($data);

            if(env('APP_ENV') == 'local'){
                if(!empty($data['email']))
                    Mail::to($data['email'])->send(new CareerMail($data));
            }else{

                $mails[]= env('EMAIL_CONTACT_RECRUITMENT', 'recruitment@daiichilife.com.vn');
                if(!empty($data['email']))
                    $mails[]= $data['email'];

                Mail::to($mails)->send(new CareerMail($data));
            }


            // request otp
            $otpResponse = [
                'status' => 'success',
            ];

            DB::commit();
        } catch (\Exception $e) {

            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

            //sendTelegarem("Error: $messaggio ");

            // request otp
            $otpResponse = [
                'status' => 'error',
                'mss' => $e->getMessage()
            ];

            DB::rollBack();
        }

        return response()->json($otpResponse);
    }


    public function createCol($table, $col)
    {
        if (!Schema::hasColumn($table, $col))
        {
            Schema::table($table, function ($t) use ($col) {
                $t->string($col)->nullable()->create();
            });
        }
    }

}
