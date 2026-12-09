<x-layout>
    <h1>Dienasgrāmatas ieraksti</h1>

    <a href="/diaries/create" class="btn">+ Pievienot jaunu ierakstu</a>

    <ul>
        @foreach($diaries as $diary)
            <li><a href="/diaries/{{ $diary->id }}">{{ $diary->title }}</a></li>
        @endforeach
    </ul>
</x-layout>