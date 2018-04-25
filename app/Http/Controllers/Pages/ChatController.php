<?php 
namespace App\Http\Controllers\Pages;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\User;
use App\Document;
use App\Chat;
use Validator;
use Gate;

class ChatController extends Controller {
	
	public function __construct() {
        $this->middleware('auth');
		$this->middleware('admin');
    }
	
	public function store(Request $request, Document $document)
    {
		$validator = Validator::make($request->all(), [
            'message' => 'required',
        ]);
		
		if ($validator->fails()) {
            return response()->json(['errors' => $validator->messages()]);
        }
		
		$login_user = Auth::user();
		if($document) {
			Chat::create([
				'document_id' => $document->id,
				'user_id' => Auth::user()->id,
				'message' => $request->input('message'),
			]);
			return response()->json(['success' => true]);
		}
		
		return response()->json(['success' => false]);
	}
	
	public function getData(Document $document)
	{
		if($document) {
			$data = Chat::with(array(
				'user' => function($q){
					$q->select('id', 'name');
				},
			))->where('document_id', $document->id)->get();
			return response()->json(['success' => true, 'data' => $data]);
		}
		return response()->json(['success' => false]);
    }
}