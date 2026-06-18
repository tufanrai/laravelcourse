<div class="text-sm font-medium text-center text-body border-b border-default">
    <ul class="flex flex-wrap justify-center -mb-px">
        @forelse ($categories as $category)
            <li class="me-2">
                <a href="#"
                    class="inline-block p-4 border-b border-transparent rounded-t-base ease duration-200 text-white hover:text-fg-brand hover:border-brand">{{ $category->name }}</a>
            </li>

        @empty
            {{  $slot }}
        @endforelse
    </ul>
</div>