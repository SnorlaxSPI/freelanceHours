<div>

    <h1>Livewire User Search</h1>

    <input type="text" wire:model="search" placeholder="Search users...">

    <ul>
        @foreach ($users as $user)
            <li>{{ $user->name }}</li>
        @endforeach
    </ul>

</div>
