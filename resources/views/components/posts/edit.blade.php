@push('style')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
@endpush

       
       <!-- Modal content -->
        <div class="relative p-4 bg-white rounded-lg border dark:bg-gray-800 sm:p-5">
            <!-- Modal header -->
            <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Edit Post</h3>
            </div>
            
            <!-- Modal body -->
            <form action="/dashboard/{{ $post->slug }}" method="POST"  id="post-form">
                @csrf
                @method('PATCH')
                    <div class="mb-4">
                        <label for="title" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Title</label>
                        <input type="text" name="title" id="title" class="border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 @error('title')  bg-danger-soft border-danger-subtle text-red-500 border focus:ring-red-500 focus:border-red-500 @enderror" placeholder="Type title" autofocus value={{ old('title') ?? $post->title }}>
                        @error('title')
                       <p class="mt-2.5 text-xs text-fg-danger-strong"><span class="font-medium"></span>{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="category" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Category</label>
                        <select id="category" name="categori_id" class="border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 @error('categori_id')  text-red-500 bg-danger-soft border-danger-subtle text-fg-danger-strong border focus:ring-red-500 focus:border-red-500 @enderror" ><option selected="" value="">Select category</option>
                            @foreach (App\Models\Categori::get() as $categori)
                                  <option value="{{ $categori['id'] }}" @selected((old('categori_id') ?? $post->categori_id)  ==  $categori->id)>{{ $categori['name'] }}</option>
                            @endforeach  
                            </select>  
                              @error('categori_id')
                       <p class="mt-2.5 text-xs text-fg-danger-strong"><span class="font-medium"></span>{{ $message }}</p>
                        @enderror
                            </div>
                    <div class="mb-4"><label for="body" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Body</label>
                        <textarea id="body" rows="4" name="body" class="hidden block p-2.5 w-full text-sm text-gray-900 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500  @error('body') bg-danger-soft border-danger-subtle text-fg-danger-strong border focus:ring-red-500 focus:border-red-500 @enderror" placeholder="Write post body here">{{ old('body') ?? $post->body }}</textarea>
                         <div id="editor">
                            {!! old('body') ?? $post->body !!}
                </div>
                          @error('body')
                       <p class="mt-2.5 text-xs text-fg-danger-strong"><span class="font-medium"></span>{{ $message }}</p>
                        @enderror
                    </div>
                        <div class="flex gap-2">    
                    <button type="submit" class="text-white inline-flex items-center bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                    Update post
                </button>
                  <a href="/dashboard" class="inline-flex items-center text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-red-500 dark:hover:bg-red-600 dark:focus:ring-red-900">
                    <svg aria-hidden="true" class="w-5 h-5 mr-1.5 -ml-1" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    Cancel
                </a>
            </div>
            
            </form>
        </div>
    
        @push('script')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
  const quill = new Quill('#editor', {
    theme: 'snow',
    placeholder : 'Write post body here'
  });
// LOGIKA NYA 
  const postForm = document.querySelector('#post-form');
  const postbody = document.querySelector('#body'); 
  const quillEditor = document.querySelector('#editor');

  postForm.addEventListener('submit', function(e){
    e.preventDefault();
    const content = quillEditor.children[0].innerHTML;
    // console.log(content);
    postbody.value = content

    this.submit()
  })
</script>
@endpush