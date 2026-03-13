<?php

namespace App\Http\Controllers;

use App\Domain\Todo\Contracts\ChangeTodoStatusInterface;
use App\Repositories\todo\TodoRepository;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    protected TodoRepository $todoRepository;

    public function __construct(TodoRepository $todoRepository)
    {
        $this->todoRepository = $todoRepository;
    }

    public function index()
    {
        $todos = $this->todoRepository->getAll();
        return view('index', compact('todos'));
    }

    public function create()
    {
        return view('todos.create');
    }

    public function store(Request $request)
    {
        $todo = $this->todoRepository->create($request->all());
        return redirect()->route('todos.index');
    }

    public function edit($id)
    {
        $todo = $this->todoRepository->getById($id);
        return view('todos.edit', compact('todo'));
    }

    public function update(Request $request, $id)
    {
        $todo = $this->todoRepository->update($request->all(), $id);
        return redirect()->route('todos.index');
    }

    public function destroy($id)
    {
        $this->todoRepository->delete($id);
        return redirect()->route('todos.index');
    }

    public function changeStatus(
        int $id,
        string $status,
        ChangeTodoStatusInterface $changeTodoStatus
    ) {
        $changeTodoStatus->handle($id, $status);

        return redirect()->route('todos.index');
    }
}
