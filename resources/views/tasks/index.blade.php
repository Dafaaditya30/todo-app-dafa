@extends('layouts.app')

@section('content')

<div class="mb-10">

    <a href="{{ route('todolists.index') }}" 
       class="text-gray-400 font-medium hover:text-white transition">
        ← Kembali ke Daftar Projek
    </a>

    <div class="mt-5">
        <h1 class="text-4xl font-semibold text-white tracking-wide">
            {{ $todolist->title }}
        </h1>

        @if($todolist->description)
            <p class="text-gray-400 mt-2 text-lg leading-relaxed">
                {{ $todolist->description }}
            </p>
        @endif

        <button onclick="openModal('addTaskModal')"
            class="mt-6 px-6 py-2.5 rounded-xl font-semibold text-black
                   bg-white hover:bg-gray-200 active:scale-95
                   shadow-[0_0_15px_rgba(255,255,255,0.3)]
                   transition">
            + Tambah Tugas
        </button>
    </div>
</div>


<!-- TASKS LIST -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-10">

    <!-- TODO -->
    <div>
        <h2 class="text-xl font-semibold mb-4 text-white border-l-4 border-purple-400 pl-3">
            Belum Dikerjakan
        </h2>
        <div class="space-y-4" data-status="todo">
            @foreach($tasks->where('status','todo')->sortBy('position') as $task)
                @include('tasks.partials.card', ['task' => $task])
            @endforeach
        </div>
    </div>

    <!-- IN PROGRESS -->
    <div>
        <h2 class="text-xl font-semibold mb-4 text-white border-l-4 border-blue-400 pl-3">
            Sedang Dikerjakan
        </h2>
        <div class="space-y-4" data-status="in_progress">
            @foreach($tasks->where('status','in_progress')->sortBy('position') as $task)
                @include('tasks.partials.card', ['task' => $task])
            @endforeach
        </div>
    </div>

    <!-- DONE -->
    <div>
        <h2 class="text-xl font-semibold mb-4 text-white border-l-4 border-green-400 pl-3">
            Selesai
        </h2>
        <div class="space-y-4" data-status="done">
            @foreach($tasks->where('status','done')->sortBy('position') as $task)
                @include('tasks.partials.card', ['task' => $task])
            @endforeach
        </div>
    </div>

</div>


<!-- MODAL TAMBAH TUGAS -->
<div id="addTaskModal" 
     class="fixed inset-0 bg-black/70 backdrop-blur-xl flex items-center justify-center hidden z-50">

    <div class="bg-black/40 border border-white/10 backdrop-blur-2xl 
                max-w-md w-full rounded-2xl shadow-2xl p-7 space-y-5">

        <h2 class="text-xl font-semibold text-white tracking-wide">
            Buat Tugas
        </h2>

        <form method="POST" action="{{ route('todolists.tasks.store', $todolist->id) }}" class="space-y-4">
            @csrf

            <input name="title" placeholder="Nama Tugas" required 
                   class="w-full border border-white/20 rounded-xl px-4 py-2.5 bg-black/30 text-white 
                          focus:border-purple-400 outline-none transition">

            <textarea name="description" placeholder="Deskripsi (opsional)"
                      class="w-full border border-white/20 rounded-xl px-4 py-2.5 bg-black/30 text-white 
                             focus:border-purple-400 outline-none transition"></textarea>

            <select name="priority"
                    class="w-full border border-white/20 rounded-xl px-4 py-2.5 bg-black/30 text-white 
                           focus:border-purple-400 outline-none transition">
                <option value="low">Rendah</option>
                <option value="medium" selected>Menengah</option>
                <option value="high">Tinggi</option>
            </select>

            <input type="date" name="deadline"
                   class="w-full border border-white/20 rounded-xl px-4 py-2.5 bg-black/30 text-white
                          focus:border-purple-400 outline-none transition">

            <div class="flex justify-end gap-3 pt-3">

                <button type="button" onclick="closeModal('addTaskModal')"
                        class="px-4 py-2 bg-black/20 border border-white/20 text-white rounded-xl 
                               hover:bg-white/10 transition">
                    Batal
                </button>

                <button class="px-5 py-2 bg-white text-black rounded-xl hover:bg-gray-200 
                               shadow-[0_0_10px_rgba(255,255,255,0.2)] transition">
                    Simpan
                </button>

            </div>
        </form>

    </div>

</div>


<script>
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
}
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}
</script>

<style>
body { 
    background-color: #000;
}
</style>

@endsection
