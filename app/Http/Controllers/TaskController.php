<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use App\Models\TaskFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Статистика для карточек
        $stats = [
            'total'       => Task::where('user_id', $userId)->count(),
            'in_progress' => Task::where('user_id', $userId)->where('status', 'in_progress')->count(),
            'done'        => Task::where('user_id', $userId)->where('status', 'done')->count(),
            'overdue'     => Task::where('user_id', $userId)
                                ->where('status', '!=', 'done')
                                ->whereNotNull('due_date')
                                ->whereDate('due_date', '<', now())->count(),
        ];

        $query = Task::where('user_id', $userId)
                     ->with(['category', 'files'])
                     ->latest();

        if ($search = $request->get('search')) {
            $query->where('title', 'like', "%{$search}%");
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($priority = $request->get('priority')) {
            $query->where('priority', $priority);
        }
        if ($categoryId = $request->get('category_id')) {
            $query->where('category_id', $categoryId);
        }

        $tasks = $query->paginate(10)->withQueryString();
        $categories = Category::where('user_id', $userId)->get();

        return view('tasks.index', compact('tasks', 'categories', 'stats'));
    }

    public function create()
    {
        $categories = Category::where('user_id', Auth::id())->get();
        return view('tasks.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateTask($request);
        $validated['user_id'] = Auth::id();
        $task = Task::create($validated);
        $this->saveImages($task, $request);

        return redirect()->route('tasks.index')->with('success', 'Задача создана!');
    }

    public function show(Task $task)
    {
        $this->checkOwner($task);
        $task->load(['category', 'files']);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->checkOwner($task);
        $categories = Category::where('user_id', Auth::id())->get();
        return view('tasks.edit', compact('task', 'categories'));
    }

    public function update(Request $request, Task $task)
    {
        $this->checkOwner($task);
        $validated = $this->validateTask($request);
        $task->update($validated);

        foreach ($request->input('remove_files', []) as $fileId) {
            $file = TaskFile::find($fileId);
            if ($file && $file->task_id === $task->id) {
                $path = public_path('uploads/' . $file->name);
                if (file_exists($path)) unlink($path);
                $file->delete();
            }
        }

        $this->saveImages($task, $request);

        return redirect()->route('tasks.index')->with('success', 'Задача обновлена!');
    }

    public function destroy(Task $task)
    {
        $this->checkOwner($task);

        foreach ($task->files as $file) {
            $path = public_path('uploads/' . $file->name);
            if (file_exists($path)) unlink($path);
        }
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Задача удалена!');
    }

    private function validateTask(Request $request): array
    {
        return $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('user_id', Auth::id()),
            ],
            'priority'    => 'required|in:low,medium,high',
            'status'      => 'required|in:new,in_progress,done',
            'due_date'    => 'nullable|date',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
    }

    private function saveImages(Task $task, Request $request): void
    {
        if (!$request->hasFile('images')) return;

        $uploadPath = public_path('uploads');
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        foreach ($request->file('images') as $image) {
            $name = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move($uploadPath, $name);

            TaskFile::create([
                'task_id'       => $task->id,
                'name'          => $name,
                'original_name' => $image->getClientOriginalName(),
            ]);
        }
    }

    private function checkOwner(Task $task): void
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Нет доступа к этой задаче');
        }
    }
}