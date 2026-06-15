{{-- Sidebar Backdrop --}}
<aside id="sidebar"
    class="fixed top-0 left-0 z-20 flex flex-col hidden w-64 h-full pt-16 bg-white border-r border-gray-200 lg:block">

    <div class="relative flex flex-col flex-1 min-h-0 pt-0 bg-white border-r border-gray-200">
        <div class="flex flex-col flex-1 pt-5 pb-4 overflow-y-auto">
            <div class="flex-1 px-3 space-y-1 bg-white divide-y">
                <ul class="pb-2 space-y-2">

                    <li>
                        <a href="{{ route('dashboard.index') }}"
                            class="flex items-center px-2 py-4 text-base font-normal rounded-lg transition duration-75 group
                            {{ Request::routeIs('dashboard.index') ? 'bg-gray-200 text-gray-900' : 'text-gray-900 hover:bg-gray-100' }}">
                            <div class="flex-shrink-0 w-7 h-7 transition duration-75
                            {{ Request::routeIs('dashboard.index') ? 'text-gray-900' : 'text-gray-500 group-hover:text-gray-900' }}">
                                <i class="text-xl bi bi-pie-chart-fill"></i>
                            </div>
                            <span class="ml-3">Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('chemicalorder.index') }}"
                            class="flex items-center px-2 py-4 text-base font-normal rounded-lg transition duration-75 group
                            {{ Request::routeIs('chemicalorder.index') ? 'bg-gray-200 text-gray-900' : 'text-gray-900 hover:bg-gray-100' }}">
                            <div class="flex-shrink-0 w-7 h-7 transition duration-75
                            {{ Request::routeIs('chemicalorder.index') ? 'text-gray-900' : 'text-gray-500 group-hover:text-gray-900' }}">
                                <i class="text-xl bi bi-file-earmark-text-fill"></i>
                            </div>
                            <span class="ml-3">ใบสั่งเตรียมสารเคมี</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('listchemicalorder.index') }}"
                            class="flex items-center px-2 py-4 text-base font-normal rounded-lg transition duration-75 group
                            {{ Request::routeIs('listchemicalorder.index') ? 'bg-gray-200 text-gray-900' : 'text-gray-900 hover:bg-gray-100' }}">
                            <div class="flex-shrink-0 w-7 h-7 transition duration-75
                            {{ Request::routeIs('listchemicalorder.index') ? 'text-gray-900' : 'text-gray-500 group-hover:text-gray-900' }}">
                                <i class="text-xl bi bi-stack"></i>
                            </div>
                            <span class="ml-3">รายการใบสั่งเตรียมสารเคมี</span>
                        </a>
                    </li>
                </ul>

                <div class="pt-2 space-y-2">
                    <a href="{{ route('connectport.index') }}"
                        class="flex items-center px-2 py-4 text-base font-normal rounded-lg transition duration-75 group
                        {{ Request::routeIs('connectport.index') ? 'bg-gray-200 text-gray-900' : 'text-gray-900 hover:bg-gray-100' }}">
                        <div class="flex-shrink-0 w-7 h-7 transition duration-75
                        {{ Request::routeIs('connectport.index') ? 'text-gray-900' : 'text-gray-500 group-hover:text-gray-900' }}">
                            <i class="text-xl bi bi-ethernet"></i>
                        </div>
                        <span class="ml-3">เชื่อมต่อพอร์ต</span>
                    </a>

                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('users.index') }}"
                            class="flex items-center px-2 py-4 text-base font-normal rounded-lg transition duration-75 group
                            {{ Request::routeIs('users.index') ? 'bg-gray-200 text-gray-900' : 'text-gray-900 hover:bg-gray-100' }}">
                            <div class="flex-shrink-0 w-7 h-7 transition duration-75
                            {{ Request::routeIs('users.index') ? 'text-gray-900' : 'text-gray-500 group-hover:text-gray-900' }}">
                                <i class="text-xl bi bi-person-fill"></i>
                            </div>
                            <span class="ml-3">ผู้ใช้</span>
                        </a>
                    @endif

                    <!-- <a href="#"
                        class="flex items-center px-2 py-4 text-base font-normal transition duration-75 rounded-lg group hover:bg-gray-100">
                        <div class="flex-shrink-0 text-gray-500 transition duration-75 w-7 h-7 group-hover:text-gray-900">
                            <i class="text-xl bi bi-gear-fill"></i>
                        </div>
                        <span class="ml-3">Setting</span>
                    </a> -->

                    <!-- <a href="https://lin.ee/js86cpI" target="_blank"
                        class="flex items-center px-2 py-4 text-base font-normal transition duration-75 rounded-lg group hover:bg-gray-100">
                        <div class="flex-shrink-0 text-gray-500 transition duration-75 w-7 h-7 group-hover:text-gray-900">
                            <i class="text-xl bi bi-info-circle-fill"></i>
                        </div>
                        <span class="ml-3">Help</span>
                    </a> -->
                </div>
            </div>
        </div>
    </div>
</aside>
