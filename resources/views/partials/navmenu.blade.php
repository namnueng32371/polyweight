<section>
    <nav class="fixed z-30 w-full bg-white border-b border-gray-200">
        <div class="px-3 py-3 lg:px-5 lg:pl-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center justify-start">
                    <button
                    id="toggleSidebarMobile"
                    class="p-2 mr-2 text-gray-600 rounded cursor-pointer lg:hidden hover:text-gray-900 hover:bg-gray-100 focus:bg-gray-100 focus:ring-2 focus:ring-gray-100"
                >
                    <i
                        id="toggleSidebarMobileHamburger"
                        class="w-6 h-6 text-2xl bi bi-filter-left"
                    ></i>
                    <i
                        id="toggleSidebarMobileClose"
                        class="hidden w-6 h-6 text-2xl bi bi-x"
                    ></i>
                </button>
                    <a href="{{ route('dashboard.index') }}" class="text-xl font-bold flex items-center lg:ml-2.5">
                        <span class="self-center whitespace-nowrap">Poly Weight</span>
                    </a>
                    <form action="#" method="GET" class="hidden lg:block lg:pl-32">
                        <label for="topbar-search" class="sr-only">Search</label>
                        <div class="relative mt-1 lg:w-64">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <i class="w-6 h-6 text-gray-500 bi bi-search" fill="currentColor" viewBox="0 0 20 20"></i>
                            </div>
                            <input type="text" name="email" id="topbar-search"
                                class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full pl-10 p-2.5"
                                placeholder="Search">
                        </div>
                    </form>
                </div>
                <div class="relative">
                    <button id="dropdownDefault" data-dropdown-toggle="dropdown" class="text-gray-900 font-medium rounded-lg text-sm px-4 py-2.5 text-center inline-flex items-center">
                        {{ auth()->user()->name }}
                    </button>
                    <!-- Dropdown menu -->
                    <div id="dropdown" class="absolute right-0 z-10 hidden mt-1 bg-white rounded-lg shadow w-44">
                        <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownDefault">
                            <li>
                                <a href="{{ route('profile') }}" class="block px-4 py-2 text-gray-800">Profile</a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block px-4 py-2 text-gray-800">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</section>
