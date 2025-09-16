<x-layout.layout>
@foreach($posts as $post)
    <div class="mx-5 my-8">
        <div class="shadow-2xl rounded-2xl bg-white p-2">
            <h2 class="text-xl font-semibold">{{$post->title}}</h2>
            <p class="mt-2">{{$post->body}}</p>
        </div>
        <div class="flex justify-between mx-3">
            <div class="text-xs font-semibold italic">
                @foreach($post->topics as $topic)
                    <span class="me-2">{{$topic->name}}</span>
                @endforeach
            </div>
            <div class="text-xs text-right">{{$post->created_at->diffForHumans()}} by {{$post->user->name}}</div>
        </div>
    </div>
@endforeach
    <div class="m-5">
        {{$posts->onEachSide(1)->links()}}
    </div>
</x-layout.layout>
