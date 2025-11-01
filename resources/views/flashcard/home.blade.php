@extends('flashcard.master')
@section('content')
    <style>
        .card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 16px;
            width: 240px;
            text-align: center;
            overflow: visible;
            /* 👈 thêm dòng này để phần dưới không bị cắt */
        }

        .calendar {
            margin-bottom: 8px;
            /* 👈 tạo khoảng cách giữa calendar và month-year */
        }

        .calendar span {
            display: inline-block;
            margin: 4px;
            padding: 6px 8px;
            border-radius: 6px;
            background: #eee;
        }

        .calendar .today {
            background: orange;
            color: white;
            font-weight: bold;
        }

        .month-year {
            margin-top: 8px;
            font-size: 14px;
            color: #555;
            font-weight: 600;
        }
    </style>
    <!-- Trang Home -->
    <section id="home" class="page active">
        <h2>Home</h2>
        <div class="dashboard">
            <div class="card">
                <div class="streakk">
                    <img src="../IMG-FLASHCARD/fire.png" alt="fire" class="icon" />
                    <p>0 day streak</p>
                </div>
                <div class="calendar" id="calendar"></div>
                <div class="month-year" id="month-year"></div>
            </div>
            <div class="card">
                <div class="card-lex">
                    <div class="card-content">
                        <p>Card studied today</p>
                        <h2><span id="cards_today">0</span>/60</h2>
                    </div>
                    <div class="card-icon">⚡</div>
                </div>
            </div>
            <div class="card">
                <div class="card-lex">
                    <div class="card-content">
                        <p>Time studied today</p>
                        <h2><span id="time_today">0</span>/60</h2>
                    </div>
                    <div class="card-icon">⏱️</div>
                </div>
            </div>
        </div>

        <div class="cardstudy-container">
            <div class="cardstudy data-page" id="cards">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80"
                    alt="Ảnh Bộ Bài Học" />
                <div class="cardstudy-content">
                    <h3 class="cardstudy-title">Bộ Bài Học Tiếng Anh</h3>
                    <p class="cardstudy-desc">
                        Luyện tập từ vựng, ngữ pháp và giao tiếp hàng ngày qua các thẻ
                        flashcard.
                    </p>
                </div>
            </div>

            <div class="cardstudy">
                <img src="../IMG-FLASHCARD/4360304_cover.jpg" alt="Ảnh Bộ Bài Học" />
                <div class="cardstudy-content">
                    <h3 class="cardstudy-title">Bộ Bài Học Tiếng Anh A1</h3>
                    <p class="cardstudy-desc">
                        Luyện tập từ vựng, ngữ pháp và giao tiếp hàng ngày qua các thẻ
                        flashcard.
                    </p>
                </div>
            </div>

            <div class="cardstudy">
                <img src="../IMG-FLASHCARD/animal.png" alt="Ảnh Bộ Bài Học" />
                <div class="cardstudy-content">
                    <h3 class="cardstudy-title">Bộ Bài Học Động Vật</h3>
                    <p class="cardstudy-desc">
                        Luyện tập từ vựng, ngữ pháp và giao tiếp hàng ngày qua các thẻ
                        flashcard.
                    </p>
                </div>
            </div>

            <div class="cardstudy">
                <img src="../IMG-FLASHCARD/sport.jpg" alt="Ảnh Bộ Bài Học" />
                <div class="cardstudy-content">
                    <h3 class="cardstudy-title">Bộ Bài Học Thể Thao</h3>
                    <p class="cardstudy-desc">
                        Luyện tập từ vựng, ngữ pháp và giao tiếp hàng ngày qua các thẻ
                        flashcard.
                    </p>
                </div>
            </div>
        </div>
        <script>
            const calendar = document.getElementById('calendar');
            const today = new Date();

            for (let i = -3; i <= 3; i++) { // 3 ngày trước + hôm nay + 3 ngày sau
                const date = new Date();
                date.setDate(today.getDate() + i);

                const span = document.createElement('span');
                span.textContent = date.getDate();

                if (i === 0) span.classList.add('today'); // đánh dấu hôm nay

                calendar.appendChild(span);
            }
            // Hiển thị tháng và năm (VD: Tháng 10, 2025)
            const monthNames = [
                "Tháng 1", "Tháng 2", "Tháng 3", "Tháng 4",
                "Tháng 5", "Tháng 6", "Tháng 7", "Tháng 8",
                "Tháng 9", "Tháng 10", "Tháng 11", "Tháng 12"
            ];
            const currentMonth = monthNames[today.getMonth()];
            const currentYear = today.getFullYear();
            monthYear.textContent = `${currentMonth}, ${currentYear}`;
        </script>

        <!-- <div class="create-deck">
                                                                            <img src="../IMG-FLASHCARD/deck.png" alt="deck" />
                                                                            <div class="hight">
                                                                                <h3>Max is ready, let's build your first deck!</h3>
                                                                                <p>Pick a topic, upload your slides, and you're good to go.</p>
                                                                            </div>
                                                                            <button id="btnCreateDeck">+ Create new deck</button>
                                                                            </div> -->
    </section>
@endsection
