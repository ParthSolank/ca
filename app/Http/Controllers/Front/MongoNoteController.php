<?php 
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\MongoNote;
use Illuminate\Http\Request;
use Validator;

class MongoNoteController extends Controller {
	
	public function index()
    {
		$notes = MongoNote::orderBy('created_at', 'desc')->get();
		
		return response()->json([
            'data'  => $notes,
			'message'	=> 'Successfully get data.'
        ], 200);
	}
	
	public function store(Request $request)
    {
		$validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);
		
		if ($validator->fails()) {
            return response()->json([
				"error" => "invalid_input",
				"message" => "Please enter fields."
			], 422);
        }
		
		$note = MongoNote::create($request->only('title', 'body'));
		
		return response()->json([
            'data'  => $note,
			'message'	=> 'Successfully added.'
        ], 200);
	}
	
	public function show($id)
    {
		$note = MongoNote::find($id);
		
		if($note){
			return response()->json([
				'data'  => $note,
				'message'	=> 'Successfully get data.'
			], 200);
		}
		
		return response()->json([
			"error" => "invalid_data",
			"message" => "Not Found."
		], 404);
	}
	
	public function update(Request $request, $id)
    {
		$validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'body' => 'sometimes|required|string',
        ]);
		
		if ($validator->fails()) {
            return response()->json([
				"error" => "invalid_input",
				"message" => "Please enter fields."
			], 422);
        }
		
		$note = MongoNote::find($id);
		
		if(!$note){
			return response()->json([
				"error" => "invalid_data",
				"message" => "Not Found."
			], 404);
		}
		
		$note->fill($request->only('title', 'body'))->save();
		
		return response()->json([
            'data'  => $note,
			'message'	=> 'Successfully updated.'
        ], 200);
	}
	
	public function destroy($id)
    {
		$note = MongoNote::find($id);
		
		if(!$note){
			return response()->json([
				"error" => "invalid_data",
				"message" => "Not Found."
			], 404);
		}
		
		$note->delete();
		
		return response()->json([
			'message'	=> 'Successfully deleted.'
        ], 200);
	}
}
