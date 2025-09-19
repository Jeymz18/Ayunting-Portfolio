@extends('portfolio.layout')

@section('content')
  <section id="hero" class="py-12 flex flex-col items-center text-center">
    <img src="{{ asset('images/' . $profile->avatar) }}" class="w-24 h-24 rounded-full mb-4" alt="avatar">
    <h1 class="text-3xl font-bold mb-2">{{ $profile->name }}</h1>
    <p class="text-gray-600 mb-6">{{ $profile->title }}</p>
    <p class="max-w-2xl">{{ $profile->bio }}</p>
  </section>

  <section id="projects" class="py-12">
    <h2 class="text-2xl font-bold mb-6">Projects</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      @foreach ($projects as $project)
        <div class="bg-white shadow p-6 rounded-lg">
          <h3 class="font-bold mb-2">{{ $project['title'] }}</h3>
          <p class="text-sm mb-4">{{ $project['description'] }}</p>
          <a href="{{ $project['repo_url'] }}" class="text-indigo-600 hover:underline">View Repo</a>
        </div>
      @endforeach
    </div>
  </section>
@endsection
