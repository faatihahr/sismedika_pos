<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['table', 'user', 'orderItems.food']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('table_id')) {
            $query->where('table_id', $request->table_id);
        }

        $orders = $query->latest()->get();

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'table_id' => 'required|exists:tables,id',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $table = Table::findOrFail($request->table_id);
        
        if (!$table->isAvailable()) {
            return response()->json(['message' => 'Table is not available'], 422);
        }

        $order = Order::create([
            'table_id' => $request->table_id,
            'user_id' => $request->user()->id,
            'status' => 'open',
            'notes' => $request->notes,
        ]);

        $table->update(['status' => 'occupied']);

        return response()->json($order->load(['table', 'user', 'orderItems']), 201);
    }

    public function show(Order $order)
    {
        $order->load(['table', 'user', 'orderItems.food']);
        
        return response()->json($order);
    }

    public function addItem(Request $request, Order $order)
    {
        if (!$order->isOpen()) {
            return response()->json(['message' => 'Order is not open'], 422);
        }

        $validator = Validator::make($request->all(), [
            'food_id' => 'required|exists:food,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $food = Food::findOrFail($request->food_id);

        if (!$food->is_available) {
            return response()->json(['message' => 'Food item is not available'], 422);
        }

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'food_id' => $request->food_id,
            'quantity' => $request->quantity,
            'price' => $food->price,
            'notes' => $request->notes,
        ]);

        return response()->json($orderItem->load('food'), 201);
    }

    public function updateItem(Request $request, Order $order, OrderItem $orderItem)
    {
        if (!$order->isOpen()) {
            return response()->json(['message' => 'Order is not open'], 422);
        }

        if ($orderItem->order_id !== $order->id) {
            return response()->json(['message' => 'Order item does not belong to this order'], 422);
        }

        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $orderItem->update($request->all());

        return response()->json($orderItem->load('food'));
    }

    public function removeItem(Order $order, OrderItem $orderItem)
    {
        if (!$order->isOpen()) {
            return response()->json(['message' => 'Order is not open'], 422);
        }

        if ($orderItem->order_id !== $order->id) {
            return response()->json(['message' => 'Order item does not belong to this order'], 422);
        }

        $orderItem->delete();

        return response()->json(['message' => 'Item removed from order']);
    }

    public function close(Request $request, Order $order)
    {
        if (!$order->isOpen()) {
            return response()->json(['message' => 'Order is already closed or cancelled'], 422);
        }

        // Only change order status to 'closed' but keep table as 'occupied'
        $order->update(['status' => 'closed']);
        
        // Log for debugging
        \Log::info("Order {$order->id} sent to kitchen, table {$order->table_id} status still occupied (not paid yet)");
        
        return response()->json($order->load(['table', 'user', 'orderItems.food']));
    }

    public function payment(Request $request, Order $order)
    {
        if (!$order->isOpen()) {
            return response()->json(['message' => 'Order is already closed or cancelled'], 422);
        }

        $order->update(['status' => 'closed']);
        
        $table = $order->table;
        $table->update(['status' => 'available']);
        
        // Log for debugging
        \Log::info("Order {$order->id} paid, table {$table->id} status changed to available");
        
        return response()->json($order->load(['table', 'user', 'orderItems.food']));
    }

    public function cancel(Order $order)
    {
        if (!$order->isOpen()) {
            return response()->json(['message' => 'Order is already closed or cancelled'], 422);
        }

        $order->update(['status' => 'cancelled']);
        
        $table = $order->table;
        $table->update(['status' => 'available']);

        return response()->json(['message' => 'Order cancelled successfully']);
    }
}
