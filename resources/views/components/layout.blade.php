<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{  $title ?? 'livewire & Laravel' }}</title>

    <!-- link bts -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">




    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

<!-- PAGINA DI FERMO LAYOUT ED HTML PER MAGGIORE CURA DEL ASPETTO GRAFICO GRAZIE ANCHE AL COLLEGAMENTO BOOTSTRAP POSSIAMO USARE LE CLASSI IN TUTTO IL LAVORO  -->

<style>

.container
{
    display:flex;
align-items: center;
justify-content: center;
    min-height: 800px;
}
.row{
    flex-direction: row-reverse;
}


.btn-costum{

border-radius: 30px 20px 9px 18px;

}

.btn-costum:hover{
  
background-color: orange;

}

</style>






</head>

<body>



    {{$slot}}


    <!-- bts script -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>

</html>