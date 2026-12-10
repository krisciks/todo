<x-layout>
    <x-slot:title>Pierakstīties</x-slot:title>

    <h1>Pierakstīties</h1>

    <form method="POST" action="/login">
        @csrf

        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <div>
            <label for="email">E-pasts</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div>
            <label for="password">Parole</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit">Pierakstīties</button>
    </form>
</x-layout>