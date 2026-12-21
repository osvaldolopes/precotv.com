@extends('admin.layouts.index')
@section('content')
    <main>
        <div class="container-fluid px-4">
            {{-- Cabeçalho --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Cadastro de Propaganda</h1>
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Propaganda</li>
                        <li class="breadcrumb-item active" aria-current="page">Cadastro</li>
                    </ol>
                </div>
                <a class="btn btn-outline-primary rounded-pill px-4" target="_blank" rel="noopener"
                    href="{{ asset('/1') }}">
                    <i class="fas fa-tv me-2"></i>Preço TV
                </a>
            </div>

            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    {{-- Mensagem de sucesso + link do carrossel do departamento --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <div class="d-flex flex-wrap align-items-center gap-3">
                                <span>{{ session('success') }}</span>
                                @if (session('link'))
                                    <a href="{{ session('link') }}" target="_blank" rel="noopener"
                                        class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-external-link-alt me-1"></i>Abrir carrossel do departamento
                                    </a>
                                    <small class="text-muted text-break">{{ session('link') }}</small>
                                @endif
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                        </div>
                    @endif

                    <div class="card prop-card mb-4">
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="prop-icon"><i class="fas fa-bullhorn"></i></div>
                                <div>
                                    <h2 class="h5 fw-semibold mb-1">Nova propaganda</h2>
                                    <p class="text-muted small mb-0">
                                        Ela será exibida nos monitores de cada departamento.
                                    </p>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('publicity.create') }}" enctype="multipart/form-data">
                                @csrf

                                {{-- Departamento --}}
                                <div class="mb-3">
                                    <label for="pub_departament_id" class="form-label fw-medium">Departamento</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="fas fa-building"></i></span>
                                        <select id="pub_departament_id" name="pub_departament_id"
                                            class="form-select @error('pub_departament_id') is-invalid @enderror">
                                            <option value="">Selecione o departamento</option>
                                            @foreach ($departaments as $dp)
                                                <option value="{{ $dp->id }}"
                                                    {{ (string) old('pub_departament_id') === (string) $dp->id ? 'selected' : '' }}>
                                                    {{ $dp->nome }}
                                                    (ID {{ $dp->id }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('pub_departament_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Descrição --}}
                                <div class="mb-3">
                                    <label for="pub_description" class="form-label fw-medium">Descrição</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                                        <input type="text" id="pub_description" name="pub_description" maxlength="100"
                                            class="form-control @error('pub_description') is-invalid @enderror"
                                            value="{{ old('pub_description') }}"
                                            placeholder="Ex.: Ofertas do fim de semana">
                                        @error('pub_description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Tipo de vídeo --}}
                                <div class="mb-3">
                                    <label class="form-label fw-medium d-block">Tipo de vídeo</label>
                                    <div class="btn-group" role="group" aria-label="Tipo de vídeo">
                                        <input type="radio" class="btn-check" name="tipo" id="tipo_youtube"
                                            value="youtube" {{ old('tipo', 'youtube') === 'youtube' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-primary" for="tipo_youtube">
                                            <i class="fab fa-youtube me-2"></i>Link do YouTube
                                        </label>

                                        <input type="radio" class="btn-check" name="tipo" id="tipo_upload"
                                            value="upload" {{ old('tipo') === 'upload' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-primary" for="tipo_upload">
                                            <i class="fas fa-upload me-2"></i>Enviar vídeo
                                        </label>
                                    </div>
                                    @error('tipo')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- URL do YouTube --}}
                                <div class="mb-4" id="bloco-youtube">
                                    <label for="pub_url" class="form-label fw-medium">URL do YouTube</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="fab fa-youtube"></i></span>
                                        <input type="text" inputmode="url" id="pub_url" name="pub_url"
                                            class="form-control @error('pub_url') is-invalid @enderror"
                                            value="{{ old('pub_url') }}"
                                            placeholder="https://www.youtube.com/watch?v=...">
                                        @error('pub_url')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Upload de vídeo --}}
                                <div class="mb-4" id="bloco-upload" style="display:none">
                                    <label for="pub_video" class="form-label fw-medium">Arquivo de vídeo</label>
                                    <input type="file" id="pub_video" name="pub_video"
                                        accept="video/mp4,video/webm,video/ogg"
                                        class="form-control @error('pub_video') is-invalid @enderror">
                                    @error('pub_video')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">MP4, WebM ou OGG. Máx. 500 MB.</div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                                    <button type="reset" class="btn btn-light" id="btn-limpar">Limpar</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-check me-2"></i>Cadastrar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        (function () {
            const youtube = document.getElementById('bloco-youtube');
            const upload = document.getElementById('bloco-upload');

            function alternar() {
                const tipo = document.querySelector('input[name="tipo"]:checked').value;
                youtube.style.display = tipo === 'youtube' ? '' : 'none';
                upload.style.display = tipo === 'upload' ? '' : 'none';
            }

            document.querySelectorAll('input[name="tipo"]').forEach(function (r) {
                r.addEventListener('change', alternar);
            });

            // Depois do "Limpar", reaplica a visibilidade conforme o tipo padrão
            document.getElementById('btn-limpar').addEventListener('click', function () {
                setTimeout(alternar, 0);
            });

            alternar();
        })();
    </script>
@endsection