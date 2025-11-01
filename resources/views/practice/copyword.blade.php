@extends('flashcard.master')
@section('content')
    {{-- trang chép từ --}}

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Chép từ - Học từ vựng</title>
        <script src="https://cdn.tailwindcss.com/3.4.16"></script>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap"
            rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" />
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            primary: "#3B82F6",
                            secondary: "#8B5CF6",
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
                        fontFamily: {
                            poppins: ["Poppins", "sans-serif"],
                            inter: ["Inter", "sans-serif"],
                        },
                    },
                },
            };
        </script>
        <style>
            :where([class^="ri-"])::before {
                content: "\f3c2";
            }

            .word-glow {
                text-shadow: 0 0 20px rgba(59, 130, 246, 0.5),
                    0 0 40px rgba(59, 130, 246, 0.3);
            }

            .success-glow {
                box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.3),
                    0 0 20px rgba(34, 197, 94, 0.2);
                animation: successPulse 0.6s ease-out;
            }

            .error-shake {
                animation: shake 0.5s ease-in-out;
            }

            .progress-gradient {
                background: linear-gradient(90deg,
                        #3b82f6 0%,
                        #8b5cf6 50%,
                        #ec4899 100%);
            }

            @keyframes successPulse {
                0% {
                    transform: scale(1);
                }

                50% {
                    transform: scale(1.05);
                }

                100% {
                    transform: scale(1);
                }
            }

            @keyframes shake {

                0%,
                100% {
                    transform: translateX(0);
                }

                25% {
                    transform: translateX(-5px);
                }

                75% {
                    transform: translateX(5px);
                }
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .fade-in {
                animation: fadeIn 0.3s ease-out;
            }

            .gradient-text {
                background: linear-gradient(135deg, #3b82f6, #8b5cf6, #ec4899);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .card-shadow {
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3),
                    0 10px 10px -5px rgba(0, 0, 0, 0.2);
            }

            .input-focus {
                background: linear-gradient(135deg,
                        rgba(59, 130, 246, 0.1),
                        rgba(139, 92, 246, 0.1));
                border: 2px solid transparent;
                background-clip: padding-box;
            }

            .input-focus::before {
                content: "";
                position: absolute;
                inset: 0;
                padding: 2px;
                background: linear-gradient(135deg, #3b82f6, #8b5cf6);
                border-radius: inherit;
                mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                mask-composite: exclude;
            }
        </style>
    </head>
    <div class="min-h-screen flex flex-col">
        <!-- Header Navigation -->
        <header class="w-full bg-gradient-to-r from-slate-800 to-slate-700 border-b border-slate-600 px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Back Button -->
                <button id='backBtn'
                    class="flex items-center gap-3 text-slate-500 hover:text-blue-300 transition-colors duration-300 group">
                    <div class="w-8 h-8 flex items-center justify-center"> <i
                            class="ri-arrow-left-line text-xl group-hover:transform group-hover:-translate-x-1 transition-transform duration-300"></i>
                    </div> <span class="font-poppins font-semibold">Quay lại</span>
                </button>

                <!-- Progress Bar -->
                <div class="flex items-center gap-4">
                    <span class="text-slate-500 font-medium" id="progressText">15/30 từ</span>
                    <div class="w-48 h-3 bg-slate-700 rounded-full overflow-hidden">
                        <div class="h-full progress-gradient rounded-full transition-all duration-500" style="width: 50%"
                            id="progressBar"></div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-2xl">
                <!-- Word Display Card -->
                <div class="bg-blue-900  rounded-3xl p-12 mb-8 card-shadow border border-slate-600">
                    <div class="text-center">
                        <h1 class="text-5xl font-poppins font-bold text-white mb-4 word-glow" id="currentWord">
                            Beautiful
                        </h1>
                        <p class="text-slate-400 text-lg font-medium" id="wordMeaning">
                            Đẹp, xinh đẹp
                        </p>
                        <p class="text-slate-500 text-sm mt-2" id="wordPhonetic">
                            /ˈbjuːtɪfəl/
                        </p>
                    </div>
                </div>

                <!-- Input Section -->
                <div class="bg-slate-800 rounded-2xl p-8 mb-6 card-shadow border border-slate-600">
                    <div class="relative">
                        <input type="text" id="wordInput"
                            class="w-full bg-slate-700 text-white text-xl font-medium px-6 py-4 rounded-xl border-2 border-slate-600 focus:outline-none focus:border-primary transition-all duration-300 placeholder-slate-400"
                            placeholder="Nhập từ vào đây..." autocomplete="off" />
                        <div class="absolute right-4 top-1/2 transform -translate-y-1/2">
                            <div class="w-6 h-6 flex items-center justify-center">
                                <i class="ri-edit-line text-slate-400"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Hint Display -->
                    <div class="mt-4 text-center" id="hintContainer" style="display: none">
                        <p class="text-yellow-400 font-medium">
                            Gợi ý: <span id="hintText"></span>
                        </p>
                    </div>
                </div>

                <!-- Control Buttons -->
                <div class="flex items-center justify-center gap-4 mb-8">
                    <button
                        class="bg-gradient-to-r bg-slate-600 text-white px-8 py-3 rounded-button font-poppins font-semibold hover:shadow-lg hover:scale-105 transition-all duration-300 whitespace-nowrap !rounded-button"
                        id="nextWordBtn">
                        Từ tiếp theo
                    </button>
                    <button
                        class="bg-slate-700 text-slate-300 px-6 py-3 rounded-button font-medium hover:bg-slate-600 hover:text-white transition-all duration-300 whitespace-nowrap !rounded-button"
                        id="showHintBtn">
                        Hiện gợi ý
                    </button>
                    <button
                        class="bg-slate-700 text-slate-300 p-3 rounded-button hover:bg-slate-600 hover:text-white transition-all duration-300 whitespace-nowrap !rounded-button"
                        id="pronounceBtn">
                        <div class="w-6 h-6 flex items-center justify-center">
                            <i class="ri-volume-up-line text-xl"></i>
                        </div>
                    </button>
                </div>
            </div>
        </main>

        <!-- Toast Notification -->
        <div id="toast"
            class="fixed top-6 right-6 bg-slate-800 text-white px-6 py-3 rounded-xl shadow-lg border border-slate-600 transform translate-x-full transition-transform duration-300">
            <div class="flex items-center gap-3">
                <div class="w-5 h-5 flex items-center justify-center">
                    <i class="ri-check-line" id="toastIcon"></i>
                </div>
                <span id="toastMessage">Chính xác!</span>
            </div>
        </div>

        <!-- Completion Modal -->
        <div id="completionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
            style="display: none">
            <div class="bg-slate-800 rounded-3xl p-12 max-w-md w-full mx-6 card-shadow border border-slate-600 fade-in">
                <div class="text-center">
                    <div
                        class="w-20 h-20 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center mx-auto mb-6">
                        <div class="w-10 h-10 flex items-center justify-center">
                            <i class="ri-trophy-line text-3xl text-white"></i>
                        </div>
                    </div>
                    <h2 class="text-3xl font-poppins font-bold gradient-text mb-4">
                        Chúc mừng!
                    </h2>
                    <p class="text-slate-300 text-lg mb-8">
                        Bạn đã hoàn thành buổi học!
                    </p>
                    <div class="flex gap-4">
                        <button
                            class="flex-1 bg-gradient-to-r from-primary to-secondary text-white py-3 rounded-button font-poppins font-semibold hover:shadow-lg hover:scale-105 transition-all duration-300 whitespace-nowrap !rounded-button"
                            id="restartBtn">
                            Học lại
                        </button>
                        <button
                            class="flex-1 bg-slate-700 text-slate-300 py-3 rounded-button font-medium hover:bg-slate-600 hover:text-white transition-all duration-300 whitespace-nowrap !rounded-button"
                            id="homeBtn">
                            Trang chủ
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script id="wordData">
        // Dữ liệu đã được Controller làm phẳng và truyền vào
        const words = @json($vocabularies);

        function shuffle(array) {
            // Hàm xáo trộn (Fisher-Yates)
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
            return array;
        }

        // ✅ CHÍNH XÁC: Gán mảng đã xáo trộn cho biến dùng chung trong game logic
        const shuffledWords = shuffle(words);

        console.log("Dữ liệu ngẫu nhiên:", shuffledWords);

        // Hiển thị từ đầu tiên trong mảng đã xáo trộn
        if (shuffledWords.length > 0) {
            document.getElementById("currentWord").textContent = shuffledWords[0].word;
            document.getElementById("wordMeaning").textContent = shuffledWords[0].meaning;
            document.getElementById("wordPhonetic").textContent = shuffledWords[0].phonetic || "";
        } else {
            document.getElementById("currentWord").textContent = "Lỗi dữ liệu";
            document.getElementById("wordMeaning").textContent = "Không có từ nào để học";
            console.error("Không có dữ liệu từ database!");
        }
    </script>


    <script id="gameLogic">
        document.addEventListener("DOMContentLoaded", function() {
            const currentWordEl = document.getElementById("currentWord");
            const wordMeaningEl = document.getElementById("wordMeaning");
            const wordPhoneticEl = document.getElementById("wordPhonetic");
            const wordInput = document.getElementById("wordInput");
            const nextWordBtn = document.getElementById("nextWordBtn");
            const showHintBtn = document.getElementById("showHintBtn");
            const pronounceBtn = document.getElementById("pronounceBtn");
            const hintContainer = document.getElementById("hintContainer");
            const hintText = document.getElementById("hintText");
            const progressBar = document.getElementById("progressBar");
            const progressText = document.getElementById("progressText");
            const toast = document.getElementById("toast");
            const toastIcon = document.getElementById("toastIcon");
            const toastMessage = document.getElementById("toastMessage");
            const completionModal = document.getElementById("completionModal");
            const restartBtn = document.getElementById("restartBtn");
            const homeBtn = document.getElementById("homeBtn");

            // 🧩 Khai báo biến quan trọng
            let currentWordIndex = 0;
            let completedWords = 0;

            // 🚨 SỬA LỖI: Sử dụng shuffledWords.length để tính tổng số từ
            const totalWords = shuffledWords.length;
            let wrongAttempts = 0;

            function loadCurrentWord() {
                // ✅ SỬA LỖI: Lấy từ từ mảng đã xáo trộn
                const word = shuffledWords[currentWordIndex];
                currentWordEl.textContent = word.word;
                wordMeaningEl.textContent = word.meaning;
                wordPhoneticEl.textContent = word.phonetic || "";
                wordInput.value = "";
                wrongAttempts = 0;
                hintContainer.style.display = "none";
                wordInput.classList.remove("border-red-500", "error-shake", "success-glow");
            }

            function updateProgress() {
                const progress = (completedWords / totalWords) * 100;
                progressBar.style.width = progress + "%";
                progressText.textContent = `${completedWords}/${totalWords} từ`;
            }

            function showToast(message, isSuccess = true) {
                toastMessage.textContent = message;
                toastIcon.className = isSuccess ? "ri-check-line" : "ri-close-line";
                toast.classList.remove("translate-x-full");
                setTimeout(() => toast.classList.add("translate-x-full"), 2000);
            }

            function checkAnswer() {
                const userInput = wordInput.value.trim().toLowerCase();
                // ✅ SỬA LỖI: Lấy đáp án từ mảng đã xáo trộn
                const correctAnswer = shuffledWords[currentWordIndex].word.toLowerCase();

                if (userInput === correctAnswer) {
                    wordInput.classList.add("success-glow");
                    showToast("Chính xác!", true);
                    setTimeout(() => {
                        completedWords++;
                        updateProgress();
                        if (completedWords >= totalWords) {
                            completionModal.style.display = "flex";
                        } else {
                            nextWord();
                        }
                    }, 1000);
                } else {
                    wrongAttempts++;
                    wordInput.classList.add("error-shake", "border-red-500");
                    showToast("Sai rồi, thử lại nhé!", false);
                    if (wrongAttempts >= 2) showHint();
                    setTimeout(() => wordInput.classList.remove("error-shake"), 500);
                }
            }

            function showHint() {
                // ✅ SỬA LỖI: Lấy từ từ mảng đã xáo trộn
                const word = shuffledWords[currentWordIndex].word;
                const hintLength = Math.ceil(word.length / 3);
                hintText.textContent = word.substring(0, hintLength) + "...";
                hintContainer.style.display = "block";
            }

            function nextWord() {
                // ✅ SỬA LỖI: Tính toán index dựa trên độ dài mảng đã xáo trộn
                currentWordIndex = (currentWordIndex + 1) % shuffledWords.length;
                loadCurrentWord();
            }

            function pronounceWord() {
                // 🗣️ Phát âm bằng trình duyệt
                if ("speechSynthesis" in window) {
                    // ✅ SỬA LỖI: Phát âm từ từ mảng đã xáo trộn
                    const utterance = new SpeechSynthesisUtterance(shuffledWords[currentWordIndex].word);
                    utterance.lang = "en-US";
                    speechSynthesis.speak(utterance);
                } else {
                    alert("Trình duyệt của bạn không hỗ trợ phát âm!");
                }
            }

            // 🎯 Gắn sự kiện
            wordInput.addEventListener("keypress", (e) => e.key === "Enter" && checkAnswer());
            wordInput.addEventListener("input", () =>
                wordInput.classList.remove("success-glow", "border-red-500", "error-shake")
            );
            nextWordBtn.addEventListener("click", nextWord);
            showHintBtn.addEventListener("click", showHint);
            pronounceBtn.addEventListener("click", pronounceWord);
            restartBtn.addEventListener("click", function() {
                currentWordIndex = 0;
                completedWords = 0;
                completionModal.style.display = "none";
                loadCurrentWord();
                updateProgress();
            });
            homeBtn.addEventListener("click", () => (window.location.href = "/"));
            document.getElementById("backBtn").addEventListener("click", function() {
                window.history.back();
            });

            // 🚀 Bắt đầu (Chỉ chạy khi có dữ liệu)
            if (totalWords > 0) {
                loadCurrentWord();
                updateProgress();
            }
        });
    </script>
@endsection
