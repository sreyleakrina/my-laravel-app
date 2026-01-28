<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        #sidebar { width: 250px; }
        .dark body { background-color: #1F2937; color: white; }
    </style>
</head>
<body class="flex h-screen overflow-hidden bg-gray-100 dark:bg-gray-900">

    <!-- Sidebar -->
    <aside id="sidebar" class="bg-gray-900 text-white flex-shrink-0 h-full flex flex-col shadow-2xl">
        <div class="p-6 flex items-center gap-3 border-b border-gray-800">
            <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M3 3h18v18H3V3z"></path>
            </svg>
            <span class="font-bold text-xl tracking-wide">POS App</span>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="{{ route('dashboard.index') }}" class="block p-3 rounded-xl hover:bg-gray-800 transition flex items-center gap-2">
                🏠 Dashboard
            </a>
            <a href="{{ route('pos.index') }}" class="block p-3 rounded-xl hover:bg-gray-800 transition flex items-center gap-2">
                💰 POS
            </a>
            <a href="{{ route('products.index') }}" class="block p-3 rounded-xl hover:bg-gray-800 transition flex items-center gap-2">
                📦 Products
            </a>
            <a href="{{ route('employees.index') }}" class="block p-3 rounded-xl hover:bg-gray-800 transition flex items-center gap-2">
                👥 Employees
            </a>
            <a href="{{ route('suppliers.index') }}" class="block p-3 rounded-xl hover:bg-gray-800 transition flex items-center gap-2">
                🏭 Suppliers
            </a>
            <a href="{{ route('reports.sales') }}" class="block p-3 rounded-xl hover:bg-gray-800 transition flex items-center gap-2">
                📊 Reports
            </a>
        </nav>

        <div class="p-6 border-t border-gray-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-red-500 hover:bg-red-600 rounded-xl p-2 shadow text-white transition flex items-center justify-center gap-2">
                    🔒 Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-auto">

        <!-- Top Navbar -->
<header class="flex justify-between items-center px-6 py-3 bg-white dark:bg-gray-800 border-b dark:border-gray-700 sticky top-0 z-10">

    <!-- Title -->
    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
        @yield('title','Dashboard')
    </h2>

    <div class="flex items-center gap-4">

        <!-- Dark Mode -->
        <button id="darkToggle"
            class="w-9 h-9 flex items-center justify-center rounded-full bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition">
            🌙
        </button>

        <!-- Profile -->
        <div class="relative flex items-center gap-3">

            <div class="relative group">
                <img id="profileImg"
                     src="{{ auth()->user()->photo ?? 'https://via.placeholder.com/150' }}"
                     class="w-9 h-9 rounded-full object-cover border border-gray-300 dark:border-gray-600">

                <div onclick="openImagePicker()"
                     class="absolute inset-0 bg-black/40 text-white text-xs flex items-center justify-center rounded-full opacity-0 group-hover:opacity-100 cursor-pointer transition">
                    Edit
                </div>

                <input type="file" id="imageInput" class="hidden" accept="image/*">
            </div>

            <div class="leading-tight text-right">
                <p class="text-sm font-medium text-gray-800 dark:text-gray-100">
                    {{ auth()->user()->name ?? 'Admin' }}
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                
                </p>
            </div>

        </div>

    </div>
</header>




        <!-- Content -->
        <main class="flex-1 p-6 overflow-auto">
            @yield('content')
        </main>

    </div>

    <!-- Scripts -->
  <script>
const darkToggle = document.getElementById('darkToggle');
const input = document.getElementById('imageInput');
const profileImg = document.getElementById('profileImg');

// Dark mode
darkToggle.addEventListener('click', () => {
    document.documentElement.classList.toggle('dark');
});

// Load saved image
const savedImage = localStorage.getItem('profileImage');
if(savedImage){
    profileImg.src = savedImage;
}

// Open picker
function openImagePicker(){
    input.click();
}

// Preview & Save
input.addEventListener('change', function(){
    const file = this.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = e => {
            profileImg.src = e.target.result;
            localStorage.setItem('profileImage', e.target.result);
        };
        reader.readAsDataURL(file);
    }
});
</script>


</body>
</html>
