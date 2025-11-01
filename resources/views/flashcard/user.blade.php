@extends('flashcard.master')
@section('content')
    <!-- Trang Profile -->
    <section id="user" class="page">
        <!-- PHẦN TRÊN -->
        <div class="profile-header">
            <div class="avatar-section">
                <img src="../IMG-FLASHCARD/imgprofile.jpg" alt="Avatar người dùng" />
                <label for="upload-avatar" class="edit-avatar"><i class="fa-solid fa-camera"></i></label>
            </div>

            <div class="user-info">
                <h2 id="fullname" contenteditable="true">{{ $user->user_name }}</h2>
                <p id="description" contenteditable="true">
                    {{ $user->description ?? 'Lập trình viên trẻ đam mê học tập và sáng tạo!' }}
                </p>
                <p class="email">
                    <i class="fa-solid fa-envelope"></i>
                    <span id="email"> {{ $user->email }}</span>
                </p>
            </div>

            <!-- Modal toggle -->
            <button data-modal-target="authentication-modal" data-modal-toggle="authentication-modal"
                class="absolute right-50 flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 hover:border-gray-400 transition-colors duration-200">
                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="square" stroke-linejoin="round" stroke-width="2"
                        d="M7 19H5a1 1 0 0 1-1-1v-1a3 3 0 0 1 3-3h1m4-6a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm7.441 1.559a1.907 1.907 0 0 1 0 2.698l-6.069 6.069L10 19l.674-3.372 6.07-6.07a1.907 1.907 0 0 1 2.697 0Z" />
                </svg>
                Chỉnh sửa trang cá nhân
            </button>

            <!-- Main modal -->
            <div id="authentication-modal" tabindex="-1" aria-hidden="true"
                class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="bg-white shadow-lg rounded-2xl w-full max-w-2xl p-6">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-4 text-center">
                        Chỉnh sửa trang cá nhân
                    </h2>
                    <p class="text-gray-500 text-center mb-6">
                        Cập nhật avatar, tên người dùng và thông tin của bạn
                    </p>

                    <!-- Form -->
                    <form id="profileForm" class="space-y-6">
                        <!-- Avatar -->
                        <div class="flex flex-col items-center">
                            <div class="relative">
                                <img id="avatarPreview" src="https://via.placeholder.com/150" alt="Avatar"
                                    class="w-32 h-32 rounded-full object-cover border-2 border-gray-200 shadow-sm" />
                                <label for="avatarInput"
                                    class="absolute bottom-0 right-0 bg-blue-500 text-white p-2 rounded-full cursor-pointer hover:bg-blue-600 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 7.5v9m0 0h10.5m-10.5 0L17.25 7.5" />
                                    </svg>
                                </label>
                                <input id="avatarInput" type="file" accept="image/*" class="hidden" />
                            </div>
                            <button type="button" id="removeAvatar" class="text-sm text-red-500 mt-2 hover:underline">
                                Xóa ảnh
                            </button>
                        </div>

                        <!-- Username -->
                        <div>
                            <label for="username" class="block text-gray-700 font-medium mb-1">Tên người dùng</label>
                            <input id="username" type="text" placeholder="Nhập tên người dùng"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" />
                        </div>

                        <!-- Information -->
                        <div>
                            <label for="information" class="block text-gray-700 font-medium mb-1">Thông tin</label>
                            <textarea id="information" rows="4" placeholder="Viết vài dòng giới thiệu về bạn..."
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>
                        </div>

                        <!-- Save Button -->
                        <div class="flex justify-end">
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-6 py-2 rounded-lg transition">
                                Lưu thay đổi
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
        <!-- THỐNG KÊ -->
        <div class="stats-section">
            <div class="stat-card">
                <h3>Điểm</h3>
                <p id="points">1250</p>
            </div>
            <div class="stat-card">
                <h3>Thời gian học</h3>
                <p id="study-time">540 phút</p>
            </div>
            <div class="stat-card">
                <h3>Bộ học</h3>
                <p id="study-sets">{{ $study_sets->count() }}</p>
            </div>
            <div class="stat-card">
                <h3>Bạn bè</h3>
                <p id="friends">12</p>
            </div>
        </div>

        <!-- DANH SÁCH BẠN BÈ -->
        <section class="friends-section">
            <h2>Bạn bè</h2>
            <div class="friends-list" id="friends-list">
                <!-- Danh sách bạn bè được thêm bằng JS -->
            </div>
        </section>

        <!-- BỘ HỌC -->
        <section class="studyset-section">
            <h2>Bộ học đã tạo</h2>
            <div class="studyset-list" id="studyset-list">
                <!-- Bộ học hiển thị bằng JS -->
            </div>
        </section>
    </section>
@endsection
