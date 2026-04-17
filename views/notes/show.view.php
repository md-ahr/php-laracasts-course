<?php require_once basePath('views/partials/head.php'); ?>
<?php require_once basePath('views/partials/nav.php'); ?>
<?php require_once basePath('views/partials/banner.php'); ?>

<main class="min-h-[calc(100vh-148px)] bg-gray-950">
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <nav class="mb-8" aria-label="Breadcrumb">
            <a
                href="/notes"
                class="inline-flex items-center gap-2 text-sm font-medium text-indigo-400 transition hover:text-indigo-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
            >
                <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M11.78 4.22a.75.75 0 0 1 0 1.06L7.06 10l4.72 4.72a.75.75 0 1 1-1.06 1.06l-5.25-5.25a.75.75 0 0 1 0-1.06l5.25-5.25a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/>
                </svg>
                Back to notes
            </a>
        </nav>

        <article class="overflow-hidden rounded-2xl border border-white/10 bg-gray-900/60 shadow-xl ring-1 ring-black/5">
            <div class="border-b border-white/10 bg-gradient-to-r from-indigo-500/10 to-transparent px-6 py-5 sm:px-8">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-indigo-300/90">Note</h2>
                <p class="sr-only">Note content</p>
            </div>
            <div class="px-6 py-8 sm:px-8">
                <p class="whitespace-pre-wrap text-lg leading-relaxed text-gray-100 md:text-xl">
                    <?= htmlspecialchars($note['body']) ?>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 border-t border-white/10 bg-gray-950/40 px-6 py-4 sm:px-8">
                <a
                    href="/notes/edit?id=<?= $note['id'] ?>"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-500 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
                >
                    Edit
                </a>
                <form method="POST" class="inline">
                    <input type="hidden" name="_method" value="DELETE">
                    <input type="hidden" name="id" value="<?= $note['id'] ?>">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-lg border border-red-500/40 bg-red-500/10 px-4 py-2 text-sm font-semibold text-red-200 transition hover:border-red-400/60 hover:bg-red-500/20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500"
                    >
                        Delete
                    </button>
                </form>
            </div>
        </article>
    </div>
</main>

<?php require_once basePath('views/partials/footer.php'); ?>
