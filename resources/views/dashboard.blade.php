<x-app-layout>
    <x-slot name="header">

        <style>
            .dashboard-wrapper {
                max-width: 720px;
                margin: 0 auto;
            }

            .dashboard-card {
                background: #ffffff;
                border-radius: 0.75rem;
                padding: 1.5rem;
                box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                border-left: 4px solid #16a34a;
            }

            .dashboard-title {
                font-size: 1.25rem;
                font-weight: 700;
                color: #111827;
            }

            .dashboard-text {
                margin-top: 0.5rem;
                color: #374151;
                font-size: 0.95rem;
            }

            .dashboard-hint {
                margin-top: 1rem;
                font-size: 0.875rem;
                color: #6b7280;
            }
        </style>

        <h2 class="dashboard-title">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="dashboard-wrapper px-4">
            <div class="dashboard-card">
                <p class="dashboard-text">
                    {{ __("You're logged in!") }}
                </p>

                <p class="dashboard-hint">
                    Silakan gunakan menu di atas untuk mengakses fitur
                    penyewaan alat camping.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
