@extends('flashcard.master')
@section('content')

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Bạn bè - Mạng xã hội</title>
        <script src="https://cdn.tailwindcss.com/3.4.16"></script>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" />
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            primary: "#007BFF",
                            secondary: "#6C757D",
                        },
                        borderRadius: {
                            none: "0px",
                            sm: "4px",
                            DEFAULT: "8px",
                            md: "12px",
                            lg: "16px",
                            xl: "20px",
                            "2xl": "24px",
                            "3xl": "32px",
                            full: "9999px",
                            button: "8px",
                        },
                    },
                },
            };
        </script>
        <style>
            :where([class^="ri-"])::before {
                content: "\f3c2";
            }

            .card-hover {
                transition: all 0.3s ease;
            }

            .card-hover:hover {
                transform: scale(1.02);
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1),
                    0 10px 10px -5px rgba(0, 0, 0, 0.04);
                border-color: #007bff;
            }

            .tab-active {
                border-bottom: 3px solid #007bff;
                color: #007bff;
                font-weight: 600;
            }

            .search-input:focus {
                outline: none;
                border-color: #007bff;
                box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
            }

            .btn-gradient {
                background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            }

            .btn-gradient:hover {
                background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
                transform: translateY(-1px);
            }
        </style>
    </head>

    <body class="bg-gray-50 min-h-screen">
        <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
            <div class="w-full px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Back Button -->
                    <button id='backBtn'
                        class="flex items-center gap-3 text-slate-500 hover:text-blue-300 transition-colors duration-300 group">
                        <div class="w-8 h-8 flex items-center justify-center"> <i
                                class="ri-arrow-left-line text-xl group-hover:transform group-hover:-translate-x-1 transition-transform duration-300"></i>
                        </div> <span class="font-poppins font-semibold">Quay lại</span>
                    </button>
                    {{-- tìm kiếm --}}
                    <div class="flex-1 max-w-md mx-8">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none w-5 h-5">
                                <i class="ri-search-line text-gray-400"></i>
                            </div>
                            <input type="text"
                                class="search-input block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-full leading-5 bg-white placeholder-gray-500 text-sm transition-all duration-200"
                                placeholder="Tìm kiếm bạn bè..." id="searchInput" />
                        </div>
                    </div>
                    {{-- add friend --}}
                    <button
                        class="btn-gradient text-white px-6 py-2 !rounded-button whitespace-nowrap flex items-center gap-2 transition-all duration-200 hover:shadow-lg">
                        <div class="w-4 h-4 flex items-center justify-center">
                            <i class="ri-user-add-line"></i>
                        </div>
                        <span class="hidden sm:inline">Thêm bạn</span>
                    </button>
                </div>
            </div>
        </header>

        <nav class="bg-white border-b border-gray-200">
            <div class="w-full px-4 sm:px-6 lg:px-8">
                <div class="flex space-x-8">
                    <button
                        class="tab-btn py-4 px-2 border-b-3 border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap text-sm font-medium transition-all duration-200 tab-active"
                        data-tab="friends">
                        Bạn bè
                    </button>
                    <button
                        class="tab-btn py-4 px-2 border-b-3 border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap text-sm font-medium transition-all duration-200"
                        data-tab="requests">
                        Lời mời
                    </button>
                    <button
                        class="tab-btn py-4 px-2 border-b-3 border-transparent text-gray-500 hover:text-gray-700 whitespace-nowrap text-sm font-medium transition-all duration-200"
                        data-tab="suggestions">
                        Gợi ý
                    </button>
                </div>
            </div>
        </nav>
        {{-- main bạn bè --}}
        <main class="w-full px-4 sm:px-6 lg:px-8 py-8">
            {{-- tab bạn bè --}}
            <div id="friends" class="tab-content">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <div
                        class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-gray-100 transition-all duration-300">
                        <div class="flex flex-col items-center text-center">
                            <img src="https://readdy.ai/api/search-image?query=professional%20headshot%20of%20a%20young%20Vietnamese%20woman%20with%20friendly%20smile%2C%20clean%20white%20background%2C%20high%20quality%20portrait%20photography%2C%20natural%20lighting&width=120&height=120&seq=friend1&orientation=squarish"
                                alt="Avatar"
                                class="w-20 h-20 rounded-full object-cover object-top mb-4 border-2 border-gray-100" />
                            <h3 class="font-semibold text-gray-900 mb-1">Nguyễn Thị Mai</h3>
                            <p class="text-sm text-gray-500 mb-4">15 bạn chung</p>
                            <div class="flex gap-2 w-full">
                                <button
                                    class="flex-1 bg-primary text-white px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-blue-600 transition-colors duration-200">
                                    Nhắn tin
                                </button>
                                <button
                                    class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-gray-200 transition-colors duration-200">
                                    Hủy kết bạn
                                </button>
                            </div>
                        </div>
                    </div>

                    <div
                        class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-gray-100 transition-all duration-300">
                        <div class="flex flex-col items-center text-center">
                            <img src="https://readdy.ai/api/search-image?query=professional%20headshot%20of%20a%20young%20Vietnamese%20man%20with%20confident%20smile%2C%20clean%20white%20background%2C%20high%20quality%20portrait%20photography%2C%20natural%20lighting&width=120&height=120&seq=friend2&orientation=squarish"
                                alt="Avatar"
                                class="w-20 h-20 rounded-full object-cover object-top mb-4 border-2 border-gray-100" />
                            <h3 class="font-semibold text-gray-900 mb-1">Trần Văn Hùng</h3>
                            <p class="text-sm text-gray-500 mb-4">8 bạn chung</p>
                            <div class="flex gap-2 w-full">
                                <button
                                    class="flex-1 bg-primary text-white px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-blue-600 transition-colors duration-200">
                                    Nhắn tin
                                </button>
                                <button
                                    class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-gray-200 transition-colors duration-200">
                                    Hủy kết bạn
                                </button>
                            </div>
                        </div>
                    </div>

                    <div
                        class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-gray-100 transition-all duration-300">
                        <div class="flex flex-col items-center text-center">
                            <img src="https://readdy.ai/api/search-image?query=professional%20headshot%20of%20a%20young%20Vietnamese%20woman%20with%20warm%20smile%2C%20clean%20white%20background%2C%20high%20quality%20portrait%20photography%2C%20natural%20lighting&width=120&height=120&seq=friend3&orientation=squarish"
                                alt="Avatar"
                                class="w-20 h-20 rounded-full object-cover object-top mb-4 border-2 border-gray-100" />
                            <h3 class="font-semibold text-gray-900 mb-1">Lê Thị Hương</h3>
                            <p class="text-sm text-gray-500 mb-4">23 bạn chung</p>
                            <div class="flex gap-2 w-full">
                                <button
                                    class="flex-1 bg-primary text-white px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-blue-600 transition-colors duration-200">
                                    Nhắn tin
                                </button>
                                <button
                                    class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-gray-200 transition-colors duration-200">
                                    Hủy kết bạn
                                </button>
                            </div>
                        </div>
                    </div>

                    <div
                        class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-gray-100 transition-all duration-300">
                        <div class="flex flex-col items-center text-center">
                            <img src="https://readdy.ai/api/search-image?query=professional%20headshot%20of%20a%20young%20Vietnamese%20man%20with%20gentle%20smile%2C%20clean%20white%20background%2C%20high%20quality%20portrait%20photography%2C%20natural%20lighting&width=120&height=120&seq=friend4&orientation=squarish"
                                alt="Avatar"
                                class="w-20 h-20 rounded-full object-cover object-top mb-4 border-2 border-gray-100" />
                            <h3 class="font-semibold text-gray-900 mb-1">Phạm Minh Tuấn</h3>
                            <p class="text-sm text-gray-500 mb-4">12 bạn chung</p>
                            <div class="flex gap-2 w-full">
                                <button
                                    class="flex-1 bg-primary text-white px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-blue-600 transition-colors duration-200">
                                    Nhắn tin
                                </button>
                                <button
                                    class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-gray-200 transition-colors duration-200">
                                    Hủy kết bạn
                                </button>
                            </div>
                        </div>
                    </div>

                    <div
                        class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-gray-100 transition-all duration-300">
                        <div class="flex flex-col items-center text-center">
                            <img src="https://readdy.ai/api/search-image?query=professional%20headshot%20of%20a%20young%20Vietnamese%20woman%20with%20bright%20smile%2C%20clean%20white%20background%2C%20high%20quality%20portrait%20photography%2C%20natural%20lighting&width=120&height=120&seq=friend5&orientation=squarish"
                                alt="Avatar"
                                class="w-20 h-20 rounded-full object-cover object-top mb-4 border-2 border-gray-100" />
                            <h3 class="font-semibold text-gray-900 mb-1">Hoàng Thị Lan</h3>
                            <p class="text-sm text-gray-500 mb-4">7 bạn chung</p>
                            <div class="flex gap-2 w-full">
                                <button
                                    class="flex-1 bg-primary text-white px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-blue-600 transition-colors duration-200">
                                    Nhắn tin
                                </button>
                                <button
                                    class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-gray-200 transition-colors duration-200">
                                    Hủy kết bạn
                                </button>
                            </div>
                        </div>
                    </div>

                    <div
                        class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-gray-100 transition-all duration-300">
                        <div class="flex flex-col items-center text-center">
                            <img src="https://readdy.ai/api/search-image?query=professional%20headshot%20of%20a%20young%20Vietnamese%20man%20with%20cheerful%20smile%2C%20clean%20white%20background%2C%20high%20quality%20portrait%20photography%2C%20natural%20lighting&width=120&height=120&seq=friend6&orientation=squarish"
                                alt="Avatar"
                                class="w-20 h-20 rounded-full object-cover object-top mb-4 border-2 border-gray-100" />
                            <h3 class="font-semibold text-gray-900 mb-1">Đỗ Văn Nam</h3>
                            <p class="text-sm text-gray-500 mb-4">19 bạn chung</p>
                            <div class="flex gap-2 w-full">
                                <button
                                    class="flex-1 bg-primary text-white px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-blue-600 transition-colors duration-200">
                                    Nhắn tin
                                </button>
                                <button
                                    class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-gray-200 transition-colors duration-200">
                                    Hủy kết bạn
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- tab lời mời kết bạn --}}
            <div id="requests" class="tab-content hidden">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <div
                        class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-gray-100 transition-all duration-300">
                        <div class="flex flex-col items-center text-center">
                            <img src="https://readdy.ai/api/search-image?query=professional%20headshot%20of%20a%20young%20Vietnamese%20woman%20with%20kind%20smile%2C%20clean%20white%20background%2C%20high%20quality%20portrait%20photography%2C%20natural%20lighting&width=120&height=120&seq=request1&orientation=squarish"
                                alt="Avatar"
                                class="w-20 h-20 rounded-full object-cover object-top mb-4 border-2 border-gray-100" />
                            <h3 class="font-semibold text-gray-900 mb-1">Vũ Thị Hoa</h3>
                            <p class="text-sm text-gray-500 mb-4">2 ngày trước</p>
                            <div class="flex gap-2 w-full">
                                <button
                                    class="flex-1 bg-primary text-white px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-blue-600 transition-colors duration-200">
                                    Chấp nhận
                                </button>
                                <button
                                    class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-gray-200 transition-colors duration-200">
                                    Từ chối
                                </button>
                            </div>
                        </div>
                    </div>

                    <div
                        class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-gray-100 transition-all duration-300">
                        <div class="flex flex-col items-center text-center">
                            <img src="https://readdy.ai/api/search-image?query=professional%20headshot%20of%20a%20young%20Vietnamese%20man%20with%20friendly%20expression%2C%20clean%20white%20background%2C%20high%20quality%20portrait%20photography%2C%20natural%20lighting&width=120&height=120&seq=request2&orientation=squarish"
                                alt="Avatar"
                                class="w-20 h-20 rounded-full object-cover object-top mb-4 border-2 border-gray-100" />
                            <h3 class="font-semibold text-gray-900 mb-1">Bùi Văn Đức</h3>
                            <p class="text-sm text-gray-500 mb-4">1 tuần trước</p>
                            <div class="flex gap-2 w-full">
                                <button
                                    class="flex-1 bg-primary text-white px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-blue-600 transition-colors duration-200">
                                    Chấp nhận
                                </button>
                                <button
                                    class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-gray-200 transition-colors duration-200">
                                    Từ chối
                                </button>
                            </div>
                        </div>
                    </div>

                    <div
                        class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-gray-100 transition-all duration-300">
                        <div class="flex flex-col items-center text-center">
                            <img src="https://readdy.ai/api/search-image?query=professional%20headshot%20of%20a%20young%20Vietnamese%20woman%20with%20pleasant%20smile%2C%20clean%20white%20background%2C%20high%20quality%20portrait%20photography%2C%20natural%20lighting&width=120&height=120&seq=request3&orientation=squarish"
                                alt="Avatar"
                                class="w-20 h-20 rounded-full object-cover object-top mb-4 border-2 border-gray-100" />
                            <h3 class="font-semibold text-gray-900 mb-1">Cao Thị Linh</h3>
                            <p class="text-sm text-gray-500 mb-4">3 ngày trước</p>
                            <div class="flex gap-2 w-full">
                                <button
                                    class="flex-1 bg-primary text-white px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-blue-600 transition-colors duration-200">
                                    Chấp nhận
                                </button>
                                <button
                                    class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-gray-200 transition-colors duration-200">
                                    Từ chối
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- tab gợi ý bạn bè --}}
            <div id="suggestions" class="tab-content hidden">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach ($users as $user)
                        <div
                            class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-gray-100 transition-all duration-300">
                            <div class="flex flex-col items-center text-center">
                                <img src="https://readdy.ai/api/search-image?query=professional%20headshot%20of%20a%20young%20Vietnamese%20woman%20with%20welcoming%20smile%2C%20clean%20white%20background%2C%20high%20quality%20portrait%20photography%2C%20natural%20lighting&width=120&height=120&seq=suggest1&orientation=squarish"
                                    alt="Avatar"
                                    class="w-20 h-20 rounded-full object-cover object-top mb-4 border-2 border-gray-100" />
                                <h3 class="font-semibold text-gray-900 mb-1">{{ $user->fullname ?? $user->user_name }}</h3>
                                <p class="text-sm text-gray-500 mb-4">5 bạn chung</p>
                                <div class="flex gap-2 w-full">
                                    <button data-user-id="{{ $user->user_id }}"
                                        class="flex-1 bg-primary text-white px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-blue-600 transition-colors duration-200">
                                        Kết bạn
                                    </button>
                                    <button
                                        class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 !rounded-button text-sm whitespace-nowrap hover:bg-gray-200 transition-colors duration-200">
                                        Bỏ qua
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </main>

        <footer class="bg-gray-100 border-t border-gray-200 py-4 mt-12">
            <div class="w-full px-4 sm:px-6 lg:px-8">
                <div class="text-center text-sm text-gray-600">
                    <span id="totalFriends">Tổng cộng: 1,247 bạn bè</span>
                </div>
            </div>
        </footer>

        <script id="tab-navigation">
            document.addEventListener("DOMContentLoaded", function() {
                const tabButtons = document.querySelectorAll(".tab-btn");
                const tabContents = document.querySelectorAll(".tab-content");

                tabButtons.forEach((button) => {
                    button.addEventListener("click", function() {
                        const targetTab = this.getAttribute("data-tab");

                        tabButtons.forEach((btn) => {
                            btn.classList.remove("tab-active");
                            btn.classList.add("text-gray-500");
                        });

                        this.classList.add("tab-active");
                        this.classList.remove("text-gray-500");

                        tabContents.forEach((content) => {
                            content.classList.add("hidden");
                        });

                        document.getElementById(targetTab).classList.remove("hidden");

                        updateFooterCount(targetTab);
                    });
                });

                function updateFooterCount(tab) {
                    const totalFriendsElement = document.getElementById("totalFriends");
                    switch (tab) {
                        case "friends":
                            totalFriendsElement.textContent = "Tổng cộng: 1,247 bạn bè";
                            break;
                        case "requests":
                            totalFriendsElement.textContent = "Tổng cộng: 3 lời mời kết bạn";
                            break;
                        case "suggestions":
                            totalFriendsElement.textContent = "Tổng cộng: 15 gợi ý kết bạn";
                            break;
                    }
                }
            });
        </script>

        <script id="search-functionality">
            document.addEventListener("DOMContentLoaded", function() {
                const searchInput = document.getElementById("searchInput");

                searchInput.addEventListener("input", function() {
                    const searchTerm = this.value.toLowerCase();
                    const activeTab = document.querySelector(".tab-content:not(.hidden)");
                    const cards = activeTab.querySelectorAll(".card-hover");

                    cards.forEach((card) => {
                        const name = card.querySelector("h3").textContent.toLowerCase();
                        if (name.includes(searchTerm)) {
                            card.style.display = "block";
                        } else {
                            card.style.display = "none";
                        }
                    });
                });
            });
        </script>

        <script id="button-interactions">
            document.addEventListener("DOMContentLoaded", function() {
                document.addEventListener("click", function(e) {
                    if (e.target.matches("button")) {
                        const buttonText = e.target.textContent.trim();
                        const card = e.target.closest(".card-hover");
                        const name = card.querySelector("h3").textContent;

                        switch (buttonText) {
                            case "Chấp nhận":
                                e.target.textContent = "Đã chấp nhận";
                                e.target.classList.add("bg-green-500", "hover:bg-green-600");
                                e.target.classList.remove("bg-primary", "hover:bg-blue-600");
                                break;
                            case "Từ chối":
                                card.style.opacity = "0.5";
                                e.target.textContent = "Đã từ chối";
                                break;
                            case "Kết bạn":
                                e.target.textContent = "Đã gửi lời mời";
                                e.target.classList.add("bg-green-500", "hover:bg-green-600");
                                e.target.classList.remove("bg-primary", "hover:bg-blue-600");
                                break;
                            case "Bỏ qua":
                                card.style.opacity = "0.5";
                                e.target.textContent = "Đã bỏ qua";
                                break;
                        }
                    }
                });
            });
            document.getElementById("backBtn").addEventListener("click", function() {
                window.history.back();
            });
        </script>
    </body>
@endsection
