<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Models\Language;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use App\Repository\TagRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class TagController extends Controller
{

    private $tagRepository;
    private $langIdDefault;
    private $lang;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(TagRepositoryInterface $tagRepository)
    {
        $this->middleware('permission:tag-list|tag-create|tag-edit|tag-delete', ['only' => ['index','show']]);
        $this->middleware('permission:tag-create', ['only' => ['create','store']]);
        $this->middleware('permission:tag-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:tag-publisher', ['only' => ['destroy']]);
        $this->tagRepository = $tagRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;
        View::share('routePage', 'tag');
        View::share('titlePrefix', 'Thẻ');
        View::share('descriptionPage', 'Thẻ');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();

        $title= "Quản lý";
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
                    "label" => "Loại",
                    "data" => "type",
                    "name" => "type",
                ],
                [
                    "label"      => "Trạng thái",
                    "data"       => "status",
                    "name"       => "status",
                    "renderHtml" => $user->can('tag-publisher') ?  'switch' : 'badge',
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
            'url' => route('admin.tag.show', ['index'])
        ];

        $configJson = json_encode($config, true);
        return view('backend.partials.page.index',compact('title','configJson','config'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $action = 'store';
        $language = DB::table('language')->get(['code','name'])->toArray();
        $title= "Thêm mới";
        $cate = [];
        $tags = Tag::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->with('detail', function($query) {
                $query->where('language_id', $this->langIdDefault);
            })->get();

        if(!$tags->isEmpty()) {
            foreach($tags as $c) {
                $cate[$c->id] = $c->detail->first()->name;
            }
        }

        return view('backend.partials.page.create_edit', compact('title','action','cate', 'language'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate([
            'type'         => 'required',
            'name_lang_vi' => 'required',

        ]);
        DB::beginTransaction();

        try {

            $data = $request->all();

            $data['name_lang_en'] = $data['name_lang_en'] ?? $data['name_lang_vi']. ' - English';
            $data['alias_lang_en'] = $data['alias_lang_en'] ?? formatUrl($data['name_lang_en']);
            $data['alias_lang_vi'] = $data['alias_lang_vi'] ?? formatUrl($data['name_lang_vi']);

            $user = Auth::user();
            if(!$user->can('tag-publisher'))
                $data['status'] = 0;

//            dd($data);
            $tag = $this->tagRepository->create($data);

            $dataDetail = getDetail($data);

            if($dataDetail){
                foreach ($dataDetail as $k => $detail){
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;
                    $tag->detail()->create($detail);
                }
            }

            DB::commit();

        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.tag.create')
                ->with('error', $messaggio)->withInput();
        }

        return redirect()->route('admin.tag.index')
                         ->with('success','Tag created successfully.');
    }

    /**
     * Display the specified resource.
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {

        if ($request->ajax()) {

            $pageSize = ($request->length) ? $request->length : config('global.length');
            $start = ($request->start) ? $request->start : 0;
            $data = $this->tagRepository->paginate($start, $pageSize);
            $count_total = $this->tagRepository->count([], []);
            $query = Tag::query();
            $this->_filter('', $request['search']['value'], $query);
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    $this->_filter('', $request['search']['value'], $query);
                })
                 ->addColumn('token', function($row){
                     return csrf_token();
                 })->addColumn('status', function ($row) {

                    $user = Auth::user();
                    if(!$user->can('tag-publisher')){
                        if($row->status == 0 ){
                            $temps[] = [
                                'data' => 'Off',
                                'class' =>  'bg-secondary',
                            ];
                        }else{
                            $temps[] = [
                                'data' => 'On',
                                'class' =>  'bg-success' ,
                            ];
                        }

                        return $temps;
                    }
                    return $row->status;
                })->addColumn('name', function ($row) {

                    $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();

                    return $temps ? $temps->name : '';
                 })->addColumn('type', function ($row) {

                    $temp = config('global.type_tag');

                    return isset($temp[$row->type]) ? $temp[$row->type] : '--';
                 })->addColumn('action', function($row){
                     $btn = '<a href="'.route('admin.tag.show',$row->id).'" class="btn btn-primary btn-sm">View</a> ';
                     $user = Auth::user();
                     if($user->can('tag-create'))
                        $btn .= '<a href="'.route('admin.tag.edit',$row->id).'" class="btn btn-info btn-sm">Edit</a>';

                     return $btn;
                 })->with([
                    "recordsTotal"    => $count_total,
                    "recordsFiltered" => $countFilter,
                ])
                 ->rawColumns(['action'])
                 ->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.tag.index')->with('error', 'Tag không tồn tại');
        }

        $tag = $this->tagRepository->findById($id);
        $tag->detail;

        if(!$tag)
            return redirect()->route('admin.tag.index')
                             ->with('error','Tag không tồn tại');

        return view('backend.partials.page.show',compact('tag'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Tag  $tag
     * @return \Illuminate\Http\Response
     */
    public function edit(Tag $tag)
    {
        $action = 'update';
        $language = DB::table('language')->get(['code','name'])->toArray();
        $title= "Cập nhật";

        $item = $tag;
        $itemDetail = [];
        foreach ($tag->detail->toArray() as $detail) {
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }

        $cate = [];
        $tags = Tag::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('id', '<>', $tag->id)
            ->with('detail', function($query) {
                $query->where('language_id', $this->langIdDefault);
            })->get();

        if(!$tags->isEmpty()) {
            foreach($tags as $c) {
                $cate[$c->id] = $c->detail->first()->name;
            }
        }

        return view('backend.partials.page.create_edit',compact('title','action','item', 'itemDetail', 'cate','language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Tag  $tag
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Tag $tag)
    {
        request()->validate([
            'type'         => 'required',
            'name_lang_vi' => 'required',

        ]);

        $data = $request->all();
        $data['name_lang_en'] = $data['name_lang_en'] ?? $data['name_lang_vi']. ' - English';
        $data['alias_lang_en'] = $data['alias_lang_en'] ?? formatUrl($data['name_lang_en']);
        $data['alias_lang_vi'] = $data['alias_lang_vi'] ?? formatUrl($data['name_lang_vi']);

        $user = Auth::user();
        if(!$user->can('tag-publisher'))
            unset($data['status']);


        $this->tagRepository->update($tag->id, $data);

        $dataDetail = getDetail($data);

        if($dataDetail){
            foreach ($dataDetail as $k => $detail){
                $language = DB::table('language')->where('code', '=', $k)->first();
                $tag->detail()->where('language_id','=', $language->id)->update($detail);
            }
        }

        return redirect()->route('admin.tag.index')
                         ->with('success','Tag updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        //User::find($id)->delete();
        $input = $request->all();

        $cate = $this->tagRepository->findById($input['id']);
        if($cate){
            if($cate->{$input['name']} == StatusEnum::ACTIVATED()->value || $cate->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $cate->{$input['name']};
            $cate->update($input);
        }

        return true;
    }


    public function _filter($searchBy, $value, &$query)
    {
        $value = trim(addslashes($value));

        if (!empty($value)) {
            $this->_filterColumn('name', $value, $query);
        }
    }


    function _filterColumn($column, $keyword, &$query)
    {

        if ($column == 'name') {
            $query->orWhereIn('id', function($query) use($keyword)
            {
                $query->select(DB::raw('tag_id'))
                    ->from('tags_detail')
                    ->whereRaw("`language_id` = ".  (int)$this->langIdDefault)
                    ->whereRaw("`name` like '%".$keyword."%'");
            });
        }
    }
}
