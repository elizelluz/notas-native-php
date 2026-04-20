<!DOCTYPE html>
<html class="light" lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Notas</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Inter:wght@100..900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "secondary-fixed": "#fed73e",
                        "surface-dim": "#d0d5d7",
                        "on-tertiary-container": "#5c5900",
                        "outline-variant": "#abadae",
                        "secondary-container": "#fed73e",
                        "surface-tint": "#765600",
                        "secondary": "#6e5a00",
                        "surface-container-lowest": "#ffffff",
                        "surface-variant": "#d9dddf",
                        "primary": "#765600",
                        "primary-fixed-dim": "#eaaf00",
                        "inverse-primary": "#fbbc05",
                        "error-dim": "#b92902",
                        "error-container": "#f95630",
                        "on-error-container": "#520c00",
                        "outline": "#747778",
                        "inverse-surface": "#0b0f10",
                        "on-primary": "#fff1db",
                        "inverse-on-surface": "#9a9d9e",
                        "on-surface": "#2c2f30",
                        "surface-container-low": "#eef1f2",
                        "on-error": "#ffefec",
                        "surface-container-high": "#dfe3e4",
                        "on-tertiary-fixed": "#494700",
                        "on-primary-container": "#543c00",
                        "tertiary-container": "#f6f15d",
                        "error": "#b02500",
                        "on-tertiary-fixed-variant": "#666400",
                        "surface": "#f5f7f8",
                        "on-background": "#2c2f30",
                        "primary-fixed": "#fbbc05",
                        "on-secondary": "#fff2d0",
                        "background": "#f5f7f8",
                        "secondary-fixed-dim": "#efc92f",
                        "on-secondary-fixed-variant": "#675400",
                        "on-secondary-fixed": "#463900",
                        "tertiary-fixed": "#f6f15d",
                        "tertiary-fixed-dim": "#e7e250",
                        "on-secondary-container": "#5c4b00",
                        "tertiary-dim": "#545200",
                        "surface-container-highest": "#d9dddf",
                        "primary-dim": "#674b00",
                        "on-primary-fixed": "#3a2900",
                        "surface-bright": "#f5f7f8",
                        "on-primary-fixed-variant": "#5f4500",
                        "surface-container": "#e5e9ea",
                        "secondary-dim": "#604e00",
                        "tertiary": "#615e00",
                        "primary-container": "#fbbc05",
                        "on-tertiary": "#fef864",
                        "on-surface-variant": "#595c5d"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    fontFamily: {
                        "headline": ["Plus Jakarta Sans"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    }
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .headline-font { font-family: 'Plus Jakarta Sans', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .masonry-grid {
            column-count: 1;
            column-gap: 1.5rem;
        }
        @media (min-width: 768px) { .masonry-grid { column-count: 2; } }
        @media (min-width: 1024px) { .masonry-grid { column-count: 3; } }
        @media (min-width: 1280px) { .masonry-grid { column-count: 4; } }
        .masonry-item {
            break-inside: avoid;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body class="bg-surface text-on-surface">
    <!-- Top Navigation -->
    <header class="bg-[#f5f7f8]/80 backdrop-blur-xl docked full-width top-0 sticky z-40 no-border shadow-none">
        <div class="flex justify-between items-center w-full px-6 py-4 max-w-full">
            <div class="flex items-center gap-4">
                <button class="hover:bg-[#eef1f2] transition-colors p-2 rounded-full active:scale-95 duration-150 ease-in-out">
                    <span class="material-symbols-outlined text-[#765600]">menu</span>
                </button>
                <h1 class="font-['Plus_Jakarta_Sans'] font-bold text-xl text-[#2c2f30] tracking-tight">Notes</h1>
            </div>
            <div class="flex-1 max-w-2xl mx-8 hidden md:block">
                <div class="relative flex items-center bg-surface-container-low rounded-xl px-4 py-2 hover:bg-surface-container transition-colors group">
                    <span class="material-symbols-outlined text-on-surface-variant mr-3">search</span>
                    <input class="bg-transparent border-none focus:ring-0 w-full text-on-surface placeholder:text-on-surface-variant/60 font-body" placeholder="Search your thoughts..." type="text"/>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button class="md:hidden hover:bg-[#eef1f2] transition-colors p-2 rounded-full">
                    <span class="material-symbols-outlined text-on-surface-variant">search</span>
                </button>
                <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-surface-container-high cursor-pointer">
                    <img alt="User Profile" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBLBOHMsJMheE8z4Powabe3XlVjGup3x-GUVVp8Cuf7TwmC36FqhCgqW8GQB5041cvOKlZ_KncbEVvECh09YOda9jThHmNOxrfuLnFMZbV44aFr_5hpgPTTSDowaStZd7A_-uTxGGT253wKOk-G-d63YvvC_1AD1eEP_u5swWpEGbpG14DfJciHkpwWKkywV4FeBswWefRSyV6Kxem_JUiWQU64DiljqsDVI_O0NaZ52yi74R6N_9Q3WHjFnI3v3HPUJ8hVKigNwrs"/>
                </div>
            </div>
        </div>
    </header>

    <div class="flex min-h-screen">
        <!-- Sidebar Navigation (Desktop) -->
        <aside class="hidden lg:flex flex-col w-72 h-[calc(100vh-72px)] sticky top-[72px] p-4 bg-[#f5f7f8]">
            <nav class="space-y-1">
                <!-- Active Item -->
                <a class="flex items-center gap-4 bg-[#ffffff] text-[#765600] rounded-full px-6 py-3 font-bold shadow-sm hover:translate-x-1 transition-transform duration-200" href="#">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">lightbulb</span>
                    <span class="font-['Plus_Jakarta_Sans'] font-medium text-sm">Notes</span>
                </a>
                <a class="flex items-center gap-4 text-[#595c5d] px-6 py-3 hover:bg-[#eef1f2] rounded-full hover:translate-x-1 transition-transform duration-200" href="#">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="font-['Plus_Jakarta_Sans'] font-medium text-sm">Reminders</span>
                </a>
                <a class="flex items-center gap-4 text-[#595c5d] px-6 py-3 hover:bg-[#eef1f2] rounded-full hover:translate-x-1 transition-transform duration-200" href="#">
                    <span class="material-symbols-outlined">label</span>
                    <span class="font-['Plus_Jakarta_Sans'] font-medium text-sm">Labels</span>
                </a>
                <a class="flex items-center gap-4 text-[#595c5d] px-6 py-3 hover:bg-[#eef1f2] rounded-full hover:translate-x-1 transition-transform duration-200" href="#">
                    <span class="material-symbols-outlined">archive</span>
                    <span class="font-['Plus_Jakarta_Sans'] font-medium text-sm">Archive</span>
                </a>
                <a class="flex items-center gap-4 text-[#595c5d] px-6 py-3 hover:bg-[#eef1f2] rounded-full hover:translate-x-1 transition-transform duration-200" href="#">
                    <span class="material-symbols-outlined">delete</span>
                    <span class="font-['Plus_Jakarta_Sans'] font-medium text-sm">Trash</span>
                </a>
            </nav>
            <div class="mt-auto p-6 text-center">
                <p class="text-xs text-on-surface-variant font-medium uppercase tracking-widest opacity-50">Curated Notes v2.4</p>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 p-6 md:p-8 lg:p-12">
            <div class="max-w-7xl mx-auto">
                <!-- Masonry Layout -->
                <div class="masonry-grid">
                    @forelse($notes as $note)
                    <div class="masonry-item group cursor-pointer relative bg-surface-container-lowest rounded-xl p-6 shadow-[0px_12px_32px_rgba(44,47,48,0.04)] hover:shadow-[0px_12px_32px_rgba(44,47,48,0.08)] transition-all overflow-hidden border-l-4 border-{{ $note->color === '#ffffff' ? 'primary-fixed' : 'primary' }}"
                         onclick="window.location.href='/notes/{{ $note->id }}/edit'"
                         style="background-color: {{ $note->color }}; border-left-color: {{ $note->color }};">
                        <h3 class="headline-font font-bold text-lg mb-2 text-on-surface">{{ $note->title }}</h3>
                        <p class="text-on-surface-variant leading-relaxed text-sm">{{ $note->body ?? 'Sin contenido' }}</p>
                        <div class="mt-4 flex gap-2">
                            <span class="bg-surface-container-high text-on-surface-variant px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider">
                                {{ $note->updated_at->format('d M Y') }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <!-- Empty State Note -->
                    <div class="masonry-item cursor-pointer relative bg-surface-container-lowest rounded-xl p-8 shadow-[0px_12px_32px_rgba(44,47,48,0.04)] hover:shadow-[0px_12px_32px_rgba(44,47,48,0.08)] transition-all overflow-hidden border-l-4 border-primary">
                        <span class="material-symbols-outlined text-4xl text-primary/20 absolute top-6 right-6">lightbulb</span>
                        <h3 class="headline-font font-bold text-lg mb-2 text-on-surface">Welcome to Notes</h3>
                        <p class="text-on-surface-variant leading-relaxed text-sm">Click the + button to create your first note and start organizing your thoughts.</p>
                    </div>
                    @endforelse

                    <!-- New Note Form Modal -->
                    <div id="newNoteModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                        <div class="bg-surface-container-lowest rounded-2xl p-6 w-full max-w-md shadow-2xl">
                            <h3 class="headline-font font-bold text-xl mb-4 text-on-surface">New Note</h3>
                            <input type="text" id="newNoteTitle" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 mb-4 text-on-surface placeholder:text-on-surface-variant/60 font-body" placeholder="Title" />
                            <textarea id="newNoteBody" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 mb-4 h-32 text-on-surface placeholder:text-on-surface-variant/60 font-body" placeholder="Write your note..."></textarea>
                            <div class="mb-4">
                                <span class="text-sm text-on-surface-variant">Color:</span>
                                <div class="flex gap-2 mt-2" id="newColorPicker">
                                    <button onclick="setNewColor('#ffffff')" class="color-option w-8 h-8 rounded-full bg-white border-2 border-outline hover:scale-110 transition-transform selected"></button>
                                    <button onclick="setNewColor('#fef08a')" class="color-option w-8 h-8 rounded-full bg-yellow-200 border-2 border-transparent hover:scale-110 transition-transform"></button>
                                    <button onclick="setNewColor('#bbf7d0')" class="color-option w-8 h-8 rounded-full bg-green-200 border-2 border-transparent hover:scale-110 transition-transform"></button>
                                    <button onclick="setNewColor('#bfdbfe')" class="color-option w-8 h-8 rounded-full bg-blue-200 border-2 border-transparent hover:scale-110 transition-transform"></button>
                                    <button onclick="setNewColor('#ddd6fe')" class="color-option w-8 h-8 rounded-full bg-purple-200 border-2 border-transparent hover:scale-110 transition-transform"></button>
                                    <button onclick="setNewColor('#fbcfe8')" class="color-option w-8 h-8 rounded-full bg-pink-200 border-2 border-transparent hover:scale-110 transition-transform"></button>
                                    <button onclick="setNewColor('#fed7aa')" class="color-option w-8 h-8 rounded-full bg-orange-200 border-2 border-transparent hover:scale-110 transition-transform"></button>
                                </div>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button onclick="closeModal()" class="px-4 py-2 text-on-surface-variant hover:bg-surface-container rounded-xl">Cancel</button>
                                <button onclick="createNote()" class="bg-primary text-on-primary px-4 py-2 rounded-xl hover:bg-primary-fixed">Create</button>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Note Modal -->
                    <div id="editNoteModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                        <div class="bg-surface-container-lowest rounded-2xl p-6 w-full max-w-md shadow-2xl">
                            <h3 class="headline-font font-bold text-xl mb-4 text-on-surface">Edit Note</h3>
                            <input type="text" id="editNoteTitle" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 mb-4 text-on-surface placeholder:text-on-surface-variant/60 font-body" placeholder="Title" />
                            <textarea id="editNoteBody" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 mb-4 h-32 text-on-surface placeholder:text-on-surface-variant/60 font-body" placeholder="Write your note..."></textarea>
                            <div class="mb-4">
                                <span class="text-sm text-on-surface-variant">Color:</span>
                                <div class="flex gap-2 mt-2" id="editColorPicker">
                                    <button onclick="setEditColor('#ffffff')" class="color-option w-8 h-8 rounded-full bg-white border-2 border-outline hover:scale-110 transition-transform"></button>
                                    <button onclick="setEditColor('#fef08a')" class="color-option w-8 h-8 rounded-full bg-yellow-200 border-2 border-transparent hover:scale-110 transition-transform"></button>
                                    <button onclick="setEditColor('#bbf7d0')" class="color-option w-8 h-8 rounded-full bg-green-200 border-2 border-transparent hover:scale-110 transition-transform"></button>
                                    <button onclick="setEditColor('#bfdbfe')" class="color-option w-8 h-8 rounded-full bg-blue-200 border-2 border-transparent hover:scale-110 transition-transform"></button>
                                    <button onclick="setEditColor('#ddd6fe')" class="color-option w-8 h-8 rounded-full bg-purple-200 border-2 border-transparent hover:scale-110 transition-transform"></button>
                                    <button onclick="setEditColor('#fbcfe8')" class="color-option w-8 h-8 rounded-full bg-pink-200 border-2 border-transparent hover:scale-110 transition-transform"></button>
                                    <button onclick="setEditColor('#fed7aa')" class="color-option w-8 h-8 rounded-full bg-orange-200 border-2 border-transparent hover:scale-110 transition-transform"></button>
                                </div>
                            </div>
                            <div class="flex justify-between">
                                <button onclick="deleteNote()" class="text-error hover:bg-error-container px-4 py-2 rounded-xl">Delete</button>
                                <div class="flex gap-2">
                                    <button onclick="closeEditModal()" class="px-4 py-2 text-on-surface-variant hover:bg-surface-container rounded-xl">Cancel</button>
                                    <button onclick="saveNote()" class="bg-primary text-on-primary px-4 py-2 rounded-xl hover:bg-primary-fixed">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Floating Action Button -->
    <button onclick="showNewNoteForm()" class="fixed bottom-8 right-8 w-16 h-16 rounded-full bg-gradient-to-br from-primary to-primary-fixed shadow-[0px_12px_32px_rgba(118,86,0,0.3)] flex items-center justify-center text-on-primary hover:scale-110 active:scale-95 transition-all group z-50">
        <span class="material-symbols-outlined text-3xl group-hover:rotate-90 transition-transform duration-300">add</span>
    </button>

    <!-- Mobile Bottom Navigation -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-surface/90 backdrop-blur-lg flex justify-around items-center py-3 px-6 z-40">
        <button class="flex flex-col items-center gap-1 text-[#765600]">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">lightbulb</span>
            <span class="text-[10px] font-bold">Notes</span>
        </button>
        <button class="flex flex-col items-center gap-1 text-on-surface-variant">
            <span class="material-symbols-outlined">notifications</span>
            <span class="text-[10px] font-medium">Reminders</span>
        </button>
        <button class="flex flex-col items-center gap-1 text-on-surface-variant">
            <span class="material-symbols-outlined">label</span>
            <span class="text-[10px] font-medium">Labels</span>
        </button>
        <button class="flex flex-col items-center gap-1 text-on-surface-variant">
            <span class="material-symbols-outlined">archive</span>
            <span class="text-[10px] font-medium">Archive</span>
        </button>
    </nav>

    <script>
        let currentNoteId = null;
        let newNoteColor = '#ffffff';
        let editNoteColor = '#ffffff';

        function showNewNoteForm() {
            document.getElementById('newNoteModal').classList.remove('hidden');
            document.getElementById('newNoteTitle').focus();
        }

        function closeModal() {
            document.getElementById('newNoteModal').classList.add('hidden');
            document.getElementById('newNoteTitle').value = '';
            document.getElementById('newNoteBody').value = '';
        }

        function setNewColor(color) {
            newNoteColor = color;
            document.querySelectorAll('#newColorPicker .color-option').forEach(el => {
                el.classList.remove('selected', 'border-outline');
                el.classList.add('border-transparent');
            });
            event.target.classList.add('selected', 'border-outline');
            event.target.classList.remove('border-transparent');
        }

        function setEditColor(color) {
            editNoteColor = color;
            document.querySelectorAll('#editColorPicker .color-option').forEach(el => {
                el.classList.remove('selected', 'border-outline');
                el.classList.add('border-transparent');
            });
            event.target.classList.add('selected', 'border-outline');
            event.target.classList.remove('border-transparent');
        }

        function createNote() {
            const title = document.getElementById('newNoteTitle').value;
            const body = document.getElementById('newNoteBody').value;

            if (!title.trim()) {
                alert('Title is required');
                return;
            }

            fetch('{{ route('notes.store') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ title, body, color: newNoteColor })
            })
            .then(res => {
                if (!res.ok) throw new Error('Error creating note');
                window.location.reload();
            })
            .catch(err => alert(err.message));
        }

        function selectNote(id) {
            currentNoteId = id;
            
            fetch('/notes/' + id)
                .then(res => {
                    if (!res.ok) throw new Error('Error loading note');
                    return res.json();
                })
                .then(note => {
                    document.getElementById('editNoteTitle').value = note.title;
                    document.getElementById('editNoteBody').value = note.body || '';
                    editNoteColor = note.color || '#ffffff';
                    
                    // Set color picker
                    document.querySelectorAll('#editColorPicker .color-option').forEach(el => {
                        el.classList.remove('selected', 'border-outline');
                        el.classList.add('border-transparent');
                        if (el.getAttribute('onclick')?.includes(editNoteColor)) {
                            el.classList.add('selected', 'border-outline');
                            el.classList.remove('border-transparent');
                        }
                    });
                    
                    document.getElementById('editNoteModal').classList.remove('hidden');
                })
                .catch(err => alert(err.message));
        }

        function closeEditModal() {
            document.getElementById('editNoteModal').classList.add('hidden');
            currentNoteId = null;
        }

        function saveNote() {
            if (!currentNoteId) return;
            
            const title = document.getElementById('editNoteTitle').value;
            const body = document.getElementById('editNoteBody').value;

            fetch('/notes/' + currentNoteId, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ title, body, color: editNoteColor })
            }).then(res => {
                  if (!res.ok) throw new Error('Error saving note');
                  return res.json();
              })
              .then(data => {
                  if (data.success) {
                      window.location.reload();
                  }
              })
              .catch(err => alert(err.message));
        }

        function deleteNote() {
            if (!currentNoteId) return;
            if (!confirm('Delete this note?')) return;

            fetch('/notes/' + currentNoteId, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => {
                if (!res.ok) throw new Error('Error deleting note');
                window.location.reload();
            })
            .catch(err => alert(err.message));
        }
    </script>
</body>
</html>