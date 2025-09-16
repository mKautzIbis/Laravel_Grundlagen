@props(['route'])
<a class="mx-2 cursor-pointer underline-offset-4 flex items-center
{{request()->routeIs($route)? 'border-b-2 border-blue-500' : ''}}"
    href="{{route($route)}}"
>
    {{$slot}}
</a>
