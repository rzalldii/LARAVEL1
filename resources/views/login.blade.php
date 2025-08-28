<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Belikan.id_</title>
        <link rel="icon" type="image/x-icon" href="template/assets/img/favicon.ico" />
        <script src="https://use.fontawesome.com/releases/v5.15.1/js/all.js" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css?family=Karla:400,700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.materialdesignicons.com/4.8.95/css/materialdesignicons.min.css">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
        <link rel="stylesheet" href="{{ asset('template/login/css/login.css') }}">
	</head>
	<body>
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6 login-section-wrapper">
                    <form action="/loginsuccess" method="post">
                    {{ csrf_field() }}
                    <div class="login-wrapper my-auto">
                    <h1 class="login-title">Login Belikan.id_</h1>
                    <div class="form-group">
                    <label for="exampleInputEmail1">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required="required">
                    </div>
                    <div class="form-group mb-4">
                    <label for="exampleInputPassword1">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required="required">
                    </div>
                    <button class="btn btn-block login-btn" type="submit">LOGIN</button>
                    <a class="btn btn-danger" href="/">HOME <i class="fas fa-home"></i></a>
                    </div>
                    </form>
                </div>
                <div class="col-sm-6 px-0 d-none d-sm-block">
                <img src="template/login/images/login.jpg" alt="login image" class="login-img">
                </div>
            </div>
        </div>
	</body>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</html>