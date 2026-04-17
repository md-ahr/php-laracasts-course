<?php require_once basePath('views/partials/head.php'); ?>
<?php require_once basePath('views/partials/nav.php'); ?>

<main class="h-[calc(100vh-64px)] bg-gray-950">
  <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-sm">
      <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Your Company" class="mx-auto h-10 w-auto" />
      <h2 class="mt-6 text-center text-2xl/9 font-bold tracking-tight text-white">Login to your account</h2>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-sm bg-white/95 p-6 rounded-md">
      <?php if (isset($errors['auth'])) : ?>
        <p class="text-sm text-red-500 text-center bg-red-100 py-2 mb-4 rounded-md font-medium"><?= $errors['auth'] ?></p>
      <?php endif; ?>

      <form action="/session" method="POST" class="space-y-6">
        <div>
          <label for="email" class="block text-sm/6 font-medium text-gray-900">Email</label>
          <div class="mt-2">
            <input id="email" type="email" name="email" required autocomplete="email" value="<?= old('email') ?>" class="block w-full border border-gray-300 rounded-md bg-white/5 px-3 py-2 text-base outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />

            <?php if (isset($errors['email'])) : ?>
              <p class="text-sm text-red-500 mt-2"><?= $errors['email'] ?></p>
            <?php endif; ?>
          </div>
        </div>

        <div>
          <div class="flex items-center justify-between">
            <label for="password" class="block text-sm/6 font-medium text-gray-900">Password</label>
          </div>
          <div class="mt-2">
            <input id="password" type="password" name="password" required autocomplete="current-password" class="block w-full border border-gray-300 rounded-md bg-white/5 px-3 py-2 text-base outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />

            <?php if (isset($errors['password'])) : ?>
              <p class="text-sm text-red-500 mt-2"><?= $errors['password'] ?></p>
            <?php endif; ?>
          </div>
        </div>

        <div>
          <button type="submit" class="flex w-full justify-center rounded-md bg-indigo-500 py-2 text-base font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Login</button>
        </div>
      </form>
    </div>
  </div>
</main>

<?php require_once basePath('views/partials/footer.php'); ?>
