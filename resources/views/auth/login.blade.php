<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Election CI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* CSS de fallback au cas où Tailwind ne se charge pas */
        body {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #1d4ed8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .login-container {
            max-width: 28rem;
            width: 100%;
            padding: 2rem;
        }
        .logo-container {
            text-align: center;
            margin-bottom: 2rem;
        }
        .logo-icon {
            margin: 0 auto;
            height: 4rem;
            width: 4rem;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        .logo-icon i {
            font-size: 1.875rem;
            color: #2563eb;
        }
        .title {
            margin-top: 1.5rem;
            font-size: 1.875rem;
            font-weight: bold;
            color: white;
        }
        .subtitle {
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: #bfdbfe;
        }
        .form-container {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            padding: 2rem;
        }
        .form-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #111827;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        .form-label i {
            margin-right: 0.5rem;
        }
        .form-input {
            appearance: none;
            position: relative;
            display: block;
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            color: #111827;
            font-size: 0.875rem;
        }
        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        .form-input.error {
            border-color: #ef4444;
        }
        .error-message {
            margin-top: 0.25rem;
            font-size: 0.875rem;
            color: #dc2626;
        }
        .checkbox-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }
        .checkbox-wrapper {
            display: flex;
            align-items: center;
        }
        .checkbox {
            height: 1rem;
            width: 1rem;
            color: #2563eb;
            border: 1px solid #d1d5db;
            border-radius: 0.25rem;
        }
        .checkbox-label {
            margin-left: 0.5rem;
            font-size: 0.875rem;
            color: #374151;
        }
        .submit-button {
            position: relative;
            width: 100%;
            display: flex;
            justify-content: center;
            padding: 0.75rem 1rem;
            border: 1px solid transparent;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 0.5rem;
            color: white;
            background: #2563eb;
            transition: all 0.15s ease-in-out;
        }
        .submit-button:hover {
            background: #1d4ed8;
        }
        .submit-button:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5);
        }
        .submit-icon {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            padding-left: 0.75rem;
        }
        .submit-icon i {
            color: #3b82f6;
        }
        .register-link {
            text-align: center;
        }
        .register-text {
            font-size: 0.875rem;
            color: #6b7280;
        }
        .register-link a {
            font-weight: 500;
            color: #2563eb;
            text-decoration: none;
            transition: color 0.15s ease-in-out;
        }
        .register-link a:hover {
            color: #1d4ed8;
        }
        .footer {
            text-align: center;
            margin-top: 2rem;
        }
        .footer-text {
            font-size: 0.875rem;
            color: #bfdbfe;
        }
        .error-alert {
            margin-bottom: 1rem;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 0.75rem 1rem;
            border-radius: 0.25rem;
        }
        .error-alert ul {
            list-style: disc;
            list-style-position: inside;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Logo et titre -->
        <div class="logo-container">
            <div class="logo-icon">
                <i class="fas fa-vote-yea"></i>
            </div>
            <h2 class="title">Election CI</h2>
            <p class="subtitle">Plateforme de Gestion des Élections</p>
        </div>

        <!-- Formulaire de connexion -->
        <div class="form-container">
            <h3 class="form-title">Connexion</h3>
            
            @if (session('warning'))
                <div class="error-alert" style="background: #fef3c7; border-color: #fcd34d; color: #92400e;">
                    <i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}
                </div>
            @endif

            @if (request('session_expired'))
                <div class="error-alert" style="background: #fef3c7; border-color: #fcd34d; color: #92400e;">
                    <i class="fas fa-clock"></i> Votre session a expiré. Veuillez vous reconnecter pour continuer.
                </div>
            @endif
            
            @if ($errors->any())
                <div class="error-alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <!-- Email -->
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope"></i>Adresse Email
                    </label>
                    <input id="email" 
                           name="email" 
                           type="email" 
                           autocomplete="email" 
                           required 
                           value="{{ old('email') }}"
                           class="form-input @error('email') error @enderror">
                    @error('email')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Mot de passe -->
                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock"></i>Mot de passe
                    </label>
                    <input id="password" 
                           name="password" 
                           type="password" 
                           autocomplete="current-password" 
                           required 
                           class="form-input @error('password') error @enderror">
                    @error('password')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Se souvenir de moi -->
                <div class="checkbox-container">
                    <div class="checkbox-wrapper">
                        <input id="remember" 
                               name="remember" 
                               type="checkbox" 
                               class="checkbox">
                        <label for="remember" class="checkbox-label">
                            Se souvenir de moi
                        </label>
                    </div>
                </div>

                <!-- Bouton de connexion -->
                <div>
                    <button type="submit" class="submit-button">
                        <span class="submit-icon">
                            <i class="fas fa-sign-in-alt"></i>
                        </span>
                        Se connecter
                    </button>
                </div>

                <!-- Lien d'inscription -->
                <div class="register-link">
                    <p class="register-text">
                        Pas encore de compte ? 
                        <a href="{{ route('register') }}">
                            S'inscrire
                        </a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p class="footer-text">
                &copy; 2025 Election CI - Côte d'Ivoire
            </p>
        </div>
    </div>

    <script>
        // Animation d'entrée
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('.form-container');
            if (form) {
                form.style.opacity = '0';
                form.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    form.style.transition = 'all 0.5s ease-out';
                    form.style.opacity = '1';
                    form.style.transform = 'translateY(0)';
                }, 100);
            }
        });
    </script>
</body>
</html>
