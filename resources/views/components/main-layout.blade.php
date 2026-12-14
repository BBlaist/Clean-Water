@props([
    'title' => 'Unknown'
])


    <!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/js/app.js', 'resources/css/app.css'])
    <link rel="stylesheet" href="https://use.typekit.net/llc5tva.css">

    <title> {{ $title }} | {{ config('app.name') }}</title>


</head>
<body>
@include('partials.nav')

<div class="page-fade">
    {{ $slot }}
</div>


@include('partials.footer')

@include('components.donation-popup')
<script>
    const donationDialog = document.getElementById('donation-popup')
    document.querySelectorAll('[data-donate]').forEach(el => {
        el.addEventListener('click', (e) => {
            e.preventDefault()
            donationDialog.showModal()
        })
    })
</script>
</body>


</html>
