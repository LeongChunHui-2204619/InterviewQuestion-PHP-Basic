<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Username Verification</title>

    <!-- Load pixel display font  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">

    <style>
        /* Theme tokens and full-viewport centering */
        body {
            --background: #d3d3d3;
            --main-color: #323232;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: "Pixelify Sans", sans-serif;
            font-weight: 400;
        }

        /* Box in middle for the login form */
        #login_form {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 50px;
            border-radius: 6px;
            background: var(--background);
            border: 2px solid var(--main-color);
            box-shadow: 4px 4px var(--main-color);
        }

        /* Inherit custom font style */
        input,
        button {
            font-family: inherit;
            font-weight: inherit;
        }

        button#submit {
            align-self: flex-end;
            background-color: green;
            color: white;
            border-radius: 5px;
            border: 2px solid var(--main-color);
            box-shadow: 4px 4px var(--main-color);
        }

        button#submit:hover {
            background-color: #0a1a10;
            color: #ffffff;
            transform: translate(-1px, -1px);
        }

        button#submit:active {
            transform: translate(3px, 3px);
        }

     
        #message {
            margin: 4px 0 0 0;
            min-height: 24px;
            line-height: 24px;
            font-size: 16px;
        }
    </style>
</head>

<body>
    <!-- Form submission is intercepted in verify_ajax.js -->
    <form id="login_form" method="post">
        <label for="username">User Name:</label>
        <input type="text" id="username" name="username" required>

        <button id="submit" type="submit">Submit</button>

        <!-- Feedback of user verification status -->
        <p id="message" aria-live="polite"></p>
    </form>

    <script src="verify_ajax.js"></script>
</body>

</html>