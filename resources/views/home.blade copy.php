<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Redirect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">

<div class="container text-center">

    <h3>Anda akan dialihkan ke:</h3>

    <div class="alert alert-info">
        {{ $data->target_url }}
    </div>

    <a href="/{{ $data->short_code }}/go" class="btn btn-primary btn-lg">
        Lanjutkan
    </a>

</div>

</body>
</html>
