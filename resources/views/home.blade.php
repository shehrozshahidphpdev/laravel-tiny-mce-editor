<x-layout>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 justify-center items-stretch">
        @foreach ($posts as $post)
            <div class="card relative text-white bg-black rounded-3xl p-5 text-start flex flex-col h-full items-start">
                <span @class(['
                                                                                                                                                                                                            absolute right-0 top-0 m-4 rounded-full text-sm px-3 py-2 font-medium',
                    'bg-green-500' => $post->status === 'published',
                    'bg-red-500' => $post->status === 'not-published',
                    'bg-sky-500' => $post->status === 'archived',
                ]) class="">{{ $post->status }}</span>
                <h2 class="text-4xl mb-2 mt-8 font-semibold">{{ Str::limit($post->title, 10, '...') }}</h2>
                <p class="text-lg mb-5">{!!   Str::limit($post->content, 30, '...') !!}</p>
                <a href="{{ route('post.show', $post->slug) }}"
                    class="cursor-pointer rounded-md  font-medium p-3 bg-sky-500 hover:bg-sky-400 mt-auto">
                    Read More
                </a>
            </div>
        @endforeach
    </div>
</x-layout>