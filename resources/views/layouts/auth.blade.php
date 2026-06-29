<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" style="height: 100%;">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NexTask PM - @yield('title')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        slate: { 950: '#0F172A', 900: '#1E293B', 200: '#E2E8F0', 50: '#F8FAFC' },
                        teal: { 400: '#2DD4BF', 500: '#14B8A6', 600: '#0D9488' }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #F8FAFC;
            color: #0F172A;
            height: 100%;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .technical-grid {
            background-size: 40px 40px;
            background-image: 
                linear-gradient(to right, rgba(15, 23, 42, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(15, 23, 42, 0.04) 1px, transparent 1px);
        }

        .sharp-border {
            border: 1px solid rgba(15, 23, 42, 0.1);
            position: relative;
        }

        .sharp-border::after, .sharp-border::before {
            content: ''; position: absolute; width: 12px; height: 12px;
        }

        .sharp-border::after { top: -1px; right: -1px; border-top: 3px solid #14B8A6; border-right: 3px solid #14B8A6; }
        .sharp-border::before { bottom: -1px; left: -1px; border-bottom: 3px solid #14B8A6; border-left: 3px solid #14B8A6; }

        .input-technical {
            background: white;
            border: 1px solid #E2E8F0;
            padding: 16px 24px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
            width: 100%;
            font-family: 'JetBrains Mono', monospace;
        }

        .input-technical:focus {
            border-color: #14B8A6;
            box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.1);
            background: #fdfdfd;
        }

        .btn-technical {
            background: #0F172A;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 18px;
            width: 100%;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border: none;
            cursor: pointer;
        }

        .btn-technical:hover {
            background: #14B8A6;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(20, 184, 166, 0.2);
        }

        .btn-technical:active { transform: translateY(0); }

        .login-visual-grid {
            background-image: radial-gradient(#14B8A6 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>
<body class="technical-grid p-6 sm:p-12">
    
    <div class="w-full max-w-[1100px] flex flex-col md:flex-row bg-white border border-slate-200 shadow-[0_32px_64px_-16px_rgba(15,23,42,0.12)] relative z-10">
        <!-- Logo Section -->
        <div class="w-full md:w-5/12 flex flex-col justify-center p-12 md:p-16 border-r border-slate-100 relative overflow-hidden bg-slate-50/50">
            <div class="login-visual-grid absolute inset-0 opacity-10"></div>
            
            <div class="relative z-10 text-center md:text-left">
                <div class="flex items-center justify-center md:justify-start gap-4 mb-12">
                    <div class="w-14 h-14 bg-slate-900 flex items-center justify-center">
                        <i class="fa-solid fa-microchip text-teal-400 text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-4xl font-black tracking-tighter text-slate-950">LEAVE<span class="text-teal-600">CODE</span></h1>
                        <p class="text-[10px] uppercase tracking-[0.4rem] text-slate-400 font-mono font-bold">Project Management</p>
                    </div>
                </div>
                
                <h2 class="text-5xl md:text-6xl font-black tracking-tighter text-slate-900 leading-[0.9] mb-8 uppercase italic">
                    NEXT<br><span class="text-teal-500 underline decoration-4 underline-offset-8 decoration-slate-900/10">LEVEL</span><br>TASKING.
                </h2>
                
                <div class="hidden md:flex flex-col gap-4 text-slate-500 font-mono text-[10px] uppercase tracking-widest font-bold">
                    <div class="flex items-center gap-3"><span class="w-2 h-2 bg-teal-500"></span> REAL-TIME ARCHITECTURE</div>
                    <div class="flex items-center gap-3"><span class="w-2 h-2 bg-teal-500"></span> SECURE ENTITY AUTH</div>
                    <div class="flex items-center gap-3"><span class="w-2 h-2 bg-teal-500"></span> SCALABLE INFRASTRUCTURE</div>
                </div>
            </div>
        </div>

        <!-- Content Section -->
        <div class="w-full md:w-7/12 flex items-center justify-center p-10 md:p-20 bg-white">
            <div class="w-full max-w-[420px] sharp-border p-1">
                <div class="p-8 md:p-10">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <footer class="fixed bottom-8 text-[10px] font-mono text-slate-400 uppercase tracking-[0.4em] flex items-center gap-6 font-bold">
        <span>EST. 2026 / NEX-OP</span>
        <span class="w-2 h-2 bg-teal-500/50 rotate-45"></span>
        <span>LEAVECODE.COM INFRA</span>
    </footer>

</body>
</html>