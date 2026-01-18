<?php require_once('../config.php') ?>
<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $_settings->info('title') != false ? $_settings->info('title') . ' | ' : '' ?><?php echo $_settings->info('name') ?></title>
    <link rel="icon" href="<?php echo base_url ?>assets/img/favicon.png" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'billiard-green': '#0d5016',
                        'billiard-dark': '#06280a',
                        'pool-ball': '#f8f8f8',
                        'chalk-white': '#fafafa'
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'fade-in': 'fadeIn 1s ease-in'
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' }
                        },
                        glow: {
                            '0%': { boxShadow: '0 0 20px rgba(13, 80, 22, 0.5)' },
                            '100%': { boxShadow: '0 0 30px rgba(13, 80, 22, 0.8), 0 0 40px rgba(13, 80, 22, 0.4)' }
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(100px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' }
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .bg-billiard-pattern {
            background: linear-gradient(135deg, #0d5016 0%, #06280a 50%, #0a3d12 100%);
            position: relative;
            overflow: hidden;
        }
        
        .bg-billiard-pattern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.05) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(255,255,255,0.08) 0%, transparent 50%),
                url('https://images.unsplash.com/photo-1612034897536-9530e5b6b5b3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-blend-mode: overlay;
            opacity: 0.3;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 
                0 8px 32px 0 rgba(13, 80, 22, 0.37),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.1);
        }
        
        .input-focus {
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(13, 80, 22, 0.2);
        }
        
        .input-focus:focus {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(13, 80, 22, 0.2);
            background: rgba(255, 255, 255, 1);
            border-color: #0d5016;
        }
        
        .btn-billiard {
            background: linear-gradient(135deg, #0d5016 0%, #06280a 100%);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-billiard::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-billiard:hover::before {
            left: 100%;
        }
        
        .btn-billiard:hover {
            background: linear-gradient(135deg, #06280a 0%, #0d5016 100%);
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(13, 80, 22, 0.3);
        }
        
        .loader {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid #0d5016;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }
        
        .billiard-ball-decoration {
            position: absolute;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, #ffffff, #e0e0e0 40%, #cccccc);
            box-shadow: 
                0 4px 15px rgba(0,0,0,0.3),
                inset -5px -5px 10px rgba(0,0,0,0.2);
            opacity: 0.1;
        }
        
        .ball-1 {
            top: 10%;
            left: 5%;
            background: radial-gradient(circle at 30% 30%, #ffeb3b, #f9a825 40%, #f57f17);
        }
        
        .ball-2 {
            top: 20%;
            right: 8%;
            background: radial-gradient(circle at 30% 30%, #2196f3, #1976d2 40%, #0d47a1);
        }
        
        .ball-3 {
            bottom: 15%;
            left: 10%;
            background: radial-gradient(circle at 30% 30%, #f44336, #d32f2f 40%, #b71c1c);
        }
        
        .ball-4 {
            bottom: 25%;
            right: 5%;
            background: radial-gradient(circle at 30% 30%, #9c27b0, #7b1fa2 40%, #4a148c);
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        @keyframes glow {
            0% { box-shadow: 0 0 20px rgba(13, 80, 22, 0.5); }
            100% { box-shadow: 0 0 30px rgba(13, 80, 22, 0.8), 0 0 40px rgba(13, 80, 22, 0.4); }
        }
        
        @keyframes slideUp {
            0% { transform: translateY(100px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }
        
        @keyframes fadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }
    </style>
</head>
<body class="h-full bg-billiard-pattern">
    <!-- Decorative Billiard Balls -->
    <div class="billiard-ball-decoration ball-1"></div>
    <div class="billiard-ball-decoration ball-2"></div>
    <div class="billiard-ball-decoration ball-3"></div>
    <div class="billiard-ball-decoration ball-4"></div>
    
    <!-- Loader -->
    <div id="loader" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="loader"></div>
    </div>

    <!-- Login Container -->
    <div class="min-h-full flex items-center justify-center px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 animate-slide-up">
            <!-- Header -->
            <div class="text-center">
                <div class="mx-auto h-32 w-32 relative animate-float">
                    <img src="../uploads/billareslarepublica.png" alt="Club de Billar" class="h-full w-full object-contain rounded-full shadow-2xl animate-glow">
                </div>
                <h1 class="mt-6 text-4xl font-bold text-chalk-white drop-shadow-lg">
                    <?php echo $_settings->info('name') ?>
                </h1>
                <p class="mt-2 text-sm text-green-200">
                    Sistema de Administración
                </p>
            </div>

            <!-- Login Form -->
            <div class="glass-effect rounded-2xl shadow-2xl p-8 border border-green-800">
                <div class="text-center mb-6">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-billiard-green rounded-full mb-4">
                        <i class="fas fa-user-tie text-2xl text-white"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">Acceso Administrativo</h2>
                    <p class="mt-2 text-sm text-gray-600">Ingresa tus credenciales para continuar</p>
                </div>

                <form id="login-frm" action="" method="post" class="space-y-6">
                    <!-- Username Field -->
                    <div class="relative">
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2 text-billiard-green"></i>Usuario
                        </label>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            required
                            autofocus
                            placeholder="Ingresa tu usuario"
                            class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-billiard-green focus:border-transparent outline-none"
                        >
                    </div>

                    <!-- Password Field -->
                    <div class="relative">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2 text-billiard-green"></i>Contraseña
                        </label>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                required
                                placeholder="Ingresa tu contraseña"
                                class="input-focus w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-billiard-green focus:border-transparent outline-none"
                            >
                            <button 
                                type="button" 
                                id="toggle-password"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-billiard-green focus:outline-none"
                            >
                                <i class="fas fa-eye" id="eye-icon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input 
                                id="remember" 
                                name="remember" 
                                type="checkbox" 
                                class="h-4 w-4 text-billiard-green focus:ring-billiard-green border-gray-300 rounded"
                            >
                            <label for="remember" class="ml-2 block text-sm text-gray-700">
                                Recordar sesión
                            </label>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button 
                            type="submit" 
                            class="btn-billiard w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-billiard-green"
                        >
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Iniciar Sesión
                        </button>
                    </div>
                </form>

                <!-- Footer -->
                <div class="mt-6 text-center">
                    <p class="text-xs text-gray-500">
                        <i class="fas fa-code mr-1"></i>
                        Desarrollado por: 
                        <a href="https://www.facebook.com/nandohn2021" target="_blank" class="text-billiard-green hover:text-billiard-dark font-medium">
                            Ing. Fernando Cáceres
                        </a>
                    </p>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="text-center">
                <p class="text-xs text-green-200">
                    <i class="fas fa-shield-alt mr-1"></i>
                    Acceso seguro y encriptado
                </p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Definir variable base_url
        var _base_url_ = '<?php echo base_url ?>';
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Loader functions
        function start_loader() {
            $('#loader').removeClass('hidden');
        }

        function end_loader() {
            setTimeout(() => {
                $('#loader').addClass('hidden');
            }, 500);
        }

        // Toggle password visibility
        $('#toggle-password').click(function() {
            const passwordField = $('#password');
            const eyeIcon = $('#eye-icon');
            
            if (passwordField.attr('type') === 'password') {
                passwordField.attr('type', 'text');
                eyeIcon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                passwordField.attr('type', 'password');
                eyeIcon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });

        // Form submission
        $('#login-frm').on('submit', function(e) {
            e.preventDefault();
            start_loader();
            
            $.ajax({
                url: _base_url_ + 'classes/Login.php?f=login',
                method: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                error: function(err) {
                    console.log(err);
                    end_loader();
                    alert("An error occurred.");
                },
                success: function(resp) {
                    end_loader();
                    if (resp.status == 'success') {
                        location.replace(_base_url_ + 'admin');
                    } else if (resp.status == 'incorrect') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Credenciales Incorrectas',
                            text: 'El usuario o contraseña son incorrectos.',
                            confirmButtonColor: '#0d5016'
                        });
                        $('#login-frm')[0].reset();
                        $('#username').focus();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: resp.msg || 'Ocurrió un error desconocido.',
                            confirmButtonColor: '#0d5016'
                        });
                    }
                }
            });
        });

        // Initialize
        $(document).ready(function() {
            end_loader();
        });
    </script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>