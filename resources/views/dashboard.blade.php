<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                {{-- Category filter --}}
                <x-category-item slot="400 | Not found" />

                {{-- Blogs --}}
                <div
                    class="w-full text-sm font-medium text-center text-body border-b border-default mt-4 flex flex-col items-center gap-3">
                    @forelse ($posts as $post)
                        <x-post-item :post="$post" />
                    @empty
                        <div class="font-black text-lg text-center">404 | Not found</div>
                    @endforelse
                </div>

                {{  $posts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>