<?php require_once basePath('views/partials/head.php'); ?>
<?php require_once basePath('views/partials/nav.php'); ?>
<?php require_once basePath('views/partials/banner.php'); ?>

<?php
$isLoggedIn = isset($_SESSION['user']);
$displayName = $isLoggedIn
  ? htmlspecialchars($_SESSION['user']['email'], ENT_QUOTES, 'UTF-8')
  : 'Guest';
?>

<main class="min-h-[calc(100vh-148px)] bg-gray-950">
    <div class="relative isolate overflow-hidden">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_80%_50%_at_50%_-20%,rgba(99,102,241,0.22),transparent)]"></div>

        <div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-widest text-indigo-400/90">Hello PHP</p>
            <h1 class="mt-3 max-w-2xl text-4xl font-bold tracking-tight text-white sm:text-5xl">
                Hi, <span class="text-indigo-300"><?= $displayName ?></span>
            </h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-gray-400">
                A small practice app for routing, auth, and notes. Pick up where you left off or explore the rest of the site.
            </p>

            <div class="mt-10 flex flex-wrap gap-4">
                <?php if ($isLoggedIn) : ?>
                    <a
                        href="/notes"
                        class="inline-flex items-center justify-center rounded-lg bg-indigo-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 transition hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
                    >
                        Open notes
                    </a>
                    <a
                        href="/about"
                        class="inline-flex items-center justify-center rounded-lg border border-white/15 px-5 py-2.5 text-sm font-semibold text-gray-200 transition hover:border-white/25 hover:bg-white/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
                    >
                        About
                    </a>
                <?php else : ?>
                    <a
                        href="/login"
                        class="inline-flex items-center justify-center rounded-lg bg-indigo-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 transition hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
                    >
                        Log in
                    </a>
                    <a
                        href="/register"
                        class="inline-flex items-center justify-center rounded-lg border border-white/15 px-5 py-2.5 text-sm font-semibold text-gray-200 transition hover:border-white/25 hover:bg-white/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"
                    >
                        Create account
                    </a>
                <?php endif; ?>
            </div>

            <dl class="mt-16 grid max-w-2xl grid-cols-1 gap-6 sm:grid-cols-3">
                <div class="rounded-xl border border-white/10 bg-gray-900/50 p-5 ring-1 ring-black/5">
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Router</dt>
                    <dd class="mt-2 text-sm text-gray-300">Clean paths and HTTP verbs for pages and actions.</dd>
                </div>
                <div class="rounded-xl border border-white/10 bg-gray-900/50 p-5 ring-1 ring-black/5">
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Sessions</dt>
                    <dd class="mt-2 text-sm text-gray-300">Sign in, register, and keep context across requests.</dd>
                </div>
                <div class="rounded-xl border border-white/10 bg-gray-900/50 p-5 ring-1 ring-black/5">
                    <dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Notes</dt>
                    <dd class="mt-2 text-sm text-gray-300">Private notes tied to your account when signed in.</dd>
                </div>
            </dl>
        </div>
    </div>
</main>

<?php require_once basePath('views/partials/footer.php'); ?>
