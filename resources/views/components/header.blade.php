<header class="text-white px-10 py-5 bg-black  flex justify-between items-center sticky top-0 w-full z-10 mb-10">
  <h1 class=" text-4xl font-bold">Facebook</h1>
  <nav class="hidden md:block">
    <ul class="flex gap-10 justify-between text-lg font-medium">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li><a href="#">Laravel Posts</a></li>
      <li><a href="#">React Posts</a></li>
      <li><a href="{{ route('post.create') }}" class="px-4 py-2 bg-green-500 rounded-lg">Create Post</a></li>
    </ul>
  </nav>
</header>