<x-layout>
     <h2 class="text-center text-3xl mb-4 font-bold border border-gray-300 p-3 ">Welcome to Workopia</h2>
      <div class="max-w-6xl mx-auto p-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($jobs as $job)
                <x-job-card :job="$job" />
            @empty
                <p class="text-center col-span-full text-gray-500">No jobs available</p>
            @endforelse
        </div>
    </div>
    <a href="{{route('jobs.index')}}" class="block text-xl text-center">
     <i class="fa fa-arrow-alt-circle-right"></i> Show All Jobs
    </a>

     <x-bottom-banner/>
</x-layout>