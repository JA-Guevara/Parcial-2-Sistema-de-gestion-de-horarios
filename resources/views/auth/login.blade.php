<!doctype html>
<html lang="en">
<head>
    <!--<script>(function(w,i,g){w[g]=w[g]||[];if(typeof w[g].push=='function')w[g].push(i)})
        (window,'G-SEKJ4E9T4H','google_tags_first_party');
    </script>
    <script async src="/s9cc/"></script>-->
			<script>
				window.dataLayer = window.dataLayer || [];
				function gtag(){dataLayer.push(arguments);}
				gtag('js', new Date());
				gtag('set', 'developer_id.dYzg1YT', true);
				gtag('config', 'G-SEKJ4E9T4H');
			</script>
			
  	<title>Gestión Académica</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link
        rel="icon"
        href="{{asset('img/icono.png') }}"
        type="image/x-icon"
    />

	<link href="{{asset('https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap') }}" rel="stylesheet">

	<link rel="stylesheet" href="{{asset('https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css') }}">
	
	<link rel="stylesheet" href="{{asset('assets/css/style.css') }}">

</head>
<body>
	<section class="ftco-section">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-6 text-center mb-5">
					<h2 class="heading-section">Bienvenido</h2>
				</div>
			</div>
			<div class="row justify-content-center">
				<div class="col-md-7 col-lg-5">
					<div class="login-wrap p-4 p-md-5">
                        <div class="icon d-flex align-items-center justify-content-center">
                            <span class="fa fa-user-o"></span>
                        </div>
                        <h3 class="text-center mb-4">Inicia sesión con sus credenciales</h3>
                            <form method="POST" action="{{ route('login') }}" class="login-form">
                                @csrf
                                <div class="form-group">
                                    <input type="email" id="email" name="email" class="form-control rounded-left" placeholder="Nombre de usuario" required>
                                </div>
                                <div class="form-group d-flex">
                                    <input type="password" id="password" name="password" class="form-control rounded-left" placeholder="Contraseña" required>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="form-control btn btn-primary rounded submit px-3">Ingresar</button>
                                </div>
                                <div class="form-group d-md-flex">
                                    <div class="text-md-right">
                                        <a href="#">¿Olvidaste tu contraseña?</a>
                                    </div>
                                </div>
                            </form>
	                </div>
				</div>
			</div>
		</div>
	</section>

<script src="{{asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
<script src="{{asset('assets/js/core/popper.js') }}"></script>
<script src="{{asset('assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{asset('assets/js/core/main.js') }}"></script>

<!--<script defer src="{{asset('https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015') }}" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"cd0b4b3a733644fc843ef0b185f98241","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>-->
</body>
</html>



