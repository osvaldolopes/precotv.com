@extends('admin.layouts.index')
@section('content')
    <main>
        <div class="container-fluid px-4">
            {{-- Cabeçalho --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Propagandas</h1>
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Propaganda</li>
                        <li class="breadcrumb-item active" aria-current="page">Lista</li>
                    </ol>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-primary rounded-pill px-4" href="{{ route('publicity') }}">
                        <i class="fas fa-plus me-2"></i>Nova propaganda
                    </a>
                    <a class="btn btn-outline-primary rounded-pill px-4" target="_blank" rel="noopener"
                        href="{{ asset('/1') }}">
                        <i class="fas fa-tv me-2"></i>Preço TV
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            @endif

            <div class="row justify-content-center">
                <div class="col-xl-10 col-lg-12">
                    <div class="card prop-card mb-4">
                        <div class="card-body p-4">
                            {{-- Título + filtro por departamento --}}
                            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
                                <div>
                                    <h2 class="h5 fw-semibold mb-1">
                                        <i class="fas fa-list-ul me-2"></i>Propagandas cadastradas
                                    </h2>
                                    <p class="text-muted small mb-0">
                                        {{ $publicities->count() }}
                                        {{ $publicities->count() === 1 ? 'propaganda encontrada' : 'propagandas encontradas' }}
                                    </p>
                                </div>

                                <form method="GET" action="{{ route('publicity.list') }}"
                                    class="d-flex flex-wrap align-items-center gap-2">
                                    <label for="departament" class="form-label fw-medium mb-0">Departamento</label>
                                    <select id="departament" name="departament" class="form-select w-auto"
                                        onchange="this.form.submit()">
                                        <option value="">Todos os departamentos</option>
                                        @foreach ($departaments as $dp)
                                            <option value="{{ $dp->id }}"
                                                {{ (string) $departamentSelecionado === (string) $dp->id ? 'selected' : '' }}>
                                                {{ $dp->nome }} (ID {{ $dp->id }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <noscript>
                                        <button type="submit" class="btn btn-primary">Filtrar</button>
                                    </noscript>

                                    @if ($departamentSelecionado)
                                        <a href="{{ route('publicity.show', $departamentSelecionado) }}" target="_blank"
                                            rel="noopener" class="btn btn-outline-success">
                                            <i class="fas fa-external-link-alt me-1"></i>Abrir carrossel
                                        </a>
                                    @endif
                                </form>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 tabela-departamentos">
                                    <thead>
                                        <tr>
                                            <th>Departamento</th>
                                            <th>Descrição</th>
                                            <th>URL / Vídeo</th>
                                            <th class="text-end">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($publicities as $pub)
                                            @php
                                                // Se for YouTube, mostra o link normal de visualização
                                                $ytId = null;
                                                if ($pub->pub_url && preg_match('~youtube\.com/embed/([A-Za-z0-9_-]{11})~', $pub->pub_url, $m)) {
                                                    $ytId = $m[1];
                                                }
                                            @endphp
                                            <tr>
                                                <td data-label="Departamento">
                                                    @if ($pub->pub_departament_id)
                                                        {{ $pub->dep_nome ?? 'Departamento removido' }}
                                                        <small class="text-muted">(ID {{ $pub->pub_departament_id }})</small>
                                                    @else
                                                        <span class="text-muted">—</span>
                                                    @endif
                                                </td>

                                                <td data-label="Descrição">{{ $pub->pub_description }}</td>

                                                <td data-label="URL / Vídeo" class="text-break">
                                                    @if ($pub->pub_video)
                                                        <span class="badge bg-primary me-1">Vídeo</span>
                                                        <a href="{{ asset($pub->pub_video) }}" target="_blank"
                                                            rel="noopener">{{ basename($pub->pub_video) }}</a>
                                                    @elseif ($ytId)
                                                        <span class="badge bg-danger me-1">YouTube</span>
                                                        <a href="https://www.youtube.com/watch?v={{ $ytId }}"
                                                            target="_blank" rel="noopener">
                                                            youtube.com/watch?v={{ $ytId }}
                                                        </a>
                                                    @elseif ($pub->pub_url)
                                                        <span class="badge bg-secondary me-1">URL</span>
                                                        <a href="{{ $pub->pub_url }}" target="_blank"
                                                            rel="noopener">{{ $pub->pub_url }}</a>
                                                    @else
                                                        <span class="text-muted">—</span>
                                                    @endif
                                                </td>

                                                <td class="text-end acoes" data-label="Ações">
                                                    <form method="POST"
                                                        action="{{ route('publicity.destroy', $pub->pub_id) }}"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Deseja realmente excluir esta propaganda?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                            title="Excluir">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">
                                                    Nenhuma propaganda encontrada.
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
        </div>
    </main>
@endsection