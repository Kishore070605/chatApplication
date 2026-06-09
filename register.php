<!DOCTYPE html>
<html lang="en">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

</head>

<body class="vh-100 d-flex justify-content-center align-items-center">
    <div class="card">

        <div class="card-body" >
            <h2>Create Account</h2>

            <form action="userdb.php" method="post">
                <div>
                    <label> UserName</label>
                    <input type="text" placeholder="Enter your name" required class="form-control" name="username">
                </div>

                <div>
                    <label>Email</label>
                    <input type="email" placeholder="Enter your email" required class="form-control" name="email" >
                </div>

                <div>
                    <label>Password</label>
                    <input type="password" placeholder="Create a password" required class="form-control">
                </div>

                <div>
                    <label>Confirm Password</label>
                    <input type="password" placeholder="Confirm your password" required class="form-control" name="password">
                </div>
                <div style="padding: 2px;" class="d-flex justify-content-center mt-1">
                     <button type="submit" class="btn btn-success">Register</button>
                </div>

                <div class="login-link">
                    Already have an account? <a href="/project/chat/login.php">Login</a>
                </div>
            </form>
        </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>

</html>