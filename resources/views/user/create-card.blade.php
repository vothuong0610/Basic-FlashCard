<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Flashcard Lật 2 Mặt</title>
    <link rel="stylesheet" href="{{ asset('css/create-card.css') }}">
    <link rel="stylesheet" href="{{ asset('IMG-FLASHCARD') }}">
    <link rel="stylesheet" href="{{ asset('css/css-flashcard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>

<body>
    <div class="card-wrap">
        <div class="card" id="flashcard">
            <div class="controls">
                <button class="btn" id="editBtn">✏️</button>
                <button class="btn" id="deleteBtn">🗑️</button>
            </div>
            <!-- FRONT -->
            <div class="face front">
                <div class="image">
                    <img src="../IMG-FLASHCARD/avata-student.png" alt="img" />
                </div>
                <div class="word" id="word_en">Beautiful</div>
                <div class="pos" id="pos_en">Adjective</div>
                <div class="example" id="example_en">
                    "She has a beautiful smile that lights up the room."
                </div>
                <div class="definition" id="definition_en">
                    Having qualities that give pleasure to the senses or mind;
                    attractive and pleasing in appearance or manner.
                </div>
                <div class="flip-icon">⟳</div>
            </div>
            <!-- BACK -->
            <div class="face back">
                <div class="image">
                    <img src="../IMG-FLASHCARD/avata-student.png" alt="img" />
                </div>
                <div class="meaning" id="meaning_vn">Đẹp</div>
                <div class="pos" id="pos_vn">Tính từ</div>
                <div class="example" id="example_vn">
                    "Cô ấy có nụ cười đẹp làm rạng rỡ cả căn phòng."
                </div>
                <div class="definition" id="definition_vn">
                    Có những phẩm chất mang lại niềm vui cho các giác quan hoặc tâm trí;
                    hấp dẫn và dễ chịu về ngoại hình hoặc cách thức.
                </div>
                <div class="flip-icon">⟳</div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/create-card.js') }}"></script>
</body>

</html>