<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mesa de ayuda | Soporte institucional</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-white antialiased">
    <main class="relative isolate flex min-h-screen items-center overflow-hidden px-6 py-16">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-indigo-900/70 via-slate-950 to-slate-950"></div>
        <div class="mx-auto grid w-full max-w-6xl items-center gap-14 lg:grid-cols-2">
            <section>
                <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-indigo-300/20 bg-indigo-300/10 px-4 py-2 text-sm text-indigo-200">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    Mesa de ayuda institucional
                </p>
                <h1 class="max-w-2xl text-5xl font-bold tracking-tight sm:text-6xl">El soporte que necesitas, en un solo lugar.</h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">Registra tus solicitudes de soporte técnico, consulta su avance y mantén toda la comunicación organizada.</p>
                <div class="mt-9 flex flex-wrap gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-xl bg-indigo-500 px-6 py-3 font-semibold shadow-lg shadow-indigo-950/40 transition hover:bg-indigo-400">Ir a mi panel</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-xl bg-indigo-500 px-6 py-3 font-semibold shadow-lg shadow-indigo-950/40 transition hover:bg-indigo-400">Iniciar sesión</a>
                        <a href="{{ route('register') }}" class="rounded-xl border border-white/15 px-6 py-3 font-semibold text-slate-100 transition hover:bg-white/10">Crear una cuenta</a>
                    @endauth
                </div>
            </section>
            <section class="rounded-3xl border border-white/10 bg-white/[0.06] p-8 shadow-2xl shadow-black/20 backdrop-blur sm:p-10">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-300">Un proceso simple</p>
                <div class="mt-8 space-y-7">
                    @foreach ([['01', 'Registra', 'Describe el problema y selecciona su categoría y prioridad.'], ['02', 'Da seguimiento', 'Consulta el estado de cada solicitud desde tu cuenta.'], ['03', 'Resuelve', 'El equipo de soporte actualizará el estado hasta resolverla.']] as [$number, $title, $description])
                        <div class="flex gap-5">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-400/15 font-semibold text-indigo-200">{{ $number }}</span>
                            <div>
                                <h2 class="font-semibold">{{ $title }}</h2>
                                <p class="mt-1 text-sm leading-6 text-slate-300">{{ $description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </main>
</body>
</html>
