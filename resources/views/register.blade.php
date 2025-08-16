<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/register.js') }}"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Playfair Display', serif;
            background: linear-gradient(to bottom right, #0072ff, #00c6ff); /* Gradient background */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200vh;
        }

        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            width: 80%;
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
            font-size: 28px;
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

        #registerMessage {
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

            h1 {
                font-size: 28px;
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
            <h2>Register</h2>
            <form id="registerFormElement" method="POST">
                <label for="first_name">First Name</label>
                <input type="text" id="first_name" name="first_name" placeholder="First Name" required minlength="2">

                <label for="last_name">Last Name</label>
                <input type="text" id="last_name" name="last_name" placeholder="Last Name" required minlength="2">

                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Username" required minlength="4">

                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Email" required>

                <label for="address">Address</label>
                <input type="text" id="address" name="address" placeholder="Address" required minlength="5">

                <label for="phone_number">Phone Number</label>
                <input type="text" id="phone_number" name="phone_number" placeholder="Phone Number" required pattern="\d{10,15}">

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Password" required minlength="8">

                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required minlength="8">

                <button type="submit">Register</button>
            </form>
            <p id="registerMessage"></p>
            <a href="login">Already have an account? Login here.</a>
        </div>
    </div>
</body>
</html>