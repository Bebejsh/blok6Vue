<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;  // наша модель
use App\Services\GuestbookService;  // наш сервис

class GuestbookController extends Controller
{
    protected $service;

    public function __construct(GuestbookService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request, $name = null) //, $tag = null
    {
        // отдаем пустую страницу на которой загрузится Vue передавая туда имя пользователя из URL
        return view('guestbook', compact('name'));
    }

    public function getJsonPosts($name = null)
    {
    $query = Message::latest();

    // Если имя есть и это НЕ all тогда фильтруем
    if ($name && $name !== 'all') {
        $query->where('name', $name); //фильтруем если зашли на страницу конкретного человека
    }

    $messages = $query->take(30)->get();

    return response()->json($messages);
    }

    public function storeJson(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'message' => 'required|string|max:280',
        ]);

        $msg = Message::create($validated);  // сохр в бд

        return response()->json($msg);// отдает JSON нового поста 
    }

    public function destroyJson($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();

        return response()->json([  // отдаем подтверждение
            'success' => true, 
            'id' => $id
        ]);
    }
}