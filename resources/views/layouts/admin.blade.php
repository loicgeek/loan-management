<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Gestion des Prêts</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: true, mobileMenuOpen: false }">
        
        <!-- Sidebar Desktop -->
        <aside :class="sidebarOpen ? 'w-64' : 'w-20'" 
               class="bg-gradient-to-b from-blue-900 to-blue-800 text-white transition-all duration-300 ease-in-out flex-shrink-0 hidden md:flex flex-col">
            
            <!-- Logo -->
            <div class="flex items-center justify-between px-4 py-6 border-b border-blue-700">
                <div class="flex items-center space-x-3" x-show="sidebarOpen" x-cloak>
                    <i class="fas fa-university text-2xl"></i>
                    <span class="text-xl font-bold">LoanApp</span>
                </div>
                <i class="fas fa-landmark text-2xl" x-show="!sidebarOpen" x-cloak></i>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                @if(Auth::user()->isAdmin() || Auth::user()->isHR())
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center px-3 py-3 rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700' }}">
                        <i class="fas fa-home w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen" x-cloak>Tableau de bord</span>
                    </a>

                    <!-- Section Prêts -->
                    <div class="pt-4" x-show="sidebarOpen" x-cloak>
                        <p class="px-3 text-xs font-semibold text-blue-300 uppercase tracking-wider">Prêts</p>
                    </div>
                    
                    <a href="{{ route('hr.dashboard') }}" 
                       class="flex items-center px-3 py-3 rounded-lg transition-colors {{ request()->routeIs('hr.dashboard') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700' }}">
                        <i class="fas fa-clipboard-list w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen" x-cloak>Demandes RH</span>
                    </a>

                    <a href="{{ route('hr.loans') }}" 
                       class="flex items-center px-3 py-3 rounded-lg transition-colors {{ request()->routeIs('hr.loans*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700' }}">
                        <i class="fas fa-list w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen" x-cloak>Tous les prêts</span>
                    </a>

                    <a href="{{ route('hr.repayments.index') }}" 
                       class="flex items-center px-3 py-3 rounded-lg transition-colors {{ request()->routeIs('hr.repayments*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700' }}">
                        <i class="fas fa-money-bill-wave w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen" x-cloak>Remboursements</span>
                    </a>

                    <!-- Admin Section -->
                    @if(Auth::user()->isAdmin())
                    <div class="pt-4" x-show="sidebarOpen" x-cloak>
                        <p class="px-3 text-xs font-semibold text-blue-300 uppercase tracking-wider">Administration</p>
                    </div>

                    <a href="{{ route('admin.users.index') }}" 
                       class="flex items-center px-3 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.users*') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700' }}">
                        <i class="fas fa-users w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen" x-cloak>Utilisateurs</span>
                    </a>
                    @endif

                @elseif(Auth::user()->isCashier())
                    <!-- Cashier Menu -->
                    <a href="{{ route('cashier.dashboard') }}" 
                       class="flex items-center px-3 py-3 rounded-lg transition-colors {{ request()->routeIs('cashier.dashboard') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700' }}">
                        <i class="fas fa-home w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen" x-cloak>Tableau de bord</span>
                    </a>

                    <a href="{{ route('cashier.withdrawal.form') }}" 
                       class="flex items-center px-3 py-3 rounded-lg transition-colors {{ request()->routeIs('cashier.withdrawal.form') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700' }}">
                        <i class="fas fa-money-check-alt w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen" x-cloak>Traiter retrait</span>
                    </a>

                    <a href="{{ route('cashier.history') }}" 
                       class="flex items-center px-3 py-3 rounded-lg transition-colors {{ request()->routeIs('cashier.history') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700' }}">
                        <i class="fas fa-history w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen" x-cloak>Historique</span>
                    </a>

                @else
                    <!-- Employee Menu -->
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center px-3 py-3 rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700' }}">
                        <i class="fas fa-home w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen" x-cloak>Tableau de bord</span>
                    </a>

                    <a href="{{ route('loans.create') }}" 
                       class="flex items-center px-3 py-3 rounded-lg transition-colors {{ request()->routeIs('loans.create') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700' }}">
                        <i class="fas fa-plus-circle w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen" x-cloak>Demander un prêt</span>
                    </a>

                    <a href="{{ route('overdrafts.create') }}" 
                       class="flex items-center px-3 py-3 rounded-lg transition-colors {{ request()->routeIs('overdrafts.create') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700' }}">
                        <i class="fas fa-bolt w-6"></i>
                        <span class="ml-3" x-show="sidebarOpen" x-cloak>Découvert express</span>
                    </a>
                @endif
            </nav>

            <!-- User Profile & Toggle -->
            <div class="border-t border-blue-700 p-4">
                <div class="flex items-center" :class="sidebarOpen ? 'justify-between' : 'justify-center'">
                    <div class="flex items-center space-x-3" x-show="sidebarOpen" x-cloak>
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                            <span class="text-sm font-semibold">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium truncate">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-blue-300 capitalize">{{ Auth::user()->role }}</p>
                        </div>
                    </div>
                    <button @click="sidebarOpen = !sidebarOpen" 
                            class="p-2 rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas" :class="sidebarOpen ? 'fa-chevron-left' : 'fa-chevron-right'"></i>
                    </button>
                </div>
                
                <form method="POST" action="{{ route('logout') }}" class="mt-3" x-show="sidebarOpen" x-cloak>
                    @csrf
                    <button type="submit" 
                            class="w-full flex items-center px-3 py-2 text-sm text-blue-100 rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-sign-out-alt w-6"></i>
                        <span class="ml-3">Déconnexion</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Mobile Sidebar Backdrop -->
        <div x-show="mobileMenuOpen" 
             @click="mobileMenuOpen = false"
             x-cloak
             class="fixed inset-0 bg-gray-600 bg-opacity-75 z-20 md:hidden"></div>

        <!-- Mobile Sidebar -->
        <aside x-show="mobileMenuOpen" 
               x-cloak
               x-transition:enter="transition ease-out duration-300"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition ease-in duration-200"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="-translate-x-full"
               @click.away="mobileMenuOpen = false"
               class="fixed inset-y-0 left-0 z-30 w-64 bg-gradient-to-b from-blue-900 to-blue-800 text-white md:hidden flex flex-col">
            
            <!-- Mobile Menu Content (same as desktop) -->
            <div class="flex items-center justify-between px-4 py-6 border-b border-blue-700">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-university text-2xl"></i>
                    <span class="text-xl font-bold">LoanApp</span>
                </div>
                <button @click="mobileMenuOpen = false" class="p-2">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <!-- Same navigation as desktop -->
                @if(Auth::user()->isAdmin() || Auth::user()->isHR())
                    <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-3 rounded-lg text-blue-100 hover:bg-blue-700">
                        <i class="fas fa-home w-6"></i>
                        <span class="ml-3">Tableau de bord</span>
                    </a>
                    <a href="{{ route('hr.dashboard') }}" class="flex items-center px-3 py-3 rounded-lg text-blue-100 hover:bg-blue-700">
                        <i class="fas fa-clipboard-list w-6"></i>
                        <span class="ml-3">Demandes RH</span>
                    </a>
                    <a href="{{ route('hr.loans') }}" class="flex items-center px-3 py-3 rounded-lg text-blue-100 hover:bg-blue-700">
                        <i class="fas fa-list w-6"></i>
                        <span class="ml-3">Tous les prêts</span>
                    </a>
                    <a href="{{ route('hr.repayments.index') }}" class="flex items-center px-3 py-3 rounded-lg text-blue-100 hover:bg-blue-700">
                        <i class="fas fa-money-bill-wave w-6"></i>
                        <span class="ml-3">Remboursements</span>
                    </a>
                    @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.users.index') }}" class="flex items-center px-3 py-3 rounded-lg text-blue-100 hover:bg-blue-700">
                        <i class="fas fa-users w-6"></i>
                        <span class="ml-3">Utilisateurs</span>
                    </a>
                    @endif
                @elseif(Auth::user()->isCashier())
                    <a href="{{ route('cashier.dashboard') }}" class="flex items-center px-3 py-3 rounded-lg text-blue-100 hover:bg-blue-700">
                        <i class="fas fa-home w-6"></i>
                        <span class="ml-3">Tableau de bord</span>
                    </a>
                    <a href="{{ route('cashier.withdrawal.form') }}" class="flex items-center px-3 py-3 rounded-lg text-blue-100 hover:bg-blue-700">
                        <i class="fas fa-money-check-alt w-6"></i>
                        <span class="ml-3">Traiter retrait</span>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-3 rounded-lg text-blue-100 hover:bg-blue-700">
                        <i class="fas fa-home w-6"></i>
                        <span class="ml-3">Tableau de bord</span>
                    </a>
                    <a href="{{ route('loans.create') }}" class="flex items-center px-3 py-3 rounded-lg text-blue-100 hover:bg-blue-700">
                        <i class="fas fa-plus-circle w-6"></i>
                        <span class="ml-3">Demander un prêt</span>
                    </a>
                    <a href="{{ route('overdrafts.create') }}" class="flex items-center px-3 py-3 rounded-lg text-blue-100 hover:bg-blue-700">
                        <i class="fas fa-bolt w-6"></i>
                        <span class="ml-3">Découvert express</span>
                    </a>
                @endif
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm z-10">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center space-x-4">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-500 hover:text-gray-700">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="relative p-2 text-gray-600 hover:text-gray-800">
                                <i class="fas fa-bell text-xl"></i>
                                @if(Auth::user()->unreadNotifications->count() > 0)
                                <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                                @endif
                            </button>
                            
                            <div x-show="open" 
                                 @click.away="open = false"
                                 x-cloak
                                 class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg py-2 z-50">
                                <div class="px-4 py-2 border-b">
                                    <h3 class="text-sm font-semibold text-gray-700">Notifications</h3>
                                </div>
                                @forelse(Auth::user()->notifications->take(5) as $notification)
                                <a href="#" class="block px-4 py-3 hover:bg-gray-50 transition-colors">
                                    <p class="text-sm text-gray-800">{{ $notification->data['message'] ?? 'Notification' }}</p>
                                    <p class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                </a>
                                @empty
                                <p class="px-4 py-3 text-sm text-gray-500">Aucune notification</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-gray-100 p-6">
                <!-- Flash Messages -->
                @if(session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center">
                    <i class="fas fa-check-circle mr-3"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center">
                    <i class="fas fa-exclamation-circle mr-3"></i>
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                @if ($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle mr-3 mt-0.5"></i>
                        <div class="flex-1">
                            <p class="font-semibold mb-1">Erreurs de validation:</p>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                <li class="text-sm">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @stack('scripts')
</body>
</html>