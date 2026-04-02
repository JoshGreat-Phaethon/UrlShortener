<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL SHORTENER - Perfect Version</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-300 flex items-center justify-center h-screen">
    

    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold mb-6 text-center text-blue-600">URL Shortener</h1>
        
        <form action="/shorten" method="POST" class="space-y-4">
            @csrf <div>
                <label class="block text-sm font-medium text-gray-700">Link Panjang (Original URL)</label>
                <input type="url" name="original_url" placeholder="https://youtube.com/..." 
                       class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Kode Pendek Pilihanmu</label>
                <input type="text" name="short_code" placeholder="contoh: youtube-mario" 
                       class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                <p class="text-xs text-gray-500 mt-1">*Hanya huruf, angka, strip,tanpa spasi.</p>
            </div>

            <button type="submit" 
                    class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition duration-200">
                Perpendek Sekarang!
            </button>
        </form>

       @if(session('success'))
    <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg text-center">
        <p class="text-green-800 text-sm font-medium mb-3">Hore! Link berhasil dibuat:</p>
        
        <div class="bg-white p-2 border border-gray-200 rounded text-blue-600 font-mono text-sm mb-4 break-all">
            {{ url('/') }}/{{ session('success') }}
        </div>

        <a href="{{ url('/') }}/{{ session('success') }}" 
           target="_blank" 
           class="inline-block w-full bg-green-600 text-white text-sm font-bold py-2 px-4 rounded hover:bg-green-700 transition">
            Buka Link Sekarang &rarr;
        </a>
    </div>
@endif
    </div>

</body>
</html>