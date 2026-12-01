<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1E293B">
    <meta name="robots" content="noindex">

    <title>@yield('title') · ilabelkart</title>

    <script>
        try {
            document.documentElement.dataset.theme = localStorage.getItem('ilk.theme')
                || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        } catch (e) {}
    </script>

    @include('marketplace::layouts.styles')
</head>

<body>
    @yield('body')

    <script>
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';

                document.documentElement.dataset.theme = next;

                try { localStorage.setItem('ilk.theme', next); } catch (e) {}
            });
        });

        document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                document.querySelector('.sidebar')?.classList.toggle('open');
                document.querySelector('.scrim')?.classList.toggle('open');
            });
        });

        document.querySelectorAll('[data-confirm]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (! confirm(form.dataset.confirm)) {
                    event.preventDefault();
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
