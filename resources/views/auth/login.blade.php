<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IBAM - Connexion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #1e40af 0%, #3730a3 100%);
        }
        .glass-effect {
            backdrop-filter: blur(16px) saturate(180%);
            background-color: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(209, 213, 219, 0.3);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo et titre -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-full shadow-lg mb-4">
                <i class="fas fa-graduation-cap text-2xl text-blue-600"></i>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">IBAM</h1>
            <p class="text-blue-100">Système de Réclamations de Notes</p>
        </div>

        <!-- Formulaire de connexion -->
        <div class="glass-effect rounded-2xl shadow-xl p-8">
            <form method="POST" action="/" class="space-y-6">
                @csrf
                
                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-800 mb-2">
                        <i class="fas fa-envelope mr-2 text-blue-600"></i>Adresse email
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 bg-white text-gray-900 @error('email') border-red-500 @enderror"
                           placeholder="votre.email@ibam.ma">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Mot de passe -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-800 mb-2">
                        <i class="fas fa-lock mr-2 text-blue-600"></i>Mot de passe
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 bg-white text-gray-900"
                               placeholder="••••••••">
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-3 text-gray-500 hover:text-gray-700">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Se souvenir de moi -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Se souvenir de moi</span>
                    </label>
                </div>

                <!-- Bouton de connexion -->
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <i class="fas fa-sign-in-alt mr-2"></i>Se connecter
                </button>
            </form>
        </div>

        <!-- Comptes de test -->
        <div class="mt-8 bg-white bg-opacity-10 backdrop-blur-sm rounded-xl p-6 border border-white border-opacity-20">
            <h3 class="text-white font-semibold mb-4 text-center">
                <i class="fas fa-users mr-2"></i>Comptes de test
            </h3>
            <div class="grid grid-cols-1 gap-3 text-sm">
                <div class="bg-white bg-opacity-90 rounded-lg p-3">
                    <div class="text-gray-800 font-medium">Directeur Académique</div>
                    <div class="text-gray-600">da@ibam.ma / password</div>
                </div>
                <div class="bg-white bg-opacity-90 rounded-lg p-3">
                    <div class="text-gray-800 font-medium">Scolarité</div>
                    <div class="text-gray-600">scolarite@ibam.ma / password</div>
                </div>
                <div class="bg-white bg-opacity-90 rounded-lg p-3">
                    <div class="text-gray-800 font-medium">Enseignant</div>
                    <div class="text-gray-600">ahmed.benali@ibam.ma / password</div>
                </div>
                <div class="bg-white bg-opacity-90 rounded-lg p-3">
                    <div class="text-gray-800 font-medium">Étudiant</div>
                    <div class="text-gray-600">youssef.alami@student.ibam.ma / password</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>