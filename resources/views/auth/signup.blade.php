<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - smart-usage</title>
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
              primary: { DEFAULT: "hsl(var(--primary))", foreground: "hsl(var(--primary-foreground))" },
              secondary: { DEFAULT: "hsl(var(--secondary))", foreground: "hsl(var(--secondary-foreground))" },
              muted: { DEFAULT: "hsl(var(--muted))", foreground: "hsl(var(--muted-foreground))" },
            },
            borderRadius: { lg: "var(--radius)", md: "calc(var(--radius) - 2px)", sm: "calc(var(--radius) - 4px)" }
          }
        }
      }
    </script>
    <style type="text/tailwindcss">
      @layer base {
        :root {
          --background: 0 0% 100%; --foreground: 222.2 84% 4.9%;
          --primary: 221.2 83.2% 53.3%; --primary-foreground: 210 40% 98%;
          --secondary: 142.1 76.2% 36.3%; --secondary-foreground: 355.7 100% 97.3%;
          --muted: 210 40% 96.1%; --muted-foreground: 215.4 16.3% 46.9%;
          --border: 214.3 31.8% 91.4%; --input: 214.3 31.8% 91.4%;
          --ring: 221.2 83.2% 53.3%; --radius: 0.5rem;
        }
        .dark {
          --background: 222.2 84% 4.9%; --foreground: 210 40% 98%;
          --primary: 217.2 91.2% 59.8%; --primary-foreground: 222.2 47.4% 11.2%;
          --secondary: 142.1 70.6% 45.3%; --secondary-foreground: 144.9 80.4% 10%;
          --muted: 217.2 32.6% 17.5%; --muted-foreground: 215 20.2% 65.1%;
          --border: 217.2 32.6% 17.5%; --input: 217.2 32.6% 17.5%; --ring: 224.3 76.3% 48%;
        }
        body { @apply bg-background text-foreground; }
      }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="antialiased min-h-screen flex text-foreground bg-background">
    <!-- Left Side: Cover Image Box -->
    <div class="hidden lg:block lg:w-1/2 relative bg-muted">
        <div class="absolute inset-0 z-10 bg-gradient-to-t from-black/40 to-transparent"></div>
        <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1920&q=80" alt="Eco Bulb" class="absolute inset-0 h-full w-full object-cover" />
        <div class="absolute bottom-12 left-12 z-20 text-white max-w-md">
            <h2 class="text-3xl font-bold mb-3 shadow-sm">Your Journey to Conservation</h2>
            <p class="text-white/90 text-sm shadow-sm">Create an account to start tracking, analyzing, and improving your environmental impact.</p>
        </div>
    </div>

    <!-- Right Side: Signup Form -->
    <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-8 lg:p-16 relative">
        <div class="w-full max-w-sm">
            <div class="mb-8">
                <i class="fa-solid fa-leaf text-secondary text-3xl mb-4"></i>
                <h1 class="text-3xl font-bold tracking-tight mb-2">Create an account</h1>
                <p class="text-muted-foreground text-sm">Enter your details below to get started</p>
            </div>
            
            <form action="{{ route('signup.post') }}" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none text-foreground" for="name">Full Name</label>
                    <input class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-colors" type="text" name="name" id="name" required placeholder="John Doe" value="{{ old('name') }}">
                    @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none text-foreground" for="email">Email Address</label>
                    <input class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-colors" type="email" name="email" id="email" required placeholder="you@example.com" value="{{ old('email') }}">
                    @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none text-foreground" for="password">Password</label>
                    <input class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-colors" type="password" name="password" id="password" required placeholder="••••••••">
                    @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none text-foreground" for="password_confirmation">Confirm Password</label>
                    <input class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-colors" type="password" name="password_confirmation" id="password_confirmation" required placeholder="••••••••">
                </div>
                
                <div class="pt-4">
                    <button class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2 w-full" type="submit">
                        Sign Up
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm text-muted-foreground">
                Already have an account? <a href="{{ route('login') }}" class="font-medium text-primary hover:text-primary/80 transition-colors">Sign in</a>
            </div>
        </div>
    </div>
</body>
</html>
