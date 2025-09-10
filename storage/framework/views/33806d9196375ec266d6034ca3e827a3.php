<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>500 | Server Error</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-red-50 flex items-center justify-center min-h-screen text-center">

    <div class="max-w-lg p-6 bg-white rounded-lg shadow-lg">
        <h1 class="text-7xl font-extrabold text-red-600">500</h1>
        <h2 class="text-2xl font-semibold text-gray-800 mt-4">Oops! Something went wrong.</h2>
        <p class="text-gray-600 mt-2">
            We're working on fixing it. Please try again later or contact support if it continues.
        </p>
        <a href="<?php echo e(url('/')); ?>" class="mt-6 inline-block bg-red-600 text-white px-6 py-3 rounded-md text-sm font-medium hover:bg-red-700 transition">
            Back to Home
        </a>
    </div>

</body>
</html>
<?php /**PATH /home/apexgnoa/plus.apexjets.org/resources/views/errors/500.blade.php ENDPATH**/ ?>