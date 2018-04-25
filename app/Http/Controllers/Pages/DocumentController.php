<?php 
namespace App\Http\Controllers\Pages;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\User;
use App\Document;
use DataTables;
use Validator;
use Carbon\Carbon;
use Gate;

class DocumentController extends Controller {
	
	public function __construct() {
        $this->middleware('auth');
		$this->middleware('admin');
    }
	
    public function index()
	{
        return view('pages.document.index');
    }
	
	public function getData()
	{
		$user_id = Auth::user()->id;
		$query = Document::with(array(
			'user' => function($q){
				$q->select('id', 'name');
			},
		))
		->whereHas('user', function($q) use ($user_id){
			$q->where('parent_user', $user_id);
		})
		->orderByRaw("FIELD(status , 'unread', 'read') ASC")
		->orderBy('updated_at', 'DESC');

		return DataTables::eloquent($query)
		->addIndexColumn()
		->editColumn('status', function($document){
			if($document->status == 'unread'){
				return '<span class="text-bold" style="color: red;">Need to check</span>';
			}
			return '<span class="text-bold text-success">Reviewed</span>';
		})
		->addColumn('action', function($document){
			$buttons = '<a href="'.route('document.show', $document->id).'" class="btn btn-xs btn-success"><i class="glyphicon glyphicon-eye-open"></i> Show</a>';
			return $buttons;
		})
        ->rawColumns(['action', 'status'])
		->toJson();
    }
	
	public function show(Document $document)
	{
		$doc_user = User::find($document->user_id)->parent_user;
		if (Gate::denies('document-access', $doc_user)) {
			abort(404);
		}
		
		$document->status = 'read';
		$document->timestamps = false;
		$document->save();
		
        return view('pages.document.show', compact('document'));
    }
}