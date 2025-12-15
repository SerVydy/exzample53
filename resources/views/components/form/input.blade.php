<label for="" class="uppercase text-sm font-semibold">{{ $name }}</label>
<input {{ $attributes->class([
    'border border-gray-200 p-1 rounded-sm'
])->merge([
    'type' => 'text'
]) }}>
@error($name)
    <span class="text-red-400 text-sm">{{ $message }}</span>
@enderror

