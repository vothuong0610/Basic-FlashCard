@extends('flashcard.master')
@section('content')
    <style>
        .active-btn {
            color: rgb(37 99 235);
            /* giống hover:text-blue-600 */
            background: linear-gradient(to right, #dbeafe, #eff6ff);
            /* hover:bg-gradient-to-r */
        }

        .dark .active-btn {
            color: rgb(96 165 250);
            /* dark:hover:text-blue-400 */
            background: linear-gradient(to right, rgba(37, 99, 235, 0.3), rgba(59, 130, 246, 0.2));
        }

        .active-btn::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: #3b82f6;
            /* after:bg-blue-500 */
        }



        .cardtongle {
            margin-top: -50px;
            width: 420px;
            max-width: 95vw;
            border-radius: 14px;
            padding: 20px;
        }

        h1 {
            font-size: 18px;
            margin: 0 0 8px 0;
        }

        p.sub {
            margin: 0 0 18px 0;
            color: var(--muted);
            font-size: 13px;
        }

        /* Switch */
        .switch-row {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .switch-label {
            display: inline-grid;
            grid-auto-flow: column;
            grid-auto-columns: auto 1fr;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .switch {
            --w: 54px;
            --h: 30px;
            --padding: 4px;
            width: var(--w);
            height: var(--h);
            background: rgba(0, 0, 0, 0.1);
            border-radius: 999px;
            position: relative;
            transition: background 0.28s ease, box-shadow 0.28s ease;
        }

        .switch .knob {
            position: absolute;
            top: var(--padding);
            left: var(--padding);
            width: calc(var(--h) - var(--padding) * 2);
            height: calc(var(--h) - var(--padding) * 2);
            background: white;
            border-radius: 50%;
            transform: translateX(0);
            transition: transform 0.28s cubic-bezier(0.2, 0.9, 0.3, 1), width 0.18s;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        }

        input[type="checkbox"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
            height: 0;
            width: 0;
        }

        .switch-row.is-on .switch {
            background: linear-gradient(90deg, var(--blue-600), var(--blue-400));
            box-shadow: 0 6px 22px rgba(37, 99, 235, 0.18);
        }

        .switch-row.is-on .knob {
            transform: translateX(calc(var(--w) - var(--h)));
        }

        .label-text {
            font-size: 14px;
            color: var(--text);
            font-weight: 500;
        }

        .extra-wrap {
            overflow: hidden;
            transition: max-height 0.36s cubic-bezier(0.2, 0.9, 0.3, 1),
                opacity 0.28s ease, transform 0.28s ease;
            max-height: 0;
            opacity: 0;
            transform: translateY(-6px);
            margin-top: 14px;
            border-radius: 10px;
        }

        .extra {
            background: linear-gradient(180deg,
                    rgba(37, 99, 235, 0.06),
                    rgba(96, 165, 250, 0.03));
            padding: 12px 12px;
            border: 1px solid rgba(37, 99, 235, 0.12);
            border-radius: 10px;
        }

        .switch-row.is-on~.extra-wrap {
            max-height: 200px;
            opacity: 1;
            transform: translateY(0);
        }

        .extra input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            background: #f8fafc;
            color: var(--text);
            outline: none;
            font-size: 14px;
            transition: box-shadow 0.12s, border-color 0.12s;
        }

        .extra input[type="text"]:focus {
            box-shadow: 0 4px 18px rgba(37, 99, 235, 0.12);
            border-color: rgba(37, 99, 235, 0.5);
        }

        .hint {
            font-size: 12px;
            color: var(--muted);
            margin-top: 8px;
        }

        .save-btn {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .submit {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            color: #fff;
            border: none;
            padding: 10px 28px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(59, 130, 246, 0.4);
        }

        .submit:hover {
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.6);
            transform: translateY(-2px);
        }

        .submit:active {
            transform: scale(0.97);
            box-shadow: 0 3px 8px rgba(37, 99, 235, 0.5);
        }

        .submit:focus {
            outline: 2px solid #93c5fd;
            outline-offset: 3px;
        }
    </style>

    <!-- Trang New Card -->
    <section id="newCard" class="page">
        <h2>Tạo một học phần mới</h2>
        <div class="deck-form">
            <p class="deck-name">{{ $title }}</p>
            <div class="deck-controls">
                <span class="total">Tổng {{ count($vocabularies) }}</span>
                <button id="btnAddCard" class="add arrow-btn">
                    <i class="fa-solid fa-plus"></i>
                </button>
                {{-- button luyện tập --}}
                <button id="mega-menu-dropdown-button" data-dropdown-toggle="mega-menu-dropdown"
                    class="flex items-center justify-between gap-3 w-[250px] py-4 px-6 font-semibold text-gray-800 
                        bg-white border border-gray-300 rounded-2xl shadow-sm 
                        hover:bg-gradient-to-r hover:from-blue-600 hover:to-blue-400 hover:text-white hover:shadow-lg 
                        focus:ring-2 focus:ring-blue-300 active:scale-95 
                        transition-all duration-300 ease-in-out
                        dark:bg-slate-800 dark:text-gray-100 dark:border-slate-700 
                        dark:hover:from-blue-500 dark:hover:to-blue-400 dark:hover:text-white">
                    Luyện tập
                    <svg class="w-3 h-3 transition-transform duration-300 group-hover:rotate-180" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 4 4 4-4" />
                    </svg>
                </button>

                {{-- Modal luyện tập --}}
                <div id="mega-menu-dropdown"
                    class="absolute z-10 hidden w-auto grid-cols-2 text-sm bg-white border border-gray-100 rounded-lg shadow-md dark:border-gray-700 md:grid-cols-3 dark:bg-gray-700">
                    <div class="w-65 text-gray-900 dark:text-white">
                        <ul class="space-y-3" aria-labelledby="mega-menu-dropdown-button">
                            <li class="{{ request()->routeIs('connectword') ? 'active' : '' }} group">
                                <a href="{{ route('connectword') }}"
                                    class="flex items-center justify-center w-full px-4 py-2 rounded-xl font-medium text-gray-800 dark:text-gray-300 
                       bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 
                       transition-all duration-300 hover:bg-gradient-to-r hover:from-blue-500 hover:to-blue-400 
                       hover:text-white hover:shadow-lg
                       {{ request()->routeIs('connectword') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md border-blue-600' : '' }}">
                                    Nối từ
                                </a>
                            </li>

                            <li class="{{ request()->routeIs('copyword') ? 'active' : '' }} group">
                                <a href="{{ route('copyword') }}"
                                    class="flex items-center justify-center w-full px-4 py-2 rounded-xl font-medium text-gray-800 dark:text-gray-300 
                       bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 
                       transition-all duration-300 hover:bg-gradient-to-r hover:from-blue-500 hover:to-blue-400 
                       hover:text-white hover:shadow-lg
                       {{ request()->routeIs('copyword') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md border-blue-600' : '' }}">
                                    Chép từ
                                </a>
                            </li>

                            <li class="{{ request()->routeIs('practice') ? 'active' : '' }} group">
                                <a href="{{ route('practice') }}"
                                    class="flex items-center justify-center w-full px-4 py-2 rounded-xl font-medium text-gray-800 dark:text-gray-300 
                       bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 
                       transition-all duration-300 hover:bg-gradient-to-r hover:from-blue-500 hover:to-blue-400 
                       hover:text-white hover:shadow-lg
                       {{ request()->routeIs('practice') ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-md border-blue-600' : '' }}">
                                    Luyện tập
                                </a>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
        {{-- from xổ xuống --}}
        <div class="dropdown-form">
            <div class="form-content">
                <form action="createcard/{{ $id }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-form">
                        <div class="card-header">
                            <span class="card-number">2</span>
                            <div class="card-actions">
                                <button class="btn-icon"><i class="fa-solid fa-plus"></i></button>
                                <button class="btn-icon delete"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <p>Thuật ngữ</p>
                                <input type="text" name="word" placeholder="Nhập thuật ngữ...">
                            </div>
                            <div class="form-group">
                                <p>Định nghĩa</p>
                                <input type="text" name="meaning" placeholder="Nhập định nghĩa...">
                            </div>
                            <div class="form-group">
                                <p>Loại từ</p>
                                <select id="wordtype" name="wordtype">
                                    <option>Chọn</option>
                                    <option id="1" value="1">N (Danh từ)</option>
                                    <option id="2" value="2">V (Động từ)</option>
                                    <option id="3" value="3">Adj (Tính từ)</option>
                                    <option id="4" value="4">Adv (Trạng từ)</option>
                                    <option id="5" value="5">Prep (Giới từ)</option>
                                    <option id="6" value="6">Conj (Liên từ)</option>
                                    <option id="7" value="7">Interjection (Thán từ)</option>
                                    <option id="8" value="8">P (Đại từ)</option>
                                    <option id="9" value="9">Det (Từ hạn định)</option>
                                </select>
                            </div>
                            <div class="form-group image-upload">
                                <label
                                    class="flex flex-col items-center justify-center w-25 h-30 border rounded-lg bg-gray-300 hover:bg-gray-400 cursor-pointer transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-red-400"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M21 19V5a2 2 0 0 0-2-2H5C3.9 3 3 3.9 3 5v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2ZM5 5h14v9l-2.5-2.5-3 3L9 9 5 13V5Z" />
                                    </svg>
                                    <span class="text-black font-medium text-lg">Hình<br>ảnh</span>
                                    <input type="file" id="fileInput" name="image" class="hidden" />
                                </label>

                            </div>
                        </div>

                        <div class="toggle-row">
                            {{-- <label class="switch-label">
                                <input type="checkbox">
                                <span class="slider"></span>
                                <span class="label-text">Thêm loại từ</span>
                            </label>

                            <label class="switch-label">
                                <input type="checkbox">
                                <span class="slider"></span>
                                <span class="label-text">Thêm từ đồng nghĩa</span>
                            </label>

                            <label class="switch-label">
                                <input type="checkbox">
                                <span class="slider"></span>
                                <span class="label-text">Thêm định nghĩa</span>
                            </label> --}}
                            {{-- <div class="input-box" id="inputBox">
                                <input type="text" placeholder="Nhập định nghĩa...">
                            </div> --}}

                            <div class="cardtongle" role="region" aria-label="Toggle input demo">
                                <div class="switch-row" id="switchRow">
                                    <label class="switch-label" for="toggle">
                                        <div class="switch" aria-hidden="true">
                                            <div class="knob"></div>
                                        </div>
                                        <input type="checkbox" id="toggle" aria-controls="extraArea"
                                            aria-expanded="false" />
                                        <span class="label-text">Thêm ví dụ cho từ</span>
                                    </label>
                                </div>

                                <!-- extra-wrap nằm ngay sau switch-row để css sibling selector hoạt động -->
                                <div class="extra-wrap" id="extraWrap">
                                    <div class="extra" id="extraArea">
                                        <input id="exampleInput" type="text" name="example"
                                            placeholder="Nhập câu ví dụ..." />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="save-btn">
                            <button class="submit">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        {{-- form navbar --}}
        <nav
            class="mb-10 bg-white/60 dark:bg-slate-800/60 backdrop-blur-md border-b border-gray-200 dark:border-slate-700 shadow-sm rounded-2xl">
            <div class="max-w-screen-xl mx-auto px-6 py-4">
                <div class="flex items-center justify-center">
                    <ul
                        class="flex flex-row font-semibold text-lg text-gray-700 dark:text-gray-100 space-x-8 rtl:space-x-reverse">

                        <!-- Nút 1 -->
                        <li>
                            <a href="#" id="showAll"
                                class="nav-btn relative px-4 py-2 transition-all duration-300 rounded-xl hover:text-blue-600 dark:hover:text-blue-400 
                                    hover:bg-gradient-to-r hover:from-blue-100 hover:to-blue-50 dark:hover:from-blue-600/30 dark:hover:to-blue-500/20
                                    after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[3px] after:bg-blue-500 
                                    hover:after:w-full after:transition-all after:duration-300">
                                Hiển thị tất cả
                            </a>
                        </li>

                        <!-- Nút 2 -->
                        <li>
                            <a href="#" id="showLearned"
                                class="nav-btn relative px-4 py-2 transition-all duration-300 rounded-xl hover:text-blue-600 dark:hover:text-blue-400 
                                    hover:bg-gradient-to-r hover:from-blue-100 hover:to-blue-50 dark:hover:from-blue-600/30 dark:hover:to-blue-500/20
                                    after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[3px] after:bg-blue-500 
                                    hover:after:w-full after:transition-all after:duration-300">
                                Thẻ đã thuộc
                            </a>
                        </li>

                        <!-- Nút 3 -->
                        <li>
                            <a href="#" id="showUnlearned"
                                class="nav-btn relative px-4 py-2 transition-all duration-300 rounded-xl hover:text-blue-600 dark:hover:text-blue-400 
                                    hover:bg-gradient-to-r hover:from-blue-100 hover:to-blue-50 dark:hover:from-blue-600/30 dark:hover:to-blue-500/20
                                    after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[3px] after:bg-blue-500 
                                    hover:after:w-full after:transition-all after:duration-300">
                                Thẻ chưa thuộc
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>


        <div class="fc-card-wrapper">
            @foreach ($vocabularies as $vocabulary)
                <div class="fc-card" data-check="{{ $vocabulary->check }}">
                    <div class="fc-controls">
                        {{-- button update --}}
                        <button data-modal-target="default-modal-{{ $vocabulary->vocab_id }}"
                            data-modal-toggle="default-modal-{{ $vocabulary->vocab_id }}"
                            class="absolute right-10 block text-white bg-white hover:bg-[#e3f2fd] focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 py-1.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                            type="button">
                            <svg class="w-[18px] h-[18px] text-gray-800 dark:text-white" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                            </svg>
                        </button>
                        {{-- button delete --}}
                        <button data-modal-target="popup-modal-{{ $vocabulary->vocab_id }}"
                            data-modal-toggle="popup-modal-{{ $vocabulary->vocab_id }}"
                            class="absolute right-0 block text-white
                            bg-white hover:bg-[#e3f2fd] focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium
                            rounded-lg text-sm px-2 py-1.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700
                            dark:focus:ring-blue-800"
                            type="button">
                            <svg class="w-[18px] h-[18px] text-gray-800 dark:text-white" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                            </svg>

                        </button>
                    </div>
                    <!-- FRONT -->
                    <div class="fc-face fc-front">
                        @if ($vocabulary->image)
                            <div class="fc-image">
                                <img src="{{ asset($vocabulary->image) }}" alt="img" />
                            </div>
                        @endif
                        <div class="fc-word" id="fc_word_en">{{ $vocabulary->globalVocab->word }}</div>
                        <?php
                        $partOfSpeechMap = [
                            1 => 'N (Danh từ)',
                            2 => 'V (Động từ)',
                            3 => 'Adj (Tính từ)',
                            4 => 'Adv (Trạng từ)',
                            5 => 'Prep (Giới từ)',
                            6 => 'Conj (Liên từ)',
                            7 => 'Interjection (Thán từ)',
                            8 => 'P (Đại từ)',
                            9 => 'Det (Từ hạn định)',
                        ];
                        ?>
                        <?php $typeCode = $vocabulary->globalVocab->type; ?>
                        <div class="fc-pos" id="fc_pos_en">{{ $partOfSpeechMap[$typeCode] ?? 'Không xác định' }}</div>
                        <div class="fc-example" id="fc_example_en">{{ $vocabulary->example }}</div>
                    </div>

                    <!-- BACK -->
                    <div class="fc-face fc-back">
                        <div class="fc-image">
                            <img src="{{ asset($vocabulary->image) }}" alt="img" />
                        </div>
                        <div class="fc-meaning" id="fc_meaning_vn">{{ $vocabulary->meaning }}</div>
                        <div class="fc-pos" id="fc_pos_vn">{{ $partOfSpeechMap[$typeCode] ?? 'Không xác định' }}</div>
                        <div class="fc-example" id="fc_example_vn">{{ $vocabulary->example }}</div>
                    </div>
                </div>
                {{-- modal delete --}}
                <form action="{{ route('card.delete', $vocabulary->vocab_id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div id="popup-modal-{{ $vocabulary->vocab_id }}" tabindex="-1"
                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 
                            justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                        <div class="relative p-4 w-full max-w-md max-h-full">
                            <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                                <button type="button"
                                    class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 
                                    hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center 
                                    items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                    data-modal-hide="popup-modal-{{ $vocabulary->vocab_id }}">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                                <div class="p-4 md:p-5 text-center">
                                    <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200"
                                        aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 20 20">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">
                                        Are you sure you want to delete this card?
                                    </h3>
                                    <button data-modal-hide="popup-modal-{{ $vocabulary->vocab_id }}" type="submit"
                                        class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none 
                                        focus:ring-red-300 font-medium rounded-lg text-sm inline-flex items-center 
                                        px-5 py-2.5 text-center">
                                        Yes, I'm sure
                                    </button>
                                    <button data-modal-hide="popup-modal-{{ $vocabulary->vocab_id }}" type="button"
                                        class="py-2.5 px-5 ms-3 text-sm font-medium text-gray-900 bg-white rounded-lg 
                                        border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 
                                        focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 
                                        dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                        No, cancel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- Modal -->
                <div id="default-modal-{{ $vocabulary->vocab_id }}" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center 
                      w-full md:inset-0 h-[100%] max-h-full">
                    <div class="relative p-4 w-full max-w-2xl max-h-full">
                        <!-- Modal content -->
                        <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                            <!-- Modal header -->
                            <div
                                class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                    Sửa thông tin bộ
                                </h3>
                                <button type="button"
                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 
                                    ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                    data-modal-hide="default-modal-{{ $vocabulary->vocab_id }}">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                            </div>

                            <!-- Form update -->
                            <form action="{{ route('card.update', $vocabulary->vocab_id) }}" method="POST"
                                enctype="multipart/form-data" class="max-w-sm mx-auto py-5">
                                @csrf
                                <div class="mb-5">
                                    <label for="namecard-{{ $vocabulary->vocab_id }}"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        New name card
                                    </label>
                                    <input type="text" id="namecard-{{ $vocabulary->vocab_id }}" name="namecard"
                                        value="{{ old('namecard', $vocabulary->word) }}"
                                        class="block w-full p-4 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-base
                                        focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600
                                        dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                </div>

                                <div class="mb-5">
                                    <label for="meaning-{{ $vocabulary->vocab_id }}"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        New meaning
                                    </label>
                                    <input type="text" id="meaning-{{ $vocabulary->vocab_id }}" name="meaning"
                                        value="{{ old('meaning', $vocabulary->meaning) }}"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                                        focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5
                                        dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400
                                        dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                </div>

                                <div>
                                    <label for="wordtype-{{ $vocabulary->vocab_id }}"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        New word type
                                    </label>
                                    <input type="text" id="wordtype-{{ $vocabulary->vocab_id }}" name="wordtype"
                                        value="{{ old('wordtype', $vocabulary->wordtype) }}"
                                        class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs
                                        focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600
                                        dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                </div>

                                <!-- Footer -->
                                <div
                                    class="flex gap-3 items-center p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600 justify-end">
                                    <button data-modal-hide="default-modal-{{ $vocabulary->vocab_id }}" type="button"
                                        class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg 
                                        border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 
                                        focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 
                                        dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                        Cancel
                                    </button>
                                    <button data-modal-hide="default-modal-{{ $vocabulary->vocab_id }}" type="submit"
                                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none 
                                        focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center 
                                        dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                        Save
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const allCards = document.querySelectorAll(".fc-card");

            const showAllBtn = document.getElementById("showAll");
            const showLearnedBtn = document.getElementById("showLearned");
            const showUnlearnedBtn = document.getElementById("showUnlearned");

            // Hiển thị tất cả
            showAllBtn.addEventListener("click", function(e) {
                e.preventDefault();
                allCards.forEach(card => card.style.display = "block");
            });

            // Hiển thị thẻ đã thuộc (check = 1)
            showLearnedBtn.addEventListener("click", function(e) {
                e.preventDefault();
                allCards.forEach(card => {
                    if (card.dataset.check === "1") {
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }
                });
            });

            // Hiển thị thẻ chưa thuộc (check = 0)
            showUnlearnedBtn.addEventListener("click", function(e) {
                e.preventDefault();
                allCards.forEach(card => {
                    if (card.dataset.check === "0") {
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }
                });
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const navBtns = document.querySelectorAll(".nav-btn");

            navBtns.forEach(btn => {
                btn.addEventListener("click", function(e) {
                    e.preventDefault();
                    // Xóa trạng thái active khỏi tất cả
                    navBtns.forEach(b => b.classList.remove("active-btn"));
                    // Thêm class active cho nút được nhấn
                    this.classList.add("active-btn");
                });
            });
        });
    </script>
    <script>
        // Lấy phần tử
        const checkbox = document.getElementById("toggle");
        const switchRow = document.getElementById("switchRow");
        const extraWrap = document.getElementById("extraWrap");
        const exampleInput = document.getElementById("exampleInput");

        // Hàm đồng bộ trạng thái (class + aria)
        function setState(on) {
            if (on) {
                switchRow.classList.add("is-on");
                checkbox.setAttribute("aria-expanded", "true");
                // focus vào input sau animation ngắn để trải nghiệm mượt
                window.setTimeout(() => exampleInput.focus(), 220);
            } else {
                switchRow.classList.remove("is-on");
                checkbox.setAttribute("aria-expanded", "false");
                // xóa nội dung input khi tắt (tuỳ bạn có muốn)
                // exampleInput.value = '';
            }
        }

        // Khởi tạo theo trạng thái checkbox (nếu muốn đặt mặc định checked trong HTML thì xử lý đúng)
        setState(checkbox.checked);

        // Lắng nghe thay đổi
        checkbox.addEventListener("change", (e) => {
            setState(e.target.checked);
        });

        // Hỗ trợ click vùng label ngoài switch
        // (label đã gắn for nên mặc định browser đã toggle input)

        // Accessibility: bật/tắt bằng phím Space khi focus trên vùng switch-row
        switchRow.addEventListener("keydown", (e) => {
            if (e.key === " " || e.key === "Enter") {
                e.preventDefault();
                checkbox.checked = !checkbox.checked;
                checkbox.dispatchEvent(new Event("change"));
            }
        });
    </script>
@endsection
