<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SnapQuest – Auth</title>

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- SnapQuest custom colors --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sqdark: '#1A1A2E',
                        sqdeep: '#16213E',
                        sqblue: '#0F3460',
                        sqred:  '#E94560',
                        sqlight: '#F5F5F5',
                    }
                }
            }
        }
    </script>
</head>

<body class="min-h-screen bg-sqdark flex items-center justify-center px-4">

    <div class="bg-sqdeep border border-sqblue rounded-xl shadow-xl p-8 w-full max-w-md">
        @yield('content')
    </div>

</body>
</html>
