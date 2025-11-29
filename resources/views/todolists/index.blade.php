@extends('layouts.app')

@section('content')

<div class="min-h-screen px-6 py-12 text-white">

    <!-- Header -->
    <div class="flex items-center justify-between mb-12">
        <h1 class="text-4xl font-semibold tracking-wide text-white">
            Tugas Saya
        </h1>

        <button 
            onclick="openModal('addListModal')"
            class="px-6 py-2.5 rounded-xl font-semibold text-black 
                   bg-white hover:bg-gray-200 active:scale-95
                   shadow-[0_0_12px_rgba(255,255,255,0.3)]
                   transition">
            + Tambah Tugas Baru
        </button>
    </div>

    <!-- GRID LIST -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

        @foreach ($lists as $list)
        <div class="rounded-2xl p-6 
                    bg-black/40 backdrop-blur-xl 
                    border border-white/10 
                    shadow-[0_0_15px_rgba(255,255,255,0.05)]
                    hover:shadow-[0_0_25px_rgba(255,255,255,0.12)]
                    transition">

            <div class="w-3 h-3 rounded-full mb-4 
                        {{ $list->status === 'active' ? 'bg-green-400' : 'bg-gray-500' }}">
            </div>

            <h2 class="text-xl font-semibold text-white mb-2">
                {{ $list->title }}
            </h2>

            @if($list->description)
                <p class="text-gray-300 text-sm leading-relaxed mb-4">
                    {{ $list->description }}
                </p>
            @endif

            <span class="inline-block text-xs px-3 py-1 rounded-full 
                         bg-white/10 text-gray-200 border border-white/10">
                {{ $list->status === 'active' ? 'Aktif' : 'Arsip' }}
            </span>

            <div class="flex items-center justify-between mt-6">

                <a href="{{ route('todolists.tasks.index', $list->id) }}" 
                   class="text-white font-medium hover:text-purple-300 transition">
                    Buka
                </a>

                <button 
                    onclick="openEditList(
                        {{ $list->id }},
                        '{{ e($list->title) }}',
                        '{{ e($list->description) }}',
                        '{{ $list->status }}'
                    )"
                    class="text-gray-300 font-medium hover:text-white transition">
                    Edit
                </button>

                <form action="{{ route('todolists.destroy', $list->id) }}" 
                      method="POST" 
                      onsubmit="return confirm('Hapus projek ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-400 font-medium hover:text-red-200 transition">
                        Hapus
                    </button>
                </form>

            </div>

        </div>
        @endforeach

    </div>
</div>


<!-- Modal Tambah Projek -->
<div id="addListModal"
     class="fixed inset-0 bg-black/70 backdrop-blur-xl flex items-center justify-center z-50 hidden">

    <div class="bg-black/40 border border-white/10 backdrop-blur-2xl 
                w-full max-w-md rounded-2xl shadow-2xl p-8 space-y-6">

        <h2 class="text-xl font-semibold text-white text-center">
            Tambah Tugas Baru
        </h2>

        <form method="POST" action="{{ route('todolists.store') }}" class="space-y-5">
            @csrf

            <div class="relative">
                <span class="absolute left-3 top-3 text-gray-400"></span>
                <input name="title" type="text" placeholder="Nama Projek" required
                    class="w-full pl-10 border border-white/20 rounded-xl px-4 py-3 
                           bg-black/30 text-white focus:border-purple-400 outline-none transition">
            </div>

            <div class="relative">
                <span class="absolute left-3 top-3 text-gray-400"></span>
                <textarea name="description" placeholder="Deskripsi (opsional)"
                    class="w-full pl-10 border border-white/20 rounded-xl px-4 py-3 
                           bg-black/30 text-white focus:border-purple-400 outline-none transition"></textarea>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('addListModal')" 
                    class="px-4 py-2 rounded-xl bg-white/10 border border-white/20 text-white 
                           hover:bg-white/20 transition">
                    Batal
                </button>

                <button class="px-5 py-2 rounded-xl bg-white text-black hover:bg-gray-200 
                               shadow-[0_0_10px_rgba(255,255,255,0.3)] transition">
                    Simpan
                </button>
            </div>
        </form>

    </div>
</div>


<!-- Modal Edit Projek -->
<div id="editListModal"
     class="fixed inset-0 bg-black/70 backdrop-blur-xl flex items-center justify-center z-50 hidden">

    <div class="bg-black/40 border border-white/10 backdrop-blur-2xl 
                w-full max-w-md rounded-2xl shadow-2xl p-8 space-y-6">
        
        <h2 class="text-xl font-semibold text-white text-center">Edit Tugas</h2>

        <form method="POST" id="editListForm" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="relative">
                <span class="absolute left-3 top-3 text-gray-400"></span>
                <input id="edit_title" name="title" type="text" required
                    class="w-full pl-10 border border-white/20 rounded-xl px-4 py-3 
                           bg-black/30 text-white focus:border-purple-400 outline-none transition">
            </div>

            <div class="relative">
                <span class="absolute left-3 top-3 text-gray-400"></span>
                <textarea id="edit_description" name="description"
                    class="w-full pl-10 border border-white/20 rounded-xl px-4 py-3 
                           bg-black/30 text-white focus:border-purple-400 outline-none transition"></textarea>
            </div>

            <select id="edit_status" name="status"
                class="w-full border border-white/20 rounded-xl px-4 py-3 
                       bg-black/30 text-white focus:border-purple-400 outline-none transition">
                <option value="active">Aktif</option>
                <option value="archived">Arsip</option>
            </select>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal('editListModal')" 
                    class="px-4 py-2 rounded-xl bg-white/10 border border-white/20 text-white 
                           hover:bg-white/20 transition">
                    Batal
                </button>

                <button class="px-5 py-2 rounded-xl bg-white text-black hover:bg-gray-200 
                               shadow-[0_0_10px_rgba(255,255,255,0.3)] transition">
                    Perbarui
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

function openEditList(id, title, description, status) {
    document.getElementById('edit_title').value = title;
    document.getElementById('edit_description').value = description || '';
    document.getElementById('edit_status').value = status;

    document.getElementById('editListForm').action = `/todolists/${id}`;

    openModal('editListModal');
}
</script>

@endsection
