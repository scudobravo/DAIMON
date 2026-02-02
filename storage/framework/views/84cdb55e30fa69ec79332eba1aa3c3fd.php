<!DOCTYPE html>
<html lang="it" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAIMON - Brewery API Test</title>
    
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/brewery-test.js']); ?>
</head>
<body class="h-full">
    
    <div id="loginSection" class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-gray-900">Brewery API Test</h2>
        </div>

        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
            <form id="loginForm" class="space-y-6">
                <div>
                    <label for="username" class="block text-sm/6 font-medium text-gray-900">Username</label>
                    <div class="mt-2">
                        <input id="username" type="text" name="username" value="root" required autocomplete="username" class="block w-full rounded-md border-2 border-gray-300 bg-white px-3 py-1.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-indigo-600 focus:outline-none sm:text-sm/6" />
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm/6 font-medium text-gray-900">Password</label>
                    </div>
                    <div class="mt-2">
                        <input id="password" type="password" name="password" value="password" required autocomplete="current-password" class="block w-full rounded-md border-2 border-gray-300 bg-white px-3 py-1.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-indigo-600 focus:outline-none sm:text-sm/6" />
                    </div>
                </div>

                <div>
                    <button type="submit" class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Accedi</button>
                </div>
            </form>
            <div id="loginMessage"></div>
            
            <div id="tokenDisplay" class="token-display hidden mt-4"></div>
        </div>
    </div>

    <!-- Breweries Section (visibile dopo login) -->
    <div id="breweriesSection" style="display: none;" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Breweries</h2>
        <div class="flex gap-3 mb-6">
            <button type="button" id="btnLoadBreweries" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500">Carica Breweries</button>
            <button type="button" id="btnLogout" class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-red-500">Logout</button>
        </div>
        <div id="breweriesMessage"></div>
        <div id="breweriesList" class="breweries-list"></div>
        <div id="pagination" class="mt-6"></div>
    </div>
</body>
</html>
<?php /**PATH /var/www/resources/views/welcome.blade.php ENDPATH**/ ?>