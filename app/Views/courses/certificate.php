<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Verification</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700;900&family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        .cert-font { font-family: 'Cinzel', serif; }
        .base-font { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4 base-font">
    <div class="max-w-4xl w-full bg-white border-[16px] border-double border-indigo-950 p-12 relative shadow-2xl rounded-sm text-center space-y-8">
        
        <!-- Header -->
        <div class="space-y-2">
            <h1 class="cert-font text-4xl font-extrabold tracking-widest text-indigo-950">CERTIFICATE OF ACHIEVEMENT</h1>
            <p class="text-xs tracking-widest text-indigo-600 font-semibold uppercase">LMS Skill Academy Verification Program</p>
        </div>

        <div class="py-6 space-y-4">
            <span class="text-sm text-gray-500 italic block">This is proudly awarded to</span>
            <h2 class="text-3xl font-bold text-gray-900 border-b border-gray-300 pb-2 max-w-lg mx-auto"><?= htmlspecialchars($certificate['user_name']) ?></h2>
            <p class="text-sm text-gray-600 max-w-xl mx-auto leading-relaxed mt-4">
                for demonstrating proficiency and successfully passing all evaluation tests required for completion of the course
            </p>
            <h3 class="cert-font text-2xl font-bold text-indigo-900 mt-2"><?= htmlspecialchars($certificate['course_title']) ?></h3>
        </div>

        <div class="flex flex-col md:flex-row justify-between items-center pt-8 border-t border-gray-200 gap-6">
            <div class="text-left space-y-1">
                <span class="text-[10px] text-gray-400 block uppercase tracking-wider">Verification ID</span>
                <span class="text-sm font-semibold text-gray-700"><?= htmlspecialchars($certificate['certificate_id']) ?></span>
            </div>
            <div class="w-24 h-24 bg-gray-50 border border-gray-200 flex items-center justify-center text-[10px] text-gray-400 font-bold uppercase">
                [ QR Code ]
            </div>
            <div class="text-right space-y-1">
                <span class="text-[10px] text-gray-400 block uppercase tracking-wider">Issue Date</span>
                <span class="text-sm font-semibold text-gray-700"><?= $certificate['created_at'] ?></span>
            </div>
        </div>

        <div class="text-center text-[10px] text-gray-400 mt-8 pt-4 border-t border-gray-100">
            Powered by Netfie Earning Hub &bull; Developed by <a href="https://netfie.com" target="_blank" class="text-indigo-600 hover:underline">Netfie.com</a>
        </div>
    </div>
</body>
</html>
