@includeIf('partials.header', ['title' => 'Contact'])
<div>
    <ul>
        <li><a href="{{ route('lang', ['lang' => 'hi']) }}">Hindi</a></li>
        <li><a href="{{ route('lang', ['lang' => 'en']) }}">English</a></li>
        <li><a href="{{ route('lang', ['lang' => 'fr']) }}">French</a></li>
    </ul>
    <h1>
        <h1>{{ __('Welcome') }}</h1>
    </h1>
    <a href="{{ route('about', ['name' => 'amit']) }}">
        <h1>{{ __('Login') }}</h1>
    </a>
    @foreach ($profile as $value)
        {{ $value }}
    @endforeach

    <form method="POST" action="{{ route('contact.submit') }}" enctype="multipart/form-data">
        @csrf
        @if (session('success'))
            <x-alert-message class="success" message="{{ session('success') }}" />
        @endif
        <div>
            <label for="fullname">Your Fullname</label>
            <input type="text" id="fullname" value="{{ old('fullname') }}" name="fullname">
            <div style="width:100%;">
                @error('fullname')
                    <x-alert-message class="error" message="{{ $message }}" />
                @enderror
            </div>
        </div>
        <div>
            <label for="email">Your Email</label>
            <input type="text" id="email" name="email">
            <div style="width:100%;">
                @error('email')
                    <x-alert-message class="error" value="{{ old('email') }}" message="{{ $message }}" />
                @enderror
            </div>
        </div>
        <div>
            <label for="range">Price Range</label>
            <input type="range" id="range" name="range" value="{{ old('range') }}" min="0"
                max="5000">
            <div style="width:100%;">
                @error('range')
                    <x-alert-message class="error" message="{{ $message }}" />
                @enderror
            </div>
        </div>
        <button type="submit">Submit</button>
    </form>
</div>
