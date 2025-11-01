@extends('flashcard.master')
@section('content')
    {{-- trang nối từ --}}

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Nối Từ - Trò Chơi Học Từ Vựng</title>
        <script src="https://cdn.tailwindcss.com/3.4.16"></script>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" rel="stylesheet" />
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
                        },
                    },
                },
            };
        </script>
        <style>
            :where([class^="ri-"])::before {
                content: "\f3c2";
            }

            body {
                font-family: "Poppins", sans-serif;
            }

            .neon-glow {
                text-shadow: 0 0 10px rgba(59, 130, 246, 0.5),
                    0 0 20px rgba(59, 130, 246, 0.3), 0 0 30px rgba(59, 130, 246, 0.2);
            }

            .card-glow {
                box-shadow: 0 0 20px rgba(59, 130, 246, 0.1),
                    0 4px 20px rgba(0, 0, 0, 0.3);
            }

            .card-selected {
                box-shadow: 0 0 30px rgba(59, 130, 246, 0.6),
                    0 0 60px rgba(59, 130, 246, 0.3);
                animation: pulse 1.5s infinite;
            }

            .card-correct {
                box-shadow: 0 0 30px rgba(34, 197, 94, 0.6),
                    0 0 60px rgba(34, 197, 94, 0.3);
            }

            .card-wrong {
                animation: shake 0.5s ease-in-out;
                box-shadow: 0 0 30px rgba(239, 68, 68, 0.6),
                    0 0 60px rgba(239, 68, 68, 0.3);
            }

            @keyframes pulse {

                0%,
                100% {
                    transform: scale(1);
                }

                50% {
                    transform: scale(1.05);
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

            @keyframes drawLine {
                0% {
                    stroke-dashoffset: 1000;
                }

                100% {
                    stroke-dashoffset: 0;
                }
            }

            .line-animation {
                stroke-dasharray: 1000;
                animation: drawLine 0.8s ease-out forwards;
            }

            .bg-gradient-game {
                background: linear-gradient(135deg,
                        #1e1b4b 0%,
                        #312e81 25%,
                        #4c1d95 50%,
                        #581c87 75%,
                        #1e1b4b 100%);
            }

            .card-gradient {
                background: linear-gradient(135deg,
                        rgba(59, 130, 246, 0.1) 0%,
                        rgba(139, 92, 246, 0.1) 100%);
                border: 1px solid rgba(59, 130, 246, 0.2);
            }

            .button-gradient {
                background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            }

            .particles {
                position: absolute;
                width: 100%;
                height: 100%;
                overflow: hidden;
                z-index: 0;
            }

            .particle {
                position: absolute;
                width: 2px;
                height: 2px;
                background: rgba(59, 130, 246, 0.3);
                border-radius: 50%;
                animation: float 6s infinite linear;
            }

            @keyframes float {
                0% {
                    transform: translateY(100vh) rotate(0deg);
                    opacity: 0;
                }

                10% {
                    opacity: 1;
                }

                90% {
                    opacity: 1;
                }

                100% {
                    transform: translateY(-10vh) rotate(360deg);
                    opacity: 0;
                }
            }

            .game-container {
                min-height: 100vh;
                position: relative;
            }

            .connection-line {
                stroke: url(#lineGradient);
                stroke-width: 3;
                fill: none;
                filter: drop-shadow(0 0 8px rgba(59, 130, 246, 0.6));
            }

            @media (max-width: 768px) {
                .mobile-layout {
                    flex-direction: column;
                    gap: 2rem;
                }

                .mobile-cards {
                    width: 100%;
                    max-width: 400px;
                }
            }
        </style>
    </head>
    <div class="game-container relative">
        <div class="particles">
            <div class="particle" style="left: 10%; animation-delay: 0s"></div>
            <div class="particle" style="left: 20%; animation-delay: 1s"></div>
            <div class="particle" style="left: 30%; animation-delay: 2s"></div>
            <div class="particle" style="left: 40%; animation-delay: 3s"></div>
            <div class="particle" style="left: 50%; animation-delay: 4s"></div>
            <div class="particle" style="left: 60%; animation-delay: 5s"></div>
            <div class="particle" style="left: 70%; animation-delay: 0.5s"></div>
            <div class="particle" style="left: 80%; animation-delay: 1.5s"></div>
            <div class="particle" style="left: 90%; animation-delay: 2.5s"></div>
        </div>

        <div class="relative z-10 min-h-screen flex flex-col">
            <header class="text-center py-8 md:py-12">
                <div class="flex justify-between items-center w-full">
                    <!-- Nút Trở lại -->
                    <button id="btnPrev"
                        class="flex items-center gap-2 bg-blue-500 text-white font-semibold px-6 py-2 rounded-lg
                         hover:bg-blue-600 active:bg-blue-700 transition">
                        <i class="ri-arrow-left-line text-xl"></i>
                        Trở lại
                    </button>

                    <!-- Nút Tiếp theo -->
                    <button id="restartGame"
                        class="flex items-center gap-2 bg-green-500 text-white font-semibold px-6 py-2 rounded-lg
                          hover:bg-green-600 active:bg-green-700 transition">
                        Tiếp theo
                        <i class="ri-arrow-right-line text-xl"></i>
                    </button>
                </div>

                <div>
                    <h1 class="text-4xl md:text-6xl font-bold neon-glow mb-4">Nối từ</h1>
                    <p class="text-lg md:text-xl text-gray-300 font-medium">
                        Trò chơi học từ vựng thông minh
                    </p>
                </div>
            </header>

            <main class="flex-1 flex items-center justify-center px-4 pb-8">
                <div class="w-full max-w-6xl">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-8 md:gap-16 mobile-layout"
                        id="gameArea">
                        <div class="flex flex-col gap-4 w-full md:w-80 mobile-cards">
                            <h2 class="text-xl font-semibold text-center mb-2 text-blue-300">
                                Từ vựng tiếng Anh
                            </h2>
                            @foreach ($vocabularies as $vocabulary)
                                <div class="word-card card-gradient card-glow rounded-lg p-4 cursor-pointer transition-all duration-300 hover:scale-105"
                                    data-word="{{ $vocabulary->word }}" data-side="left">
                                    <span class="text-lg font-medium">{{ $vocabulary->word }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex flex-col gap-4 w-full md:w-80 mobile-cards">
                            <h2 class="text-xl font-semibold text-center mb-2 text-purple-300">
                                Nghĩa tiếng Việt
                            </h2>
                            @foreach ($vocabularies as $vocabulary)
                                <div class="word-card card-gradient card-glow rounded-lg p-4 cursor-pointer transition-all duration-300 hover:scale-105"
                                    data-word="{{ $vocabulary->word }}" data-side="right">
                                    <span class="text-lg font-medium">{{ $vocabulary->vocabularyDetail?->meaning }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="text-center mt-12">
                        <button id="resetBtn"
                            class="button-gradient !rounded-button px-8 py-3 font-semibold text-white transition-all duration-300 hover:scale-105 hover:shadow-lg whitespace-nowrap flex items-center gap-2 mx-auto">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-refresh-line"></i>
                            </div>
                            Chơi lại
                        </button>
                    </div>
                </div>
            </main>
        </div>

        <svg class="absolute top-0 left-0 w-full h-full pointer-events-none z-20" id="connectionSvg">
            <defs>
                <linearGradient id="lineGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" style="stop-color: #3b82f6; stop-opacity: 1" />
                    <stop offset="100%" style="stop-color: #8b5cf6; stop-opacity: 1" />
                </linearGradient>
            </defs>
        </svg>
    </div>

    <script id="gameLogic">
        document.addEventListener("DOMContentLoaded", function() {
            let selectedCard = null;
            let connections = [];
            let correctPairs = 0;
            const totalPairs = 6;

            const cards = document.querySelectorAll(".word-card");
            const resetBtn = document.getElementById("resetBtn");
            const svg = document.getElementById("connectionSvg");

            function playSuccessSound() {
                const audioContext = new(window.AudioContext ||
                    window.webkitAudioContext)();
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();

                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);

                oscillator.frequency.setValueAtTime(523.25, audioContext.currentTime);
                oscillator.frequency.setValueAtTime(
                    659.25,
                    audioContext.currentTime + 0.1
                );
                oscillator.frequency.setValueAtTime(
                    783.99,
                    audioContext.currentTime + 0.2
                );

                gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(
                    0.01,
                    audioContext.currentTime + 0.3
                );

                oscillator.start(audioContext.currentTime);
                oscillator.stop(audioContext.currentTime + 0.3);
            }

            function drawConnection(card1, card2, isCorrect = true) {
                const rect1 = card1.getBoundingClientRect();
                const rect2 = card2.getBoundingClientRect();
                const svgRect = svg.getBoundingClientRect();

                const x1 = rect1.right - svgRect.left;
                const y1 = rect1.top + rect1.height / 2 - svgRect.top;
                const x2 = rect2.left - svgRect.left;
                const y2 = rect2.top + rect2.height / 2 - svgRect.top;

                const line = document.createElementNS(
                    "http://www.w3.org/2000/svg",
                    "path"
                );
                const controlX = (x1 + x2) / 2;
                const pathData = `M ${x1} ${y1} Q ${controlX} ${y1} ${x2} ${y2}`;

                line.setAttribute("d", pathData);
                line.setAttribute(
                    "class",
                    isCorrect ? "connection-line line-animation" : "connection-line"
                );
                line.setAttribute(
                    "stroke",
                    isCorrect ? "url(#lineGradient)" : "#EF4444"
                );

                svg.appendChild(line);

                if (isCorrect) {
                    connections.push({
                        card1: card1,
                        card2: card2,
                        line: line,
                    });
                } else {
                    setTimeout(() => {
                        svg.removeChild(line);
                    }, 1000);
                }
            }

            function handleCardClick(card) {
                if (card.classList.contains("card-correct")) return;

                if (!selectedCard) {
                    selectedCard = card;
                    card.classList.add("card-selected");
                } else if (selectedCard === card) {
                    selectedCard.classList.remove("card-selected");
                    selectedCard = null;
                } else {
                    const word1 = selectedCard.dataset.word;
                    const word2 = card.dataset.word;
                    const side1 = selectedCard.dataset.side;
                    const side2 = card.dataset.side;

                    if (side1 !== side2 && word1 === word2) {
                        selectedCard.classList.remove("card-selected");
                        selectedCard.classList.add("card-correct");
                        card.classList.add("card-correct");

                        drawConnection(selectedCard, card, true);
                        playSuccessSound();

                        correctPairs++;

                        if (correctPairs === totalPairs) {
                            setTimeout(() => {
                                alert("🎉 Chúc mừng! Bạn đã hoàn thành trò chơi!");
                            }, 500);
                        }
                    } else {
                        selectedCard.classList.remove("card-selected");
                        selectedCard.classList.add("card-wrong");
                        card.classList.add("card-wrong");

                        if (side1 !== side2) {
                            drawConnection(selectedCard, card, false);
                        }

                        setTimeout(() => {
                            selectedCard.classList.remove("card-wrong");
                            card.classList.remove("card-wrong");
                        }, 500);
                    }

                    selectedCard = null;
                }
            }

            function resetGame() {
                selectedCard = null;
                correctPairs = 0;
                connections = [];

                cards.forEach((card) => {
                    card.classList.remove(
                        "card-selected",
                        "card-correct",
                        "card-wrong"
                    );
                });

                svg.innerHTML = `
                    <defs>
                        <linearGradient id="lineGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" style="stop-color:#3B82F6;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#8B5CF6;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                `;

                const rightCards = Array.from(
                    document.querySelectorAll('[data-side="right"]')
                );
                rightCards.sort(() => Math.random() - 0.5);

                const rightContainer = rightCards[0].parentElement;
                const title = rightContainer.querySelector("h2");
                rightContainer.innerHTML = "";
                rightContainer.appendChild(title);
                rightCards.forEach((card) => rightContainer.appendChild(card));
            }

            cards.forEach((card) => {
                card.addEventListener("click", () => handleCardClick(card));
            });

            resetBtn.addEventListener("click", resetGame);

            resetGame();
        });
    </script>

    <script id="responsiveHandler">
        document.addEventListener("DOMContentLoaded", function() {
            function handleResize() {
                const svg = document.getElementById("connectionSvg");
                if (svg) {
                    svg.innerHTML = `
                        <defs>
                            <linearGradient id="lineGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" style="stop-color:#3B82F6;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#8B5CF6;stop-opacity:1" />
                            </linearGradient>
                        </defs>
                    `;
                }
            }

            window.addEventListener("resize", handleResize);
        });

        document.getElementById("btnPrev").addEventListener("click", () => {
            window.history.back();
        });
        document.getElementById("restartGame").addEventListener("click", function() {
            window.location.reload();
        });
    </script>
@endsection
