<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Setting;
use App\Repository\SettingRepositoryInterface;
use App\Enums\EnumCommon;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class SettingController extends Controller
{

    private $settingRepository;
    private $langIdDefault;
    private $lang;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(SettingRepositoryInterface $settingRepository)
    {
        $this->middleware('permission:setting-list|setting-create|setting-edit|setting-delete', [
            'only' => [
                'index',
                'show',
                'global',
            ],
        ]);
        $this->middleware('permission:setting-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:setting-edit', ['only' => ['edit', 'update', 'destroy']]);
        $this->middleware('permission:search-recommend-edit', ['only' => ['recommend']]);

        //        $this->middleware('permission:setting-delete', ['only' => ['destroy']]);
        $this->settingRepository = $settingRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;
        View::share('routePage', 'setting');
        View::share('titlePrefix', 'Cài đặt');
        View::share('descriptionPage', 'Cài đặt');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $config = [
            'config' => [
                [
                    "label" => "ID",
                    "data" => "id",
                    "name" => "id",
                ],
                [
                    "label" => "Tên",
                    "data" => "name",
                    "name" => "name",
                ],
                [
                    "label" => "Hành động",
                    "data" => "action",
                    "name" => "action",
                    "orderable" => false,
                    "searchable" => false,
                ],
            ],

            'order' => [0, 'desc'],
            'url' => route('admin.setting.show', ['index']),
        ];
        $title = "Quản lý";
        $configJson = json_encode($config, true);

        return view('backend.partials.page.index', compact('title', 'configJson', 'config'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $action = 'store';
        $title = "Thêm mới";
        $language = DB::table('language')->get(['code', 'name'])->toArray();
        $typeSetting = config('global.type_setting');

        return view('backend.partials.page.create_edit', compact('typeSetting', 'language', 'title', 'action'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate([
            'name' => 'required',
            'type' => 'required',
            '*' => new \App\Rules\ValidationSettingRequest,
        ]);

        DB::beginTransaction();

        try {

            $data = $request->all();

            if ($data['setting-' . $data['type'] . '_lang_vi'] === null)
                $data['setting-' . $data['type'] . '_lang_vi'] = 'Test';

            if ($data['setting-' . $data['type'] . '_lang_en'] === null)
                $data['setting-' . $data['type'] . '_lang_en'] = $data['setting-' . $data['type'] . '_lang_vi'] . '-en';

            if ($data['type'] == EnumCommon::SETTING_VIDEO) {
                $data['setting-5_lang_vi'] = json_encode([
                    "urlVideo" => $data["setting-5-link_lang_vi"],
                    "thumb" => $data["setting-5-thumb_lang_vi"],
                    "note" => $data["setting-5-note_lang_vi"]
                ], true);
                $data['setting-5_lang_en'] = json_encode([
                    "urlVideo" => $data["setting-5-link_lang_en"],
                    "thumb" => $data["setting-5-thumb_lang_en"],
                    "note" => $data["setting-5-note_lang_en"]
                ], true);
            }

            $setting = $this->settingRepository->create($data);
            $value = '';
            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    if ($k == 'vi')
                        $value = $detail['setting-' . $data['type']];
                    if (empty($detail['setting-' . $data['type']]))
                        $detail['setting-' . $data['type']] = $value;

                    $tmp = ['name' => $value, 'language_id' => $language->id];

                    $setting->detail()->create($tmp);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | " . $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.setting.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.setting.index')->with('success', 'setting created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        if ($request->ajax()) {

            $pageSize = ($request->length) ? $request->length : config('global.length');
            $start = ($request->start) ? $request->start : 0;
            $data = $this->settingRepository->paginate($start, $pageSize);
            $count_total = $this->settingRepository->count([], []);
            $query = Setting::query();
            $this->_filter('', $request['search']['value'], $query);
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()->addColumn('token', function ($row) {
                return csrf_token();
            })->filter(function ($query) use ($request) {
                $this->_filter('', $request['search']['value'], $query);
            })->addColumn('token', function ($row) {
                return csrf_token();
            })->addColumn('action', function ($row) {
                $btn = '<a href="' . route('admin.setting.show', $row->id)
                    . '" class="btn btn-primary btn-sm">View</a> ';
                $user = Auth::user();
                if ($user->can('setting-create')) {
                    $btn .= '<a href="' . route('admin.setting.edit', $row->id)
                        . '" class="btn btn-info btn-sm">Edit</a>';
                }

                return $btn;
            })->with([
                "recordsTotal" => $count_total,
                "recordsFiltered" => $countFilter,
            ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.setting.index')->with('error', 'setting không tồn tại');
        }

        $setting = $this->settingRepository->findById($id);
        $setting->detail->toArray();
        if (!$setting) {
            return redirect()->route('admin.setting.index')->with('error', 'setting không tồn tại');
        }

        return view('backend.partials.page.show', compact('setting'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\setting $setting
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(setting $setting)
    {
        $action = 'update';
        $title = "Cập nhật";
        $item = $setting;
        $typeSetting = config('global.type_setting');
        $language = DB::table('language')->get(['code', 'name'])->toArray();
        $itemDetail = [];
        foreach ($setting->detail->toArray() as $detail) {
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }

        return view('backend.partials.page.create_edit', compact('typeSetting', 'title', 'action', 'item', 'itemDetail', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\setting $setting
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, setting $setting)
    {
        request()->validate([
            'name' => 'required',
            'type' => 'required',
            '*' => new \App\Rules\ValidationSettingRequest,
        ]);

        $data = $request->all();

        if ($data['type'] == EnumCommon::SETTING_VIDEO) {
            $data['setting-5_lang_vi'] = json_encode([
                "urlVideo" => $data["setting-5-link_lang_vi"],
                "thumb" => $data["setting-5-thumb_lang_vi"],
                "note" => $data["setting-5-note_lang_vi"]
            ], true);
            $data['setting-5_lang_en'] = json_encode([
                "urlVideo" => $data["setting-5-link_lang_en"],
                "thumb" => $data["setting-5-thumb_lang_en"],
                "note" => $data["setting-5-note_lang_en"]
            ], true);
        }

        $this->settingRepository->update($setting->id, $data);

        $dataDetail = getDetail($data);
        if ($dataDetail) {
            forgetCached($data['name']);
            foreach ($dataDetail as $k => $detail) {
                $tmp = ['name' => $detail['setting-' . $data['type']]];
                $language = DB::table('language')->where('code', '=', $k)->first();
                $setting->detail()->where('language_id', '=', $language->id)->update($tmp);
            }
        }

        return redirect()->route('admin.setting.index')->with('success', 'setting updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        //User::find($id)->delete();
        $input = $request->all();

        $setting = $this->settingRepository->findById($input['id']);
        if ($setting) {
            if ($setting->{$input['name']} == StatusEnum::ACTIVATED()->value || $setting->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $setting->{$input['name']};
            $setting->update($input);
        }

        return true;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function globalAction(Request $request)
    {
        $title = "Chỉnh sửa toàn cục";
        $formLayout = 'global';
        $btnBack = false;
        $action = 'global';
        $setting = [
            [
                'type' => 'switch',
                'label' => 'Menu Chương trình Thực tập sinh',
                'name' => 'global_vieclam_ldp',
                'id_type' => EnumCommon::SETTING_SWITCH,
            ],
            [
                'type' => 'input_image',
                'label' => 'Logo Header (*)',
                'name' => 'menu_logo',
                'required' => true,
                'id_type' => EnumCommon::SETTING_IMG,
            ],
            [
                'type' => 'input_image',
                'label' => 'Logo Sub Header',
                'name' => 'menu_sub_logo',
                'id_type' => EnumCommon::SETTING_IMG,
            ],
            [
                'type' => 'input_image',
                'label' => 'Logo Footer (*)',
                'name' => 'footer_logo',
                'required' => true,
                'id_type' => EnumCommon::SETTING_IMG,
            ],
            [
                'type' => 'input',
                'label' => 'Phone A (*)',
                'name' => 'global_phone',
                'required' => true,
                'id_type' => EnumCommon::SETTING_TEXT,
            ],
            [
                'type' => 'input',
                'label' => 'Phone B (*)',
                'name' => 'global_phone_b',
                'required' => true,
                'id_type' => EnumCommon::SETTING_TEXT,
            ],
            [
                'type' => 'input',
                'label' => 'Email (*)',
                'name' => 'global_email',
                'required' => true,
                'id_type' => EnumCommon::SETTING_TEXT,
            ],
            [
                'type' => 'textarea',
                'label' => 'Địa chỉ (*)',
                'name' => 'global_address',
                'required' => true,
                'id_type' => EnumCommon::SETTING_TEXTAREA,
            ],
            [
                'type' => 'textarea',
                'label' => 'Bản quyền (*)',
                'name' => 'global_copyright',
                'required' => true,
                'id_type' => EnumCommon::SETTING_TEXTAREA,
            ],
            [
                'type' => 'textarea',
                'label' => 'Global Css Chat box',
                'name' => 'global_css',
                'id_type' => EnumCommon::SETTING_TEXTAREA,
            ],
            [
                'type' => 'textarea',
                'label' => 'Global Script Chat box Header',
                'name' => 'global_script_head',
                'id_type' => EnumCommon::SETTING_TEXTAREA,
            ],
            [
                'type' => 'textarea',
                'label' => 'Global Script Chat box Body',
                'name' => 'global_script_body',
                'id_type' => EnumCommon::SETTING_TEXTAREA,
            ],
            [
                'type' => 'switch',
                'label' => 'Robots Index',
                'name' => 'global_robot',
                'id_type' => EnumCommon::SETTING_SWITCH,
            ],
            //            [
            //                'type' => 'textarea',
            //                'label' => 'Global Keyword',
            //                'name' => 'global_keywork',
            //                'id_type' => EnumCommon::SETTING_EDITOR,
            //                'class' => 'editor',
            //            ],
        ];

        $temp = [];
        foreach ($setting as $key => $val) {
            forgetCached($val['name']);
            $tmp = Setting::where('name', $val['name'])->first();
            $temp[$val['name']]['type'] = $val['id_type'];
            if ($tmp) {
                foreach ($tmp->detail->toArray() as $detail) {
                    $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail['name'];
                }
                $setting[$key]['value'] = $itemDetail;
                $tmp = $tmp->toArray();
                $setting[$key]['id'] = $tmp['id'];
                $temp[$val['name']]['id'] = $tmp['id'];
            }
            //$validate['validate'][$val['name'].'_lang_vi'] = 'required';
            //$validate['text'][$val['name'].'_lang_vi.required'] = $val['label'] . ' Is Required, Thank You.';
        }

        if ($request->isMethod('post')) {

            request()->validate([
                '*' => new \App\Rules\ValidationSettingRequest,
            ]);
            //request()->validate( $validate['validate'],$validate['text']);
            $data = $request->all();
            $dataDetail = getDetailSettings($data);

            foreach ($dataDetail as $key => $val) {
                if (isset($temp[$key]['id'])) {
                    $setting = Setting::find($temp[$key]['id']);
                    foreach ($val as $k => $detail) {
                        $language = DB::table('language')->where('code', '=', $k)->first();
                        $tmp = ['name' => trim($detail)];
                        $setting->detail()->where('language_id', '=', $language->id)->update($tmp);
                    }
                } else {

                    $create = [
                        'name' => $key,
                        'type' => $temp[$key]['type'],
                        'created_by' => Auth::id(),
                    ];

                    $setting = $this->settingRepository->create($create);
                    foreach ($val as $k => $detail) {
                        $language = DB::table('language')->where('code', '=', $k)->first();
                        $tmp = ['name' => $detail, 'language_id' => $language->id];
                        $setting->detail()->create($tmp);
                    }
                }
            }
            return redirect()->route('admin.setting.' . $action)
                ->with('success', $title . ' Setting updated successfully');
        }
        $language = DB::table('language')->get(['code', 'name'])->toArray();
        return view('backend.partials.page.create_edit', compact('language', 'setting', 'btnBack', 'formLayout', 'title', 'action'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function searchAction(Request $request)
    {
        $title = "Edit từ khóa quan tâm";
        $formLayout = 'global';
        $btnBack = false;
        $action = 'search';
        $setting = [
            [
                'type' => 'textarea',
                'label' => 'Search Recommend',
                'name' => 'search_recommend',
                'id_type' => EnumCommon::SETTING_TEXTAREA,
            ],
        ];

        $temp = $validate = [];
        foreach ($setting as $key => $val) {
            $tmp = Setting::where('name', $val['name'])->first();
            $temp[$val['name']]['type'] = $val['id_type'];
            if ($tmp) {
                foreach ($tmp->detail->toArray() as $detail) {
                    $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail['name'];
                }
                $setting[$key]['value'] = $itemDetail;
                $tmp = $tmp->toArray();
                $setting[$key]['id'] = $tmp['id'];
                $temp[$val['name']]['id'] = $tmp['id'];
            }
            $validate['validate'][$val['name'] . '_lang_vi'] = 'required';
            $validate['text'][$val['name'] . '_lang_vi.required'] = $val['label'] . ' Is Required, Thank You.';
        }

        if ($request->isMethod('post')) {

            request()->validate($validate['validate'], $validate['text']);
            request()->validate([
                '*' => new \App\Rules\ValidationRequest,
            ]);
            $data = $request->all();
            $dataDetail = getDetailSettings($data);

            foreach ($dataDetail as $key => $val) {
                if (isset($temp[$key]['id'])) {
                    $setting = Setting::find($temp[$key]['id']);
                    foreach ($val as $k => $detail) {
                        $language = DB::table('language')->where('code', '=', $k)->first();
                        $tmp = ['name' => $detail];
                        $setting->detail()->where('language_id', '=', $language->id)->update($tmp);
                    }
                } else {

                    $create = [
                        'name' => $key,
                        'type' => $temp[$key]['type'],
                        'created_by' => Auth::id(),
                    ];

                    $setting = $this->settingRepository->create($create);
                    foreach ($val as $k => $detail) {
                        $language = DB::table('language')->where('code', '=', $k)->first();
                        $tmp = ['name' => $detail, 'language_id' => $language->id];
                        $setting->detail()->create($tmp);
                    }
                }
            }
            forgetCached('search_recommend');
            return redirect()->route('admin.setting.' . $action)
                ->with('success', $title . ' Setting updated successfully');
        }
        $language = DB::table('language')->get(['code', 'name'])->toArray();
        return view('backend.partials.page.create_edit', compact('language', 'setting', 'btnBack', 'formLayout', 'title', 'action'));
    }

    public function _filter($searchBy, $value, &$query)
    {
        $value = trim(addslashes($value));

        if (!empty($value)) {

            $this->_filterColumn('name', $value, $query);
            $this->_filterColumn('id', $value, $query);
        }
    }

    function _filterColumn($column, $keyword, &$query)
    {

        if ($column == 'name') {
            $query->orWhereRaw("`name` like '%" . $keyword . "%'");
        }

        if ($column == 'id') {
            $query->orWhere('id', $keyword);
        }
    }
}
