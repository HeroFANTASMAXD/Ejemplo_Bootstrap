<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Proyecto Laravel
       
    </title>
     @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container-fluid p-5 bg-info text-white text-center">
  <h1>My First Bootstrap Page</h1>
  <p>Resize this responsive page to see the effect!</p> 
</div>
  
<div class="container mt-5">
  <div class="row">
    @component('_components.card')
    @slot('imagen', asset('assets/img/EVND.webp'))
    @slot('titulo', 'EVND')
    @slot('contenido', 'Entornos Virtuales y Negocios Digitales')

    @endcomponent 
    @component('_components.card')
     @slot('imagen', asset('assets/img/OLCE.webp'))
    @slot('titulo', 'OLCE')
    @slot('contenido', 'Organizacion Logistica y comercio Exterior')

    @endcomponent 
     @component('_components.card')
      @slot('imagen', asset('assets/img/MKT.jpg'))
    @slot('titulo', 'MKT')
    @slot('contenido', 'Mercadotecnia')

    @endcomponent 
     @component('_components.card')
      @slot('imagen', asset('assets/img/AGSP.webp'))
    @slot('titulo', 'AGSP ')
    @slot('contenido', 'agricultura sustentable y protegida')

    @endcomponent 
</body>
</html>