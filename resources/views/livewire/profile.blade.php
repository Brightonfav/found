<div>
    <h3>profile component</h3>
    <form wire:submit="updateCredentials">
        @if (session()->has('feedback'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('feedback') }}</span>
            </div>
        @endif
        <div>
            <input type="text" wire:model="fullname" id="fullanme">
            @error('fullname') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
        <div>
            <input type="email" wire:model="email_address" id="email">
            @error('email_address') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>
        <button type="submit">Update Credentials</button>

    </form>
</div>