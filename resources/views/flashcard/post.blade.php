@extends('flashcard.master')
@section('content')
    <section id="post" class="page post-section">
        <div class="content-post">
            <div class="post-left">
                <!-- FORM ĐĂNG BÀI -->
                <div class="create-post-card">
                    <div class="create-post-header" onclick="toggleCreatePostForm()">
                        <img src="https://i.pravatar.cc/45?img=15" alt="avatar" class="create-post-avatar" />
                        <input type="text" placeholder="{{ $user->user_name }} Bạn đang nghĩ gì thế?"
                            class="create-post-input" readonly />
                    </div>

                    <!-- Form chi tiết (ẩn lúc đầu) -->
                    <div class="create-post-form hidden" id="createPostForm">
                        <textarea class="create-post-textarea" placeholder="Viết nội dung bài đăng..."></textarea>

                        <div class="create-post-actions">
                            <label class="create-post-option">
                                <i class="fa-solid fa-image"></i> Ảnh/Video
                                <input type="file" hidden accept="image/*,video/*" />
                            </label>
                            <label class="create-post-option">
                                <i class="fa-regular fa-face-smile"></i> Cảm xúc
                            </label>
                            <button class="create-post-btn">Đăng</button>
                        </div>
                    </div>
                </div>
                <!-- BÀI POST CÓ SẴN -->
                <div class="post-card">
                    <div class="post-header">
                        <img src="https://i.pravatar.cc/40?img=12" alt="avatar" class="post-avatar" />
                        <div class="post-user-info">
                            <h4 class="post-username">Nguyễn Văn Hiến</h4>
                            <p class="post-group">Home English · <span>1 phút trước</span></p>
                        </div>
                        <i class="fa-solid fa-ellipsis post-more-icon"></i>
                    </div>

                    <div class="post-content">
                        <p class="post-text">
                            Nói thật từ khi em bán hàng hôm nay em cũng mới thấy lô tranh nó đẹp thế này mà giá lại rẻ bèo
                            luôn
                            chỉ
                            1xx một cây miễn phí ship mà không mua thì tiếc lắm ạ 😍 Bác nào cần thì ib em nha ❤️
                        </p>
                    </div>

                    <div class="post-image">
                        <img src="../IMG-FLASHCARD/imgpost.jpg" alt="Hình ảnh bài đăng" class="post-img" />
                    </div>

                    <div class="post-actions">
                        <div class="post-action-btn"><i class="fa-regular fa-thumbs-up"></i><span>Thích</span></div>
                        <div class="post-action-btn"><i class="fa-regular fa-comment"></i><span>Bình luận</span></div>
                        <div class="post-action-btn"><i class="fa-solid fa-share"></i><span>Chia sẻ</span></div>
                    </div>

                    <div class="post-comment-box">
                        <img src="https://i.pravatar.cc/35?img=13" alt="avatar" class="post-comment-avatar" />
                        <input type="text" placeholder="Viết bình luận..." class="post-comment-input" />
                    </div>
                </div>
                <!-- BÀI POST CÓ SẴN -->
                <div class="post-card">
                    <div class="post-header">
                        <img src="https://i.pravatar.cc/40?img=12" alt="avatar" class="post-avatar" />
                        <div class="post-user-info">
                            <h4 class="post-username">Nguyễn Văn Hiến</h4>
                            <p class="post-group">Hội Thanh Lý Và Pass Đồ Cũ Đà Nẵng · <span>1 phút trước</span></p>
                        </div>
                        <i class="fa-solid fa-ellipsis post-more-icon"></i>
                    </div>

                    <div class="post-content">
                        <p class="post-text">
                            Nói thật từ khi em bán hàng hôm nay em cũng mới thấy lô tranh nó đẹp thế này mà giá lại rẻ bèo
                            luôn
                            chỉ
                            1xx một cây miễn phí ship mà không mua thì tiếc lắm ạ 😍 Bác nào cần thì ib em nha ❤️
                        </p>
                    </div>

                    <div class="post-image">
                        <img src="../IMG-FLASHCARD/imgpost.jpg" alt="Hình ảnh bài đăng" class="post-img" />
                    </div>

                    <div class="post-actions">
                        <div class="post-action-btn"><i class="fa-regular fa-thumbs-up"></i><span>Thích</span></div>
                        <div class="post-action-btn"><i class="fa-regular fa-comment"></i><span>Bình luận</span></div>
                        <div class="post-action-btn"><i class="fa-solid fa-share"></i><span>Chia sẻ</span></div>
                    </div>

                    <div class="post-comment-box">
                        <img src="https://i.pravatar.cc/35?img=13" alt="avatar" class="post-comment-avatar" />
                        <input type="text" placeholder="Viết bình luận..." class="post-comment-input" />
                    </div>
                </div>
            </div>
            <!-- post phải -->
            <div class="sf-right-sidebar">

                <!-- 1. Tiến độ học tập -->
                <div class="sf-box sf-learning-progress">
                    <h3>📊 Tiến độ học tập</h3>
                    <p>Đã học hôm nay: <strong>18/20 thẻ</strong></p>
                    <div class="sf-progress-bar">
                        <div class="sf-progress" style="width: 90%;"></div>
                    </div>
                </div>

                <!-- 2. Thẻ hôm nay -->
                <div class="sf-box sf-daily-card">
                    <h3>🧠 Thẻ hôm nay</h3>
                    <div class="sf-card-content">
                        <p><strong>Question:</strong> What is the capital of France?</p>
                        <p><strong>Answer:</strong> Paris 🇫🇷</p>
                    </div>
                    <button class="sf-refresh-btn">🔄 Thẻ khác</button>
                </div>

                <!-- 3. Bộ thẻ nổi bật -->
                <div class="sf-box sf-popular-decks">
                    <h3>⭐ Bộ thẻ nổi bật</h3>
                    <ul>
                        <li>📘 Từ vựng TOEIC (320 người học)</li>
                        <li>🧬 Sinh học 12 - Ôn thi THPT</li>
                        <li>💡 Lịch sử thế giới</li>
                    </ul>
                </div>

                <!-- 4. Lịch học -->
                <div class="sf-box sf-study-schedule">
                    <h3>📅 Lịch học</h3>
                    <ul>
                        <li><input type="checkbox" checked> Thứ 2 – Ôn từ vựng</li>
                        <li><input type="checkbox"> Thứ 3 – Luyện phản xạ</li>
                        <li><input type="checkbox"> Thứ 4 – Làm bài quiz</li>
                        <li><input type="checkbox"> Thứ 5 – Ôn bộ Sinh học</li>
                        <li><input type="checkbox"> Thứ 6 – Ôn ngữ pháp</li>
                        <li><input type="checkbox"> Thứ 7 – Thi thử</li>
                        <li><input type="checkbox"> Chủ nhật – Nghỉ & xem lại</li>
                    </ul>
                </div>

                <!-- 5. Trích dẫn / động lực -->
                <div class="sf-box sf-motivation">
                    <h3>💬 Lời nhắn hôm nay</h3>
                    <blockquote>
                        “Học hôm nay để dẫn đầu ngày mai.”
                        <footer>– Smart Flashcard</footer>
                    </blockquote>
                </div>

            </div>
        </div>
    </section>

    <script>
        function toggleCreatePostForm() {
            const form = document.getElementById("createPostForm");
            form.classList.toggle("hidden");
        }
    </script>
@endsection
