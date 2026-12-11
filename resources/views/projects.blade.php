@extends('app')

@section('content')
    <div class="py-12">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold mb-3">My <span class="text-indigo-400">Projects</span></h1>
            <p class="text-gray-300">Here are some of the applications I have built.</p>
        </div>

        @if($projects->isEmpty())
            <div class="text-center text-gray-400 py-12 border border-gray-700 rounded-lg">
                <p>No projects added yet.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($projects as $project)
                    <div class="bg-gray-800 border border-gray-700 rounded-xl p-6 flex flex-col justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-white mb-2">{{ $project->title }}</h2>
                            <p class="text-gray-300 text-sm mb-4">{{ $project->description }}</p>
                        </div>

                        <div>
                            <div class="mb-4">
                                <span class="inline-block bg-indigo-900/50 text-indigo-300 text-xs px-3 py-1 rounded-full border border-indigo-700">
                                    {{ $project->tech_stack }}
                                </span>
                            </div>

                            @if($project->live_url)
                                <a href="{{ $project->live_url }}" target="_blank" class="inline-block w-full text-center bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2 px-4 rounded-lg">
                                    View Live Project
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
