<?php require_once basePath('views/partials/head.php'); ?>
<?php require_once basePath('views/partials/nav.php'); ?>
<?php require_once basePath('views/partials/banner.php'); ?>

<main class="min-h-[calc(100vh-148px)] bg-gray-950">
    <div class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <p class="text-sm font-medium text-indigo-400">About</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-white sm:text-4xl">Built to learn PHP, plainly</h1>
        <p class="mt-6 text-lg leading-relaxed text-gray-400">
            This project is a compact playground: front controller, a small router, views, validation, and a touch of persistence. No framework weight—just enough structure to feel like a real app.
        </p>

        <div class="mt-12 space-y-8">
            <section class="rounded-2xl border border-white/10 bg-gray-900/50 p-6 ring-1 ring-black/5 sm:p-8">
                <h2 class="text-lg font-semibold text-white">What you will find here</h2>
                <ul class="mt-4 space-y-3 text-gray-300">
                    <li class="flex gap-3">
                        <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-indigo-400" aria-hidden="true"></span>
                        <span>Readable routes and controllers you can trace in one sitting.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-indigo-400" aria-hidden="true"></span>
                        <span>Forms with server-side checks and sensible error feedback.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-indigo-400" aria-hidden="true"></span>
                        <span>Auth-aware pages so you can practice gates and user-scoped data.</span>
                    </li>
                </ul>
            </section>

            <section class="rounded-2xl border border-white/10 bg-gradient-to-br from-indigo-500/10 to-transparent p-6 sm:p-8">
                <h2 class="text-lg font-semibold text-white">Why it exists</h2>
                <p class="mt-3 text-gray-300 leading-relaxed">
                    Sometimes the best way to understand how larger frameworks think is to assemble the pieces yourself. This codebase is a friendly baseline to experiment on—break things, fix them, and ship small improvements.
                </p>
            </section>
        </div>
    </div>
</main>

<?php require_once basePath('views/partials/footer.php'); ?>
