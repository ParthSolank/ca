<?php 
namespace App\Http\Controllers\Front;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Document;
use Validator;
use JWTAuth;
use Tymon\JWTAuthExceptions\JWTException;

class DocumentController extends Controller {
	
	public function __construct() {
		$this->middleware('jwt_auth');
    }
	
	public function data(Request $request)
    {
		$user = JWTAuth::parseToken()->authenticate();
		
		$page_size = $request->query('page_size');
		$sorted = json_decode($request->query('sorted'));
		$filtered = json_decode($request->query('filtered'));
		
		$query = Document::where('user_id', $user->id);
		
		if(!empty($filtered)){
			foreach($filtered as $filter){
				$query->where($filter->id, 'like', $filter->value . '%');
			}
		}
		
		if(!empty($sorted)){
			if($sorted[0]->desc){
				$query->orderBy($sorted[0]->id, 'desc');
			} else {
				$query->orderBy($sorted[0]->id, 'asc');
			}
		}
		
		$documents = $query->paginate($page_size);

		return response()->json([
            'data'  => $documents,
			'message'	=> 'Successfully get data.'
        ], 200);
	}
	
	public function featchData($id)
    {
		$user = JWTAuth::parseToken()->authenticate();
		$document = Document::where([
					['user_id', '=', $user->id],
					['id', '=', $id],
				])->first();
				
		if($document){
			return response()->json([
				'data'  => $document,
				'message'	=> 'Successfully get data.'
			], 200);
		}
		
		return response()->json([
			"error" => "invalid_data",
			"message" => "Not Found."
		], 422);
	}
	
	public function store(Request $request)
    {
		$user = JWTAuth::parseToken()->authenticate();
		
		$validator = Validator::make($request->all(), [
            'name' => 'required',
            'document_type' => 'required|in:Purchase Bill,Sales Bill,Expense Bill,Deposit Slip,Payment,Others',
        ]);
		
		if ($validator->fails()) {
            return response()->json([
				"error" => "invalid_input",
				"message" => "Please enter fields."
			], 422);
        }
		
		$document = Document::create([
			'user_id' => $user->id,
			'name' => $request->input('name'),
			'document_type' => $request->input('document_type'),
		]);
		
		return response()->json([
            'document'  => $document,
			'message'	=> 'Successfully added.'
        ], 200);
	}
	
	public function update(Request $request, Document $document)
    {
		$validator = Validator::make($request->all(), [
            'name' => 'required',
            'document_type' => 'required|in:Purchase Bill,Sales Bill,Expense Bill,Deposit Slip,Payment,Others',
        ]);
		
		if ($validator->fails()) {
            return response()->json([
				"error" => "invalid_input",
				"message" => "Please enter fields."
			], 422);
        }
		
		$data = $request->only('name', 'document_type');
		$document->fill($data)->save();
		
		return response()->json([
            'document'  => $document,
			'message'	=> 'Successfully added.'
        ], 200);
	}
}