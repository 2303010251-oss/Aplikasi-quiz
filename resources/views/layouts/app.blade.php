<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#1f3d97;
            min-height:100vh;
            color:white;
            font-family:'Poppins', sans-serif;
        }

        .page-wrapper{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            flex-direction:column;
        }

        .btn-custom{
            background:#dbe9f7;
            color:black;
            border:none;
            border-radius:40px;
            padding:12px 50px;
            font-size:24px;
        }

        .card-role{
            background:white;
            border-radius:20px;
            padding:20px;
            color:black;
            width:100%;
        }

        .role-btn{
            border-radius:40px;
            padding:10px;
            font-size:28px;
            text-align:center;
        }

        .peserta{
            background:#e5e79f;
        }

        .pengajar{
            background:#67c8e6;
        }

        .pin-box{
            width:60px;
            height:60px;
            text-align:center;
            font-size:28px;
            border:2px solid #aaa;
            background:#fff35c;
        }

        .play-btn{
            background:white;
            border:none;
            border-radius:40px;
            padding:12px 40px;
        }

        .loading-circle{
            width:40px;
            height:40px;
            border:5px solid #fff;
            border-top:5px solid #d48cf3;
            border-radius:50%;
            animation:spin 1s linear infinite;
        }

        @keyframes spin{
            100%{
                transform:rotate(360deg);
            }
        }

    </style>

</head>
<body>

@yield('content')

</body>
</html>