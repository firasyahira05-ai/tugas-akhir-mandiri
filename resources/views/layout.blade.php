<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Dapur Ibu Rumah Tangga')</title>
    <link href="https://fonts.googleapis.com/css2?family=Chewy&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { margin:0; background:#eef6f3; color:#173b36; font:16px/1.6 Nunito, sans-serif; }
        header { background:#0f6b5c; padding:12px 20px; }
        header a { color:#fff; font:32px Chewy, cursive; text-decoration:none; }
        main { max-width:900px; margin:auto; padding:20px; }
        h1, h2 { font-family:Chewy, cursive; font-weight:400; line-height:1.2; }
        form { display:flex; flex-wrap:wrap; gap:8px; }
        input, select, button { font:inherit; padding:10px; border:2px solid #0f6b5c; border-radius:6px; }
        input[name=bahan] { flex:1; min-width:180px; } textarea { font:inherit; }
        button { background:#ffd23f; cursor:pointer; font-weight:700; }
        .daftar { display:grid; grid-template-columns:repeat(auto-fill, minmax(240px, 1fr)); gap:24px; margin-top:24px; }
        .daftar a { color:inherit; text-decoration:none; }
        img { width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:14px; }
        li { margin-bottom:6px; }
        footer { text-align:center; font-size:13px; padding:20px; }
    </style>
</head>
<body>
    <header><a href="{{ route('resep.index') }}">Dapur Ibu Rumah Tangga</a>
    @auth
        <form method="POST" action="{{ route('logout') }}" style="margin-top:8px">
            @csrf
            <a href="{{ route('resep.create') }}" style="font-size:20px">Tambah resep</a>
            <button style="padding:4px 12px">Keluar</button>
        </form>
    @endauth
    </header>
    <main>@yield('isi')</main>
    <footer>Foto: Wikimedia Commons</footer>
</body>
</html>
