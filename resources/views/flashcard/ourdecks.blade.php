@extends('flashcard.master')
@section('content')
    <!-- Trang Our Decks -->
    <div class="sf-our-decks-container">

        <!-- Tiêu đề -->
        <div class="sf-our-decks-header">
            <h2>📚 Our Decks</h2>
            <p>Khám phá và quản lý các bộ flashcard học tập của bạn</p>
        </div>

        <!-- Ô tìm kiếm -->
        <div class="sf-deck-search">
            <input type="text" placeholder="🔍 Tìm kiếm bộ thẻ của bạn...">
        </div>

        <!-- Danh sách bộ thẻ -->
        <div class="sf-decks-grid">
            <!-- Deck 1 -->
            <div class="sf-deck-card">
                <div class="sf-deck-cover"
                    style="background-image: url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=600&q=60');">
                </div>
                <div class="sf-deck-info">
                    <h3>🧠 Từ vựng TOEIC</h3>
                    <p>120 thẻ | Lần cuối học: 3 ngày trước</p>
                    <button class="sf-learn-btn">Học ngay</button>
                </div>
            </div>

            <!-- Deck 2 -->
            <div class="sf-deck-card">
                <div class="sf-deck-cover"
                    style="background-image: url('https://images.unsplash.com/photo-1496307042754-b4aa456c4a2d?auto=format&fit=crop&w=600&q=60');">
                </div>
                <div class="sf-deck-info">
                    <h3>🧬 Sinh học 12</h3>
                    <p>98 thẻ | Lần cuối học: Hôm qua</p>
                    <button class="sf-learn-btn">Học ngay</button>
                </div>
            </div>

            <!-- Deck 3 -->
            <div class="sf-deck-card">
                <div class="sf-deck-cover"
                    style="background-image: url('https://images.unsplash.com/photo-1603570417030-43fbb4c77f1f?auto=format&fit=crop&w=600&q=60');">
                </div>
                <div class="sf-deck-info">
                    <h3>💡 Lịch sử thế giới</h3>
                    <p>76 thẻ | Lần cuối học: 5 ngày trước</p>
                    <button class="sf-learn-btn">Học ngay</button>
                </div>
            </div>
        </div>

    </div>
@endsection
