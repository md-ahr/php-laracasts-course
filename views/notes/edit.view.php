<?php require_once basePath('views/partials/head.php'); ?>
<?php require_once basePath('views/partials/nav.php'); ?>
<?php require_once basePath('views/partials/banner.php'); ?>

<main class="min-h-[calc(100vh-148px)] bg-gray-950">
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-sm font-medium text-indigo-400">Notes</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-white">Edit note</h2>
            <p class="mt-2 text-sm text-gray-400">Update the text below, then save your changes.</p>
        </div>

        <div class="overflow-hidden rounded-2xl border border-white/10 bg-gray-900/60 shadow-xl ring-1 ring-black/5">
            <form method="POST" action="/note" class="p-6 sm:p-8">
                <input type="hidden" name="_method" value="PATCH" />
                <input type="hidden" name="id" value="<?= $note['id'] ?>" />

                <div class="space-y-2">
                    <label for="body" class="block text-sm font-medium text-gray-200">
                        Description<span class="ml-1 text-red-400" aria-hidden="true">*</span>
                    </label>
                    <textarea
                        name="body"
                        id="body"
                        rows="8"
                        class="block w-full rounded-xl border border-white/10 bg-gray-950 px-4 py-3 text-sm text-white shadow-inner placeholder:text-gray-500 focus:border-indigo-500/50 focus:outline-none focus:ring-2 focus:ring-indigo-500/40"
                        placeholder="Start typing…"
                    ><?= $note['body'] ?></textarea>
                    <?php if (isset($errors['body'])) : ?>
                        <p class="flex items-start gap-2 rounded-lg border border-red-500/30 bg-red-500/10 px-3 py-2 text-sm text-red-200" role="alert">
                            <svg class="mt-0.5 size-4 shrink-0 text-red-300" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7 4a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm-1-9a1 1 0 0 0-1 1v4a1 1 0 1 0 2 0V6a1 1 0 0 0-1-1Z" clip-rule="evenodd"/>
                            </svg>
                            <span><?= $errors['body'] ?></span>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-indigo-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
                    >
                        Update Note
                    </button>
                    <a
                        href="/notes"
                        class="inline-flex items-center justify-center rounded-lg border border-white/15 bg-transparent px-5 py-2.5 text-sm font-semibold text-gray-200 transition hover:border-white/25 hover:bg-white/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require_once basePath('views/partials/footer.php'); ?>
