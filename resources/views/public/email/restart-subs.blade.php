<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Référence Pilates') }}</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">


    </head>
    <body class="font-sans ">
        <div class="bg-image">
            <div class="filter-blur"></div>
        </div>
        <div class="content">
            <div class="box">
            <h2>Bienvenue à nouveau! </h2>
            <img class="img" src="{{asset('guest/img/smile.png')}}"  width="150" height="150"/>
            <p>
            On est très heureux de vous revoir, Merci pour votre confiance
            </p>
            <div class="form-control">
                <input type="text" class="input" placeholder="Saisir votre email" />
                <button class="btn">S'abonner</button>
            </div>
            </div>
        </div>


</body>
<style>
.img{
    display: block;
     border: 0px;
     margin-left: auto;
     margin-right: auto;
     margin-bottom:30px;
     border-radius:50%;
}
.bg-image {
  background-image: url("{{asset('guest/img/Pilates avec matériel.jpg')}}");
  height: 100%;
  width: 100%;
  position:relative;
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
}
.filter-blur{
    background: rgba(240,227,225,0.5);
    backdrop-filter:blur(2px);
    position: absolute;
    height: 100%;
    width: 100%;
    z-index:1;
}

body {
    background: #eee;
	display: flex;
	align-items: center;
	justify-content: center;
	height: 100vh;
	margin: 0;
}
.content{
    position: absolute;
    z-index: 2;

}
.box {
    background: #fff;
	border-radius: 10px;
	box-shadow: 0 4px 5px rgba(0, 0, 0, 0.1);
	padding: 30px;
	text-align: center;
	max-width: 500px;
	margin-top:30px;
	text-align: left;
}

.box h2 {
    font-size: 30px;
    margin-bottom:20px;
    text-align: center;
}

.box p {
	color: #322218;
	margin: 10px;
    font-size: 16px;
}

.click {
    display: flex;
    align-items: center;
	justify-content: center;
    margin:40px 100px;
    padding: 12px 25px;
    font-size: 16px;
    color:#fff;
    text-decoration: none;
    border-radius: 6px;
	background-color: #3d7b74;
	border: 0;
	border-radius: 50px;
	font-size: 14px;
    font-weight: bold;

}
.form-control {
	position: relative;
	margin: 30px 0 20px;
}

.input {
	border: 1px solid #3d7b74;
	border-radius: 50px;
	box-shadow: 0 12px 10px rgb(0 0 0 / 20%);
	display: block;
	font-family: Helvetica, Arial, sans-serif;
	font-size: 14px;

	padding: 12px 17px ;
	width: 80%;
}

.btn {
	background-color: #3d7b74;
	border: 0;
	border-radius: 50px;
	color: #fff;
	font-size: 14px;
	height: 42px;
	padding: 12px 25px;
	position: absolute;
	top: 0;
	right: 0;
}

.input:focus, .btn:focus {
	outline: 0;
}


</style>

</html>
