@props(['user', 'size' => 'h-10 w-10'])

@if ($user->profile_photo_path)
    <img src="{{ asset('storage/'.$user->profile_photo_path) }}" alt="{{ $user->name }}" class="{{ $size }} rounded-full object-cover">
@else
    <span class="{{ $size }} inline-flex items-center justify-center rounded-full bg-gradient-to-br from-fuchsia-100 to-violet-100 font-bold text-fuchsia-700 shadow-[0_8px_20px_-10px_rgba(192,38,211,.55)] ring-2 ring-white dark:ring-slate-800" aria-label="{{ $user->name }}">
        {{ mb_substr($user->name, 0, 1) }}
    </span>
@endif
