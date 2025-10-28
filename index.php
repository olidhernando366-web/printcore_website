import React, { useState } from 'react';
import { ShoppingCart, Package, Users, TrendingUp, Gift, LogIn, LogOut, Plus, Minus, Search, DollarSign, BarChart3 } from 'lucide-react';

const PrintCore360 = () => {
  const [activeModule, setActiveModule] = useState('dashboard');
  const [cart, setCart] = useState([]);
  const [selectedCustomer, setSelectedCustomer] = useState(null);

  // Sample data (would come from PHP backend)
  const products = [
    { id: 1, name: 'Business Cards (500)', sku: 'BC500', price: 25.00, stock: 150, category: 'Cards' },
    { id: 2, name: 'Flyers A4 (100)', sku: 'FLA4100', price: 15.00, stock: 200, category: 'Flyers' },
    { id: 3, name: 'Brochures (50)', sku: 'BR50', price: 35.00, stock: 80, category: 'Brochures' },
    { id: 4, name: 'Posters A3', sku: 'PA3', price: 8.50, stock: 120, category: 'Posters' },
  ];

  const customers = [
    { id: 1, name: 'John Smith', email: 'john@example.com', phone: '555-0101', points: 250 },
    { id: 2, name: 'Sarah Johnson', email: 'sarah@example.com', phone: '555-0102', points: 180 },
  ];

  const recentSales = [
    { id: 1, customer: 'John Smith', total: 75.00, date: '2025-10-14', status: 'completed' },
    { id: 2, customer: 'Sarah Johnson', total: 43.50, date: '2025-10-13', status: 'completed' },
  ];

  const addToCart = (product) => {
    const existing = cart.find(item => item.id === product.id);
    if (existing) {
      setCart(cart.map(item => 
        item.id === product.id ? { ...item, quantity: item.quantity + 1 } : item
      ));
    } else {
      setCart([...cart, { ...product, quantity: 1 }]);
    }
  };

  const updateQuantity = (id, delta) => {
    setCart(cart.map(item => {
      if (item.id === id) {
        const newQty = Math.max(0, item.quantity + delta);
        return { ...item, quantity: newQty };
      }
      return item;
    }).filter(item => item.quantity > 0));
  };

  const calculateTotal = () => {
    return cart.reduce((sum, item) => sum + (item.price * item.quantity), 0).toFixed(2);
  };

  const calculatePoints = (total) => {
    return Math.floor(total);
  };

  const completeSale = () => {
    if (cart.length === 0) {
      alert('Cart is empty!');
      return;
    }
    const total = parseFloat(calculateTotal());
    const points = calculatePoints(total);
    alert(`Sale completed!\nTotal: $${total}\nLoyalty Points Earned: ${points}`);
    setCart([]);
    setSelectedCustomer(null);
  };

  const DashboardModule = () => (
    <div className="space-y-6">
      <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div className="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg p-6 text-white">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-blue-100 text-sm">Today's Sales</p>
              <p className="text-3xl font-bold mt-2">$1,250</p>
            </div>
            <DollarSign className="w-12 h-12 opacity-50" />
          </div>
        </div>
        <div className="bg-gradient-to-br from-green-500 to-green-600 rounded-lg p-6 text-white">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-green-100 text-sm">Total Products</p>
              <p className="text-3xl font-bold mt-2">548</p>
            </div>
            <Package className="w-12 h-12 opacity-50" />
          </div>
        </div>
        <div className="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg p-6 text-white">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-purple-100 text-sm">Active Customers</p>
              <p className="text-3xl font-bold mt-2">87</p>
            </div>
            <Users className="w-12 h-12 opacity-50" />
          </div>
        </div>
        <div className="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg p-6 text-white">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-orange-100 text-sm">Points Redeemed</p>
              <p className="text-3xl font-bold mt-2">3,420</p>
            </div>
            <Gift className="w-12 h-12 opacity-50" />
          </div>
        </div>
      </div>

      <div className="bg-white rounded-lg shadow p-6">
        <h3 className="text-lg font-semibold mb-4">Recent Sales</h3>
        <div className="overflow-x-auto">
          <table className="w-full">
            <thead>
              <tr className="border-b">
                <th className="text-left py-2">Order ID</th>
                <th className="text-left py-2">Customer</th>
                <th className="text-left py-2">Date</th>
                <th className="text-right py-2">Total</th>
                <th className="text-left py-2">Status</th>
              </tr>
            </thead>
            <tbody>
              {recentSales.map(sale => (
                <tr key={sale.id} className="border-b hover:bg-gray-50">
                  <td className="py-3">#{sale.id}</td>
                  <td className="py-3">{sale.customer}</td>
                  <td className="py-3">{sale.date}</td>
                  <td className="py-3 text-right">${sale.total.toFixed(2)}</td>
                  <td className="py-3">
                    <span className="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">
                      {sale.status}
                    </span>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );

  const POSModule = () => (
    <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <div className="lg:col-span-2 space-y-4">
        <div className="bg-white rounded-lg shadow p-4">
          <div className="flex items-center gap-2 mb-4">
            <Search className="w-5 h-5 text-gray-400" />
            <input
              type="text"
              placeholder="Search products..."
              className="flex-1 outline-none"
            />
          </div>
        </div>

        <div className="bg-white rounded-lg shadow p-4">
          <h3 className="font-semibold mb-4">Products</h3>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            {products.map(product => (
              <div key={product.id} className="border rounded-lg p-4 hover:shadow-md transition-shadow">
                <div className="flex justify-between items-start mb-2">
                  <div>
                    <h4 className="font-semibold">{product.name}</h4>
                    <p className="text-sm text-gray-500">{product.sku}</p>
                  </div>
                  <span className="text-lg font-bold text-blue-600">${product.price}</span>
                </div>
                <div className="flex justify-between items-center">
                  <span className="text-sm text-gray-600">Stock: {product.stock}</span>
                  <button
                    onClick={() => addToCart(product)}
                    className="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition-colors"
                  >
                    Add to Cart
                  </button>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>

      <div className="space-y-4">
        <div className="bg-white rounded-lg shadow p-4">
          <h3 className="font-semibold mb-4">Customer</h3>
          <select
            className="w-full border rounded p-2"
            value={selectedCustomer?.id || ''}
            onChange={(e) => setSelectedCustomer(customers.find(c => c.id === parseInt(e.target.value)))}
          >
            <option value="">Walk-in Customer</option>
            {customers.map(customer => (
              <option key={customer.id} value={customer.id}>
                {customer.name} ({customer.points} pts)
              </option>
            ))}
          </select>
        </div>

        <div className="bg-white rounded-lg shadow p-4">
          <h3 className="font-semibold mb-4 flex items-center gap-2">
            <ShoppingCart className="w-5 h-5" />
            Cart ({cart.length})
          </h3>
          <div className="space-y-2 max-h-64 overflow-y-auto mb-4">
            {cart.length === 0 ? (
              <p className="text-gray-500 text-center py-4">Cart is empty</p>
            ) : (
              cart.map(item => (
                <div key={item.id} className="flex items-center justify-between border-b pb-2">
                  <div className="flex-1">
                    <p className="font-medium text-sm">{item.name}</p>
                    <p className="text-xs text-gray-500">${item.price} each</p>
                  </div>
                  <div className="flex items-center gap-2">
                    <button
                      onClick={() => updateQuantity(item.id, -1)}
                      className="w-6 h-6 flex items-center justify-center bg-gray-200 rounded hover:bg-gray-300"
                    >
                      <Minus className="w-4 h-4" />
                    </button>
                    <span className="w-8 text-center">{item.quantity}</span>
                    <button
                      onClick={() => updateQuantity(item.id, 1)}
                      className="w-6 h-6 flex items-center justify-center bg-gray-200 rounded hover:bg-gray-300"
                    >
                      <Plus className="w-4 h-4" />
                    </button>
                  </div>
                  <p className="font-semibold ml-4 w-16 text-right">
                    ${(item.price * item.quantity).toFixed(2)}
                  </p>
                </div>
              ))
            )}
          </div>

          <div className="border-t pt-4 space-y-2">
            <div className="flex justify-between text-lg font-bold">
              <span>Total:</span>
              <span>${calculateTotal()}</span>
            </div>
            {selectedCustomer && (
              <div className="flex justify-between text-sm text-green-600">
                <span>Points to Earn:</span>
                <span>+{calculatePoints(parseFloat(calculateTotal()))}</span>
              </div>
            )}
            <button
              onClick={completeSale}
              className="w-full bg-green-500 text-white py-3 rounded-lg font-semibold hover:bg-green-600 transition-colors"
            >
              Complete Sale
            </button>
          </div>
        </div>
      </div>
    </div>
  );

  const InventoryModule = () => (
    <div className="bg-white rounded-lg shadow p-6">
      <div className="flex justify-between items-center mb-6">
        <h3 className="text-xl font-semibold">Inventory Management</h3>
        <button className="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
          Add Product
        </button>
      </div>
      <div className="overflow-x-auto">
        <table className="w-full">
          <thead>
            <tr className="border-b">
              <th className="text-left py-2">SKU</th>
              <th className="text-left py-2">Product Name</th>
              <th className="text-left py-2">Category</th>
              <th className="text-right py-2">Price</th>
              <th className="text-right py-2">Stock</th>
              <th className="text-center py-2">Actions</th>
            </tr>
          </thead>
          <tbody>
            {products.map(product => (
              <tr key={product.id} className="border-b hover:bg-gray-50">
                <td className="py-3">{product.sku}</td>
                <td className="py-3">{product.name}</td>
                <td className="py-3">{product.category}</td>
                <td className="py-3 text-right">${product.price}</td>
                <td className="py-3 text-right">
                  <span className={`px-2 py-1 rounded ${product.stock < 100 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'}`}>
                    {product.stock}
                  </span>
                </td>
                <td className="py-3 text-center">
                  <button className="text-blue-500 hover:text-blue-700 mr-2">Edit</button>
                  <button className="text-red-500 hover:text-red-700">Delete</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );

  const LoyaltyModule = () => (
    <div className="space-y-6">
      <div className="bg-white rounded-lg shadow p-6">
        <h3 className="text-xl font-semibold mb-6">Loyalty Program Management</h3>
        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
          <div className="border rounded-lg p-4 bg-gradient-to-br from-purple-50 to-purple-100">
            <p className="text-sm text-purple-600 mb-2">Total Points Earned</p>
            <p className="text-3xl font-bold text-purple-700">12,450</p>
          </div>
          <div className="border rounded-lg p-4 bg-gradient-to-br from-orange-50 to-orange-100">
            <p className="text-sm text-orange-600 mb-2">Points Redeemed</p>
            <p className="text-3xl font-bold text-orange-700">3,420</p>
          </div>
          <div className="border rounded-lg p-4 bg-gradient-to-br from-green-50 to-green-100">
            <p className="text-sm text-green-600 mb-2">Active Members</p>
            <p className="text-3xl font-bold text-green-700">87</p>
          </div>
        </div>

        <h4 className="font-semibold mb-4">Customer Loyalty Points</h4>
        <div className="overflow-x-auto">
          <table className="w-full">
            <thead>
              <tr className="border-b">
                <th className="text-left py-2">Customer</th>
                <th className="text-left py-2">Email</th>
                <th className="text-right py-2">Points Balance</th>
                <th className="text-center py-2">Actions</th>
              </tr>
            </thead>
            <tbody>
              {customers.map(customer => (
                <tr key={customer.id} className="border-b hover:bg-gray-50">
                  <td className="py-3">{customer.name}</td>
                  <td className="py-3">{customer.email}</td>
                  <td className="py-3 text-right">
                    <span className="px-3 py-1 bg-purple-100 text-purple-800 rounded-full font-semibold">
                      {customer.points} pts
                    </span>
                  </td>
                  <td className="py-3 text-center">
                    <button className="text-blue-500 hover:text-blue-700 mr-2">Add Points</button>
                    <button className="text-orange-500 hover:text-orange-700">Redeem</button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );

  return (
    <div className="min-h-screen bg-gray-100">
      {/* Header */}
      <div className="bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow-lg">
        <div className="container mx-auto px-4 py-4">
          <div className="flex items-center justify-between">
            <div className="flex items-center gap-3">
              <Package className="w-8 h-8" />
              <div>
                <h1 className="text-2xl font-bold">PrintCore 360</h1>
                <p className="text-blue-200 text-sm">Holistic Sales, Stock & Loyalty Management</p>
              </div>
            </div>
            <div className="flex items-center gap-4">
              <span className="text-sm">Admin: olid</span>
              <button className="flex items-center gap-2 bg-blue-700 px-4 py-2 rounded hover:bg-blue-600">
                <LogOut className="w-4 h-4" />
                Logout
              </button>
            </div>
          </div>
        </div>
      </div>

      {/* Navigation */}
      <div className="bg-white shadow">
        <div className="container mx-auto px-4">
          <div className="flex gap-1">
            {[
              { id: 'dashboard', label: 'Dashboard', icon: BarChart3 },
              { id: 'pos', label: 'Point of Sale', icon: ShoppingCart },
              { id: 'inventory', label: 'Inventory', icon: Package },
              { id: 'loyalty', label: 'Loyalty', icon: Gift },
            ].map(module => (
              <button
                key={module.id}
                onClick={() => setActiveModule(module.id)}
                className={`flex items-center gap-2 px-6 py-4 font-medium transition-colors ${
                  activeModule === module.id
                    ? 'text-blue-600 border-b-2 border-blue-600'
                    : 'text-gray-600 hover:text-blue-600'
                }`}
              >
                <module.icon className="w-5 h-5" />
                {module.label}
              </button>
            ))}
          </div>
        </div>
      </div>

      {/* Content */}
      <div className="container mx-auto px-4 py-8">
        {activeModule === 'dashboard' && <DashboardModule />}
        {activeModule === 'pos' && <POSModule />}
        {activeModule === 'inventory' && <InventoryModule />}
        {activeModule === 'loyalty' && <LoyaltyModule />}
      </div>
    </div>
  );
};

export default PrintCore360;