<!DOCTYPE html>
<html>

<head>
    <!-- font pixel style  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">


    <style>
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
            font-style: normal;
        }

        /* form design  */
        #login_form {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 50px;
            border-radius: 6px;
            background: var(--background);
            border: 2px solid var(--main-color);
            box-shadow: 4px 4px var(--main-color)
        }

        input,
        button {
            font-family: inherit;
            font-weight: inherit;
        }


        button#submit {
            background-color: green;
            align-self: flex-end;
            color: white;
            border-radius: 5px;
            border: 2px solid var(--main-color);
            background-color: green;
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


<!-- structure of the page and form-->

<body>
    <form id="login_form" method="post">
        <label for="username">User Name:</label>
        <input type="text" id="username"><br>

        <button id="submit" type="submit"> Submit</button>

        <p id="message"></p>
    </form>

</body>



<script src="verify_ajax.js"></script>

</html>

<?php



?>