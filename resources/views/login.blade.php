<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/login.js') }}"></script>

    <style>
        body {
            font-family: 'Playfair Display', serif;
            background: linear-gradient(to bottom right, #0072ff, #00c6ff); /* Gradient background */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
        }

        .form-wrapper {
            display: flex;
            flex-direction: column;
        }

        h1 {
            margin-bottom: 10px;
            color: blue; 
            text-align: center;
            font-size: 32px;
            font-family: 'Roboto', sans-serif;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
            text-align: center;
        }

        label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        input {
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 100%;
            box-sizing: border-box;
        }

        .error {
            margin-bottom: 15px;
            color: red;
            font-size: 14px;
        }

        button {
            padding: 12px;
            background: #007bff;
            border: none;
            border-radius: 5px;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
            box-sizing: border-box;
        }

        button:hover {
            background: #0056b3;
        }

        #loginMessage {
            margin-top: 15px;
            font-size: 14px;
            color: red;
            text-align: center;
        }

        a {
            margin-top: 15px;
            color: #007bff;
            text-decoration: none;
            text-align: center;
            display: block;
        }

        a:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .form-container {
                padding: 20px;
                border-radius: 8px;
            }

            input, button {
                padding: 10px;
                font-size: 14px;
            }

            h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-wrapper">
        <h1>WELCOME TO SNEAKNET!</h1>
            <h2>Login</h2>
            <form id="loginFormElement" method="POST">
                <label for="login_email">Email</label>
                <input type="email" id="login_email" name="login_email" placeholder="Email" required>

                <label for="login_password">Password</label>
                <input type="password" id="login_password" name="login_password" placeholder="Password" required>
                
                <button type="submit">Login</button>
            </form>
            <p id="loginMessage"></p>
            <a href="register">Don't have an account? Register here.</a>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#loginFormElement').on('submit', function(e) {
                e.preventDefault();

                let email = $('#login_email').val().trim();
                let password = $('#login_password').val().trim();
                let errorMessage = '';

                if (!validateEmail(email)) {
                    errorMessage += 'Please enter a valid email address.<br>';
                }

                if (password.length < 8) {
                    errorMessage += 'Password must be at least 8 characters long.<br>';
                }

                if (errorMessage) {
                    $('#loginMessage').html(errorMessage);
                } else {
                    // Perform AJAX request or form submission
                    $('#loginMessage').html(''); // Clear previous error messages
                    // Add your form submission code here
                }
            });

            function validateEmail(email) {
                var re = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
                return re.test(email);
            }
        });
    </script>
</body>
</html>
