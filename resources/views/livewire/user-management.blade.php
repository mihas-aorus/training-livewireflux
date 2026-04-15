<section class="flex min-h-[calc(100vh-12rem)] flex-col space-y-8">
    <div class="space-y-2">
        <flux:heading>{{ __('User management') }}</flux:heading>
        <flux:subheading>{{ __('Create, update, and remove users from the platform.') }}</flux:subheading>
    </div>

    <div class="flex flex-col gap-6 flex-1 min-h-0">
            <div class="flex flex-col gap-3 rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-950">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between md:gap-6">
                    <div class="flex items-end gap-3">
                        <flux:input wire:model.live.debounce.300ms="search" :label="__('Search users')" type="search" class="min-w-60" />
                    </div>
                </div>
            </div>

            <div class="flex flex-col flex-1 overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-950">
                <div class="flex-1 min-h-0 overflow-x-auto">
                    <table class="w-full divide-y divide-zinc-200 text-left text-sm dark:divide-zinc-700">
                        <thead class="bg-zinc-50 text-zinc-600 dark:bg-zinc-900 dark:text-zinc-300">
                            <tr>
                                <th class="px-4 py-3 font-normal">{{ __('#') }}</th>
                                <th class="px-4 py-3 font-normal">{{ __('Name') }}</th>
                                <th class="px-4 py-3 font-normal">{{ __('Email') }}</th>
                                <th class="px-4 py-3 font-normal">{{ __('Joined') }}</th>
                                <th class="px-4 py-3 font-normal flex items-center justify-between">
                                    <span>{{ __('Actions') }}</span>
                                    <flux:button icon="plus" variant="primary" size="sm" wire:click="cancelEditing" title="{{ __('Create new user') }}" />
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-zinc-200 bg-white dark:divide-zinc-700 dark:bg-zinc-950">
                            @forelse ($this->users as $index => $user)
                                <tr>
                                    <td class="px-4 py-4 text-zinc-600 dark:text-zinc-300">{{ $index + 1 }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex flex-col gap-1">
                                            <span class="font-medium text-zinc-900 dark:text-white">{{ $user->name }}</span>
                                            <!-- <span class="text-xs text-zinc-500 dark:text-zinc-400">{{ $user->initials() }}</span> -->
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-zinc-600 dark:text-zinc-300">{{ $user->email }}</td>
                                    <td class="px-4 py-4 text-zinc-600 dark:text-zinc-300">{{ $user->created_at->format('M j, Y') }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <flux:modal.trigger name="user-form-modal">
                                                <flux:button type="button" variant="outline" size="sm" wire:click="editUser({{ $user->id }})">
                                                    {{ __('Edit') }}
                                                </flux:button>
                                            </flux:modal.trigger>
                                            <flux:button type="button" variant="danger" size="sm" wire:click="confirmDelete({{ $user->id }})">
                                                {{ __('Delete') }}
                                            </flux:button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-4 py-8 text-center text-sm text-zinc-500 dark:text-zinc-400" colspan="5">
                                        {{ __('No users found.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if ($deleteUserId)
        <div class="rounded-3xl border border-red-200 bg-red-50 p-6 text-red-900 dark:border-red-700 dark:bg-red-950 dark:text-red-200">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <flux:heading class="text-base font-semibold">{{ __('Confirm deletion') }}</flux:heading>
                    <flux:text class="mt-1 text-sm text-red-700 dark:text-red-300">{{ __('This action will permanently remove the selected user from the system.') }}</flux:text>
                </div>

                <div class="flex flex-wrap gap-3">
                    <flux:button type="button" variant="danger" wire:click="deleteUser">
                        {{ __('Delete user') }}
                    </flux:button>
                    <flux:button type="button" variant="outline" wire:click="$set('deleteUserId', null)">
                        {{ __('Cancel') }}
                    </flux:button>
                </div>
            </div>
        </div>
    @endif

    <flux:modal name="user-form-modal" :show="$showUserFormModal" focusable class="max-w-2xl">
        <form wire:submit.prevent="{{ $editingUser ? 'updateUser' : 'createUser' }}" class="space-y-6 p-6">
            <div>
                <flux:heading size="lg">{{ $editingUser ? __('Edit user') : __('Create new user') }}</flux:heading>
                <flux:subheading>
                    {{ $editingUser ? __('Update the selected user details below.') : __('Add a new user to the application.') }}
                </flux:subheading>
            </div>

            <flux:input wire:model.defer="state.name" :label="__('Name')" type="text" required autofocus autocomplete="name" />
            <flux:input wire:model.defer="state.email" :label="__('Email')" type="email" required autocomplete="email" />
            <flux:input wire:model.defer="state.password" :label="__('Password')" type="password" :required="! $editingUser" autocomplete="new-password" />
            <flux:input wire:model.defer="state.password_confirmation" :label="__('Confirm password')" type="password" :required="! $editingUser" autocomplete="new-password" />

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex gap-3">
                    <flux:button type="submit" variant="primary">
                        {{ $editingUser ? __('Save changes') : __('Create user') }}
                    </flux:button>
                    <flux:modal.close>
                        <flux:button type="button" variant="outline">{{ __('Cancel') }}</flux:button>
                    </flux:modal.close>
                </div>

                <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">
                    {{ __('Passwords must be at least 8 characters when adding or updating a password.') }}
                </flux:text>
            </div>
        </form>
    </flux:modal>
</section>
