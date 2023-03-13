<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    <link rel="icon" href="assets/images/favicon-32x32.png" type="image/png" />
    <!-- loader-->
    <link href="{{ asset('sonner/resources/template/assets/css/pace.min.css') }}" rel="stylesheet" />
    <script src="{{ asset('sonner/resources/template/assets/js/pace.min.js') }}"></script>
    <!-- Bootstrap CSS -->
    <link href="{{ asset('sonner/resources/template/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('sonner/resources/template/assets/css/bootstrap-extended.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="{{ asset('sonner/resources/template/assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('sonner/resources/template/assets/css/icons.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SONNER - PEAJE</title>
</head>

<body class="bg-forgot">
    <!-- wrapper -->
    <div class="wrapper">
        <div class="authentication-forgot d-flex align-items-center justify-content-center">
            <div class="card forgot-box shadow-none">
                <div class="card-body">
                    <form id="formLogin" onsubmit="event.preventDefault();Login()">
                        <div class="p-4 rounded  border">
                            <div class="text-center">
                                <img src="{{ asset('sonner/resources/template/assets/images/icons/forgot-2.png') }}"
                                    width="120" alt="" />
                            </div>
                            <h4 class="mt-5 font-weight-bold">SONNER | PEAJE</h4>
                            <div class="my-4">
                                <label class="form-label">Usuario | Contraseña</label>
                                <input name="CodUser" type="text" class="form-control form-control-lg"
                                    placeholder="Codigo de Usuario" maxlength="10" />
                            </div>
                            <div class="my-4">
                                <input name="password" type="password" class="form-control form-control-lg"
                                    placeholder="Contraseña" />
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">Ingresar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- end wrapper -->
    <script>
        window.CSRF_TOKEN = '{{ csrf_token() }}';
        Login = (params) => {
            const form = document.querySelector('#formLogin');
            const formData = new FormData(form);
            option = {
                headers: {
                    'X-CSRF-TOKEN': window.CSRF_TOKEN // <--- aquí el token
                },
                body: formData,
                method: "POST",
            }
            fetch('login', option)
                .catch((error) => console.error('error'))
                .then((response) => response.json())
                .then((data) => direc(data))
        }
        direc = (data) => {
            console.log(data);
            if (data.status == 1) {
                location.href = 'home'
            }
        }
    </script>
</body>

</html>
