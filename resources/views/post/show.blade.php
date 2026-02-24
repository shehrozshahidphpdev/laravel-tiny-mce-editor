<x-layout>

  <div class="max-w-3xl mx-auto px-4 py-10 text-start">
    <!-- Blog Content -->
    <article class="bg-white p-6 rounded-lg shadow-md">

      <!-- Title -->
      <h1 class="text-3xl font-bold mb-4">{{ $post->title }}</h1>

      <!-- Author and Date -->
      <div class="flex items-center text-gray-500 text-sm mb-6">
        <span>By <span class="font-medium">Jane Doe</span></span>
        <span class="mx-2">•</span>
        <span>{{ $post->created_at->format('Y m d') }}</span>
      </div>

      <!-- Description / Blog Body -->
      <div class="prose prose-lg max-w-none">
        {!! $post->content !!}
      </div>
      <div class="btn flex justify-end">
        <a href="{{ route('home') }}" class="px-4 py-2 bg-gray-800 rounded-lg text-white font-medium">Back</a>
      </div>
    </article>
  </div>
</x-layout>