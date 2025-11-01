@extends('flashcard.master')
@section('content')

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Luyện Tập Từ Vựng - Flashcard</title>
        <script src="https://cdn.tailwindcss.com/3.4.16"></script>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
            rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" />
        <header class="w-full bg-white/80 backdrop-blur-md border-b border-gray-200 shadow-sm">
            <div class="max-w-4xl mx-auto px-6 py-4 flex items-center justify-between">

                <!-- Nút quay lại -->
                <button id="backBtn"
                    class="w-10 h-10 flex items-center justify-center rounded-lg bg-blue-500 hover:bg-blue-600 
                   text-white transition-all duration-300 shadow-md hover:shadow-lg">
                    <i class="ri-arrow-left-line text-xl"></i>
                </button>

                <!-- Tiến trình -->
                <div class="flex-1 mx-6">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-600 font-medium tracking-wide">Tiến trình</span>
                        <span id="questionCounter" class="text-sm font-semibold text-gray-800">1/20</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2 shadow-inner">
                        <div id="progressBar"
                            class="h-2 rounded-full bg-gradient-to-r from-blue-500 to-blue-400 shadow-[0_0_8px_rgba(59,130,246,0.5)] transition-all duration-500 ease-out"
                            style="width: 5%"></div>
                    </div>
                </div>

                <!-- Thông tin phần -->
                <div class="text-right">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Phần</div>
                    <div id="sectionIndicator" class="text-sm font-semibold text-gray-800">
                        Trắc nghiệm
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 flex items-center justify-center p-6 min-h-screen bg-gray-50 text-gray-800 font-poppins">
            <div class="w-full max-w-2xl space-y-6">

                <!-- Question Card -->
                <div id="questionCard"
                    class="bg-white rounded-3xl p-10 shadow-xl border border-gray-200 transition-all hover:scale-[1.01] duration-300">

                    <!-- Section 1 -->
                    <div id="section1" class="text-center">
                        <div class="mb-3">
                            <span class="inline-block px-4 py-1 bg-blue-100 text-blue-600 text-sm rounded-full font-medium">
                                Trắc nghiệm
                            </span>
                        </div>
                        <h2 class="text-2xl font-light mb-6 text-gray-800">
                            Chọn từ tiếng Anh phù hợp
                        </h2>
                        <div id="vietnameseMeaning"
                            class="text-3xl font-bold text-gray-900 mb-8 leading-relaxed tracking-wide">
                            Sự thông minh, trí tuệ
                        </div>

                    </div>

                    <!-- Section 2 -->
                    <div id="section2" class="text-center hidden">
                        <div class="mb-3">
                            <span class="inline-block px-4 py-1 bg-blue-100 text-blue-600 text-sm rounded-full font-medium">
                                Nghe - Viết
                            </span>
                        </div>
                        <h2 class="text-2xl font-semibold mb-6 text-gray-800">Nghe và viết lại từ</h2>
                        <div class="mb-8">
                            <button id="playAudioBtn"
                                class="w-24 h-24 mx-auto bg-gradient-to-br from-blue-500 to-blue-400 rounded-full flex items-center justify-center hover:scale-105 transition-transform shadow-lg text-white">
                                <i class="ri-volume-up-line text-4xl text-blue-600"></i>
                            </button>
                            <p class="text-gray-500 mt-4 italic">Nhấn để nghe từ</p>
                        </div>
                        <div class="mb-6">
                            <input id="wordInput" type="text" placeholder="Nhập từ bạn nghe được..."
                                class="w-full bg-gray-50 border border-gray-300 rounded-xl px-5 py-4 text-gray-800 placeholder-gray-400 
                               focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-300 text-center text-xl shadow-inner" />
                            <div id="hint" class="text-gray-500 mt-2 text-sm">
                                Gợi ý: in___
                            </div>
                        </div>
                        <button id="listenAgainBtn"
                            class="px-8 py-3 rounded-xl text-white font-medium hover:scale-105 transition-transform shadow-md bg-blue-500 hover:bg-blue-600">
                            <i class="ri-refresh-line mr-2"></i>Nghe lại
                        </button>
                    </div>

                    <!-- Section 3 -->
                    <div id="section3" class="text-center hidden">
                        <div class="mb-3">
                            <span
                                class="inline-block px-4 py-1 bg-green-100 text-green-600 text-sm rounded-full font-medium">
                                Điền từ
                            </span>
                        </div>
                        <h2 class="text-2xl font-semibold mb-6 text-gray-800">Điền từ vào chỗ trống</h2>
                        <div id="sentenceExample"
                            class="text-xl text-gray-700 mb-8 leading-relaxed bg-gray-50 p-4 rounded-xl border border-gray-200">
                            Her
                            <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded">____</span>
                            helped her solve the complex problem quickly.
                        </div>
                    </div>
                </div>

                <!-- Options -->
                <div id="optionsContainer" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <button
                        class="option-btn bg-white border border-gray-300 hover:border-blue-500 hover:bg-blue-50 rounded-xl p-5 text-left transition-all duration-200 hover:shadow-md">
                        <span class="text-lg font-semibold text-gray-800">intelligence</span>
                    </button>
                    <button
                        class="option-btn bg-white border border-gray-300 hover:border-blue-500 hover:bg-blue-50 rounded-xl p-5 text-left transition-all duration-200 hover:shadow-md">
                        <span class="text-lg font-semibold text-gray-800">knowledge</span>
                    </button>
                    <button
                        class="option-btn bg-white border border-gray-300 hover:border-blue-500 hover:bg-blue-50 rounded-xl p-5 text-left transition-all duration-200 hover:shadow-md">
                        <span class="text-lg font-semibold text-gray-800">wisdom</span>
                    </button>
                    <button
                        class="option-btn bg-white border border-gray-300 hover:border-blue-500 hover:bg-blue-50 rounded-xl p-5 text-left transition-all duration-200 hover:shadow-md">
                        <span class="text-lg font-semibold text-gray-800">experience</span>
                    </button>
                </div>

                <!-- Input Container -->
                <div id="inputContainer" class="hidden">
                    <button id="checkAnswerBtn"
                        class="w-full py-4 rounded-xl text-white font-semibold hover:scale-105 transition-transform shadow-lg bg-blue-500 hover:bg-blue-600">
                        Kiểm tra đáp án
                    </button>
                </div>

                <!-- Feedback -->
                <div id="feedback"
                    class="bg-gray-50 rounded-xl p-5 hidden border border-gray-200 shadow-inner text-gray-800">
                    <div id="feedbackContent"></div>
                </div>

                <!-- Navigation -->
                <div class="flex justify-between items-center pt-2">
                    <div id="scoreDisplay" class="text-gray-500 text-sm">
                        <span class="text-green-600 font-semibold text-lg" id="correctCount">0</span>
                        / <span id="totalCount" class="text-gray-700">0</span> đúng
                    </div>
                    <button id="nextBtn"
                        class="px-8 py-3 rounded-xl text-white font-semibold hover:scale-105 transition-transform shadow-lg bg-blue-500 hover:bg-blue-600 disabled:opacity-50 disabled:cursor-not-allowed">
                        Tiếp theo
                    </button>
                </div>
            </div>
        </main>

        <!-- Results Modal -->
        <div id="resultsModal"
            class="fixed inset-0 modal-backdrop hidden items-center justify-center z-50 backdrop-blur-md bg-black/40">
            <div class="bg-white rounded-3xl p-10 max-w-md w-full mx-4 shadow-2xl border border-gray-200 text-center">
                <div id="achievementIcon" class="w-20 h-20 mx-auto mb-6">
                    <i class="ri-trophy-fill text-6xl text-yellow-400 drop-shadow-lg"></i>
                </div>
                <h3 class="text-3xl font-bold mb-4 text-gray-800">Hoàn thành bài luyện tập!</h3>

                <!-- Progress Circle -->
                <div class="relative w-32 h-32 mx-auto mb-6">
                    <svg class="w-32 h-32 transform -rotate-90">
                        <circle cx="64" cy="64" r="45" stroke="#e5e7eb" stroke-width="8" fill="none">
                        </circle>
                        <circle id="progressCircle" cx="64" cy="64" r="45" stroke="url(#gradient)"
                            stroke-width="8" fill="none" class="progress-circle" stroke-linecap="round"></circle>
                        <defs>
                            <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" style="stop-color: #3B82F6" />
                                <stop offset="100%" style="stop-color: #60A5FA" />
                            </linearGradient>
                        </defs>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span id="percentageText" class="text-3xl font-extrabold text-gray-800">85%</span>
                    </div>
                </div>

                <div class="mb-6">
                    <p class="text-gray-500 mb-2">Kết quả của bạn</p>
                    <p class="text-xl font-semibold text-gray-800">
                        <span id="finalCorrect" class="text-green-600">17</span> /
                        <span id="finalTotal" class="text-gray-700">20</span> câu đúng
                    </p>
                </div>

                <div class="flex gap-4">
                    <button id="retryBtn"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 py-3 rounded-xl text-gray-800 font-medium transition-all shadow-sm">
                        Làm lại
                    </button>
                    <button id="backBtn"
                        class="flex-1 py-3 rounded-xl text-white font-medium hover:scale-105 transition-transform shadow-lg bg-blue-500 hover:bg-blue-600">
                        Về trang chủ
                    </button>
                </div>
            </div>
        </div>

        <script>
            const quizData = {
                section1: @json($section1),
                section2: @json($section2),
                section3: @json($section3),
            };

            // let currentSection = 1;
            let currentQuestion = 0;
            let correctAnswers = 0;
            let totalQuestions = 0;
            let isAnswered = false;


            let allSections = [1, 2, 3]; // Danh sách các Section
            let randomSectionOrder = []; // Thứ tự ngẫu nhiên
            let currentSectionIndex = 0;
        </script>


        <script id="quiz-logic">
            document.addEventListener("DOMContentLoaded", function() {
                initializeQuiz();
                setupEventListeners();
            });
            // Hàm xáo trộn mảng (Fisher-Yates shuffle algorithm)
            function shuffleArray(array) {
                for (let i = array.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [array[i], array[j]] = [array[j], array[i]];
                }
                return array;
            }

            function initializeQuiz() {
                // 1. Tính tổng số câu hỏi một lần
                totalQuestions =
                    quizData.section1.length +
                    quizData.section2.length +
                    quizData.section3.length;

                // 2. Xáo trộn thứ tự các Section
                randomSectionOrder = shuffleArray(allSections);
                currentSectionIndex = 0;
                currentQuestion = 0; // Bắt đầu từ câu hỏi đầu tiên của Section đầu tiên

                // 3. Hiển thị Section đầu tiên
                loadCurrentSection();
                updateProgress();
            }

            function loadCurrentSection() {
                const section = randomSectionOrder[currentSectionIndex];

                // Gán lại currentSection để logic selectOption và checkTypedAnswer vẫn dùng được
                currentSection = section;

                // Ẩn tất cả các section trước khi hiển thị cái mới
                document.getElementById("section1").classList.add("hidden");
                document.getElementById("section2").classList.add("hidden");
                document.getElementById("section3").classList.add("hidden");

                if (section === 1 || section === 3) { // Cả 1 và 3 đều dùng options (trắc nghiệm)
                    if (section === 1) {
                        document.getElementById("section1").classList.remove("hidden");
                        document.getElementById("sectionIndicator").textContent = "Trắc nghiệm";
                        loadQuestion1();
                    } else { // section === 3
                        document.getElementById("section3").classList.remove("hidden");
                        document.getElementById("sectionIndicator").textContent = "Điền từ";
                        loadQuestion3();
                    }
                    document.getElementById("optionsContainer").classList.remove("hidden");
                    document.getElementById("inputContainer").classList.add("hidden");
                } else if (section === 2) {
                    document.getElementById("section2").classList.remove("hidden");
                    document.getElementById("sectionIndicator").textContent = "Nghe - Viết";
                    document.getElementById("optionsContainer").classList.add("hidden");
                    document.getElementById("inputContainer").classList.remove("hidden");
                    loadQuestion2();
                }
            }

            function setupEventListeners() {
                document
                    .getElementById("nextBtn")
                    .addEventListener("click", nextQuestion);
                document
                    .getElementById("playAudioBtn")
                    .addEventListener("click", playAudio);
                document
                    .getElementById("listenAgainBtn")
                    .addEventListener("click", playAudio);
                document
                    .getElementById("checkAnswerBtn")
                    .addEventListener("click", checkTypedAnswer);
                document
                    .getElementById("retryBtn")
                    .addEventListener("click", restartQuiz);
                document.getElementById("backBtn").addEventListener("click", goBack);

                const optionBtns = document.querySelectorAll(".option-btn");
                optionBtns.forEach((btn) => {
                    btn.addEventListener("click", () => selectOption(btn));
                });

                document
                    .getElementById("wordInput")
                    .addEventListener("keypress", function(e) {
                        if (e.key === "Enter") {
                            checkTypedAnswer();
                        }
                    });
            }

            function showSection1() {
                document.getElementById("section1").classList.remove("hidden");
                document.getElementById("section2").classList.add("hidden");
                document.getElementById("section3").classList.add("hidden");
                document.getElementById("optionsContainer").classList.remove("hidden");
                document.getElementById("inputContainer").classList.add("hidden");
                document.getElementById("sectionIndicator").textContent = "Trắc nghiệm";

                loadQuestion1();
            }

            function showSection2() {
                document.getElementById("section1").classList.add("hidden");
                document.getElementById("section2").classList.remove("hidden");
                document.getElementById("section3").classList.add("hidden");
                document.getElementById("optionsContainer").classList.add("hidden");
                document.getElementById("inputContainer").classList.remove("hidden");
                document.getElementById("sectionIndicator").textContent = "Nghe - Viết";

                currentQuestion = 0;
                loadQuestion2();
            }

            function showSection3() {
                document.getElementById("section1").classList.add("hidden");
                document.getElementById("section2").classList.add("hidden");
                document.getElementById("section3").classList.remove("hidden");
                document.getElementById("optionsContainer").classList.remove("hidden");
                document.getElementById("inputContainer").classList.add("hidden");
                document.getElementById("sectionIndicator").textContent = "Điền từ";

                currentQuestion = 0;
                loadQuestion3();
            }

            function loadQuestion1() {
                const question = quizData.section1[currentQuestion];
                document.getElementById("vietnameseMeaning").textContent =
                    question.vietnamese;

                const optionBtns = document.querySelectorAll(".option-btn span");
                question.options.forEach((option, index) => {
                    optionBtns[index].textContent = option;
                });

                resetOptions();
            }

            function loadQuestion2() {
                const question = quizData.section2[currentQuestion];
                document.getElementById("hint").textContent = `Gợi ý: ${question.hint}`;
                document.getElementById("wordInput").value = "";
                document.getElementById("wordInput").focus();
            }

            function loadQuestion3() {
                const question = quizData.section3[currentQuestion];
                document.getElementById("sentenceExample").innerHTML =
                    question.sentence.replace(
                        "_____",
                        '<span class="bg-primary bg-opacity-30 px-2 py-1 rounded">____</span>'
                    );

                const optionBtns = document.querySelectorAll(".option-btn span");
                question.options.forEach((option, index) => {
                    optionBtns[index].textContent = option;
                });

                resetOptions();
            }

            function selectOption(selectedBtn) {
                if (isAnswered) return;

                const selectedAnswer = selectedBtn.querySelector("span").textContent;
                let correctAnswer;

                if (currentSection === 1) {
                    correctAnswer = quizData.section1[currentQuestion].correct;
                } else if (currentSection === 3) {
                    correctAnswer = quizData.section3[currentQuestion].correct;
                }

                isAnswered = true;
                totalQuestions++;

                if (selectedAnswer === correctAnswer) {
                    selectedBtn.classList.add("option-correct");
                    correctAnswers++;
                    showFeedback(true);
                } else {
                    selectedBtn.classList.add("option-incorrect");
                    const correctBtn = Array.from(
                        document.querySelectorAll(".option-btn")
                    ).find(
                        (btn) => btn.querySelector("span").textContent === correctAnswer
                    );
                    if (correctBtn) {
                        correctBtn.classList.add("option-correct");
                    }
                    showFeedback(false);
                }

                updateScore();
                document.getElementById("nextBtn").disabled = false;
            }

            function playAudio() {
                const question = quizData.section2[currentQuestion];
                const utterance = new SpeechSynthesisUtterance(question.word);
                utterance.rate = 0.8;
                utterance.pitch = 1;
                speechSynthesis.speak(utterance);

                const btn = document.getElementById("playAudioBtn");
                btn.classList.add("audio-wave");
                setTimeout(() => btn.classList.remove("audio-wave"), 1500);
            }

            function checkTypedAnswer() {
                const userInput = document
                    .getElementById("wordInput")
                    .value.trim()
                    .toLowerCase();
                const correctAnswer =
                    quizData.section2[currentQuestion].word.toLowerCase();

                if (isAnswered) return;

                isAnswered = true;
                totalQuestions++;

                if (userInput === correctAnswer) {
                    correctAnswers++;
                    showFeedback(true, true);
                    playAudio();
                } else {
                    showFeedback(false, true);
                }

                updateScore();
                document.getElementById("nextBtn").disabled = false;
            }

            function showFeedback(isCorrect, isTyping = false) {
                const feedback = document.getElementById("feedback");
                const content = document.getElementById("feedbackContent");

                if (isCorrect) {
                    let word = null;
                    if (currentSection === 1) {
                        word = quizData.section1[currentQuestion].correct;
                    } else if (currentSection === 2) {
                        word = quizData.section2[currentQuestion].word;
                    } else if (currentSection === 3) {
                        word = quizData.section3[currentQuestion].correct;
                    }

                    // Gửi request cập nhật về server
                    // fetch("/quiz/update", {
                    //     method: "POST",
                    //     headers: {
                    //         "Content-Type": "application/json",
                    //         "X-CSRF-TOKEN": document
                    //             .querySelector('meta[name="csrf-token"]')
                    //             .getAttribute("content"),
                    //     },
                    //     body: JSON.stringify({
                    //         word: word,
                    //     }),
                    // })
                    if (currentSection === 2) {
                        const question = quizData.section2[currentQuestion];
                        content.innerHTML = `
                        <div class="flex items-center text-green-400 mb-2">
                            <i class="ri-check-line text-xl mr-2"></i>
                            <span class="font-semibold">Chính xác!</span>
                        </div>
                        <p class="text-gray-300">Nghĩa: <span class="font-medium">${question.meaning}</span></p>
                    `;
                    } else if (currentSection === 3) {
                        const question = quizData.section3[currentQuestion];
                        content.innerHTML = `
                        <div class="flex items-center text-green-400 mb-2">
                            <i class="ri-check-line text-xl mr-2"></i>
                            <span class="font-semibold">Chính xác!</span>
                        </div>
                        <p class="text-gray-300 mb-2">Câu đầy đủ: <span class="font-medium">${question.sentence.replace(
                          "_____",
                          question.correct
                        )}</span></p>
                        <p class="text-gray-400 text-sm">Dịch: ${
                          question.translation
                        }</p>
                    `;
                    } else {
                        content.innerHTML = `
                        <div class="flex items-center text-green-400">
                            <i class="ri-check-line text-xl mr-2"></i>
                            <span class="font-semibold">Chính xác!</span>
                        </div>
                    `;
                    }
                } else {
                    let correctAnswer;
                    if (currentSection === 1) {
                        correctAnswer = quizData.section1[currentQuestion].correct;
                    } else if (currentSection === 2) {
                        correctAnswer = quizData.section2[currentQuestion].word;
                    } else if (currentSection === 3) {
                        correctAnswer = quizData.section3[currentQuestion].correct;
                    }

                    content.innerHTML = `
                    <div class="flex items-center text-red-400 mb-2">
                        <i class="ri-close-line text-xl mr-2"></i>
                        <span class="font-semibold">Sai rồi!</span>
                    </div>
                    <p class="text-gray-300">Đáp án đúng: <span class="font-medium">${correctAnswer}</span></p>
                `;

                    if (currentSection === 3) {
                        const question = quizData.section3[currentQuestion];
                        content.innerHTML += `<p class="text-gray-400 text-sm mt-2">Dịch: ${question.translation}</p>`;
                    }
                }

                feedback.classList.remove("hidden");
            }

            function nextQuestion() {
                document.getElementById("feedback").classList.add("hidden");
                isAnswered = false;
                document.getElementById("nextBtn").disabled = true;

                const currentSectionId = randomSectionOrder[currentSectionIndex];
                let sectionData;
                if (currentSectionId === 1) sectionData = quizData.section1;
                else if (currentSectionId === 2) sectionData = quizData.section2;
                else if (currentSectionId === 3) sectionData = quizData.section3;

                currentQuestion++;

                if (currentQuestion >= sectionData.length) {
                    // Hoàn thành Section hiện tại
                    currentSectionIndex++;
                    currentQuestion = 0; // Reset câu hỏi cho Section mới

                    if (currentSectionIndex >= randomSectionOrder.length) {
                        // Hoàn thành tất cả các Sections
                        showResults();
                        return;
                    } else {
                        // Chuyển sang Section tiếp theo trong thứ tự ngẫu nhiên
                        loadCurrentSection();
                    }
                } else {
                    // Chuyển sang câu hỏi tiếp theo trong cùng Section
                    loadCurrentSection();
                }

                updateProgress();
            }

            function updateProgress() {
                // totalQuestions đã được tính trong initializeQuiz()
                let completedQuestions = 0;

                // Tính số câu hỏi đã hoàn thành trong các Section trước
                for (let i = 0; i < currentSectionIndex; i++) {
                    const sectionId = randomSectionOrder[i];
                    if (sectionId === 1) completedQuestions += quizData.section1.length;
                    else if (sectionId === 2) completedQuestions += quizData.section2.length;
                    else if (sectionId === 3) completedQuestions += quizData.section3.length;
                }

                // Cộng thêm số câu hỏi đã hoàn thành trong Section hiện tại
                completedQuestions += currentQuestion;

                const progress = (completedQuestions / totalQuestions) * 100;
                document.getElementById("progressBar").style.width = `${progress}%`;

                // Số hiển thị trên UI là (số câu đã hoàn thành + 1) / Tổng số câu
                document.getElementById("questionCounter").textContent = `${
        completedQuestions + 1
    }/${totalQuestions}`;
            }

            function updateScore() {
                document.getElementById("correctCount").textContent = correctAnswers;
                document.getElementById("totalCount").textContent = totalQuestions;
            }

            function resetOptions() {
                const optionBtns = document.querySelectorAll(".option-btn");
                optionBtns.forEach((btn) => {
                    btn.classList.remove("option-correct", "option-incorrect");
                });
                document.getElementById("nextBtn").disabled = true;
            }

            function showResults() {
                const percentage = Math.round((correctAnswers / totalQuestions) * 100);

                document.getElementById("finalCorrect").textContent = correctAnswers;
                document.getElementById("finalTotal").textContent = totalQuestions;
                document.getElementById(
                    "percentageText"
                ).textContent = `${percentage}%`;

                const circle = document.getElementById("progressCircle");
                const offset = 283 - (283 * percentage) / 100;
                circle.style.strokeDashoffset = offset;

                const icon = document.getElementById("achievementIcon");
                if (percentage >= 90) {
                    icon.innerHTML =
                        '<i class="ri-trophy-fill text-6xl text-yellow-400"></i>';
                } else if (percentage >= 70) {
                    icon.innerHTML =
                        '<i class="ri-medal-fill text-6xl text-gray-300"></i>';
                } else {
                    icon.innerHTML =
                        '<i class="ri-award-fill text-6xl text-orange-400"></i>';
                }

                document.getElementById("resultsModal").classList.remove("hidden");
                document.getElementById("resultsModal").classList.add("flex");
            }

            function restartQuiz() {
                currentSection = 1;
                currentQuestion = 0;
                correctAnswers = 0;
                totalQuestions = 0;
                isAnswered = false;

                document.getElementById("resultsModal").classList.add("hidden");
                document.getElementById("resultsModal").classList.remove("flex");

                showSection1();
                updateProgress();
                updateScore();
            }

            function goHome() {
                window.location.href = "/";
            }

            function goBack() {
                window.history.back();
            }
        </script>
        <script>
            document.getElementById('backBtn').addEventListener('click', function() {
                window.location.href = "{{ url('/newdeck') }}"; // về trang chủ
            });
        </script>
    @endsection
