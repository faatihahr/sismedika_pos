import React, { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { useAuth } from '../contexts/AuthContext';
import axios from 'axios';

const OrderDetails = () => {
  const { tableId } = useParams();
  const navigate = useNavigate();
  const { user, logout } = useAuth();
  
  const [table, setTable] = useState(null);
  const [order, setOrder] = useState(null);
  const [foods, setFoods] = useState([]);
  const [selectedCategory, setSelectedCategory] = useState('appetizers');
  const [searchTerm, setSearchTerm] = useState('');
  const [loading, setLoading] = useState(true);
  const [loadingOrder, setLoadingOrder] = useState(false);

  const categories = ['appetizers', 'main_course', 'desserts', 'beverages', 'salads'];

  useEffect(() => {
    fetchTable();
    fetchFoods();
    checkExistingOrder();
  }, [tableId]);

  const fetchTable = async () => {
    try {
      const response = await axios.get(`http://localhost:8000/api/tables/${tableId}`);
      setTable(response.data);
    } catch (error) {
      console.error('Failed to fetch table:', error);
    }
  };

  const fetchFoods = async () => {
    try {
      const response = await axios.get('http://localhost:8000/api/foods');
      setFoods(response.data.foods);
    } catch (error) {
      console.error('Failed to fetch foods:', error);
    } finally {
      setLoading(false);
    }
  };

  const checkExistingOrder = async () => {
    try {
      const response = await axios.get(`http://localhost:8000/api/orders?table_id=${tableId}&status=open`);
      if (response.data.length > 0) {
        setOrder(response.data[0]);
      }
    } catch (error) {
      console.error('Failed to check existing order:', error);
    }
  };

  const createOrder = async () => {
    try {
      setLoadingOrder(true);
      const response = await axios.post('http://localhost:8000/api/orders', {
        table_id: tableId,
      });
      setOrder(response.data);
    } catch (error) {
      console.error('Failed to create order:', error);
    } finally {
      setLoadingOrder(false);
    }
  };

  const addToOrder = async (foodId, quantity = 1) => {
    if (!order) {
      await createOrder();
      return;
    }

    try {
      await axios.post(`http://localhost:8000/api/orders/${order.id}/items`, {
        food_id: foodId,
        quantity: quantity,
      });
      
      // Refresh order
      const response = await axios.get(`http://localhost:8000/api/orders/${order.id}`);
      setOrder(response.data);
    } catch (error) {
      console.error('Failed to add item to order:', error);
    }
  };

  const updateOrderItem = async (orderItemId, quantity) => {
    try {
      await axios.put(`http://localhost:8000/api/orders/${order.id}/items/${orderItemId}`, {
        quantity: quantity,
      });
      
      // Refresh order
      const response = await axios.get(`http://localhost:8000/api/orders/${order.id}`);
      setOrder(response.data);
    } catch (error) {
      console.error('Failed to update order item:', error);
    }
  };

  const removeFromOrder = async (orderItemId) => {
    try {
      await axios.delete(`http://localhost:8000/api/orders/${order.id}/items/${orderItemId}`);
      
      // Refresh order
      const response = await axios.get(`http://localhost:8000/api/orders/${order.id}`);
      setOrder(response.data);
    } catch (error) {
      console.error('Failed to remove item from order:', error);
    }
  };

  const sendToKitchen = async () => {
    try {
      console.log('Sending to kitchen for order:', order.id);
      const response = await axios.post(`http://localhost:8000/api/orders/${order.id}/close`);
      console.log('Kitchen response:', response.data);
      alert('Order sent to kitchen! Status: Sent to Kitchen');
      navigate('/');
    } catch (error) {
      console.error('Failed to send to kitchen:', error);
    }
  };

  const isTableOccupied = table?.status === 'occupied';

  const processPayment = async () => {
    if (!isTableOccupied) {
      alert('Table is not occupied. Cannot process payment.');
      return;
    }
    
    try {
      console.log('Processing payment for order:', order.id);
      const response = await axios.post(`http://localhost:8000/api/orders/${order.id}/payment`);
      console.log('Payment response:', response.data);
      navigate('/');
    } catch (error) {
      console.error('Failed to process payment:', error);
    }
  };

  const filteredFoods = foods.filter(food => {
    const matchesCategory = food.category === selectedCategory;
    const matchesSearch = food.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
                         food.description?.toLowerCase().includes(searchTerm.toLowerCase());
    return matchesCategory && matchesSearch;
  });

  if (loading) {
    return (
      <div className="min-h-screen bg-gray-100 flex items-center justify-center">
        <div className="text-lg">Loading...</div>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-gray-100">
      {/* Header */}
      <header className="bg-white shadow-sm border-b">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex justify-between items-center h-16">
            <div className="flex items-center">
              <button
                onClick={() => navigate('/')}
                className="text-xl font-bold text-gray-800 mr-4"
              >
                RestaurantPOS
              </button>
              
              <button
                onClick={logout}
                className="bg-red-600 text-white px-3 py-1 rounded-md hover:bg-red-700 transition-colors text-sm"
              >
                Logout
              </button>
            </div>
            
            <div className="flex items-center space-x-4">
              <div className="flex items-center space-x-2">
                <div className="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-medium">
                  {user?.name?.charAt(0)}
                </div>
                <span className="text-gray-700">{user?.name}</span>
                <span className="text-gray-500 text-sm">({user?.role})</span>
              </div>
            </div>
          </div>
        </div>
      </header>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div className="grid grid-cols-2 gap-8">
          {/* Menu Items */}
          <div className="bg-white rounded-lg shadow-md p-6">
            <div className="flex justify-between items-center mb-6">
              <div>
                <h2 className="text-2xl font-bold text-gray-800">Table {table?.table_number}</h2>
                <p className="text-gray-600">New Order</p>
              </div>
            </div>

            {/* Category Tabs */}
            <div className="flex space-x-2 mb-6 border-b">
              {categories.map((category) => (
                <button
                  key={category}
                  onClick={() => setSelectedCategory(category)}
                  className={`px-4 py-2 text-sm font-medium border-b-2 ${
                    selectedCategory === category
                      ? 'border-blue-600 text-blue-600'
                      : 'border-transparent text-gray-600 hover:text-gray-900'
                  }`}
                >
                  {category.charAt(0).toUpperCase() + category.slice(1).replace('_', ' ')}
                </button>
              ))}
            </div>

            {/* Search */}
            <div className="mb-6">
              <input
                type="text"
                placeholder="Search menu items..."
                value={searchTerm}
                onChange={(e) => setSearchTerm(e.target.value)}
                className="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              />
            </div>

            {/* Food Items */}
            <div className="space-y-4 max-h-96 overflow-y-auto">
              {filteredFoods.map((food) => (
                <div key={food.id} className="flex justify-between items-center p-4 border rounded-lg hover:bg-gray-50">
                  <div className="flex-1">
                    <h3 className="font-medium text-gray-900">{food.name}</h3>
                    <p className="text-sm text-gray-600">{food.description}</p>
                    <p className="text-lg font-bold text-green-600">${food.price}</p>
                  </div>
                  <button
                    onClick={() => addToOrder(food.id)}
                    className="ml-4 bg-blue-600 text-white p-2 rounded-full hover:bg-blue-700"
                  >
                    <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                  </button>
                </div>
              ))}
            </div>
          </div>

          {/* Current Order */}
          <div className="bg-white rounded-lg shadow-md p-6">
            <div className="mb-6">
              <div className="flex justify-between items-center">
                <div>
                  <h2 className="text-2xl font-bold text-gray-800">Current Order</h2>
                  <p className="text-gray-600">Table {table?.table_number}</p>
                  <p className="text-sm text-gray-500">{new Date().toLocaleDateString()}</p>
                </div>
                <div className="text-right">
                  <p className="text-sm text-gray-600">{user?.name}</p>
                </div>
              </div>
            </div>

            {!order ? (
              <div className="text-center py-8">
                <p className="text-gray-500 mb-4">No order created yet</p>
                <button
                  onClick={createOrder}
                  disabled={loadingOrder}
                  className="btn-primary"
                >
                  {loadingOrder ? 'Creating...' : 'Create Order'}
                </button>
              </div>
            ) : (
              <>
                {/* Order Items */}
                <div className="space-y-4 mb-6 max-h-64 overflow-y-auto">
                  {order.order_items?.length === 0 ? (
                    <p className="text-gray-500 text-center py-4">No items in order</p>
                  ) : (
                    order.order_items.map((item) => (
                      <div key={item.id} className="flex justify-between items-center p-3 border rounded-lg">
                        <div className="flex-1">
                          <h4 className="font-medium text-gray-900">{item.food.name}</h4>
                          <p className="text-sm text-gray-600">${item.price} each</p>
                        </div>
                        <div className="flex items-center space-x-2">
                          <button
                            onClick={() => updateOrderItem(item.id, Math.max(1, item.quantity - 1))}
                            className="w-8 h-8 bg-gray-200 rounded-full hover:bg-gray-300"
                          >
                            -
                          </button>
                          <span className="w-8 text-center">{item.quantity}</span>
                          <button
                            onClick={() => updateOrderItem(item.id, item.quantity + 1)}
                            className="w-8 h-8 bg-gray-200 rounded-full hover:bg-gray-300"
                          >
                            +
                          </button>
                          <span className="ml-4 font-medium">${item.subtotal}</span>
                          <button
                            onClick={() => removeFromOrder(item.id)}
                            className="ml-2 text-red-600 hover:text-red-800"
                          >
                            <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                          </button>
                        </div>
                      </div>
                    ))
                  )}
                </div>

                {/* Total */}
                <div className="border-t pt-4 mb-6">
                  <div className="flex justify-between items-center">
                    <span className="text-xl font-bold text-gray-900">Total</span>
                    <span className="text-2xl font-bold text-green-600">${order.total_amount}</span>
                  </div>
                </div>

                {/* Action Buttons */}
                <div className="space-y-3">
                  <button
                    onClick={sendToKitchen}
                    className="w-full btn-success"
                  >
                    Send to Kitchen
                  </button>
                  <button className="w-full btn-secondary">
                    Save Draft
                  </button>
                  <button
                    onClick={processPayment}
                    disabled={!isTableOccupied}
                    className={`w-full ${
                      isTableOccupied 
                        ? 'btn-primary' 
                        : 'btn-secondary opacity-50 cursor-not-allowed'
                    }`}
                  >
                    Process Payment
                  </button>
                  <button className="w-full btn-secondary">
                    Print Bill
                  </button>
                </div>
              </>
            )}
          </div>
        </div>
      </div>
    </div>
  );
};

export default OrderDetails;
