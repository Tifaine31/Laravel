<!-- resources/views/layout/master.blade.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon site avec layout</title>
</head>
<body>

<!-- Inclusion de l'entête -->
@include('header')

<!-- Contenu principal -->
@yield('main')

<!-- Inclusion du pied de page -->
@include('footer')

</body>
</html>
