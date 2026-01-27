    {{-- @include('admin.includes.errors') --}}
    <x-alert />
    @csrf()
    <div class="mb-5">
        <input type="text" name="name" placeholder="Nome" value="{{ $user->name ?? old('name') }}"
            class="block w-full p-4 text-base text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>
    <div class="mb-5">
        <input type="email" name="email" placeholder="E-mail"value="{{ $user->email ?? old('email') }}"
            class="block w-full p-4 text-base text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-500">
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>
    <div class="mb-5">
        <input type="password" name="password" placeholder="Senha"
            class="block w-full p-4 text-base text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>
    <div class="mb-5">
        <input type="password" name="password_confirmation" placeholder="Confirmar Senha"
            class="block w-full p-4 text-base text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
    </div>
    <button type="submit" class="py-2.5 px-5 me-2 mb-2 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-full border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
        Enviar
    </button>
