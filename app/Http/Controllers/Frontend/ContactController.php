<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Mail\NotifyMail;
use App\Models\Agent;
use App\Models\Banner;
use App\Models\Page;
use App\Repository\ContactRepositoryInterface;
//use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Schema;
use Mail;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\App;
use Validator;

class ContactController extends Controller
{
    private $contactRepository;
    private $routeName;
    function __construct(ContactRepositoryInterface $contactRepository)
    {
        $this->routeName = "contact-us";
        $this->contactRepository = $contactRepository;
    }

    public function index(Request $request)
    {
        if (!Schema::hasColumn('agents', 'sort'))
        {
            Schema::table('agents', function ($table) {
                $table->integer('sort')->nullable()->create();
            });
        }

        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_CONTACT, getCurrentLangId());
        if(!$page)
            return redirect()->route('frontend.notFound');

        $now = date('Y-m-d H:i:s');
        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_CONTACT)
            ->where('date_from', '<', $now)
            ->where('date_to', '>', $now)
            ->orderBy('sort', 'asc')
            ->with('detail', function ($query) {
                $query->where('language_id', getCurrentLangId());
            })->get()->toArray();

        $listBanner = [];
        if ($banner) {
            $listBanner = [
                'image' => [
                    'src' => $banner[0]['detail'][0]['image2'],
                    'src-mobile' => $banner[0]['detail'][0]['image_mobile'],
                    'image-bg' => $banner[0]['detail'][0]['image'],
                    'alt' => $page->name ??'', //option
                    'class' => 'img-banner' //option
                ],
                'page_class' => 'child banner-thanh-tuu',
                'breadcrumb' => [
                    [
                        'title' => 'Về trang chủ',//require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => $page->name ?? '',//require
                        'name-route' => 'frontend.about', //require
                        'params' => [
                            'about' => Lang::get('routes.about')
                        ],
                        'disable' => true //require
                    ]
                ],
                'breadcrumbShowMobile' => true, //require
                'content' => [
                    'title-2' => $banner[0]['detail'][0]['title'],
                    'desc' => $banner[0]['detail'][0]['note'],
                ],
                'h1' => true
            ];

        }
        $agentList = [];
        $lang = getCurrentLangId();
        $agents = Agent::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->with('detail', function($query) use($lang) {
                $query->where('language_id', $lang);
            })->get();

        if(!$agents->isEmpty()) {
            foreach($agents as $c) {
                $temp = [
                    'id' => $c->id,
                    'lat' => $c->lat,
                    'lng' => $c->lng,
                    'image' => $c->detail->first()->image,
                    'name' => $c->detail->first()->name,
                    'address' => $c->detail->first()->address,
                    'phone' => $c->phone,
                ];
                array_push($agentList, $temp);
            }
        }

        return view('frontend.contact.contact', [
            'page' => $page,
            'banner' => $listBanner,
            'province' => getProvince(getCurrentLangId()),
            'agentList' => $agentList
        ]);
    }

    public function addContact(Request $request){

        try {
            request()->validate([
                'full_name' => 'required',
                'phone' => 'required|numeric',
                'address' => 'required',
                'agree_noidung1' => 'required',
                'agree_noidung2' => 'required',
                'g-recaptcha-response' => ['required', new \App\Rules\ValidRecaptcha],
            ],[
                'full_name.required' => 'Vui lòng nhập họ tên!',
                'phone.required' => 'Vui lòng nhập số điện thoại!',
                'address.required' => 'Vui lòng nhập địa chỉ!',
                'g-recaptcha-response.required' => 'Vui lòng chọn Captcha!',
                'agree_noidung1.required' => 'Vui lòng tích chọn!',
                'agree_noidung2.required' => 'Vui lòng tích chọn đồng ý tư vấn!',
            ]);

            $data = $request->all();

            $this->createCol('contact', 'current_url');

            $this->createCol('contact', 'agree_noidung1');
            $this->createCol('contact', 'agree_noidung2');

            foreach ($data as $k => $val){
                $data[$k] = trim(strip_tags($val));
            }


            $this->contactRepository->create($data);


            if (isset($data['dang_la'])){
                $mails[]= env('EMAIL_CONTACT_INFO', 'info@daiichilife.com.vn');
            }
            else{
                $mails[]= env('EMAIL_CONTACT_SUPPORT', 'hotro@daiichilife.com.vn');
            }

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
