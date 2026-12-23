<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Mail\NotifyMail;
use App\Models\Agent;
use App\Models\Banner;
use App\Models\Page;
use App\Repository\ContactUsRepositoryInterface;
//use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Schema;
use Mail;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\App;
use Validator;

class ContactUsController extends Controller
{
    private $contactRepository;
    private $routeName;
    function __construct(ContactUsRepositoryInterface $contactRepository)
    {
        $this->routeName = "contact-us";
        $this->contactRepository = $contactRepository;
    }

    public function index($lang)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_CONTACT_US, getCurrentLangId());
        if(!$page)
            return redirect()->route('frontend.notFound');

        if(!empty($lang) )
        {
            $lang = '/' . $lang;
        }
        $function ='contact-us';

        return view('frontend.home.contact-us', [
            'page' => $page,
            'lang' => $lang,
            'function' => $function,
        ]);
    }

    public function addContactUs(Request $request){
        try {
            if (!$request->filled('title') && $request->filled('contact_time')) {
                $request->merge(['title' => $request->input('contact_time')]);
            }

            request()->validate([
                'title' => 'required',
                'full_name' => 'required',
                'phone' => 'required|numeric',
                'email' => 'required|email',
                'g-recaptcha-response' => ['required', new \App\Rules\ValidRecaptcha],
            ],[
                'title.required' => 'Title field is required.',
                'full_name.required' => 'Name field is required.',
                'phone.required' => 'Phone field is required.',
                'phone.numeric' => 'Invalid phone number.',
                'email.required' => 'Email field is required.',
                'email.email' => 'The email address is not valid.',
                'g-recaptcha-response.required' => 'The answer you entered for the CAPTCHA was not correct.',
            ]);
            $data = $request->all();

            $this->createCol('contact', 'title');

            foreach ($data as $k => $val){
                if (!is_null($val)) { // Kiểm tra nếu không phải null
                    $data[$k] = trim(strip_tags($val));
                }
            }

            $this->contactRepository->create($data);

            if(!empty($data['email']))
                $mails[]= $data['email'];

            Mail::to($mails)->send(new NotifyMail($data));
        }catch (\Exception $exception){
            return response([
                'status' => 'error',
                'message' => $exception->getMessage()
            ]);
        }

        return response([
            'status' => 'success',
        ]);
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
