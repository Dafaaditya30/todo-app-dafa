<div class="rounded-2xl p-5 bg-black/30 backdrop-blur-xl border border-white/10 shadow-xl hover:border-purple-400/40 transition duration-300">

    <!-- TITLE -->
    <h3 class="text-lg font-semibold text-white tracking-wide">
        {{ $task->title }}
    </h3>

    <!-- DESCRIPTION -->
    @if($task->description)
        <p class="text-gray-300 text-sm mt-1 leading-relaxed">
            {{ $task->description }}
        </p>
    @endif

    <!-- TAGS -->
    <div class="mt-3 flex flex-wrap gap-2">

        <!-- PRIORITY -->
        <span class="px-2 py-1 text-xs rounded-full bg-white/10 text-purple-300 border border-purple-400/30 backdrop-blur">
            {{ ucfirst($task->priority) }}
        </span>

        <!-- DEADLINE -->
        @if($task->deadline)
            <span class="px-2 py-1 text-xs rounded-full bg-white/10 text-blue-300 border border-blue-400/30 backdrop-blur">
                {{ \Carbon\Carbon::parse($task->deadline)->format('d M') }}
            </span>
        @endif

    </div>

    <!-- BUTTON PINDAH STATUS -->
    <div class="mt-4 flex flex-wrap gap-2">

        @php
            $statuses = [
                'todo' => 'Belum Dikerjakan',
                'in_progress' => 'Sedang Dikerjakan',
                'done' => 'Selesai'
            ];
        @endphp

        @foreach($statuses as $value => $label)
            @if($task->status !== $value)
                <form method="POST" 
                      action="{{ route('todolists.tasks.move', [$task->todo_list_id, $task->id]) }}">
                    @csrf
                    <input type="hidden" name="status" value="{{ $value }}">
                    
                    <button 
                        class="text-xs px-3 py-1.5 rounded-lg bg-white/10 text-white border border-gray-500/20 hover:bg-white/20 transition duration-200 backdrop-blur">
                        {{ $label }}
                    </button>
                </form>
            @endif
        @endforeach

    </div>

    <!-- ACTIONS (EDIT + DELETE) -->
    <div class="flex justify-end gap-4 mt-5">

        <!-- EDIT -->
        <button 
            onclick='openEditTask(
                {{ $task->id }},
                {!! json_encode($task->title) !!},
                {!! json_encode($task->description) !!},
                "{{ $task->status }}",
                "{{ $task->priority }}",
                "{{ $task->deadline }}"
            )'
            class="text-sm text-purple-300 hover:text-purple-400 transition">
            Edit
        </button>

        <!-- DELETE -->
        <form action="{{ route('todolists.tasks.destroy', [$task->todo_list_id, $task->id]) }}" 
              method="POST" 
              onsubmit="return confirm('Hapus task ini?')" 
              class="flex">
            @csrf
            @method('DELETE')

            <button class="text-sm text-red-300 hover:text-red-400 transition">
                Hapus
            </button>
        </form>

    </div>

</div>
