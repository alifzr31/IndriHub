@php
    $pColor = 'bg-'.$todo->priority->color().'-100 text-'.$todo->priority->color().'-600';
    $pBorder = 'border-l-'.$todo->priority->color().'-500';
    $isDone = !is_null($todo->finish_date);
    $canMove = auth()->user()->can('move-todo') && !$isDone;
@endphp

<div id="task-card-{{ $todo->id }}"
    class="bg-white rounded-xl shadow-sm border border-slate-100 p-4 border-l-4 {{ $pBorder }} flex flex-col gap-3 transition-all hover:shadow-md {{ $canMove ? 'cursor-grab active:cursor-grabbing' : 'cursor-default' }}"
    draggable="{{ $canMove ? 'true' : 'false' }}" ondragstart="drag(event, '{{ $todo->id }}')"
    ondragend="dragEnd(event)">

    <div class="flex items-start justify-between gap-2">
        <div class="flex flex-col gap-2">
            <span class="w-fit px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $pColor }}">
                <i class="mgc mgc-flag-core-regular text-xs"></i>
                {{ $todo->priority->label() }}
            </span>
            <p id="task-text-{{ $todo->id }}"
                class="text-sm font-semibold {{ $isDone ? 'text-slate-400 line-through' : 'text-slate-700' }}">
                {{ $todo->task }}
            </p>
        </div>
    </div>
    <div class="flex items-center justify-between mt-1 pt-3 border-t border-slate-50">
        <div
            class="flex items-center gap-1.5 text-xs font-medium {{ $todo->is_overdue ? 'text-red-500' : 'text-slate-400' }}">
            <i class="mgc mgc-time-core-regular text-sm"></i>
            {{ $todo->translated_due_date }}
        </div>
        <div class="flex items-center gap-2">
            <!-- Edit Button -->
            @can('edit-todo')
                <button type="button"
                    onclick="openEditTodoModal('{{ $todo->id }}', '{{ addslashes($todo->task) }}', '{{ $todo->priority }}', '{{ $todo->formatted_due_date_for_input }}')"
                    class="p-1.5 rounded-lg transition-colors flex items-center justify-center bg-slate-100 text-slate-400 hover:text-blue-600 hover:bg-blue-50"
                    title="Edit Tugas">
                    <i class="mgc mgc-edit-2-core-regular text-sm"></i>
                </button>
            @endcan
            <!-- Check Button -->
            @can('complete-todo')
                <button type="button" id="check-btn-{{ $todo->id }}"
                    onclick="toggleTodoStatus('{{ $todo->id }}', this)"
                    class="p-1.5 rounded-lg transition-colors flex items-center justify-center {{ $isDone ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50' }}"
                    title="Tandai Selesai" data-done="{{ $isDone ? '1' : '0' }}">
                    @if ($isDone)
                        <i class="mgc mgc-check-core-regular text-sm"></i>
                    @else
                        <i class="mgc mgc-square-core-regular text-sm"></i>
                    @endif
                </button>
            @endcan
            <!-- Delete Button -->
            @can('delete-todo')
                <button type="button" onclick="deleteTodo('{{ $todo->id }}', this)"
                    class="p-1.5 rounded-lg transition-colors flex items-center justify-center bg-slate-100 text-slate-400 hover:text-red-600 hover:bg-red-50"
                    title="Hapus Tugas">
                    <i class="mgc mgc-delete-2-core-regular text-sm"></i>
                </button>
            @endcan
        </div>
    </div>
</div>
