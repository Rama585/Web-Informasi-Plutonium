<!DOCTYPE html>
<html>
<head>
    <title>Debug Gambar</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .post-debug {
            border: 2px solid #ddd;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            background: #f9f9f9;
        }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .info { color: blue; }
        img {
            max-width: 300px;
            border: 2px solid #ccc;
            margin-top: 10px;
            border-radius: 5px;
        }
        .url-test {
            background: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            font-family: monospace;
        }
        h1 { color: #333; }
        h2 { color: #555; margin-top: 0; }
    </style>
</head>
<body>
    <h1>🔄 Debug Gambar Post</h1>

    @php
        $posts = \App\Models\Post::with('category')->get();
    @endphp

    @if($posts->count() > 0)
        <p class="info">📊 Total Post: {{ $posts->count() }}</p>

        @foreach($posts as $post)
        <div class="post-debug">
            <h2>📝 {{ $post->title }}</h2>
            <p><strong>ID:</strong> {{ $post->id }}</p>
            <p><strong>Slug:</strong> {{ $post->slug }}</p>
            <p><strong>Kategori:</strong> {{ $post->category->name ?? 'Tidak ada' }}</p>

            <!-- Informasi Gambar -->
            <h3>🖼️ Informasi Gambar:</h3>
            <p><strong>Nama file di database:</strong>
                <span class="{{ $post->image ? 'success' : 'error' }}">
                    {{ $post->image ?? '(NULL - Tidak ada gambar)' }}
                </span>
            </p>

            @if($post->image)
                @php
                    // Path penting
                    $storagePath = storage_path('app/public/posts/' . $post->image);
                    $publicPath = public_path('storage/posts/' . $post->image);
                    $url = asset('storage/posts/' . $post->image);

                    // Cek file exists
                    $storageExists = file_exists($storagePath);
                    $publicExists = file_exists($publicPath);
                @endphp

                <p><strong>📍 Path Storage:</strong> <code>{{ $storagePath }}</code></p>
                <p><strong>Status Storage:</strong>
                    <span class="{{ $storageExists ? 'success' : 'error' }}">
                        {{ $storageExists ? '✅ FILE ADA' : '❌ FILE TIDAK ADA' }}
                    </span>
                </p>

                <p><strong>📍 Path Public:</strong> <code>{{ $publicPath }}</code></p>
                <p><strong>Status Public:</strong>
                    <span class="{{ $publicExists ? 'success' : 'error' }}">
                        {{ $publicExists ? '✅ FILE ADA' : '❌ FILE TIDAK ADA' }}
                    </span>
                </p>

                <p><strong>🔗 URL Gambar:</strong></p>
                <div class="url-test">
                    <a href="{{ $url }}" target="_blank">{{ $url }}</a>
                </div>

                <p><strong>👀 Preview:</strong></p>
                @if($storageExists)
                    <img src="{{ $url }}"
                         alt="{{ $post->title }}"
                         onerror="this.onerror=null; this.src='https://via.placeholder.com/300x200?text=Error+Loading';">
                    <p class="success">✅ Gambar berhasil di-load</p>
                @else
                    <p class="error">❌ Gambar tidak ditemukan di storage</p>
                    <img src="https://via.placeholder.com/300x200/ffcccc/333333?text=File+Tidak+Ditemukan"
                         alt="File tidak ditemukan">
                @endif

                <!-- Test direct link -->
                <div style="margin-top: 15px; padding: 10px; background: #fff3cd; border-radius: 5px;">
                    <p><strong>🧪 Test Manual:</strong></p>
                    <p>Copy URL ini dan buka di tab browser baru:</p>
                    <code>{{ url('storage/posts/' . $post->image) }}</code>
                </div>
            @else
                <p class="error">❌ Post ini tidak memiliki gambar</p>
                <img src="https://via.placeholder.com/300x200/cccccc/333333?text=Tidak+Ada+Gambar"
                     alt="Tidak ada gambar">
            @endif

            <!-- Link ke post asli -->
            <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #ddd;">
                <a href="{{ route('post.show', [$post->category->slug ?? 'uncategorized', $post->slug]) }}"
                   target="_blank" style="text-decoration: none;">
                    🔗 Lihat Post Asli di Website
                </a>
            </div>
        </div>
        @endforeach
    @else
        <div class="error">
            <h3>❌ Tidak ada post di database!</h3>
            <p>Buat post terlebih dahulu di admin panel.</p>
            <a href="{{ route('admin.posts.create') }}">Buat Post Baru</a>
        </div>
    @endif

    <!-- Info tambahan -->
    <div style="margin-top: 30px; padding: 20px; background: #e7f3ff; border-radius: 10px;">
        <h3>📋 Informasi Sistem:</h3>
        <p><strong>APP_URL:</strong> {{ config('app.url') }}</p>
        <p><strong>Public Path:</strong> {{ public_path() }}</p>
        <p><strong>Storage Path:</strong> {{ storage_path() }}</p>
        <p><strong>Symlink Status:</strong>
            @if(file_exists(public_path('storage')))
                <span class="success">✅ Symlink ada di public/storage</span>
            @else
                <span class="error">❌ Symlink TIDAK ada</span>
            @endif
        </p>
    </div>
</body>
</html>
