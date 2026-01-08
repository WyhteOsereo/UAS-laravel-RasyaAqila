<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Category Manager</title>

    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
</head>

<body style="background:#eef2f3">

<nav class="navbar" style="background:#2f855a">
    <div class="container">
        <span class="navbar-brand text-white fw-bold">
            Category Manager
        </span>
    </div>
</nav>

<div class="container mt-4">

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="/category">
                <div class="input-group">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari category..."
                           value="{{ request('search') }}">
                    <button class="btn text-white" style="background:#2f855a">
                        Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header text-white" style="background:#38a169">
                    {{ $editCategory ? 'Edit Category' : 'Tambah Category' }}
                </div>

                <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form
                        action="{{ $editCategory ? '/category/'.$editCategory['id'] : '/category' }}"
                        method="POST"
                    >
                        @csrf
                        @if($editCategory)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ $editCategory['name'] ?? '' }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description"
                                      class="form-control"
                                      rows="3">{{ $editCategory['description'] ?? '' }}</textarea>
                        </div>

                        <button class="btn w-100 text-white" style="background:#2f855a">
                            {{ $editCategory ? 'Update' : 'Simpan' }}
                        </button>

                        @if($editCategory)
                            <a href="/category" class="btn btn-secondary w-100 mt-2">
                                Batal
                            </a>
                        @endif
                    </form>

                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header text-white" style="background:#2d3748">
                    Daftar Category
                </div>

                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead style="background:#e6fffa">
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Deskripsi</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $category['id'] }}</td>
                                <td>{{ $category['name'] }}</td>
                                <td>{{ $category['description'] }}</td>
                                <td class="d-flex gap-1">
                                    <a href="/category/{{ $category['id'] }}/edit"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="/category/{{ $category['id'] }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    Data kosong
                                </td>
                            </tr>
                        @endforelse

                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

</div>

</body>
</html>
