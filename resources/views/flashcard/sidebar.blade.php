<!-- Sidebar -->
<aside id="sidebar" class="sidebar w-64 bg-white h-full transition-all duration-300" aria-label="Sidebar">
    <div class="between">

        <div class="logo">
            <img src="../IMG-FLASHCARD/logo-footer.png" alt="Smart Flashcard Logo" />
            <p>Smart Flashcard</p>
            <button onclick="toggleSidebar()"><svg class="cle w-[20px] h-[20px] text-gray-800 dark:text-white"
                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                    viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2"
                        d="M8.99994 10 7 11.9999l1.99994 2M12 5v14M5 4h14c.5523 0 1 .44772 1 1v14c0 .5523-.4477 1-1 1H5c-.55228 0-1-.4477-1-1V5c0-.55228.44772-1 1-1Z" />
                </svg>
            </button>
        </div>
        <ul class="menu">
            <li class="{{ request()->routeIs('home-master') ? 'active' : '' }}">
                <a href="{{ route('home-master') }}">
                    <i class="fa-solid fa-house-chimney"></i>
                    <span>Home</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('user') ? 'active' : '' }}">
                <a href="{{ route('user') }}">
                    <i class="fa-solid fa-user"></i>
                    <span>Username</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('friends') ? 'active' : '' }}">
                <a href="{{ route('friends') }}">
                    <i class="fa-solid fa-user-group"></i>
                    <span>Friends</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('post') ? 'active' : '' }}">
                <a href="{{ route('post') }}">
                    <i class="fa-solid fa-newspaper"></i>
                    <span>Post</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('ourdecks') ? 'active' : '' }}">
                <a href="{{ route('ourdecks') }}">
                    <i class="fa-solid fa-box-archive"></i>
                    <span>Our decks</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('notification') ? 'active' : '' }}">
                <a href="{{ route('notification') }}">
                    <i class="fa-solid fa-bell"></i>
                    <span>Notification</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('newdeck') ? 'active' : '' }}">
                <a href="{{ route('newdeck') }}">
                    <i class="fa-solid fa-book"></i>
                    <span>Study Set</span>
                </a>
            </li>

            {{-- <li class="{{ request()->routeIs('newcard') ? 'active' : '' }}">
                <a href="{{ route('newcard') }}">
                    <i class="fa-solid fa-plus"></i>
                    <span>New card</span>
                </a>
            </li> --}}
        </ul>

    </div>
    <div class="bottom-links">
        <a href="#"><i class="fa-solid fa-shield-halved me-3"></i><span>Policy</span></a>
        <a href="#"><i class="fa-solid fa-circle-info me-3"></i><span>Help & Feedback</span></a>
        <button data-modal-target="logout-modal" data-modal-toggle="logout-modal" type="button" class="logout "><i
                class="fa-solid fa-right-from-bracket"></i><span class="cle">Logout</span>
        </button>
        {{-- modal logout --}}
        <div id="logout-modal" tabindex="-1"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-md max-h-full">
                <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                    <button type="button"
                        class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-hide="logout-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>

                    <div class="p-4 md:p-5 text-center">
                        <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <h3 class="mb-6 text-lg font-normal text-gray-500 dark:text-gray-400">
                            Log out of your account?
                        </h3>

                        {{-- Các nút căn ngang --}}
                        <div class="flex justify-center space-x-3">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button data-modal-hide="logout-modal" type="submit"
                                    class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 
                            dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center">
                                    Yes, I'm sure
                                </button>
                            </form>

                            <button data-modal-hide="logout-modal" type="button"
                                class="py-2.5 px-5 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border 
                        border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 
                        dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 
                        dark:hover:text-white dark:hover:bg-gray-700">
                                No, cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Nút toggle ở giữa sidebar -->
    <button onclick="toggleSidebar()"
        class="btn-open-sidebar absolute top-3/6 left-10 transform -translate-y-1/2 w-10 h-10 bg-white border border-color rounded-full shadow p-2 z-50 float-right">
        <i id="middleIcon" class="fa-solid fa-chevron-right "></i>
    </button>

</aside>
