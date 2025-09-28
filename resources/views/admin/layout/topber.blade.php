<!-- Main Content -->
<!-- <div class="flex-1 flex flex-col overflow-hidden md:ml-0"> -->
    <!-- Header -->
    <header class="bg-white shadow-sm z-10">
        <div class="flex items-center justify-between px-6 py-4">
            <div class="flex items-center">
                <h2 class="text-lg font-semibold text-gray-800">Dashboard Overview</h2>
            </div>

            <div class="flex items-center space-x-4">
                <!-- Notification with Dropdown -->
                <div class="relative hidden md:block">
                    <button id="notificationBtn" class="relative focus:outline-none">
                        <i class="fas fa-bell text-gray-500"></i>
                        <span
                            class="absolute -top-1 -right-1 bg-primary-700 text-white rounded-full w-4 h-4 flex items-center justify-center text-xs">3</span>
                    </button>
                    <!-- Notification Dropdown -->
                    <div id="notificationDropdown"
                        class="hidden absolute right-0 mt-2 w-64 bg-white border border-gray-200 rounded-lg shadow-lg z-20">
                        <ul>
                            <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer">Notification 1</li>
                            <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer">Notification 2</li>
                            <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer">Notification 3</li>
                        </ul>
                    </div>
                </div>

                <!-- Search -->
                <div class="relative hidden md:block">
                    <input type="text" placeholder="Search..."
                        class="pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-700 focus:border-transparent">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400"></i>
                </div>

                <!-- Admin Dropdown -->
                <div class="relative">
                    <button id="adminBtn" class="flex items-center space-x-2 focus:outline-none">
                        <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center text-primary-700">
                            <i class="fas fa-user"></i>
                        </div>
                        <span class="text-sm font-medium hidden md:inline">Admin</span>
                        <i class="fas fa-chevron-down text-gray-500 text-sm hidden md:inline"></i>
                    </button>
                    <!-- Admin Dropdown Menu -->
                    <div id="adminDropdown"
                        class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg z-20">
                        <ul>
                            <li>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-100 cursor-pointer">Profile</a>
                            </li>
                            <li>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100 cursor-pointer">Edit Profile</a>
                            </li>
                            <li>
                                <a href="{{ route('logout') }}" class="block px-4 py-2 hover:bg-gray-100 cursor-pointer"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Hidden logout form for Laravel -->
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>

                </div>
            </div>
        </div>
    </header>

 
<!-- </div> -->

<!-- Dropdown Script -->
<script>
    const adminBtn = document.getElementById('adminBtn');
    const adminDropdown = document.getElementById('adminDropdown');
    const notificationBtn = document.getElementById('notificationBtn');
    const notificationDropdown = document.getElementById('notificationDropdown');

    adminBtn.addEventListener('click', () => {
        adminDropdown.classList.toggle('hidden');
        notificationDropdown.classList.add('hidden'); // close notification
    });

    notificationBtn.addEventListener('click', () => {
        notificationDropdown.classList.toggle('hidden');
        adminDropdown.classList.add('hidden'); // close admin
    });

    // Close dropdowns when clicking outside
    window.addEventListener('click', (e) => {
        if (!adminBtn.contains(e.target) && !adminDropdown.contains(e.target)) {
            adminDropdown.classList.add('hidden');
        }
        if (!notificationBtn.contains(e.target) && !notificationDropdown.contains(e.target)) {
            notificationDropdown.classList.add('hidden');
        }
    });
</script>
