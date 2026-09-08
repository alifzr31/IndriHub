<x-layouts.app title="List To Do Tim - IndriHub">

    <div class="max-w-full mx-auto pb-6 h-full flex flex-col">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-task-2-core-regular text-indigo-600"></i>
                    To Do
                </h1>
                <p class="text-sm text-slate-500">
                    Manajemen tugas kolaboratif
                    ({{ $users->count() }} Anggota)
                </p>
            </div>

            <form action="{{ route('todos.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <select name="member" onchange="this.form.submit()"
                    class="border-slate-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm text-slate-600 py-2">
                    <option value="">Semua Anggota</option>
                    @if (isset($allUsers))
                        @foreach ($allUsers as $u)
                            <option value="{{ $u->id }}" {{ request('member') == $u->id ? 'selected' : '' }}>
                                {{ $u->name }}</option>
                        @endforeach
                    @endif
                </select>
                <select name="status" onchange="this.form.submit()"
                    class="border-slate-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm text-slate-600 py-2">
                    <option value="">Semua Status</option>
                    <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Selesai</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Belum Selesai
                    </option>
                </select>
                <select name="sort" onchange="this.form.submit()"
                    class="border-slate-200 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm text-slate-600 py-2">
                    <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Terbaru
                    </option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                    <option value="priority_desc" {{ request('sort') == 'priority_desc' ? 'selected' : '' }}>Prioritas
                        (High - Low)</option>
                    <option value="priority_asc" {{ request('sort') == 'priority_asc' ? 'selected' : '' }}>Prioritas
                        (Low - High)</option>
                </select>
            </form>
        </div>

        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-lg bg-emerald-50 p-4 border border-emerald-200">
                <i class="mgc mgc-check-circle-core-regular text-emerald-500 text-xl shrink-0"></i>
                <p class="text-sm text-emerald-700 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @php
            $themes = [
                [
                    'border' => 'border-blue-100',
                    'border_top' => 'border-t-blue-500',
                    'bg_soft' => 'bg-blue-50',
                    'text_strong' => 'text-blue-600',
                    'text_soft' => 'text-blue-500',
                    'badge_bg' => 'bg-blue-100',
                    'btn_border' => 'border-blue-300',
                    'btn_text' => 'text-blue-600',
                    'btn_hover' => 'hover:bg-blue-50',
                    'progress_bg' => 'bg-blue-100',
                    'progress_fill' => 'bg-blue-500',
                ],
                [
                    'border' => 'border-purple-100',
                    'border_top' => 'border-t-purple-500',
                    'bg_soft' => 'bg-purple-50',
                    'text_strong' => 'text-purple-600',
                    'text_soft' => 'text-purple-500',
                    'badge_bg' => 'bg-purple-100',
                    'btn_border' => 'border-purple-300',
                    'btn_text' => 'text-purple-600',
                    'btn_hover' => 'hover:bg-purple-50',
                    'progress_bg' => 'bg-purple-100',
                    'progress_fill' => 'bg-purple-500',
                ],
                [
                    'border' => 'border-pink-100',
                    'border_top' => 'border-t-pink-500',
                    'bg_soft' => 'bg-pink-50',
                    'text_strong' => 'text-pink-600',
                    'text_soft' => 'text-pink-500',
                    'badge_bg' => 'bg-pink-100',
                    'btn_border' => 'border-pink-300',
                    'btn_text' => 'text-pink-600',
                    'btn_hover' => 'hover:bg-pink-50',
                    'progress_bg' => 'bg-pink-100',
                    'progress_fill' => 'bg-pink-500',
                ],
                [
                    'border' => 'border-emerald-100',
                    'border_top' => 'border-t-emerald-500',
                    'bg_soft' => 'bg-emerald-50',
                    'text_strong' => 'text-emerald-600',
                    'text_soft' => 'text-emerald-500',
                    'badge_bg' => 'bg-emerald-100',
                    'btn_border' => 'border-emerald-300',
                    'btn_text' => 'text-emerald-600',
                    'btn_hover' => 'hover:bg-emerald-50',
                    'progress_bg' => 'bg-emerald-100',
                    'progress_fill' => 'bg-emerald-500',
                ],
                [
                    'border' => 'border-orange-100',
                    'border_top' => 'border-t-orange-500',
                    'bg_soft' => 'bg-orange-50',
                    'text_strong' => 'text-orange-600',
                    'text_soft' => 'text-orange-500',
                    'badge_bg' => 'bg-orange-100',
                    'btn_border' => 'border-orange-300',
                    'btn_text' => 'text-orange-600',
                    'btn_hover' => 'hover:bg-orange-50',
                    'progress_bg' => 'bg-orange-100',
                    'progress_fill' => 'bg-orange-500',
                ],
            ];
        @endphp

        <!-- Kanban Board Area -->
        <div class="flex-1 overflow-x-auto pb-4">
            <div class="flex items-start gap-6 min-w-max">

                @foreach ($users as $index => $user)
                    @php
                        $theme = $themes[$index % count($themes)];
                        $totalTasks = $user->total_todos_count ?? 0;
                        $completedTasks = $user->completed_todos_count ?? 0;
                        $progressPercent = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
                    @endphp

                    <!-- Kanban Column -->
                    <div class="w-80 flex flex-col gap-4 bg-white/50 rounded-2xl shadow-sm border border-slate-100 border-t-4 {{ $theme['border_top'] }} p-4 kanban-column"
                        data-user-id="{{ $user->id }}">

                        <!-- Column Header -->
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <!-- Avatar -->
                                <div
                                    class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm {{ $theme['bg_soft'] }} {{ $theme['text_strong'] }}">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <h3 class="font-bold text-slate-800">{{ $user->name }}</h3>
                            </div>

                            <div class="flex items-center gap-2">
                                <span id="task-count-{{ $user->id }}"
                                    class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $theme['badge_bg'] }} {{ $theme['text_strong'] }}">
                                    {{ $totalTasks }}
                                </span>
                                <!-- <button class="text-red-400 hover:text-red-600 transition-colors p-1" title="Hapus Anggota">
                                    <i class="mgc mgc-delete-2-core-regular"></i>
                                </button> -->
                            </div>
                        </div>

                        <!-- Progress -->
                        <div class="flex flex-col gap-1.5">
                            <div id="progress-text-{{ $user->id }}"
                                class="flex justify-end text-[10px] font-medium text-slate-500"
                                data-total="{{ $totalTasks }}" data-completed="{{ $completedTasks }}">
                                {{ $progressPercent }}% Selesai ({{ $completedTasks }}/{{ $totalTasks }})
                            </div>
                            <div class="w-full h-1.5 rounded-full {{ $theme['progress_bg'] }} overflow-hidden">
                                <div id="progress-bar-{{ $user->id }}"
                                    class="h-full {{ $theme['progress_fill'] }} transition-all duration-500"
                                    style="width: {{ $progressPercent }}%"></div>
                            </div>
                        </div>

                        <!-- Add Task Button -->
                        @can('create-todo')
                            <button type="button"
                                onclick="openTodoModal('{{ $user->id }}', '{{ addslashes($user->name) }}')"
                                class="w-full py-2 border border-dashed rounded-xl text-sm font-medium transition-colors flex items-center justify-center gap-2 {{ $theme['btn_border'] }} {{ $theme['btn_text'] }} {{ $theme['btn_hover'] }}">
                                <i class="mgc mgc-add-core-regular text-lg"></i>
                                Tambah Tugas
                            </button>
                        @endcan

                        <!-- Task List -->
                        <div id="task-list-{{ $user->id }}"
                            class="flex flex-col gap-3 mt-1 min-h-[50px] rounded-xl transition-colors duration-200"
                            ondragover="allowDrop(event)" ondrop="drop(event, '{{ $user->id }}')">
                            @foreach ($user->todos as $todo)
                                @include('todos._card', ['todo' => $todo])
                            @endforeach

                            <div id="empty-state-{{ $user->id }}"
                                class="py-8 flex-col items-center justify-center text-slate-400 {{ $user->todos->isEmpty() ? 'flex' : 'hidden' }}">
                                <i class="mgc mgc-sleep-core-regular text-3xl mb-2 opacity-50"></i>
                                <p class="text-xs font-medium">Belum ada tugas</p>
                            </div>
                        </div>

                    </div>
                @endforeach

            </div>
        </div>
    </div>

    <!-- Modal Tambah Tugas -->
    <div id="todo-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-full max-h-full bg-slate-900/50 backdrop-blur-sm transition-opacity">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-2xl shadow-xl">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                    <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                        <i class="mgc mgc-add-core-regular text-blue-600"></i>
                        Tambah Tugas Baru
                    </h3>
                    <button type="button" onclick="closeTodoModal()"
                        class="text-slate-400 bg-transparent hover:bg-slate-100 hover:text-slate-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center transition-colors">
                        <i class="mgc mgc-close-core-regular text-lg"></i>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="p-4 md:p-5">
                    <form id="todo-form" action="{{ route('todos.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="user_id" id="modal-user-id">

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-slate-700 mb-1">Ditugaskan Kepada</label>
                            <div class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-600 font-medium"
                                id="modal-user-name">
                                -
                            </div>
                        </div>

                        <x-textarea id="task" label="Deskripsi Tugas" name="task" rows="3"
                            placeholder="Tuliskan detail tugas..." required></x-textarea>

                        <x-select id="priority" label="Prioritas" name="priority" required>
                            @foreach (\App\Enums\TodoPriority::cases() as $case)
                                <option value="{{ $case->value }}">{{ $case->label() }}</option>
                            @endforeach
                        </x-select>

                        <x-input id="due_date" type="datetime-local" label="Batas Waktu (Due Date)"
                            name="due_date" />

                        <button type="submit"
                            class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition-all">
                            Simpan Tugas
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Tugas -->
    <div id="edit-todo-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-full max-h-full bg-slate-900/50 backdrop-blur-sm transition-opacity">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-2xl shadow-xl">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                    <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                        <i class="mgc mgc-edit-2-core-regular text-blue-600"></i>
                        Edit Tugas
                    </h3>
                    <button type="button" onclick="closeEditTodoModal()"
                        class="text-slate-400 bg-transparent hover:bg-slate-100 hover:text-slate-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center transition-colors">
                        <i class="mgc mgc-close-core-regular text-lg"></i>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="p-4 md:p-5">
                    <form id="edit-todo-form" action="" method="POST">
                        @csrf
                        @method('PUT')

                        <x-textarea id="edit_task" label="Deskripsi Tugas" name="task" rows="3"
                            placeholder="Tuliskan detail tugas..." required></x-textarea>

                        <x-select id="edit_priority" label="Prioritas" name="priority" required>
                            @foreach (\App\Enums\TodoPriority::cases() as $case)
                                <option value="{{ $case->value }}">{{ $case->label() }}</option>
                            @endforeach
                        </x-select>

                        <x-input id="edit_due_date" type="datetime-local" label="Batas Waktu (Due Date)"
                            name="due_date" />

                        <button type="submit"
                            class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition-all">
                            Perbarui Tugas
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Create Modal Logic
            const modal = document.getElementById('todo-modal');
            const userIdInput = document.getElementById('modal-user-id');
            const userNameDisplay = document.getElementById('modal-user-name');

            function openTodoModal(userId, userName) {
                userIdInput.value = userId;
                userNameDisplay.textContent = userName;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                // reset form
                document.getElementById('task').value = '';
                document.getElementById('priority').value = 'low';
                document.getElementById('due_date').value = '';
            }

            function closeTodoModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            // Edit Modal Logic
            const editModal = document.getElementById('edit-todo-modal');
            const editForm = document.getElementById('edit-todo-form');

            function openEditTodoModal(todoId, task, priority, dueDate) {
                editForm.action = `/todos/${todoId}`;
                document.getElementById('edit_task').value = task;
                document.getElementById('edit_priority').value = priority;
                document.getElementById('edit_due_date').value = dueDate;

                editModal.classList.remove('hidden');
                editModal.classList.add('flex');
            }

            function closeEditTodoModal() {
                editModal.classList.add('hidden');
                editModal.classList.remove('flex');
            }

            // Progress Bar Updater
            function updateProgress(userId, completedChange, totalChange) {
                const textElement = document.getElementById('progress-text-' + userId);
                const barElement = document.getElementById('progress-bar-' + userId);
                const countBadge = document.getElementById('task-count-' + userId);

                if (!textElement || !barElement) return;

                let total = parseInt(textElement.getAttribute('data-total')) + totalChange;
                let completed = parseInt(textElement.getAttribute('data-completed')) + completedChange;

                if (total < 0) total = 0;
                if (completed < 0) completed = 0;

                textElement.setAttribute('data-total', total);
                textElement.setAttribute('data-completed', completed);

                if (countBadge) {
                    countBadge.textContent = total;
                }

                const percent = total > 0 ? Math.round((completed / total) * 100) : 0;

                textElement.textContent = `${percent}% Selesai (${completed}/${total})`;
                barElement.style.width = `${percent}%`;
            }

            // Empty State Updater
            function toggleEmptyState(userId) {
                const list = document.getElementById('task-list-' + userId);
                const emptyState = document.getElementById('empty-state-' + userId);
                if (!list || !emptyState) return;

                const tasksCount = list.querySelectorAll('[id^="task-card-"]').length;

                if (tasksCount === 0) {
                    emptyState.classList.remove('hidden');
                    emptyState.classList.add('flex');
                } else {
                    emptyState.classList.remove('flex');
                    emptyState.classList.add('hidden');
                }
            }

            // Toggle Done Status Logic (AJAX)
            async function toggleTodoStatus(todoId, btnElement) {
                // Prevent double click
                if (btnElement.disabled) return;

                const userId = btnElement.closest('.kanban-column').getAttribute('data-user-id');
                const isDone = btnElement.getAttribute('data-done') === '1';
                const textElement = document.getElementById('task-text-' + todoId);

                // Set loading state
                const originalIconHtml = btnElement.innerHTML;
                btnElement.disabled = true;
                btnElement.innerHTML = '<i class="mgc mgc-loading-3-core-regular text-sm animate-spin"></i>';
                btnElement.classList.add('opacity-70', 'cursor-not-allowed');

                try {
                    const response = await fetch(`/todos/${todoId}/toggle`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        // Update UI state based on new status
                        if (data.is_done) {
                            btnElement.setAttribute('data-done', '1');
                            btnElement.className =
                                'p-1.5 rounded-lg transition-colors flex items-center justify-center bg-emerald-100 text-emerald-600';
                            btnElement.innerHTML = '<i class="mgc mgc-check-core-regular text-sm"></i>';

                            textElement.classList.remove('text-slate-700');
                            textElement.classList.add('text-slate-400', 'line-through');

                            // Disable drag
                            const card = document.getElementById('task-card-' + todoId);
                            card.setAttribute('draggable', 'false');
                            card.classList.remove('cursor-grab', 'active:cursor-grabbing');
                            card.classList.add('cursor-default');

                            updateProgress(userId, 1, 0);
                        } else {
                            btnElement.setAttribute('data-done', '0');
                            btnElement.className =
                                'p-1.5 rounded-lg transition-colors flex items-center justify-center bg-slate-100 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50';
                            btnElement.innerHTML = '<i class="mgc mgc-square-core-regular text-sm"></i>';

                            textElement.classList.remove('text-slate-400', 'line-through');
                            textElement.classList.add('text-slate-700');

                            // Enable drag only if user has permission
                            @can('move-todo')
                                const card = document.getElementById('task-card-' + todoId);
                                card.setAttribute('draggable', 'true');
                                card.classList.remove('cursor-default');
                                card.classList.add('cursor-grab', 'active:cursor-grabbing');
                            @endcan

                            updateProgress(userId, -1, 0);
                        }
                    } else {
                        // Revert on failure
                        btnElement.innerHTML = originalIconHtml;
                        alert('Gagal memperbarui status tugas.');
                    }
                } catch (error) {
                    console.error(error);
                    btnElement.innerHTML = originalIconHtml;
                    alert('Terjadi kesalahan jaringan.');
                } finally {
                    btnElement.disabled = false;
                    btnElement.classList.remove('opacity-70', 'cursor-not-allowed');
                }
            }

            // Delete Logic (AJAX)
            async function deleteTodo(todoId, btnElement) {
                if (!confirm('Yakin ingin menghapus tugas ini?')) return;

                if (btnElement.disabled) return;

                const userId = btnElement.closest('.kanban-column').getAttribute('data-user-id');
                const originalIconHtml = btnElement.innerHTML;
                btnElement.disabled = true;
                btnElement.innerHTML = '<i class="mgc mgc-loading-3-core-regular text-sm animate-spin"></i>';
                btnElement.classList.add('opacity-70', 'cursor-not-allowed');

                try {
                    const response = await fetch(`/todos/${todoId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        const checkBtn = document.getElementById('check-btn-' + todoId);
                        const wasDone = checkBtn && checkBtn.getAttribute('data-done') === '1';

                        // remove card smoothly
                        const card = document.getElementById('task-card-' + todoId);
                        if (card) {
                            card.remove();
                        }

                        // update progress
                        updateProgress(userId, wasDone ? -1 : 0, -1);
                        toggleEmptyState(userId);
                    } else {
                        btnElement.innerHTML = originalIconHtml;
                        alert('Gagal menghapus tugas.');
                        btnElement.disabled = false;
                        btnElement.classList.remove('opacity-70', 'cursor-not-allowed');
                    }
                } catch (error) {
                    console.error(error);
                    btnElement.innerHTML = originalIconHtml;
                    alert('Terjadi kesalahan jaringan.');
                    btnElement.disabled = false;
                    btnElement.classList.remove('opacity-70', 'cursor-not-allowed');
                }
            }

            // --- Drag and Drop Logic ---
            function drag(ev, todoId) {
                ev.dataTransfer.setData("text/plain", todoId);
                ev.dataTransfer.effectAllowed = "move";
                // Set opacity after a tick so the dragged ghost image remains opaque
                setTimeout(() => {
                    ev.target.classList.add('opacity-50');
                }, 0);
            }

            function dragEnd(ev) {
                ev.target.classList.remove('opacity-50');
                // Remove highlight from all columns
                document.querySelectorAll('[id^="task-list-"]').forEach(list => {
                    list.classList.remove('bg-slate-100');
                });
            }

            function allowDrop(ev) {
                ev.preventDefault();
                ev.dataTransfer.dropEffect = "move";
                // Highlight the target column
                const taskList = ev.target.closest('[id^="task-list-"]');
                if (taskList) {
                    taskList.classList.add('bg-slate-100');
                }
            }

            async function drop(ev, targetUserId) {
                ev.preventDefault();

                const taskListElement = ev.target.closest('[id^="task-list-"]');
                if (taskListElement) {
                    taskListElement.classList.remove('bg-slate-100');
                }

                const todoId = ev.dataTransfer.getData("text/plain");
                if (!todoId) return;

                const card = document.getElementById('task-card-' + todoId);
                if (!card) return;

                // Check if draggable (if done, should not be droppable, but dragstart already prevents it, extra safety here)
                if (card.getAttribute('draggable') === 'false') return;

                const sourceUserId = card.closest('.kanban-column').getAttribute('data-user-id');
                if (sourceUserId === targetUserId) return; // Dropped in the same column

                const targetList = document.getElementById('task-list-' + targetUserId);

                // Move the card in the DOM immediately for instant feedback
                targetList.appendChild(card);

                // Is it completed?
                const checkBtn = document.getElementById('check-btn-' + todoId);
                const isDone = checkBtn && checkBtn.getAttribute('data-done') === '1' ? 1 : 0;

                // Update Progress locally
                updateProgress(sourceUserId, isDone ? -1 : 0, -1);
                updateProgress(targetUserId, isDone ? 1 : 0, 1);

                toggleEmptyState(sourceUserId);
                toggleEmptyState(targetUserId);

                // Persist to backend
                try {
                    const response = await fetch(`/todos/${todoId}/move`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            user_id: targetUserId
                        })
                    });

                    const data = await response.json();
                    if (!data.success) {
                        throw new Error('Failed backend response');
                    }
                } catch (error) {
                    console.error(error);
                    alert('Gagal memindahkan tugas.');
                    // Revert locally by reloading
                    window.location.reload();
                }
            }

            // --- Real-time Create & Edit Logic ---
            document.getElementById('todo-form').addEventListener('submit', async function(e) {
                e.preventDefault();
                const form = e.target;
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;

                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="mgc mgc-loading-3-core-regular animate-spin"></i> Menyimpan...';

                const formData = new FormData(form);
                const userId = formData.get('user_id');

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const data = await response.json();
                    if (data.success) {
                        closeTodoModal();
                        // Append HTML to the correct column
                        const targetList = document.getElementById('task-list-' + userId);
                        targetList.insertAdjacentHTML('beforeend', data.html);

                        // Update progress
                        updateProgress(userId, 0, 1);
                        toggleEmptyState(userId);

                        // Reset form
                        form.reset();
                    } else {
                        alert('Gagal menyimpan tugas.');
                    }
                } catch (error) {
                    console.error(error);
                    alert('Terjadi kesalahan jaringan.');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            });

            document.getElementById('edit-todo-form').addEventListener('submit', async function(e) {
                e.preventDefault();
                const form = e.target;
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;

                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="mgc mgc-loading-3-core-regular animate-spin"></i> Memperbarui...';

                const formData = new FormData(form);
                // Laravel needs PUT logic via fetch since FormData only uses POST normally, but fetch accepts body + method override
                // But we already added @method('PUT') inside form. We can just send as POST and let Laravel intercept _method
                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const data = await response.json();
                    if (data.success) {
                        closeEditTodoModal();

                        // Replace the card HTML
                        // The backend returns updated HTML for the specific todo ID
                        // Wait, we need to extract todoId from form action or have backend return it.
                        // We can just get it from action url: /todos/123
                        const urlParts = form.action.split('/');
                        const todoId = urlParts[urlParts.length - 1];
                        const card = document.getElementById('task-card-' + todoId);

                        if (card) {
                            card.outerHTML = data.html;
                        }
                    } else {
                        alert('Gagal memperbarui tugas.');
                    }
                } catch (error) {
                    console.error(error);
                    alert('Terjadi kesalahan jaringan.');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            });
        </script>
    @endpush
</x-layouts.app>
