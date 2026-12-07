@props(['size' => 'md', 'showText' => true])

@php
    $iconSizes = [
        'sm' => 'w-8 h-8',
        'md' => 'w-10 h-10',
        'lg' => 'w-14 h-14',
        'xl' => 'w-20 h-20',
    ];
    $iconClass = $iconSizes[$size] ?? 'w-10 h-10';

    $textSizes = [
        'sm' => ['title' => 'text-lg', 'sub' => 'text-[9px]'],
        'md' => ['title' => 'text-2xl', 'sub' => 'text-[10px]'],
        'lg' => ['title' => 'text-3xl', 'sub' => 'text-xs'],
        'xl' => ['title' => 'text-4xl', 'sub' => 'text-sm'],
    ];
    $textSize = $textSizes[$size] ?? $textSizes['md'];
@endphp

<div class="inline-flex items-center gap-3">
    <!-- Icon KMid persis seperti gambar referensi -->
    <div class="{{ $iconClass }} relative flex-shrink-0 drop-shadow-sm">
        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
            <!-- 1. Top-Left: Rounded Square Vibrant Orange -->
            <rect x="10" y="14" width="22" height="22" rx="6.5" fill="#FFA000"/>
            
            <!-- 2. Bottom-Left: Rounded Square Royal Blue -->
            <rect x="10" y="64" width="22" height="22" rx="6.5" fill="#0052D4"/>
            
            <!-- 3. Upper Right: Light Blue Arm Curve (#4B8BF5) -->
            <path d="M42 47 C44 37, 54 25, 68 16 C74 12, 80 16, 80 23 C79 32, 68 42, 52 48 Z" fill="#4B8BF5"/>
            
            <!-- 4. Lower Right & Center Spine: Royal Blue (#0052D4) -->
            <path d="M34 44 C34 40, 38 36, 44 36 L48 36 C55 36, 60 41, 60 48 L60 54 C60 66, 68 76, 78 80 C81 81.5, 81.5 85.5, 79 87.5 C77 89, 73 89, 68 86 C54 79, 45 66, 44 54 L38 54 C35.8 54, 34 52.2, 34 50 Z" fill="#0052D4"/>
        </svg>
    </div>

    @if($showText)
    <div class="flex flex-col justify-center">
        <!-- Logotype: KM (Royal Blue) & id (Orange) persis gambar referensi -->
        <div class="font-heading font-extrabold {{ $textSize['title'] }} tracking-tight leading-none">
            <span class="text-[#0052D4]">KM</span><span class="text-[#FFA000]">id</span>
        </div>
        <!-- Subtitle: Komunitas Mahasiswa Inovasi Digital -->
        <span class="{{ $textSize['sub'] }} font-semibold text-[#0F2C59] tracking-tight leading-tight mt-0.5">
            Komunitas Mahasiswa<br/>Inovasi Digital
        </span>
    </div>
    @endif
</div>
