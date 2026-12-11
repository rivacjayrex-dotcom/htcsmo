<x-app-layout>
    <x-slot name="header">Manage Supply Catalogs</x-slot>

    <div class="container-fluid py-4" style="max-width: 1100px">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-4 flex-wrap">
            <div>
                <h2 class="h4 fw-bold mb-1">Manage catalogs</h2>
                <p class="text-muted mb-0">Catalogs organize supplies by type and appear in inventory forms.</p>
            </div>
            <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary"><</a>
        </div>

        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
        @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h3 class="h6 fw-bold mb-3">Add a catalog</h3>
                <form method="POST" action="{{ route('inventory.categories.store') }}" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-md-4"><label class="form-label" for="category_name">Catalog name</label><input id="category_name" name="category_name" class="form-control" maxlength="100" value="{{ old('category_name') }}" required></div>
                    <div class="col-md"><label class="form-label" for="description">Description <span class="text-muted">(optional)</span></label><input id="description" name="description" class="form-control" maxlength="2000" value="{{ old('description') }}"></div>
                    <div class="col-md-auto"><button class="btn btn-success">Add catalog</button></div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th class="ps-4">Catalog</th><th>Inventory items</th><th class="text-end pe-4">Actions</th></tr></thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="ps-4" style="min-width: 440px">
                                    <form id="catalog-{{ $category->id }}" method="POST" action="{{ route('inventory.categories.update', $category) }}" class="row g-2">
                                        @csrf @method('PATCH')
                                        <div class="col-md-5"><label class="visually-hidden" for="name-{{ $category->id }}">Catalog name</label><input id="name-{{ $category->id }}" name="category_name" class="form-control form-control-sm" maxlength="100" value="{{ $category->category_name }}" required></div>
                                        <div class="col"><label class="visually-hidden" for="description-{{ $category->id }}">Description</label><input id="description-{{ $category->id }}" name="description" class="form-control form-control-sm" maxlength="2000" value="{{ $category->description }}" placeholder="Description"></div>
                                    </form>
                                </td>
                                <td>{{ $category->supplies_count }}</td>
                                <td class="text-end pe-4">
                                    <button form="catalog-{{ $category->id }}" class="btn btn-sm btn-outline-success">Save</button>
                                    <form method="POST" action="{{ route('inventory.categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Delete this catalog?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" @disabled($category->supplies_count > 0) title="{{ $category->supplies_count > 0 ? 'Catalogs with inventory items cannot be deleted' : 'Delete catalog' }}">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-5">No catalogs yet. Add one above.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
