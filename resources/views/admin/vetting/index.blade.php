@extends('layouts.admin')
@section('content')
    <div class="bg-white shadow rounded-xl p-6">

        <h2 class="text-2xl font-bold mb-6">Vetting Dashboard</h2>

        <!-- FILTERS -->
        <div class="flex gap-3 mb-6">
            <a href="{{ route('admin.guards.vetting.index') }}" class="px-4 py-2 bg-gray-200 rounded">All</a>

            <a href="{{ route('admin.guards.vetting.index', ['status' => 'not_vetted']) }}"
            class="px-4 py-2 bg-yellow-500 text-white rounded">
                Not Vetted
            </a>

            <a href="{{ route('admin.guards.vetting.index', ['status' => 'recommended']) }}"
            class="px-4 py-2 bg-green-600 text-white rounded">
                Recommended
            </a>

            <a href="{{ route('admin.guards.vetting.index', ['status' => 'preliminary_recommendation']) }}"
            class="px-4 py-2 bg-blue-600 text-white rounded">
                Preliminary Recommendation
            </a>

            <a href="{{ route('admin.guards.vetting.index', ['status' => 'not_recommended']) }}"
            class="px-4 py-2 bg-red-600 text-white rounded">
                Not Recommended
            </a>
        </div>

        <!-- TABLE -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">Name</th>
                        <th class="p-3 text-left">Phone</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-left">Recommendation</th>
                        <th class="p-3 text-left">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($guards as $guard)
                        <tr class="border-t">

                            <td class="p-3">{{ $guard->full_name ?? 'N/A' }}</td>
                            <td class="p-3">{{ $guard->phone ?? 'N/A' }}</td>

                            <!-- Vetting Status -->
                            <td class="p-3">
                                @if(!$guard->vetting)
                                    <span class="px-2 py-1 bg-yellow-500 text-white rounded">
                                        Not Vetted
                                    </span>
                                @else
                                    <span class="px-2 py-1 bg-green-600 text-white rounded">
                                        Vetted
                                    </span>
                                @endif
                            </td>

                            <!-- Recommendation -->
                            <td class="p-3">
                                @if(optional($guard->vetting)->recommendation == 'recommended')
                                    <span class="px-2 py-1 bg-green-600 text-white rounded">
                                        Recommended
                                    </span>
                                @elseif(optional($guard->vetting)->recommendation == 'preliminary_recommendation')
                                    <span class="px-2 py-1 bg-blue-600 text-white rounded">
                                        Preliminary Recommendation
                                    </span>
                                @elseif(optional($guard->vetting)->recommendation == 'not_recommended')
                                    <span class="px-2 py-1 bg-red-600 text-white rounded">
                                        Not Recommended
                                    </span>
                                @else
                                    <span class="text-gray-500">---</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="p-3 flex gap-2">

                                <a href="{{ route('admin.guards.show', $guard->id) }}"
                                class="bg-gray-600 text-white px-3 py-1 rounded">
                                    View
                                </a>

                                <a href="{{ route('admin.guards.vetting.create', $guard->id) }}"
                                class="bg-blue-600 text-white px-3 py-1 rounded">
                                    Vet
                                </a>

                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-gray-500">
                                No guards found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="mt-4">
            {{ $guards->links() }}
        </div>

    </div>
@endsection