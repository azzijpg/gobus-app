@extends('layouts.passenger')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-lg font-bold text-navy">My Profile</h1>
    </div>

    {{-- Profile Form --}}
    <form method="POST" action="{{ route('passenger.profile.update') }}" class="bg-white rounded-lg border border-border p-4 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-medium text-text mb-1">Full Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                   class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
            @error('name')<p class="text-xs text-danger mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-text mb-1">Email</label>
            <input type="email" value="{{ $user->email }}" disabled
                   class="w-full px-3 py-2.5 border border-border rounded-lg bg-surface-alt text-text-muted text-sm cursor-not-allowed">
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-text mb-1">Phone</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                   class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
            @error('phone')<p class="text-xs text-danger mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="age" class="block text-sm font-medium text-text mb-1">Age</label>
                <input type="number" id="age" name="age" value="{{ old('age', $user->age) }}" min="1" max="150"
                       class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
                @error('age')<p class="text-xs text-danger mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="gender" class="block text-sm font-medium text-text mb-1">Gender</label>
                <select id="gender" name="gender"
                        class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
                    <option value="">Select</option>
                    <option value="male" {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other" {{ old('gender', $user->gender) === 'other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('gender')<p class="text-xs text-danger mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <button type="submit"
                class="w-full py-2.5 bg-navy text-white font-semibold rounded-lg hover:bg-navy-light transition-colors text-sm">
            Update Profile
        </button>
    </form>
</div>
@endsection
