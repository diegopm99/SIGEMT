<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta id="csrf-token" name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #3b5998;
            --primary-dark: #2d4373;
            --accent-color: #f8b500;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --university-blue: #1a365d;
            --university-gold: #d4af37;
        }

        body {
            font-family: "Poppins", sans-serif;
            font-weight: 400;
            font-style: normal;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .login-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            background: linear-gradient(135deg, var(--university-blue) 0%, var(--primary-color) 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            position: relative;
        }

        .login-header h1 {
            font-size: 1.5rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .login-header p {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .login-body {
            padding: 30px;
        }

        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #e1e5eb;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(59, 89, 152, 0.25);
        }

        .input-group-text {
            background-color: #f8f9fa;
            border: 1px solid #e1e5eb;
            border-radius: 8px;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--university-blue) 0%, var(--primary-color) 100%);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            color: white;
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .maintenance-icon {
            font-size: 2rem;
            color: var(--university-gold);
            margin-bottom: 10px;
        }

        .floating-label {
            position: relative;
            margin-bottom: 20px;
        }

        .floating-label label {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            background-color: white;
            padding: 0 5px;
            color: #6c757d;
            transition: all 0.3s;
            pointer-events: none;
        }

        .floating-label input:focus+label,
        .floating-label input:not(:placeholder-shown)+label {
            top: 0;
            font-size: 0.8rem;
            color: var(--primary-color);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
        }

        .alert {
            border-radius: 8px;
            padding: 10px 15px;
            margin-bottom: 20px;
            display: none;
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .login-container {
                max-width: 100%;
            }

            .login-body {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Sistema de Gestión de Mantenimientos</h1>
            <p>Universidad Nacional de Educación<br>"Enrique Guzmán y Valle"</p>
        </div>
        <div class="login-body">
            <div class="text-center mb-4">
                <div class="maintenance-icon">
                    <i class="fas fa-tools"></i>
                </div>
                <h3>Iniciar Sesión</h3>
                <p class="text-muted">Ingresa tus credenciales para acceder al sistema</p>
            </div>

            <form id="loginForm">
                <div class="floating-label">
                    <input type="text" class="form-control" name="username" id="username" placeholder=" ">
                    <label for="username"><i class="fas fa-user me-2"></i>Usuario</label>
                </div>

                <div class="floating-label position-relative">
                    <input type="password" class="form-control" name="password" id="password" placeholder=" ">
                    <label for="password"><i class="fas fa-lock me-2"></i>Contraseña</label>
                    <button type="button" class="password-toggle" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>

                <button type="submit" class="btn btn-login mb-3">
                    <i class="fas fa-sign-in-alt me-2"></i>Ingresar al Sistema
                </button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(function() {
            const togglePassword = $('#togglePassword')
            const passwordInput = $('#password')

            togglePassword.on('click', function() {
                const type = passwordInput.attr('type') === 'password' ? 'text' : 'password'
                passwordInput.attr('type', type)
                $(this).html(type === 'password' ? '<i class="fas fa-eye"></i>' :
                    '<i class="fas fa-eye-slash"></i>')
            })

            $('#loginForm').validate({
                rules: {
                    username: {
                        required: true
                    },
                    password: {
                        required: true
                    }
                },
                messages: {
                    username: {
                        required: "El nombre de usuario es obligatorio"
                    },
                    password: {
                        required: "La contraseña es obligatoria"
                    }
                },
                errorPlacement: function(error, element) {
                    return false;
                },
                invalidHandler: function(event, validator) {
                    if (validator.errorList.length) {
                        let errorMessage = validator.errorList[0].message;
                        toastr.error(errorMessage);
                    }
                },
                submitHandler: function(form) {
                    iniciarSesion()
                }
            })

            function iniciarSesion() {
                let formData = new FormData($('#loginForm')[0])
                $.ajax({
                    url: '/login',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('#csrf-token').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            window.location.href = response.data.redirect;
                            return
                        } else {
                            toastr.error('Usuario o contraseña incorrectos')
                        }
                    },
                    error: function(xhr) {
                        toastr.error('Error de conexión con el servidor')
                    }
                })
            }

        })
    </script>
</body>

</html>
