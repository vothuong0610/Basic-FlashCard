<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Vocabulary;

class VocabularyController extends Controller
{
    public function store(Request $request)
    {
        // Validate dữ liệu
        $validated = $request->validate([
            'word' => 'required|string|max:255',
            'meaning' => 'required|string|max:255',
            'type' => 'nullable|string|max:50',
            'synonym' => 'nullable|string|max:255',
            'definition' => 'nullable|string|max:255',
            'example' => 'nullable|string|max:255',
        ]);

        // Lưu vào DB
        DB::table('vocabulary')->insert([
            'set_id' => 1, // gắn tạm cho 1 bộ từ, sau này bạn lấy từ người dùng
            'word' => $validated['word'],
            'meaning' => $validated['meaning'],
            'type' => $validated['type'] ?? null,
            'synonym' => $validated['synonym'] ?? null,
            'definition' => $validated['definition'] ?? null,
            'example' => $validated['example'] ?? null,
            'created_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Lưu thành công!']);
    }

    public function getAllVocab(){
        $vocabularies = Vocabulary::all();
        return view('flashcard.newcard', compact('vocabularies'));
    }
    public function getVocabById($id){
        $vocabulary = Vocabulary::select('vocab_id', 'word', 'meaning', 'type', 'synonym', 'definition', 'example', 'image')
                        ->where('vocab_id', $id)
                        ->first();
        if($vocabulary){
            return response()->json($vocabulary);
        } else {
            return response()->json(['error' => 'Không tìm thấy từ vựng'], 404);
        }
    }
}