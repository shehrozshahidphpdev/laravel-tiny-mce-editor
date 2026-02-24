<x-layout>
    <div class="mb-10 w-full bg-gray-800 text-white rounded-2xl p-10 shadow-xl ring-1 ring-black/20">
        <h2 class="text-center text-4xl font-bold mb-8">Create Post</h2>
        <form action="{{ route('post.store') }}" method="post" class="space-y-6">
            @csrf

            <!-- Title -->
            <div class="text-start">
                <label class="block mb-2 text-sm font-medium text-gray-300">
                    Title
                </label>
                <input type="text" name="title" class="w-full rounded-xl px-4 py-3 bg-gray-900 border border-gray-600
                            focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                            placeholder-gray-400" placeholder="Enter post title" />
                @error('title')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div> <!-- Status + Category -->
            <div class="flex flex-col md:flex-row gap-4 text-start">
                <div class="w-full">
                    <label class="block mb-2 text-sm font-medium text-gray-300">
                        Status
                    </label>
                    <select name="status" class="w-full rounded-xl px-4 py-3 bg-gray-900 border border-gray-600
                                focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="published">Published</option>
                        <option class="not-published">Not Published</option>
                        <option value="archived">Archived</option>
                    </select>
                    @error('status')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="w-full">
                    <label class="block mb-2 text-sm font-medium text-gray-300">
                        Category
                    </label>
                    <select name="category" class="w-full rounded-xl px-4 py-3 bg-gray-900 border border-gray-600
                                focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option>Technology</option>
                        <option>Vehicles</option>
                        <option>Food</option>
                    </select>
                    @error('category')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
            </div>

            <!-- Editor -->
            <div>
                <textarea name="content" id="myeditorinstance"></textarea>
            </div>

            <!-- Submit -->
            <div class="text-right">
                <a href="" class="px-6 py-3 rounded-xl bg-gray-600 hover:bg-gray-700
                            transition font-semibold shadow-md">Back</a>
                <button type="submit" class="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700
                            transition font-semibold shadow-md">
                    Publish Post
                </button>

            </div>
        </form>
    </div>
    <div id="preview" class="border-2 border-dotted p-4 mt-6 shadow-lg rounded-xl text-start">
        <h3 class="">Live Preview</h3>
        <div id="preview-content"></div>
    </div>
    <x-tinymce-config />
</x-layout>