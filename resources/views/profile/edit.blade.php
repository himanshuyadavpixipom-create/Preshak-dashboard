<x-app-layout>
    <x-slot name="title">Profile</x-slot>
    <x-slot name="subtitle">Manage your account information and security.</x-slot>

    <div class="max-w-xl space-y-6">
        <x-section-card>
            @include('profile.partials.update-profile-information-form')
        </x-section-card>

        <x-section-card>
            @include('profile.partials.update-password-form')
        </x-section-card>

        <x-section-card>
            @include('profile.partials.delete-user-form')
        </x-section-card>
    </div>
</x-app-layout>
