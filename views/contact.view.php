<?php require_once basePath('views/partials/head.php'); ?>
<?php require_once basePath('views/partials/nav.php'); ?>
<?php require_once basePath('views/partials/banner.php'); ?>

<main class="min-h-[calc(100vh-148px)] bg-gray-950">
    <div class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <p class="text-sm font-medium text-indigo-400">Contact</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-white sm:text-4xl">Say hello</h1>
        <p class="mt-4 max-w-2xl text-lg leading-relaxed text-gray-400">
            Questions about this practice app or ideas for what to build next? Use the channel below—this page is static, so it is perfect for a mail link or your future form endpoint.
        </p>

        <div class="mt-10 grid gap-6 sm:grid-cols-2">
            <a
                href="mailto:ahr.web.pro@gmail.com?subject=Hello%20PHP%20practice"
                class="group flex flex-col rounded-2xl border border-white/10 bg-gray-900/50 p-6 ring-1 ring-black/5 transition hover:border-indigo-500/40 hover:bg-gray-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
            >
                <span class="flex size-10 items-center justify-center rounded-lg bg-indigo-500/15 text-indigo-300 ring-1 ring-inset ring-indigo-500/25" aria-hidden="true">
                    <svg class="size-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M3 4a2 2 0 0 0-2 2v1.161l8 3.556 8-3.556V6a2 2 0 0 0-2-2H3Z"/>
                        <path d="M19 8.839l-9 4-9-4V14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8.839Z"/>
                    </svg>
                </span>
                <span class="mt-4 text-sm font-medium text-gray-500">Email</span>
                <span class="mt-1 text-base font-semibold text-white group-hover:text-indigo-100">ahr.web.pro@gmail.com</span>
                <span class="mt-3 text-sm text-indigo-400">Open in your mail app →</span>
            </a>

            <div class="flex flex-col rounded-2xl border border-white/10 bg-gray-900/50 p-6 ring-1 ring-black/5">
                <span class="flex size-10 items-center justify-center rounded-lg bg-white/5 text-gray-300 ring-1 ring-inset ring-white/10" aria-hidden="true">
                    <svg class="size-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 0 0 0-1.5h-3.25V5Z" clip-rule="evenodd"/>
                    </svg>
                </span>
                <span class="mt-4 text-sm font-medium text-gray-500">Response</span>
                <span class="mt-1 text-base font-semibold text-white">When you can</span>
                <p class="mt-3 text-sm leading-relaxed text-gray-400">
                    This demo does not submit a server-side form yet. Swap this card for office hours or a real endpoint when you wire one up.
                </p>
            </div>
        </div>

        <p class="mt-12 text-center text-sm text-gray-500 sm:text-left">
            <a href="/" class="font-medium text-indigo-400 hover:text-indigo-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">← Back home</a>
        </p>
    </div>
</main>

<?php require_once basePath('views/partials/footer.php'); ?>
