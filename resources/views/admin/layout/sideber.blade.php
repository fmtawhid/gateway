
        <!-- Mobile menu button -->
        <div class="md:hidden fixed top-4 left-4 z-50">
            <button id="menuToggle" class="p-2 rounded-md bg-primary-700 text-white">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Overlay for mobile -->
        <div id="overlay" class="overlay"></div>

        <!-- Sidebar -->
        <div id="sidebar" class="sidebar bg-white w-64 flex flex-col border-r border-gray-200">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-200">
                <h1 class="text-xl font-bold flex items-center text-primary-700">
                    <i class="fas fa-credit-card mr-2"></i>
                    TI Pay
                </h1>
                <p class="text-xs text-gray-500 mt-1">Admin Dashboard</p>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="#"
                            class="flex items-center p-3 rounded-lg bg-primary-50 text-primary-700 border-l-4 border-primary-700">
                            <i class="fas fa-tachometer-alt mr-3"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="#"
                            class="flex items-center p-3 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                            <i class="fas fa-exchange-alt mr-3"></i>
                            Transactions
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('merchant.list') }}"
                            class="flex items-center p-3 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                            <i class="fas fa-users mr-3"></i>
                            Merchants
                        </a>
                    </li>
                    <li>
                        <a href="#"
                            class="flex items-center p-3 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                            <i class="fas fa-cog mr-3"></i>
                            Gateway Settings
                        </a>
                    </li>
                    <li>
                        <a href="#"
                            class="flex items-center p-3 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                            <i class="fas fa-shield-alt mr-3"></i>
                            Security
                        </a>
                    </li>
                    <li>
                        <a href="#"
                            class="flex items-center p-3 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                            <i class="fas fa-chart-bar mr-3"></i>
                            Analytics
                        </a>
                    </li>
                    <li>
                        <a href="#"
                            class="flex items-center p-3 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                            <i class="fas fa-file-invoice-dollar mr-3"></i>
                            Invoices
                        </a>
                    </li>
                    <li>
                        <a href="#"
                            class="flex items-center p-3 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                            <i class="fas fa-question-circle mr-3"></i>
                            Support
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- User Profile -->
            <div class="p-4 border-t border-gray-200">
                <div class="flex items-center">
                    <div
                        class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center text-primary-700">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium">Admin User</p>
                        <p class="text-xs text-gray-500">Super Administrator</p>
                    </div>
                </div>
            </div>
        </div>