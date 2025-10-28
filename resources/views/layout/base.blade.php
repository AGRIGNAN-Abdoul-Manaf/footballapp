<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
    

</head>
<body>
    <nav>
        <ul>
            <li class="home">
                <a href="{{ route('home')}}"><img src="logo.png" alt=""></a>
            </li>
            <div class="all">
                <li>
                    <a href="{{ route('base2')}}">Liste des matchs</a>
                </li>
                <li>
                    <button><a href="{{ route ('login')}}">Se connecter</a></button>
                </li>
            </div>
        </ul>
    </nav>
    {{-- @yield('content') --}}

    <style>
        nav ul {
            display: flex;
            gap:30px ;
            list-style-type: none;
            /* margin-top: 150px; */
            width: 100%;
            height: 50px;
            align-items: center;
            
            
        }
        nav a {
            text-align: center;
            display: block;
            text-decoration: none;
            color:rgba(17, 21, 231, 0.863);
            width: 100%;
            
        }
        .home a{
            margin-left: 50px;
        }
        .all {
            display: flex;
            gap: 40px;
            margin-left: 850px;
            align-items: center;
        }
        img{
            height: 55px;
        }

        .text{
            text-align: center;
            padding: 5px 60px;
            max-width: 1200px;

            h1{
                font-size: 75px;
                font-weight: bold;
                margin-bottom: 5px;
                margin-top: 5px;
                line-height: 1.0;
                padding-bottom:10px;

            }
        }
        nav button {
            padding: 10px;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        nav button a{
            color: #fff;
        }
        body{
            font-family: 'Roboto', sans-serif;

        }

        .connecte{
            background-color: #fff;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
            margin-top: 80px; 

            h2{
                font-size: 26px;
                font-weight: 700;
                margin-bottom: 10px;

            }
            p{
                font-size: 16px;
                color: #666;
                line-height: 1.5;
                margin-bottom: 30px;

            }
        }

        .grid{
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            padding-top: 50px;
            gap: 50px;

        }

        .team-card{
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s;

            p{
                font-size: 14px;
                margin: 0;
                line-height: 1.2;

            }
        }

        .team-card button {
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            
        }
        
        .team-card button a{
            text-decoration:none;
            color:#fff;

        }

        .team-card:hover {
            transform: translateY(-5px);
            
        }
        .team-card button:hover {
            background-color: rgb(0,3,255);
        }
        .team-card img {
            width: 100px;
            height: 100px;
            margin-bottom: 15px;
        }
        .team-card h3 {
            font-size: 22px;
            margin-bottom: 5px;
        }

        .custom {
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 25px;
            margin-top: 100px;
            margin-left: 650px;
        }
        .custom a{
            text-decoration:none;
            color:#fff;
        }

        .custom:hover {
            background: rgb(0,3,255);
        }


    </style>
    @yield('content')
</body>
</html>