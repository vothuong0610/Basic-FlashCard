<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vocabulary;
use App\Models\study_sets;
use App\Models\Practice;
use App\Models\GlobalVocab;
use App\Models\GlobalEx;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;


class NewcardController extends Controller
{
    public function showConnectWord()
    {
        // SỬA ĐỔI DÒNG NÀY: Dùng `with('vocabularyDetail')` để tải meaning
        $vocabularies = GlobalVocab::inRandomOrder()
                                   ->take(8)
                                   ->with('vocabularyDetail') // Tải mối quan hệ đã định nghĩa
                                   ->get();
        
        return view('practice.connectword', compact('vocabularies'));
    }


    // File: app/Http/Controllers/NewcardController.php

public function showCopyWord()
{
    $vocabularies = Vocabulary::with('globalVocab')->get(); 
    
    // ✅ CHỈNH SỬA: Tạo mảng phẳng $wordsData từ dữ liệu Eager Loading
    $wordsData = $vocabularies->map(function ($item) {
        return [
            'vocab_id' => $item->vocab_id,
            'word' => $item->globalVocab->word, // Lấy từ 'global-vocab'
            'type' => $item->globalVocab->type,
            'meaning' => $item->meaning, // Lấy nghĩa từ 'vocabulary'
            'phonetic' => $item->globalVocab->phonetic ?? '', // Lấy phonetic từ 'global-vocab'
        ];
    });

    // ✅ CHỈNH SỬA QUAN TRỌNG: Truyền $wordsData (đã làm phẳng) vào View
    return view('practice.copyword', ['vocabularies' => $wordsData]);
}
    public function showPractice(){
        $vocabularies = Vocabulary::with('globalVocab')->get();
        $Practices = GlobalEx::with('globalVocab')->get();

        $allWords = $vocabularies->pluck('globalVocab.word')->filter();

        $section1 = $vocabularies
        ->shuffle()
        ->take(min(10, $vocabularies->count()))
        ->map(function ($vocab) use ($allWords) {
            
            $correctWord = $vocab->globalVocab->word;

            $incorrectOptions = $allWords
                ->filter(fn($word) => $word !== $correctWord) 
                ->shuffle()
                ->take(3)
                ->toArray();
            
            $options = array_merge($incorrectOptions, [$correctWord]); 

            shuffle($options); 

            return [
                'vietnamese' => $vocab->meaning,
                'correct' => $correctWord, 
                'options' => $options,
            ];
        });

        $section2 = $vocabularies
            ->shuffle() 
            ->take(min(5, $vocabularies->count())) 
            ->map(function ($vocab) {
                
                $word = $vocab->globalVocab->word ?? '';
                
                return [
                    'word' => $word, 
                    'hint' => substr($word, 0, 3) . '___', 
                    'meaning' => $vocab->meaning, 
                ];
            });


        // Section 3: Điền từ vào câu ví dụ
        $section3 = $Practices
            ->shuffle() 
            ->take(min(5, $Practices->count()))
            ->map(function ($item) use ($Practices) {

                // 1. Lấy TỪ ĐÚNG (word) và CÂU VÍ DỤ (ex)
                $correctWord = $item->globalVocab->word ?? '';
                $sentence = $item->ex; 

                // 2. Ẩn đi từ đúng trong câu
                $hiddenSentence = str_replace(
                    $correctWord,
                    '____', // Thẻ điền từ
                    $sentence
                );

                // 3. Lấy TẤT CẢ các từ để chọn đáp án sai
                // Dùng pluck('globalVocab.word') trên Collection gốc đã được Eager Load
                $allWords = $Practices->pluck('globalVocab.word')->filter();

                // Lấy ngẫu nhiên 3 từ khác làm lựa chọn sai
                $otherWords = $allWords
                    ->filter(fn($word) => $word !== $correctWord) // Loại bỏ đáp án đúng
                    ->shuffle()
                    ->take(3)
                    ->toArray();

                // 4. Gộp 1 từ đúng + 3 từ sai, rồi xáo trộn ngẫu nhiên
                $options = collect(array_merge([$correctWord], $otherWords))->shuffle()->toArray();

                // 5. Trả về mảng dữ liệu cho view
                return [
                    'sentence' => $hiddenSentence,
                    'correct' => $correctWord,
                    'options' => $options,
                    'translation' => $item->meaning, // Sử dụng 'meaning' cho bản dịch câu
                ];
            });
        return view('practice.practice',compact('section1', 'section2', 'section3'));
    }

    public function getCardsByStudySet()
    {
        $vocabularies = Vocabulary::all();
        $id = request()->route('id');
        $title = study_sets::where('set_id', $id)->value('title');
        if ($id) {
            $vocabularies = $vocabularies->where('set_id', $id);
        }




    $query = Vocabulary::query();

    $query->with('globalVocab'); 
    
    if ($id) {
        $query->where('set_id', $id);
    }
    
    $vocabularies = $query->get();
        return view('flashcard.newcard', compact('vocabularies', 'title', 'id'));
    }


    public function getVocabById($id)
    {
        $vocabulary = Vocabulary::select('vocab_id', 'word', 'meaning', 'type', 'synonym', 'definition', 'example', 'image')
            ->where('vocab_id', $id)
            ->first();
        if($vocabulary){
            return response()->json($vocabulary);
        } else {
            return response()->json(['error' => 'Không tìm thấy từ vựng'], 404);
        }
    }


    public function generate($word, $type)
    {
        $prompt = "
            Tôi sẽ cung cấp cho bạn một TỪ VỰNG và LOẠI TỪ của nó. 
            Nhiệm vụ của bạn là **chỉ trả về một mảng JSON** chứa **10 object**.
            
            Mỗi object trong mảng phải có **chính xác 2 trường**:
            1.  **\"ex\"**: Trường này chứa **một câu ví dụ** hoàn chỉnh sử dụng **TỪ VỰNG** đó, đảm bảo sử dụng **đúng LOẠI TỪ** đã cho.
            2.  **\"meaning\"**: Trường này chứa **nghĩa tiếng Việt** của câu ví dụ đó.
            
            **Đầu vào:**
            * **TỪ VỰNG:** {$word}
            * **LOẠI TỪ:** {$type}

            **Định dạng đầu ra BẮT BUỘC là một MẢNG JSON hợp lệ chứa đúng 10 object. Tuyệt đối không có bất kỳ văn bản giải thích, ký tự thừa, hay Markdown (như \`\`\`json) nào bao quanh mảng JSON.**
            ";

        $apiKey    = config('services.google_gemini.api_key');

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}";

        $body = [
            "contents" => [
                [
                    "role"  => "user",
                    "parts" => [
                        [
                            "text" => $prompt
                        ]
                    ]
                ]
            ],
            "generationConfig" => [
                "maxOutputTokens" => 4096,
                "temperature"     => 0.7
            ]
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($url, $body);


        $data = $response->json();
        // if ($response->failed()) {
        //     return response()->json(['error' => $data], 500);
        // }
        // Lấy phần output
        $candidate = $data['candidates'][0] ?? null;
        $textOut   = $candidate['content']['parts'][0]['text'] ?? '';

        // Loại bỏ Markdown code block nếu có
        $cleanJsonString = trim(str_replace(['```json', '```'], '', $textOut));

        // Chuyển chuỗi JSON thành mảng PHP để sử dụng
        $finalArray = json_decode($cleanJsonString, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            // Xử lý lỗi JSON không hợp lệ
            return response()->json(['error' => 'Invalid JSON output from API', 'raw_output' => $textOut], 500);
        }

        return response()->json([
            'data' => $finalArray,
            'count' => count($finalArray) // Kiểm tra số lượng object
        ]);
    }

    public function saveDataVocab(Request $request)
    {
        
        $word = strtoupper($request->input('word'));
        $type = $request->input('wordtype');

        // Xử lý ảnh nếu có upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName(); // tránh trùng tên
            $image->move(public_path('images'), $imageName);
            $imagePath = 'images/' . $imageName;
        }
        
        $id = $request->route('id');

         $globalVocab = GlobalVocab::whereRaw('UPPER(word) = ?', [$word])
        ->where('type', $type)
        ->first();

        // Nếu chưa có thì tạo mới
        if (!$globalVocab) {
            $globalVocab = GlobalVocab::create([
                'word' => $request->input('word'),
                'type' => $type
            ]);
            $response = $this->generate($word, $type);
            $data = $response->getData(true); 
            if (isset($data['data']) && is_array($data['data'])) {
                $examplesToInsert = []; 
                foreach ($data['data'] as $item) {
                    if (isset($item['ex']) && isset($item['meaning'])) {
                        $examplesToInsert[] = [
                            'ex' => $item['ex'],
                            'meaning' => $item['meaning'],
                            'id_word' => $globalVocab->id_word,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }

                if (!empty($examplesToInsert)) {
                    GlobalEx::insert($examplesToInsert); 
                }
            }
        }


        // Tạo Vocabulary mới
        $datavocab = new Vocabulary();
        $datavocab->set_id = $id;
        $datavocab->meaning = $request->input('meaning');
        $datavocab->example = $request->input('example');
        $datavocab->image = $imagePath;
        $datavocab->global_vocab_id = $globalVocab->id_word;
        $datavocab->save();

        return redirect()->back()->with('success', 'New deck created successfully!');
    }

    // update card
    public function updateCard(Request $request, $id)
    {
        $request->validate([
            'namecard' => 'required|string|max:255',
            'meaning' => 'nullable|string|max:255',
            'wordtype' => 'nullable|string|max:255',
            
        ]);
        $vocabularies = vocabulary::findOrFail($id);
        $vocabularies->word = $request->input('namecard');
        $vocabularies->meaning = $request->input('meaning');
        $vocabularies->wordtype = $request->input('wordtype');
        $vocabularies->save();

        return redirect()->back()->with('success', 'Cập nhật deck thành công!');
    }

    // xóa card
    public function deleteCard($id)
    {
        vocabulary::destroy($id);

         return redirect()->back()->with('success', 'xóa thành công!');
    }
}