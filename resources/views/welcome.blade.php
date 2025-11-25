<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 selection:bg-red-500 selection:text-white">
            <div class="max-w-7xl mx-auto p-6 lg:p-8">
                <div class="flex justify-center">
                    <h1 class="text-3xl font-bold text-primary-600">Restaurant POS System</h1>
                </div>

                <div class="mt-16">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                        <div class="card bg-white shadow-xl">
                            <div class="card-body">
                                <h2 class="card-title">POS System</h2>
                                <p>Modern Point of Sale for restaurant operations</p>
                                <div class="card-actions justify-end">
                                    <button class="btn btn-primary">Get Started</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card bg-white shadow-xl">
                            <div class="card-body">
                                <h2 class="card-title">Backoffice</h2>
                                <p>Management dashboard for restaurant operations</p>
                                <div class="card-actions justify-end">
                                    <button class="btn btn-secondary">Manage</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-center mt-16 px-6 sm:items-center sm:justify-between">
                    <div class="text-center text-sm text-gray-500 sm:text-left">
                        <div class="flex items-center gap-4">
                            <a href="https://laravel.com/docs" class="group inline-flex items-center hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Documentation
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>