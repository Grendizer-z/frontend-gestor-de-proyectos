<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            background-color: black;
        }

        #titulo{
            animation: moverse 2s infinite;
            background-color: red;
        }

        @keyframes moverse{
            0%{
                transform: translateX(100px);
                transform: translateY(100px);
                font-size: 100px;
            }
            50%{
                transform: translateX(100px);
                transform: translateY(700px);
                font-size: 110px;
            }
            100%{
                transform: translateX(100px);
                transform: translateY(110px);
                font-size: 90px;
            }

        }
    </style>
</head>
<body>
    <h1 id="titulo" style="background-color: aqua;">Prueba</h1>
</body>
</html>