<?php

namespace App\Http\Controllers;

use App\Models\IvrFiles;
use Auth;
use DB;
use Exception;
use Illuminate\Http\Request;
use Validator;
use Yajra\DataTables\DataTables;
//use Yajra\Datatables\Facades\Datatables;

class IvrFilesController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');

        $this->middleware('acl:manage_ivrfiles');
        $this->middleware('acl:view_ivrfiles_list')->only('index');
        $this->middleware('acl:add_ivrfile')->only('create', 'store');
        $this->middleware('acl:edit_ivrfile')->only('edit', 'update');
        $this->middleware('acl:delete_ivrfile')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_title = 'IVR Files';
        return view('ivrfiles.index', compact('page_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $page_title = "Add New IVR File";
        $clients = \App\Modules\CallCenter\Models\Client::all();
        return view('ivrfiles.create', compact('page_title', 'clients'));
    }

    public function get_campaign(Request $request)
    {
        $client_id = $request->input('client_id');
        /*	$ivrFiles =  IvrFiles::with(['Client' => function ($query) {
                            $query->where("Id", $client_id);
                            }])->get();
                            */
        $campaign =  \App\Modules\CallCenter\Models\Campaign::where("client_id", $client_id)->get();
        return $campaign;
        //return response()->json($ivrFiles);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = $this->validator($request->all());
        if ($validator->fails()) {
            flash(__('messages.IVRFILE_CREATION_FAILED'), "danger", "error");
            return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {

            $ivr_builder_files_path = env('IVR_BUILDER_FILES_PATH');

            $record = [];
            $record['file_detail'] = $request->input('file_detail');
            $record['language'] = $request->input('language');
            $record['client_id'] = $request->input('client_id');
            $record['campaign'] = $request->input('campaign');

            #### getting client and preparing file path and other related variables.

            $client_name = \App\Modules\CallCenter\Models\Client::find($record['client_id'])->client_name;
            $campaign = $record['campaign'];

            $file = $request->file('ivr_file');
            $org_file_name = $file->getClientOriginalName();
            $new_file_name = preg_replace('/(\s)|(_)+/', '-', $org_file_name);
            $new_file_name = preg_replace('/(-)+/', '-', $new_file_name);

            $destinationPath = strtolower($client_name) . "/" . strtolower($campaign) . "/" . strtolower($record['language']);
            $file_with_lang_path = strtolower($client_name) . "/" . strtolower($campaign) . '/${MyLangSelection}';


            if (file_exists($destinationPath . "/" . $new_file_name)) {
                flash(__('messages.IVRFILE_FILE_DUPLICATE'), "danger", "error");
                return back();
            }

            if ($file->move($ivr_builder_files_path . $destinationPath, $new_file_name)) {

            } else {
                flash(__('messages.IVRFILE_FILE_UPLOAD_FAILED'), "danger", "error");
                return back();
            }

            $record['file_name'] = $new_file_name;
            $record['file_path'] = $ivr_builder_files_path . $destinationPath . "/" . $new_file_name;
            $record['file_with_lang_path'] = $ivr_builder_files_path . $file_with_lang_path . $new_file_name;
            $record['file_type'] = $file->getClientOriginalExtension();;
            $record['created_by'] = Auth::user()->first_name . " " . Auth::user()->last_name;
            $record['created_at'] = date('U');


            IvrFiles::create($record);
            DB::commit();
            flash(__('messages.IVRFILE_CREATION_SUCCESS'), "success", "success");
            return redirect(route('ivrfiles.index'));

        } catch (Exception $e) {
            DB::rollback();
            flash(__('messages.IVRFILE_CREATION_FAILED'), "danger", "error");
            return back();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(IvrFiles $ivrfile)
    {
        $page_title = 'Edit IVR File';
        return view('ivrfiles.edit', compact('ivrfile', 'page_title'));
    }

    protected function validator(array $data, $id = 0)
    {
        if ($id > 0) {
            $rules = [
                'file_detail' => 'required|max:255'
//                'ivr_file' => 'mimes:wav,gsm'
            ];
        } else {
            $rules = [
                'file_detail' => 'required|max:255',
                'ivr_file' => 'required',
                //'ivr_file' => 'required|mimes:wav,gsm',
                'language' => 'required',
                'client_id' => 'required',
                'campaign' => 'required',

            ];
        }

        $v = Validator::make($data, $rules);

        return $v;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, IvrFiles $ivrfile)
    {
        $validator = $this->validator($request->all(), $ivrfile->id);
        if ($validator->fails()) {
            flash("IVR File Update Failed.", "danger", "error");
            return back()->withErrors($validator)->withInput();
        }

        $ivr_builder_files_path = env('IVR_BUILDER_FILES_PATH');

        $file_uploaded = 0;

        $destinationPath = '';
        if ($request->hasFile('ivr_file')) {

            $file = $request->file('ivr_file');
            $org_file_name = $file->getClientOriginalName();
            $new_file_name = preg_replace('/(\s)|(_)+/', '-', $org_file_name);
            $new_file_name = preg_replace('/(-)+/', '-', $new_file_name);
            $destinationPath = strtolower($ivrfile->client->client_name) . "/" . strtolower($ivrfile->campaign) . "/" . strtolower($ivrfile->language);
            $file_with_lang_path = strtolower($ivrfile->client->client_name) . "/" . strtolower($ivrfile->campaign) . '/${MyLangSelection}';

            if ($ivrfile->file_path <> '' && file_exists($ivrfile->file_path)) {
                $archive_name = "archive-" . $ivrfile->id . "-" . date('Y-m-d-H-i-s');
                $archive_name = str_replace($ivrfile->file_name, $archive_name . "-" . $ivrfile->file_name, $ivrfile->file_path);
                rename($ivrfile->file_path, $archive_name);
            }

            if ($file->move($ivr_builder_files_path . $destinationPath, $new_file_name)) {
                $file_uploaded = 1;
            } else {
                flash(__('messages.IVRFILE_FILE_UPLOAD_FAILED'), "success", "success");
                return back();
            }
        }

        DB::beginTransaction();
        try {
            if ($file_uploaded) {
                $ivrfile->file_name = $new_file_name;
                $ivrfile->file_path = $ivr_builder_files_path . $destinationPath . "/" . $new_file_name;
                $ivrfile->file_with_lang_path = $ivr_builder_files_path . $file_with_lang_path . $new_file_name;
            }

            $ivrfile->file_detail = $request->input('file_detail');
            $ivrfile->modified_at = date('U');

            $ivrfile->update();

            DB::commit();
            log_activity('IvrFile', $ivrfile->id, 'updated');
            flash(__('messages.IVRFILE_UPDATE_SUCCESS'), "success", "success");

            return redirect(route('ivrfiles.index'));
        } catch (Exception $e) {
            DB::rollback();
            flash(__('messages.IVRFILE_UPDATE_FAILED'), "success", "success");
            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(IvrFiles $ivrfile)
    {
        $ivrfile->file_path;
        if(file_exists($ivrfile->file_path))
        {
            unlink($ivrfile->file_path);
        }

        if( $ivrfile->delete() ) {
            flash(__('messages.IVRFILE_DELETED_SUCCESS'), "success", "success");
        } else {
            flash(__('messages.IVRFILE_DELETED_FAILED'), "success", "success");
        }

        log_activity('IVRFIle', $ivrfile->id, 'deleted', ['data' => $ivrfile]);

        return redirect(route('ivrfiles.index'));
    }

    public function ajaxIvrFilesData()
    {
        // return 1;
        $ivrfiles = IvrFiles::orderBy("created_at", "desc")->with('client')->get();

        return DataTables::of($ivrfiles)
            ->addColumn('actions', function ($ivrfile) {
                
                $actions = "<div class='btn-toolbar'>";
                if (Auth::user()->can('edit_ivrfile')) {
                    $actions .= '<a class="btn btn-info btn-sm action-btn" href="' . route("ivrfiles.edit", $ivrfile->id) . '" data-toggle="tooltip" title="Edit Role"><i class="fa fa-edit"></i></a>';
                }
                if (Auth::user()->can('delete_ivrfile')) {
                    $actions .= '<form method="post" action="' . route('ivrfiles.destroy', $ivrfile->id) . '" class="listing-form">
                                                ' . csrf_field() . '
                                                ' . method_field('delete') . '
                                                <button type="submit" class="btn btn-danger btn-sm action-btn" onclick="return confirm(\'' . __('messages.IVRFILE_DELETE_CONFIRM') . '\');" data-toggle="tooltip" title="Delete this IVR file"><i class="fa fa-trash"></i></button>
                                            </form>';
                }
                $actions .= '</div>';
                return $actions;
            })
            ->editColumn('created_at', function ($ivrfile) {
                return date('Y-m-d H:i:s', $ivrfile->created_at);
            })
            ->editColumn('client_name', function ($ivrfile) {
                return $ivrfile->client == "" ? "-": $ivrfile->client->client_name;
            })
            ->editColumn('modified_at', function ($ivrfile) {
                $modified_at = '-';
                if ($ivrfile->modified_at > 0) {
                    $modified_at = date('Y-m-d H:i:s', $ivrfile->modified_at);
                }
                return $modified_at;
            })
            ->rawColumns(['actions'])
            ->make(TRUE);
    }
}
