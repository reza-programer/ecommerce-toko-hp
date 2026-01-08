<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Pelanggan - Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Inter',system-ui; background:#f8fafc; margin:0; }
        .page { max-width:1100px; margin:24px auto; padding:0 16px; }
        .title { font-size:22px; font-weight:700; color:#0f172a; margin-bottom:8px; }
        .subtitle { font-size:13px; color:#64748b; margin-bottom:16px; }
        table { width:100%; border-collapse:collapse; background:#fff; border-radius:14px; overflow:hidden; box-shadow:0 4px 20px rgba(15,23,42,0.04); }
        th,td { padding:10px 12px; font-size:13px; border-bottom:1px solid #e5e7eb; text-align:left; }
        th { background:#f9fafb; font-weight:600; color:#4b5563; }
        a.link { color:#4f46e5; text-decoration:none; font-weight:500; }
    </style>
</head>
<body>
<div class="page">
    <div class="title">Chat Pelanggan</div>
    <div class="subtitle">Daftar pelanggan yang pernah mengirim pesan.</div>

    <table>
        <thead>
        <tr>
            <th>Pelanggan</th>
            <th>Email</th>
            <th>Terakhir Pesan</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        @forelse($users as $user)
            @php $last = $user->chatMessages->first(); @endphp
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $last ? $last->created_at->format('d M Y H:i') : '-' }}</td>
                <td><a href="{{ route('admin.chat.show', $user) }}" class="link">Lihat Chat</a></td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align:center; color:#9ca3af;">Belum ada percakapan.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
