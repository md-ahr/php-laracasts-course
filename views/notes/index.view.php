<?php require_once basePath('views/partials/head.php'); ?>
<?php require_once basePath('views/partials/nav.php'); ?>
<?php require_once basePath('views/partials/banner.php'); ?>

<main class="min-h-[calc(100vh-148px)] bg-gray-950">
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="mt-1 text-lg font-semibold tracking-tight text-white">All notes</h2>
                <p class="mt-1 text-sm text-gray-400">Open a note to read or edit it.</p>
            </div>
            <a
                href="/notes/create"
                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-indigo-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
            >
                <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/>
                </svg>
                New note
            </a>
        </div>

        <ul class="mt-8 space-y-3">
            <?php foreach ($notes as $note) : ?>
                <li>
                    <a
                        href="note?id=<?= $note['id'] ?>"
                        class="group flex items-start gap-4 rounded-xl border border-white/10 bg-gray-900/60 p-4 shadow-sm ring-1 ring-black/5 transition hover:border-indigo-500/40 hover:bg-gray-900 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
                    >
                        <span class="mt-0.5 flex size-9 shrink-0 items-center justify-center rounded-lg bg-indigo-500/15 text-indigo-300 ring-1 ring-inset ring-indigo-500/25">
                            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a1 1 0 1 1-2 0V4H6v12a1 1 0 0 1-2 0V4Z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-medium text-white group-hover:text-indigo-100">
                                <?= htmlspecialchars($note['body']) ?>
                            </span>
                            <span class="mt-1 block text-xs text-gray-500 group-hover:text-gray-400">View note</span>
                        </span>
                        <svg class="mt-1 size-5 shrink-0 text-gray-500 transition group-hover:text-indigo-300" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/>
                        </svg>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</main>

<?php require_once basePath('views/partials/footer.php'); ?>
