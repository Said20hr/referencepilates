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
            <h2> Bonne nouvelle !</h2>
            <p>Bonjour [name],</p>
            <p>
            Merci de vous être inscrit à ma newsletter,
            </p>
            <p style="margin-top:20px">
           Au cas où vous auriez manqué la dernière vidéo que nous avons ajoutée, voici un lien vers celle-ci. N'hesitez pas à la regardez vous n'allez pas regretter !!            </p>
           <a href="#"><img class="img" src="{{asset('guest/img/Pilates femme enceinte.jpg')}}"  width="300" height="150"/> </a>
           <!-- <a class="click">Voir plus</a> -->

            <p style=" margin-top:60px;">
            Si vous avez des questions n'hésitez pas à nous contacter à :
            </br> [email/numéro de téléphone].            </p>
            <p style="font-weight: bold;">Référence Pilates</p>

        </div>
        <div class="permmission">
        <p>Vous avez reçu cet e-mail car nous avons reçu une demande de [type_of_action] pour votre compte.
            Si vous n'avez pas demandé [type_of_action], vous pouvez supprimer cet e-mail en toute sécurité.</p>
            <p>Pour ne plus recevoir ces e-mails, vous pouvez vous <a href="#">désinscrire</a> à tout moment.</p>
        </div>
        </div>

</body>
<style>
 .img{
    display: block;
     border: 0px;
     margin-left: auto;
     margin-right: auto;
     margin-bottom:40px;
     border-radius:10px;
     margin-top:20px;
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
	height: 130vh;
	margin: 0;
}
.content{
    position: absolute;
    z-index: 2;

}
.box {
    background-color:#fff;
	border-radius: 10px;
	box-shadow: 0 4px 5px rgba(0, 0, 0, 0.1);
	padding: 30px;
	text-align: center;
	max-width: 650px;
    margin-top:80px;
    text-align: left;
}

.box h2 {
	margin: 10px 0 0;
    font-size: 35px;
    text-align: center;
     margin-bottom:40px;
}

.box p {
	color: #322218;
	margin: 10px;
    font-size: 18px;
    text-align:justify;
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
.permmission{
	padding: 30px;
	text-align: center;
	max-width: 500px;
    padding: 12px 91px;
     font-size: 12px;
     line-height: 20px;
     color: #000;

}

</style>

</html>
