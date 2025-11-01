<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\study_sets;
use Illuminate\Support\Facades\Session;
use App\Models\users;

class NewdecksController extends Controller
{
    public function getAllStudySet(){
        $study_sets = study_sets::all();
        return view('flashcard.newdeck', compact('study_sets'));
    }
    
        public function getStudySet($id){
        $study_sets = study_sets::select('image', 'title', 'description')
            ->where('set_id', $id)
            ->first();
            return view('flashcard.newdeck', compact('study_sets'));
    }

    public function createNewdeck(Request $request)
    {
        // Xử lý ảnh nếu có upload
    $imagePath = null;
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName(); // tránh trùng tên
        $image->move(public_path('images'), $imageName);
        $imagePath = 'images/' . $imageName;
    }

        // Save the new deck to the database (assuming you have a Deck model)
        $deck = new study_sets;
        $deck->title = $request->input('namedeck');
        $deck->description = $request->input('description');
        $eck->image = $dimagePath;
        $user = Session::get('loginUser');
        $deck->user_id = $user['user_id'];
        $deck->save();

        // Redirect back with a success message
        return redirect()->back()->with('success', 'New deck created successfully!');
    }
     public function getIndexFormPostPr(Request $request){
            $Design = $request->input('name input');
           
            $Design = str_replace('data:image/png;base64,', '', $Design);

            $Design = str_replace(' ', '+', $Design);

            $imageB = base64_decode($Design);

            $newFileNameDesign = $this->generateUniqueFilename('design', 'png');

            $pathDesign = public_path('source/imageOPr/' . $newFileNameDesign);

            file_put_contents($pathDesign, $imageB);

            $biến-> image = $newFileNameDesign
            ->save();
        }
    private function generateUniqueFilename($prefix, $extension){
        $filename = $prefix . '_' . uniqid() . '.' . $extension;
        while (file_exists(public_path('source/imageOPr/' . $filename))) {
            $filename = $prefix . '_' . uniqid() . '.' . $extension;
        }
        return $filename;
    }

    public function getCardsByStudySet($id){
        return view('flashcard.newcard', compact('id'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'namedeck' => 'required|string|max:255',
            'description' => 'nullable|string',
            // 'image' => 'nullable|string|max:255',
        ]);
        $deck = study_sets::findOrFail($id);
        $deck->title = $request->input('namedeck');
        $deck->description = $request->input('description');
        $deck->save();

        return redirect()->route('newdeck', $id)->with('success', 'Cập nhật deck thành công!');
    }

    public function deleteDeck($id){
        study_sets::destroy($id);

         return redirect()->back()->with('success', 'xóa thành công!');
    }
}