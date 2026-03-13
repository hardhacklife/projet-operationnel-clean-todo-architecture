@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Todo list</h1>

        {{-- Création directement sur la page --}}
        <form action="{{ route('todos.store') }}" method="POST" class="card mb-4">
            @csrf
            <div class="card-body">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label for="new-title" class="form-label">Titre</label>
                        <input type="text" name="title" id="new-title"
                               class="form-control" required>
                    </div>
                    <div class="col-md-5">
                        <label for="new-description" class="form-label">Description</label>
                        <input type="text" name="description" id="new-description"
                               class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label for="new-status" class="form-label">Statut</label>
                        <select name="status" id="new-status" class="form-select">
                            <option value="pending">En attente</option>
                            <option value="done">Terminé</option>
                            <option value="archived">Archivé</option>
                        </select>
                    </div>
                    <div class="col-md-1 text-end">
                        <button type="submit" class="btn btn-success mt-2"
                                title="Créer le todo">
                            <i class="bi bi-plus-circle"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>

        @if($todos->isEmpty())
            <p>Aucun todo pour l’instant.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Description</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($todos as $todo)
                        <tr>
                            <td>
                                <input type="text"
                                       name="title"
                                       form="edit-todo-{{ $todo->id }}"
                                       class="form-control form-control-sm"
                                       value="{{ $todo->title }}">
                            </td>
                            <td>
                                <textarea name="description"
                                          form="edit-todo-{{ $todo->id }}"
                                          class="form-control form-control-sm"
                                          rows="1">{{ $todo->description }}</textarea>
                            </td>
                            <td>
                                <div class="badge text-bg-{{ $todo->status === 'pending' ? 'warning' : ($todo->status === 'done' ? 'success' : 'dark') }}">

                                    @php
                                    $labels = [
                                        'pending' => 'En attente',
                                        'done' => 'Terminé',
                                        'archived' => 'Archivé',
                                        ];
                                        @endphp
                                        {{ $labels[$todo->status] ?? $todo->status }}
                                    </div>
                            </td>
                            <td class="text-end">
                                {{-- Enregistrer les modifications (titre / description) --}}
                                <form id="edit-todo-{{ $todo->id }}"
                                      action="{{ route('todos.update', $todo->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit"
                                            class="btn btn-sm btn-primary"
                                            title="Enregistrer les modifications">
                                        <i class="bi bi-save"></i>
                                    </button>
                                </form>
                                {{-- Statut : en attente --}}
                                <form action="{{ route('todos.changeStatus', ['id' => $todo->id, 'status' => 'pending']) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-secondary"
                                            title="Marquer en attente">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>
                                </form>

                                {{-- Statut : terminé --}}
                                <form action="{{ route('todos.changeStatus', ['id' => $todo->id, 'status' => 'done']) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success"
                                            title="Marquer comme terminé">
                                        <i class="bi bi-check2-circle"></i>
                                    </button>
                                </form>

                                {{-- Statut : archivé --}}
                                <form action="{{ route('todos.changeStatus', ['id' => $todo->id, 'status' => 'archived']) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-dark"
                                            title="Archiver">
                                        <i class="bi bi-archive"></i>
                                    </button>
                                </form>

                                {{-- Supprimer --}}
                                <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Supprimer ce todo ?')"
                                            title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
