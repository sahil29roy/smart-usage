<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>smart-usage</title>
    <!-- Tailwind CDN config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            colors: {
              border: "hsl(var(--border))",
              input: "hsl(var(--input))",
              ring: "hsl(var(--ring))",
              background: "hsl(var(--background))",
              foreground: "hsl(var(--foreground))",
              card: {
                DEFAULT: "hsl(var(--card))",
                foreground: "hsl(var(--card-foreground))",
              },
              primary: {
                DEFAULT: "hsl(var(--primary))",
                foreground: "hsl(var(--primary-foreground))",
              },
              secondary: {
                DEFAULT: "hsl(var(--secondary))",
                foreground: "hsl(var(--secondary-foreground))",
              },
              muted: {
                DEFAULT: "hsl(var(--muted))",
                foreground: "hsl(var(--muted-foreground))",
              },
              accent: {
                DEFAULT: "hsl(var(--accent))",
                foreground: "hsl(var(--accent-foreground))",
              },
              water: "hsl(var(--water))",
              electricity: "hsl(var(--electricity))"
            },
            borderRadius: {
                lg: "var(--radius)",
                md: "calc(var(--radius) - 2px)",
                sm: "calc(var(--radius) - 4px)",
            }
          }
        }
      }
    </script>
    <style type="text/tailwindcss">
      @layer base {
        :root {
          --background: 0 0% 100%;
          --foreground: 222.2 84% 4.9%;
          --card: 0 0% 100%;
          --card-foreground: 222.2 84% 4.9%;
          --primary: 221.2 83.2% 53.3%;
          --primary-foreground: 210 40% 98%;
          --secondary: 142.1 76.2% 36.3%; /* Eco green */
          --secondary-foreground: 355.7 100% 97.3%;
          --muted: 210 40% 96.1%;
          --muted-foreground: 215.4 16.3% 46.9%;
          --accent: 210 40% 96.1%;
          --accent-foreground: 222.2 47.4% 11.2%;
          --border: 214.3 31.8% 91.4%;
          --input: 214.3 31.8% 91.4%;
          --ring: 221.2 83.2% 53.3%;
          --radius: 0.5rem;
          --water: 217 91% 60%;
          --electricity: 142 71% 45%; /* Eco green for electricity */
        }
        .dark {
          --background: 222.2 84% 4.9%;
          --foreground: 210 40% 98%;
          --card: 222.2 84% 4.9%;
          --card-foreground: 210 40% 98%;
          --primary: 217.2 91.2% 59.8%;
          --primary-foreground: 222.2 47.4% 11.2%;
          --secondary: 142.1 70.6% 45.3%;
          --secondary-foreground: 144.9 80.4% 10%;
          --muted: 217.2 32.6% 17.5%;
          --muted-foreground: 215 20.2% 65.1%;
          --accent: 217.2 32.6% 17.5%;
          --accent-foreground: 210 40% 98%;
          --border: 217.2 32.6% 17.5%;
          --input: 217.2 32.6% 17.5%;
          --ring: 224.3 76.3% 48%;
        }
      }
      @layer base {
        body {
          @apply bg-background text-foreground;
        }
      }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
      function toggleDarkMode() {
        document.documentElement.classList.toggle('dark');
        localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
      }
      // On page load or when changing themes, best to add inline in `head` to avoid FOUC
      if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark')
      } else {
        document.documentElement.classList.remove('dark')
      }
    </script>
</head>
<body class="flex h-screen overflow-hidden antialiased font-sans">
    <!-- Sidebar -->
    <aside class="w-64 bg-card border-r border-border shadow-sm flex mb-0 flex-col transition-colors">
        <div class="h-16 flex items-center justify-center border-b border-border">
            <h1 class="text-2xl font-bold text-foreground">
                <i class="fa-solid fa-leaf text-secondary mr-2"></i>smart-usage
            </h1>
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 p-2 rounded-md transition-colors {{ request()->routeIs('dashboard') ? 'bg-primary/10 text-primary font-medium' : 'text-muted-foreground hover:bg-accent hover:text-accent-foreground' }}">
                <i class="fa-solid fa-chart-line w-5"></i> <span>Dashboard</span>
            </a>
            <a href="{{ route('add-usage') }}" class="flex items-center space-x-2 p-2 rounded-md transition-colors {{ request()->routeIs('add-usage') ? 'bg-primary/10 text-primary font-medium' : 'text-muted-foreground hover:bg-accent hover:text-accent-foreground' }}">
                <i class="fa-solid fa-plus w-5"></i> <span>Add Usage</span>
            </a>
            <a href="{{ route('history') }}" class="flex items-center space-x-2 p-2 rounded-md transition-colors {{ request()->routeIs('history') ? 'bg-primary/10 text-primary font-medium' : 'text-muted-foreground hover:bg-accent hover:text-accent-foreground' }}">
                <i class="fa-solid fa-table-list w-5"></i> <span>History</span>
            </a>
            <a href="{{ route('analytics') }}" class="flex items-center space-x-2 p-2 rounded-md transition-colors {{ request()->routeIs('analytics') ? 'bg-primary/10 text-primary font-medium' : 'text-muted-foreground hover:bg-accent hover:text-accent-foreground' }}">
                <i class="fa-solid fa-chart-pie w-5"></i> <span>Analytics</span>
            </a>
            <a href="{{ route('alerts') }}" class="flex items-center space-x-2 p-2 rounded-md transition-colors {{ request()->routeIs('alerts') ? 'bg-primary/10 text-primary font-medium' : 'text-muted-foreground hover:bg-accent hover:text-accent-foreground' }}">
                <i class="fa-solid fa-bell w-5"></i> <span>Alerts</span>
            </a>
        </nav>
        <div class="p-4 border-t border-border">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center space-x-2 p-2 text-destructive hover:bg-destructive/10 rounded-md transition-colors">
                    <i class="fa-solid fa-sign-out-alt"></i> <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-background">
        <!-- Top Navbar -->
        <header class="h-16 bg-card shadow-sm flex items-center justify-between px-6 border-b border-border transition-colors">
            <h2 class="text-xl font-semibold text-foreground">@yield('header')</h2>
            <div class="flex items-center space-x-4">
                <button onclick="toggleDarkMode()" class="text-muted-foreground hover:text-foreground p-2 rounded-md hover:bg-accent transition-colors focus:outline-none">
                    <i class="fa-solid fa-cloud-moon text-lg"></i>
                </button>
                <a href="{{ route('profile') }}" class="flex items-center space-x-2 text-muted-foreground hover:text-foreground transition-colors group">
                    <span class="text-sm font-medium">{{ Auth::check() ? Auth::user()->name : 'Guest' }}</span>
                    <div class="h-8 w-8 bg-muted rounded-full flex items-center justify-center border border-border group-hover:border-primary transition-colors">
                        <i class="fa-solid fa-user"></i>
                    </div>
                </a>
            </div>
        </header>

        <!-- Content Body -->
        <div class="flex-1 overflow-auto p-6 transition-colors">
            @if(session('success'))
                <div class="p-4 mb-4 text-sm text-green-800 rounded-md bg-green-50 dark:bg-green-900/20 dark:text-green-400 border border-green-200 dark:border-green-800" role="alert">
                  {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 mb-4 text-sm text-red-800 rounded-md bg-red-50 dark:bg-red-900/20 dark:text-red-400 border border-red-200 dark:border-red-800" role="alert">
                  {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </div>
    </main>
    
    @stack('scripts')
</body>
</html>
