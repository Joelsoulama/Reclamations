<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IBAM - Réclamations</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar-gradient {
            background: linear-gradient(180deg, #1e40af 0%, #1e3a8a 100%);
        }
        .glass-card {
            background-color: rgba(255, 255, 255, 0.98);
            border: 1px solid rgba(209, 213, 219, 0.3);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar-gradient w-64 shadow-xl">
            <div class="p-6">
                <!-- Logo -->
                <div class="flex items-center mb-8">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-graduation-cap text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-white font-bold text-lg">IBAM</h1>
                        <p class="text-blue-200 text-xs">Réclamations</p>
                    </div>
                </div>

                <!-- User Info -->
                <div class="bg-white bg-opacity-15 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-white bg-opacity-25 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium text-sm">{{ Auth::user()->name }}</p>
                            <p class="text-blue-200 text-xs capitalize">{{ str_replace('_', ' ', Auth::user()->role) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="space-y-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-white hover:bg-white hover:bg-opacity-15 rounded-lg transition duration-200 {{ request()->routeIs('dashboard') ? 'bg-white bg-opacity-20' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        Tableau de bord
                    </a>
                    
                    @if(Auth::user()->isEtudiant())
                        <a href="{{ route('demandes.create') }}" class="flex items-center px-4 py-3 text-white hover:bg-white hover:bg-opacity-15 rounded-lg transition duration-200 {{ request()->routeIs('demandes.create') ? 'bg-white bg-opacity-20' : '' }}">
                            <i class="fas fa-plus-circle mr-3"></i>
                            Nouvelle demande
                        </a>
                    @endif
                    
                    <a href="{{ route('demandes.index') }}" class="flex items-center px-4 py-3 text-white hover:bg-white hover:bg-opacity-15 rounded-lg transition duration-200 {{ request()->routeIs('demandes.*') && !request()->routeIs('demandes.create') ? 'bg-white bg-opacity-20' : '' }}">
                        <i class="fas fa-file-alt mr-3"></i>
                        @if(Auth::user()->isEtudiant())
                            Mes demandes
                        @else
                            Demandes
                        @endif
                    </a>
                </nav>
            </div>

            <!-- Logout -->
            <div class="absolute bottom-0 w-64 p-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center px-4 py-3 text-white hover:bg-red-500 hover:bg-opacity-20 rounded-lg transition duration-200 w-full">
                        <i class="fas fa-sign-out-alt mr-3"></i>
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        @isset($header)
                            {{ $header }}
                        @endisset
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-sm text-gray-600">
                            {{ now()->format('d/m/Y H:i') }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mx-6 mt-4">
                    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mx-6 mt-4">
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>