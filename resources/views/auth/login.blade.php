<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arya Rizqi | Login</title>
    <link rel="shortcut icon" href="images/logo/logo-arya-hitam.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('{{ asset('images/bg-hero.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            background-color: rgb(34, 40, 49, 0.8);
            color: #ddd;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }

        .login-box h2 {
            margin-bottom: 1.5rem;
        }
    </style>
</head>

<body>

    <div class="login-box">
        <h2 class="text-center">Login</h2>

        <div id="alertMessage" class="alert alert-danger d-none" role="alert"></div>

        <form id="loginForm" action="/login" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" class="form-control" id="email" name="email" placeholder="Masukkan email"
                    required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password"
                    placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    <!-- Alert Container -->
    <div id="alertContainer"
        style="position: fixed; top: 20px; right: 20px;
            z-index: 1055; min-width: 250px; display: none; border-radius: 0.5rem;
            padding: 1rem; font-weight: 500; box-shadow: 0 4px 12px rgba(0,0,0,0.3); transition: opacity 0.5s;">
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = this;
            const email = form.email.value;
            const password = form.password.value;

            const alertContainer = document.getElementById('alertContainer');

            function showAlert(message, type = "success") {
                alertContainer.style.backgroundColor = type === "success" ? "#fff" : "#000";
                alertContainer.style.color = type === "success" ? "#000" : "#fff";
                alertContainer.style.border = type === "success" ? "1px solid #000" : "1px solid #fff";
                alertContainer.innerText = message;
                alertContainer.style.display = "block";
                alertContainer.style.opacity = 0;

                // fade in
                setTimeout(() => {
                    alertContainer.style.opacity = 1;
                }, 50);

                // auto hide setelah 3 detik
                setTimeout(() => {
                    alertContainer.style.opacity = 0;
                    setTimeout(() => alertContainer.style.display = "none", 500);
                }, 3000);
            }

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        email,
                        password
                    })
                });

                if (response.ok) {
                    const data = await response.json();
                    localStorage.setItem('api_token', data.token);
                    showAlert('Login successful!', 'success');
                    setTimeout(() => {
                        window.location.href = '/dashboard';
                    }, 800);
                } else {
                    const data = await response.json();
                    showAlert(data.message || 'Login failed', 'danger');
                }
            } catch (err) {
                console.error(err);
                showAlert('An error occurred while logging in.', 'danger');
            }
        });
    </script>




</body>

</html>
