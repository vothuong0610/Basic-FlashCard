@extends('flashcard.master')
@section('content')
    <!-- Trang New Deck -->
    <section id="newDeck" class="page ">
        <form action="{{ route('createNewdeck') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <h2>Tạo một bộ học mới</h2>
            <div class="deck-form">
                <input type="text" placeholder="Name decks" name="namedeck" class="deck-name" required />
                <div class="deck-controls">
                    <span class="total">Tổng 20</span>
                    <button id="btnAddCard" class="add" type="button">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                    <button class="delete"><i class="fa-solid fa-trash" type="button"></i></button>
                    <button class="arrow-btn" id="toggleArrow" type="button">
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                </div>
            </div>
            <!--  -->
            <!-- Form xổ xuống -->
            <div class="dropdown-form" id="dropdownForm">
                <div class="form-content">
                    <!-- Upload + Description -->
                    <div class="flex">
                        {{-- <div class="conlum-uploadbox">
                            <p>image</p>
                            <div class="upload-box" id="uploadBox">
                                <img src="../IMG-FLASHCARD/uploadImg.png"></img>
                                <p id="uploadText">Drag and drop file here to upload</p>
                                <button class="upload-btn">
                                    Or select file to upload
                                </button>
                                
                            </div>
                        </div> --}}
                        <input type="file" id="fileInput" name="image" />
                        <div class="conlum-uploadbox">
                            <p>Description</p>
                            <textarea name="description" placeholder="Description..."></textarea>
                        </div>
                    </div>

                    <!-- Quyền xem/chỉnh sửa -->
                    <div class="section-title">
                        <p>Ai có thể xem / chỉnh sửa nội dung của bạn?</p>
                    </div>

                    <div class="flexselect-row">

                        <!-- Hiển thị với -->
                        <div class="select-row">
                            <p>Hiển thị với</p>
                            <select>
                                <option>Chỉ mình tôi</option>
                                <option>Thêm người</option>
                            </select>
                        </div>

                        <!-- Ai có thể chỉnh sửa -->
                        <div class="select-row">
                            <p>Ai có thẻ chỉnh sửa</p>
                            <select>
                                <option>Chỉ mình tôi</option>
                                <option>Thêm người</option>
                            </select>
                        </div>
                    </div>

                    <!-- Nút -->
                    <div class="actions">
                        <button class="btn cancel" type="button">Cancel</button>
                        <button class="btn save" type="submit">Save</button>
                    </div>
                </div>
            </div>
        </form>

        <div class="cardstudy-container">
            @foreach ($study_sets as $study_set)
                <div class="relative">
                    {{-- button update --}}
                    <button data-modal-target="update-modal-{{ $study_set->set_id }}"
                        data-modal-toggle="update-modal-{{ $study_set->set_id }}"
                        class="absolute right-10 block text-white bg-white hover:bg-[#e3f2fd] focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-2 py-1.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                        type="button">
                        <svg class="w-[18px] h-[18px] text-gray-800 dark:text-white" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                        </svg>
                    </button>

                    {{-- button delete --}}
                    <button data-modal-target="popup-modal-{{ $study_set->set_id }}"
                        data-modal-toggle="popup-modal-{{ $study_set->set_id }}"
                        class="absolute right-0 block text-white
                        bg-white hover:bg-[#e3f2fd] focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium
                        rounded-lg text-sm px-2 py-1.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700
                        dark:focus:ring-blue-800"
                        type="button">
                        <svg class="w-[18px] h-[18px] text-gray-800 dark:text-white" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                        </svg>
                    </button>
                    {{-- decks --}}
                    <a href="newcard/{{ $study_set->set_id }}">
                        <div class="cardstudy data-page" id="cards">
                            @if ($study_set->image)
                                <img src="{{ asset($study_set->image) }}" alt="Ảnh Bộ Bài Học">
                            @endif

                            <!-- Modal toggle -->

                            <div class="cardstudy-content">
                                <h3 class="cardstudy-title">{{ $study_set->title }}</h3>
                                <p class="cardstudy-desc">{{ $study_set->description }}</p>
                            </div>
                        </div>
                    </a>
                </div>
                {{-- modal delete --}}
                <form action="{{ route('decks.delete', $study_set->set_id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div id="popup-modal-{{ $study_set->set_id }}" tabindex="-1"
                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 
                            justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                        <div class="relative p-4 w-full max-w-md max-h-full">
                            <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                                <button type="button"
                                    class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 
                                    hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center 
                                    items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                    data-modal-hide="popup-modal-{{ $study_set->set_id }}">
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
                                        Are you sure you want to delete this deck?
                                    </h3>
                                    <button data-modal-hide="popup-modal-{{ $study_set->set_id }}" type="submit"
                                        class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none 
                                        focus:ring-red-300 font-medium rounded-lg text-sm inline-flex items-center 
                                        px-5 py-2.5 text-center">
                                        Yes, I'm sure
                                    </button>
                                    <button data-modal-hide="popup-modal-{{ $study_set->set_id }}" type="button"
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

                <!-- Modal update cho từng deck -->
                <div id="update-modal-{{ $study_set->set_id }}" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[100%] max-h-full">
                    <div class="relative p-4 w-full max-w-2xl max-h-full">
                        <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                            <!-- Modal header -->
                            <div
                                class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
                                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Sửa thông tin bộ</h3>
                                <button type="button"
                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                    data-modal-hide="update-modal-{{ $study_set->set_id }}">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                    </svg>
                                </button>
                            </div>
                            <!-- Modal body -->
                            <form action="{{ route('decks.update', $study_set->set_id) }}" method="POST"
                                enctype="multipart/form-data" class="max-w-sm mx-auto py-5">
                                @csrf
                                <div class="mb-5">
                                    <label for="namedeck-{{ $study_set->set_id }}"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">New name
                                        deck</label>
                                    <input type="text" name="namedeck" id="namedeck-{{ $study_set->set_id }}"
                                        value="{{ old('namedeck', $study_set->title) }}"
                                        class="block w-full p-4 border rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white">
                                </div>
                                <div class="mb-5">
                                    <label for="description-{{ $study_set->set_id }}"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">New
                                        description</label>
                                    <input type="text" name="description" id="description-{{ $study_set->set_id }}"
                                        value="{{ old('description', $study_set->description) }}"
                                        class="block w-full p-2 border rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white">
                                </div>
                                <div class="flex gap-3 items-center p-4 border-t rounded-b justify-end">
                                    <button data-modal-hide="update-modal-{{ $study_set->set_id }}" type="button"
                                        class="py-2 px-5 bg-white border rounded-lg hover:bg-gray-100">Cancel</button>
                                    <button data-modal-hide="update-modal-{{ $study_set->set_id }}" type="submit"
                                        class="px-5 py-2.5 bg-blue-700 text-white rounded-lg hover:bg-blue-800">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>







    </section>
@endsection
