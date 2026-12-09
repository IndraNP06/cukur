<?php

use App\Models\Banner;
use App\Models\Galeri;
use App\Models\Faq;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new #[Layout('components.layouts.admin')] #[Title('Manajemen Konten - Ran CukurIn')] class extends Component {
    use WithPagination;
    public string $activeTab = 'banners'; // 'banners', 'galeris', 'faqs'

    public bool $showModal = false;
    public bool $isEdit = false;
    public ?int $editId = null;

    // Form fields
    public string $judul = '';
    public string $link = '';
    public string $gambar_url = '';
    public string $tipe = 'Rambut';
    public string $pertanyaan = '';
    public string $jawaban = '';
    public bool $is_active = true;

    public function setTab(string $tab)
    {
        $this->activeTab = $tab;
        $this->showModal = false;
        $this->resetPage('bannersPage');
        $this->resetPage('galerisPage');
        $this->resetPage('faqsPage');
        $this->resetValidation();
    }

    public function create()
    {
        $this->resetValidation();
        $this->reset(['editId', 'judul', 'link', 'gambar_url', 'pertanyaan', 'jawaban']);
        $this->tipe = 'Rambut';
        $this->is_active = true;
        $this->isEdit = false;
        $this->showModal = true;
    }

    public function edit(int $id)
    {
        $this->resetValidation();
        $this->editId = $id;
        $this->isEdit = true;

        if ($this->activeTab === 'banners') {
            $item = Banner::findOrFail($id);
            $this->judul = $item->judul ?? '';
            $this->link = $item->link ?? '';
            $this->gambar_url = $item->gambar_url ?? '';
            $this->is_active = (bool) $item->is_active;
        } elseif ($this->activeTab === 'galeris') {
            $item = Galeri::findOrFail($id);
            $this->judul = $item->judul ?? '';
            $this->gambar_url = $item->gambar_url ?? '';
            $this->tipe = $item->tipe ?? 'Rambut';
            $this->is_active = (bool) $item->is_active;
        } else {
            $item = Faq::findOrFail($id);
            $this->pertanyaan = $item->pertanyaan ?? '';
            $this->jawaban = $item->jawaban ?? '';
            $this->is_active = (bool) ($item->is_active ?? true);
        }

        $this->showModal = true;
    }

    public function save()
    {
        if ($this->activeTab === 'banners') {
            $this->validate([
                'judul' => 'required|string|max:255',
                'gambar_url' => 'nullable|string|max:500',
            ]);
            $data = [
                'judul' => $this->judul,
                'link' => $this->link,
                'gambar_url' => $this->gambar_url ?: '/images/banners/default.jpg',
                'is_active' => $this->is_active,
            ];
            $this->isEdit ? Banner::findOrFail($this->editId)->update($data) : Banner::create($data);
        } elseif ($this->activeTab === 'galeris') {
            $this->validate([
                'judul' => 'required|string|max:255',
                'tipe' => 'required|string|max:100',
                'gambar_url' => 'nullable|string|max:500',
            ]);
            $data = [
                'judul' => $this->judul,
                'tipe' => $this->tipe,
                'gambar_url' => $this->gambar_url ?: '/images/gallery/default.jpg',
                'is_active' => $this->is_active,
            ];
            $this->isEdit ? Galeri::findOrFail($this->editId)->update($data) : Galeri::create($data);
        } else {
            $this->validate([
                'pertanyaan' => 'required|string|max:500',
                'jawaban' => 'required|string',
            ]);
            $data = [
                'pertanyaan' => $this->pertanyaan,
                'jawaban' => $this->jawaban,
            ];
            $this->isEdit ? Faq::findOrFail($this->editId)->update($data) : Faq::create($data);
        }

        $this->showModal = false;
        session()->flash('message', 'Konten berhasil disimpan.');
    }

    public function deleteItem(int $id)
    {
        if ($this->activeTab === 'banners') {
            Banner::findOrFail($id)->delete();
        } elseif ($this->activeTab === 'galeris') {
            Galeri::findOrFail($id)->delete();
        } else {
            Faq::findOrFail($id)->delete();
        }
        session()->flash('message', 'Konten berhasil dihapus.');
    }

    public function with()
    {
        return [
            'banners' => Banner::orderBy('id', 'desc')->paginate(6, ['*'], 'bannersPage'),
            'galeris' => Galeri::orderBy('id', 'desc')->paginate(8, ['*'], 'galerisPage'),
            'faqs' => Faq::orderBy('id', 'desc')->paginate(8, ['*'], 'faqsPage'),
            'bannersTotal' => Banner::count(),
            'galerisTotal' => Galeri::count(),
            'faqsTotal' => Faq::count(),
        ];
    }
};
?>

<div class="flex-grow flex flex-col relative bg-background">
    <div class="flex flex-col w-full h-full p-4 lg:p-5 space-y-6 text-on-surface">
        <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="font-headline-lg text-primary tracking-tight text-headline-lg">Manajemen Konten</h1>
                <p class="text-body-md font-body-md text-on-surface-variant mt-1">Kelola banner promosi, galeri portofolio, dan FAQ aplikasi Ran CukurIn.</p>
            </div>
            <button wire:click="create" type="button" class="px-5 py-2.5 rounded-xl bg-primary text-on-primary font-label-md text-sm font-bold hover:bg-primary-fixed-dim transition-all flex items-center gap-2 shadow-lg shadow-primary/20 cursor-pointer">
                <span class="material-symbols-outlined text-[20px]">add</span>
                <span>Tambah Konten</span>
            </button>
        </header>

        @if (session()->has('message'))
            <div class="p-4 bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 rounded-xl text-sm">
                {{ session('message') }}
            </div>
        @endif

        <!-- Tabs -->
        <div class="flex flex-wrap gap-2 border-b border-outline-variant/20 pb-3">
            <button wire:click="setTab('banners')" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all cursor-pointer {{ $activeTab === 'banners' ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant hover:text-on-surface' }}">
                Banner Promosi ({{ $bannersTotal }})
            </button>
            <button wire:click="setTab('galeris')" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all cursor-pointer {{ $activeTab === 'galeris' ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant hover:text-on-surface' }}">
                Galeri Portofolio ({{ $galerisTotal }})
            </button>
            <button wire:click="setTab('faqs')" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all cursor-pointer {{ $activeTab === 'faqs' ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant hover:text-on-surface' }}">
                FAQ ({{ $faqsTotal }})
            </button>
        </div>

        <!-- Tab Content: Banners -->
        @if ($activeTab === 'banners')
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($banners as $b)
                    <div class="bg-surface-container rounded-2xl overflow-hidden border border-outline-variant/20 shadow-lg flex flex-col">
                        <div class="h-44 bg-surface-container-highest overflow-hidden relative">
                            <img src="{{ $b->url }}" alt="{{ $b->judul }}" class="w-full h-full object-cover">
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[11px] font-bold {{ $b->is_active ? 'bg-emerald-500/90 text-white' : 'bg-surface-container-high text-on-surface-variant' }}">
                                {{ $b->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                            <div>
                                <h3 class="font-bold text-on-surface text-base line-clamp-2">{{ $b->judul }}</h3>
                                @if($b->link)
                                    <p class="text-xs text-on-surface-variant mt-1 truncate">{{ $b->link }}</p>
                                @endif
                            </div>
                            <div class="flex justify-end gap-2 pt-2 border-t border-outline-variant/10">
                                <button wire:click="edit({{ $b->id }})" class="px-3 py-1.5 rounded-lg bg-surface-container-high hover:bg-primary/20 text-primary text-xs font-semibold cursor-pointer">Edit</button>
                                <button wire:confirm="Hapus banner ini?" wire:click="deleteItem({{ $b->id }})" class="px-3 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 text-xs font-semibold cursor-pointer">Hapus</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($banners->hasPages())
                <div class="rounded-xl overflow-hidden border border-outline-variant/20">
                    <x-simple-pagination :paginator="$banners" pageName="bannersPage" />
                </div>
            @endif
        @elseif ($activeTab === 'galeris')
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach ($galeris as $g)
                    <div class="bg-surface-container rounded-2xl overflow-hidden border border-outline-variant/20 shadow-lg flex flex-col">
                        <div class="h-44 bg-surface-container-highest overflow-hidden relative">
                            <img src="{{ $g->url }}" alt="{{ $g->judul }}" class="w-full h-full object-cover">
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-black/70 text-primary">
                                {{ $g->tipe }}
                            </span>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                            <h3 class="font-semibold text-on-surface text-sm line-clamp-2">{{ $g->judul }}</h3>
                            <div class="flex justify-end gap-2 pt-2 border-t border-outline-variant/10">
                                <button wire:click="edit({{ $g->id }})" class="px-3 py-1.5 rounded-lg bg-surface-container-high hover:bg-primary/20 text-primary text-xs font-semibold cursor-pointer">Edit</button>
                                <button wire:confirm="Hapus foto galeri ini?" wire:click="deleteItem({{ $g->id }})" class="px-3 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 text-xs font-semibold cursor-pointer">Hapus</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($galeris->hasPages())
                <div class="rounded-xl overflow-hidden border border-outline-variant/20">
                    <x-simple-pagination :paginator="$galeris" pageName="galerisPage" />
                </div>
            @endif
        @else
            <div class="space-y-3">
                @foreach ($faqs as $f)
                    <div class="bg-surface-container rounded-2xl p-4 border border-outline-variant/20 flex flex-col sm:flex-row justify-between gap-4">
                        <div class="space-y-1">
                            <h3 class="font-bold text-on-surface text-sm">{{ $f->pertanyaan }}</h3>
                            <p class="text-xs text-on-surface-variant leading-relaxed">{{ $f->jawaban }}</p>
                        </div>
                        <div class="flex items-start gap-2 shrink-0">
                            <button wire:click="edit({{ $f->id }})" class="px-3 py-1.5 rounded-lg bg-surface-container-high hover:bg-primary/20 text-primary text-xs font-semibold cursor-pointer">Edit</button>
                            <button wire:confirm="Hapus FAQ ini?" wire:click="deleteItem({{ $f->id }})" class="px-3 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 text-xs font-semibold cursor-pointer">Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($faqs->hasPages())
                <div class="rounded-xl overflow-hidden border border-outline-variant/20">
                    <x-simple-pagination :paginator="$faqs" pageName="faqsPage" />
                </div>
            @endif
        @endif
    </div>

    <!-- Modal Form Konten -->
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 backdrop-blur-sm p-4 overflow-y-auto">
            <div class="w-full max-w-lg bg-surface-container-high rounded-2xl shadow-2xl border border-outline-variant/40 overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 bg-surface-container-highest border-b border-outline-variant/30">
                    <h2 class="font-bold text-base text-on-surface">{{ $isEdit ? 'Edit Konten' : 'Tambah Konten Baru' }}</h2>
                    <button wire:click="$set('showModal', false)" class="text-on-surface-variant hover:text-error cursor-pointer">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                <form wire:submit="save" class="p-5 space-y-4">
                    @if ($activeTab === 'faqs')
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold uppercase text-on-surface-variant">Pertanyaan</label>
                            <input wire:model="pertanyaan" type="text" class="w-full bg-surface-container rounded-xl px-4 py-2.5 text-sm text-on-surface border border-outline-variant/40" required>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold uppercase text-on-surface-variant">Jawaban</label>
                            <textarea wire:model="jawaban" rows="4" class="w-full bg-surface-container rounded-xl px-4 py-2.5 text-sm text-on-surface border border-outline-variant/40" required></textarea>
                        </div>
                    @else
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold uppercase text-on-surface-variant">Judul</label>
                            <input wire:model="judul" type="text" class="w-full bg-surface-container rounded-xl px-4 py-2.5 text-sm text-on-surface border border-outline-variant/40" required>
                        </div>
                        @if ($activeTab === 'banners')
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold uppercase text-on-surface-variant">Tautan / Link Tujuan</label>
                                <input wire:model="link" type="text" placeholder="/booking" class="w-full bg-surface-container rounded-xl px-4 py-2.5 text-sm text-on-surface border border-outline-variant/40">
                            </div>
                        @else
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold uppercase text-on-surface-variant">Tipe</label>
                                <select wire:model="tipe" class="w-full bg-surface-container rounded-xl px-4 py-2.5 text-sm text-on-surface border border-outline-variant/40">
                                    <option value="Rambut">Rambut</option>
                                    <option value="Interior">Interior</option>
                                    <option value="Treatment">Treatment</option>
                                </select>
                            </div>
                        @endif
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold uppercase text-on-surface-variant">URL / Path Gambar</label>
                            <input wire:model="gambar_url" type="text" placeholder="/images/..." class="w-full bg-surface-container rounded-xl px-4 py-2.5 text-sm text-on-surface border border-outline-variant/40">
                        </div>
                        <label class="flex items-center gap-2 text-sm text-on-surface cursor-pointer">
                            <input wire:model="is_active" type="checkbox" class="rounded">
                            <span>Aktif / Tampilkan di Website</span>
                        </label>
                    @endif
                    <div class="flex justify-end gap-2 pt-3 border-t border-outline-variant/20">
                        <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2 rounded-xl text-xs font-semibold text-on-surface-variant hover:bg-surface-container-highest cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-primary text-on-primary text-xs font-bold hover:bg-primary-fixed-dim cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
