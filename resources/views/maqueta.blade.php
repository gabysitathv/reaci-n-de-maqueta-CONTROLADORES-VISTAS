<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maqueta con Controlador</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex flex-col h-screen border-2 border-black m-0 font-sans">

    <header class="h-96 border-b-2 border-black relative overflow-hidden bg-gray-800">
        
        <img src="{{ asset('img/banner.jpg') }}" class="w-full h-full object-contain bg-black opacity-80" alt="Banner Principal">

        <div class="bg-yellow-400 p-4 border border-yellow-600 shadow-lg rotate-[-2deg] text-center text-sm font-bold absolute top-4 left-1/2 -translate-x-1/2 w-64 z-10">
            <div class="bg-red-600 w-8 h-3 mx-auto -mt-6 mb-2 opacity-80 shadow-sm"></div>
            Esta imagen se está cargando desde la carpeta Public usando Blade
        </div>
    </header>

    <div class="flex flex-1">
        <aside class="w-64 bg-gray-200 border-r border-gray-400 flex flex-col">
            <div class="bg-blue-600 text-white p-2 font-bold flex items-center shadow relative">
                <span class="mr-2">⚡</span> Dashboard
            </div>
            
            <nav class="text-sm flex-1">
                <a href="#" class="block p-3 border-b border-gray-300 hover:bg-gray-300 font-bold">📌 Posts</a>
                <a href="#" class="block p-3 border-b border-gray-300 hover:bg-gray-300 font-bold">📷 Media</a>
                <a href="#" class="block p-3 border-b border-gray-300 hover:bg-gray-300 font-bold">📄 Pages</a>
                <a href="#" class="block p-3 border-b border-gray-300 hover:bg-gray-300 font-bold">💬 Comments</a>
                <a href="#" class="block p-3 border-b border-gray-300 hover:bg-gray-300 font-bold">👤 Users</a>
                <a href="#" class="block p-3 border-b border-gray-300 hover:bg-gray-300 font-bold">🔧 Tools</a>
                <a href="#" class="block p-3 border-b border-gray-300 hover:bg-gray-300 font-bold">⚙️ Settings</a>
            </nav>

            <div class="m-4 bg-yellow-300 p-2 text-xs text-center border border-yellow-500 shadow relative">
                <div class="bg-red-500 w-6 h-2 mx-auto -mt-3 mb-1"></div>
                Menú lateral estático
            </div>
        </aside>

        <main class="flex-1 relative bg-white flex items-center justify-center">
            <div class="bg-yellow-400 p-6 border border-yellow-600 shadow-lg w-80 text-center text-sm font-semibold relative">
                <div class="bg-red-600 w-10 h-4 mx-auto -mt-8 mb-4 opacity-90 shadow-sm"></div>
                ¡Hola! Esta vista fue cargada exitosamente mediante un <strong>Controlador</strong>.
            </div>
        </main>
    </div>

</body>
</html>