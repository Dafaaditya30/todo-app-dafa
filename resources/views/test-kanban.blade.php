@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Tes Kanban</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- Kolom 1 -->
    <div id="col1" class="kanban-col">
        <div class="test-card" data-id="1">Tugas 1</div>
        <div class="test-card" data-id="2">Tugas 2</div>
    </div>

    <!-- Kolom 2 -->
    <div id="col2" class="kanban-col">
        <div class="test-card" data-id="3">Tugas 3</div>
    </div>

    <!-- Kolom 3 -->
    <div id="col3" class="kanban-col">
        <div class="test-card" data-id="4">Tugas 4</div>
    </div>

</div>

@endsection


@push('styles')
<style>
    .kanban-col {
        background: #f3f4f6; /* bg-gray-100 */
        border-radius: 10px;
        padding: 16px;
        min-height: 220px;
        border: 1px solid #ddd;
    }

    .test-card {
        background: #ffffff;
        border: 1px solid #d1d5db; /* gray-300 */
        padding: 12px 14px;
        border-radius: 10px;
        cursor: grab;
        font-weight: 500;
        transition: 0.2s ease;
    }

    .test-card:hover {
        background: #f9fafb;
    }

    .test-card:active {
        cursor: grabbing;
    }

    .sortable-ghost {
        opacity: 0.4;
    }
</style>
@endpush


@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

<script>
    // Inisialisasi drag & drop pada tiap kolom
    ['col1', 'col2', 'col3'].forEach(id => {
        new Sortable(document.getElementById(id), {
            group: 'kanban-test',
            animation: 150,
            ghostClass: 'sortable-ghost',
        });
    });
</script>
@endpush
