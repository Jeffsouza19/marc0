/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import React, { useState } from 'react';
import {
  Plus,
  Receipt,
  Search,
  TrendingUp,
  RotateCcw,
  AlertTriangle,
  ChevronLeft,
  ChevronRight,
  Trash2,
  X,
  UploadCloud,
  FileCode
} from 'lucide-react';
import { InventoryItem } from '../types';

interface InventoryTabProps {
  inventory: InventoryItem[];
  setInventory: React.Dispatch<React.SetStateAction<InventoryItem[]>>;
  addActivity: (activity: any) => void;
  searchQuery: string;
}

export default function InventoryTab({
  inventory,
  setInventory,
  addActivity,
  searchQuery
}: InventoryTabProps) {
  // Local Filtering & Tabbing layout State
  const [selectedCategory, setSelectedCategory] = useState<'Raw Materials' | 'Scraps/Offcuts'>('Raw Materials');
  const [tableFilter, setTableFilter] = useState('');
  const [currentPage, setCurrentPage] = useState(1);
  const itemsPerPage = 5;

  // New Item and XML Mock State
  const [showAddModal, setShowAddModal] = useState(false);
  const [showXmlModal, setShowXmlModal] = useState(false);
  const [isXmlLoading, setIsXmlLoading] = useState(false);

  // Form states
  const [newName, setNewName] = useState('');
  const [newType, setNewType] = useState('Engineered Wood');
  const [newDim, setNewDim] = useState('2440 x 1220 mm');
  const [newQty, setNewQty] = useState(10);
  const [newUnit, setNewUnit] = useState('Sht');
  const [newCost, setNewCost] = useState(110);
  const [newCat, setNewCat] = useState<'Raw Materials' | 'Scraps/Offcuts'>('Raw Materials');

  // Compute stats dynamically from active list state
  const rawValueSum = inventory
    .filter((i) => i.category === 'Raw Materials')
    .reduce((sum, item) => sum + item.quantity * item.unitCost, 0);

  const scrapsQuantitySum = inventory
    .filter((i) => i.category === 'Scraps/Offcuts')
    .reduce((sum, item) => sum + item.quantity, 0);

  const scrapsValueEst = inventory
    .filter((i) => i.category === 'Scraps/Offcuts')
    .reduce((sum, item) => sum + item.quantity * item.unitCost, 0);

  const lowStockCount = inventory.filter((i) => i.status === 'Low Stock' || i.status === 'Critical').length;

  // Filter the items shown in the table
  const searchInput = (tableFilter || searchQuery).toLowerCase();
  const filteredItems = inventory.filter((item) => {
    // Stage 1: Matches Category
    if (item.category !== selectedCategory) return false;

    // Stage 2: Matches Searches
    if (!searchInput) return true;
    return (
      item.name.toLowerCase().includes(searchInput) ||
      item.id.toLowerCase().includes(searchInput) ||
      item.materialType.toLowerCase().includes(searchInput) ||
      item.dimensions.toLowerCase().includes(searchInput)
    );
  });

  // Pages breakdown
  const totalPages = Math.ceil(filteredItems.length / itemsPerPage) || 1;
  const startIndex = (currentPage - 1) * itemsPerPage;
  const currentItems = filteredItems.slice(startIndex, startIndex + itemsPerPage);

  // Helper actions
  const getStatusBadge = (status: InventoryItem['status']) => {
    switch (status) {
      case 'Critical':
        return 'bg-red-50 border border-red-200 text-red-600 font-bold';
      case 'Low Stock':
        return 'bg-amber-50 border border-amber-200 text-amber-600 font-semibold';
      default:
        return 'bg-slate-50 border border-slate-200 text-slate-500 font-medium';
    }
  };

  const handleDeleteItem = (id: string, name: string) => {
    if (confirm(`Remove inventory item: ${name}?`)) {
      setInventory((prev) => prev.filter((i) => i.id !== id));
      addActivity({
        text: `Removed item ${name} from stock files.`,
        user: 'USR-442',
        type: 'update'
      });
    }
  };

  // Submit manual item addition
  const handleAddItem = (e: React.FormEvent) => {
    e.preventDefault();
    if (!newName.trim() || !newDim.trim()) return;

    // Derive status based on qty
    let status: InventoryItem['status'] = 'Optimal';
    if (newQty <= 2) status = 'Critical';
    else if (newQty <= 5) status = 'Low Stock';

    const skuPrefix = newCat === 'Raw Materials' ? 'INV' : 'SCR';
    const cleanId = `${skuPrefix}-${newName.substring(0, 3).toUpperCase()}-${Math.floor(100 + Math.random() * 900)}`;

    const newItem: InventoryItem = {
      id: cleanId,
      name: newName.trim(),
      materialType: newType,
      dimensions: newDim.trim(),
      quantity: Number(newQty),
      unit: newUnit,
      unitCost: Number(newCost),
      status,
      category: newCat
    };

    setInventory((prev) => [newItem, ...prev]);
    addActivity({
      text: `Inventoried ${newQty} ${newUnit} of ${newName.trim()} (${newCat})`,
      user: 'USR-442',
      type: 'success'
    });

    // Reset Form
    setNewName('');
    setNewDim('2440 x 1220 mm');
    setNewQty(10);
    setNewCost(110);
    setShowAddModal(false);
  };

  // Simulated Import of NFe XML Invoice
  const handleImportXmlFile = () => {
    setIsXmlLoading(true);

    // Add delay to show interactive spinner
    setTimeout(() => {
      const parsedItems: InventoryItem[] = [
        {
          id: 'INV-BQTZ-XML',
          name: 'Brazilian Quartzite Slab (Elite)',
          materialType: 'Natural Stone',
          dimensions: '3100 x 1800 mm',
          quantity: 6,
          unit: 'Slb',
          unitCost: 890.00,
          status: 'Optimal',
          category: 'Raw Materials'
        },
        {
          id: 'INV-CED-XML',
          name: 'Premium Red Cedar Timber',
          materialType: 'Natural Wood',
          dimensions: '4000 x 200 x 50 mm',
          quantity: 25,
          unit: 'Pcs',
          unitCost: 42.00,
          status: 'Optimal',
          category: 'Raw Materials'
        }
      ];

      setInventory((prev) => [...parsedItems, ...prev]);
      addActivity({
        text: 'NFe (XML) batch parsed successfully. Registered 2 new quartz/wood assets.',
        user: 'System',
        type: 'success'
      });

      setIsXmlLoading(false);
      setShowXmlModal(false);
      alert('NFe XML invoice processed! Imported: 6 Elite Quartzite slabs & 25 Red Cedar logs.');
    }, 1400);
  };

  return (
    <div className="flex flex-col gap-6 w-full animate-fade-in text-left text-slate-100">
      {/* Page Header */}
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-white/10">
        <div>
          <h2 className="text-xl md:text-2xl font-bold text-white tracking-tight hidden md:block">
            Stock & Scrap Management
          </h2>
          <h2 className="text-xl font-bold text-white tracking-tight md:hidden">
            Stock Management
          </h2>
          <p className="text-xs text-slate-400 mt-0.5">
            Manage raw materials and track usable offcuts across all machinery storage facilities.
          </p>
        </div>
        <div className="flex items-center gap-2">
          <button
            onClick={() => setShowAddModal(true)}
            className="h-9 px-3.5 border border-white/10 bg-white/5 hover:bg-white/10 text-slate-200 font-mono text-xs font-bold rounded-xl flex items-center gap-1.5 transition-all cursor-pointer"
          >
            <Plus className="h-4.5 w-4.5 text-slate-300" />
            <span>Manual Entry</span>
          </button>
          <button
            onClick={() => setShowXmlModal(true)}
            className="h-9 px-3.5 bg-gradient-to-tr from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-mono text-xs font-bold rounded-xl flex items-center gap-1.5 transition-all shadow-lg border border-white/15 cursor-pointer"
          >
            <Receipt className="h-4.5 w-4.5 text-white animate-pulse" />
            <span>Import NFe (XML)</span>
          </button>
        </div>
      </div>

      {/* Dynamic Metric overview Cards */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        {/* Total Raw Stock Value Card */}
        <div className="glass rounded-2xl p-5 flex flex-col justify-between">
          <span className="font-mono text-[10px] font-semibold text-slate-400 uppercase tracking-wide">
            Total Raw Value
          </span>
          <span className="text-2xl font-bold text-white tracking-tight mt-2">
            ${rawValueSum.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}
          </span>
          <div className="mt-4 flex items-center gap-1.5 text-emerald-400 font-mono text-xs font-bold">
            <TrendingUp className="h-3.5 w-3.5" />
            <span>+2.4% this month</span>
          </div>
        </div>

        {/* Usable Scrap Count Card */}
        <div className="glass rounded-2xl p-5 flex flex-col justify-between">
          <span className="font-mono text-[10px] font-semibold text-slate-400 uppercase tracking-wide">
            Usable Scraps/Offcuts
          </span>
          <span className="text-2xl font-bold text-white tracking-tight mt-2">
            {scrapsQuantitySum} Units
          </span>
          <div className="mt-4 flex items-center gap-1.5 text-slate-400 font-mono text-xs font-medium">
            <RotateCcw className="h-3.5 w-3.5 text-slate-400" />
            <span>Est. value ${scrapsValueEst.toLocaleString('en-US', { maximumFractionDigits: 0 })}</span>
          </div>
        </div>

        {/* Stock Warning Action Card */}
        <div className="bg-rose-500/10 border border-rose-500/20 rounded-2xl p-5 flex flex-col justify-between">
          <span className="font-mono text-[10px] font-bold text-rose-300 uppercase tracking-wide">
            Action Required
          </span>
          <span className="text-2xl font-bold text-rose-400 tracking-tight mt-2">
            {lowStockCount} Low Stock
          </span>
          <div className="mt-4 flex items-center gap-1.5 text-rose-400 font-mono text-xs font-semibold">
            <AlertTriangle className="h-3.5 w-3.5 animate-pulse" />
            <span>Production risk identified</span>
          </div>
        </div>
      </div>

      {/* Main Data Section containing Tabs, search filter, and list table */}
      <div className="glass rounded-2xl flex flex-col overflow-hidden">
        {/* Table Controls toolbar */}
        <div className="px-5 py-3.5 border-b border-white/10 flex flex-col sm:flex-row justify-between items-center gap-4 bg-white/5">
          {/* Category Toggle Switches */}
          <div className="bg-white/5 p-1 rounded-xl inline-flex w-full sm:w-auto self-start border border-white/5">
            {(['Raw Materials', 'Scraps/Offcuts'] as const).map((cat) => (
              <button
                key={cat}
                onClick={() => {
                  setSelectedCategory(cat);
                  setCurrentPage(1);
                }}
                className={`flex-1 sm:flex-none px-4 py-1.5 rounded-lg font-mono text-xs font-bold transition-all duration-150 cursor-pointer ${
                  selectedCategory === cat
                    ? 'bg-white/15 text-white shadow-inner border border-white/5'
                    : 'text-slate-400 hover:text-white'
                }`}
              >
                {cat}
              </button>
            ))}
          </div>

          {/* Quick Filter searches */}
          <div className="relative w-full sm:w-64">
            <Search className="h-4 w-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
            <input
              type="text"
              placeholder="Filter materials list..."
              value={tableFilter}
              onChange={(e) => {
                setTableFilter(e.target.value);
                setCurrentPage(1);
              }}
              className="w-full text-xs h-8 pl-9 pr-3 bg-white/5 border border-white/10 text-white placeholder-slate-500 focus:border-indigo-400 focus:ring-1 focus:ring-indigo-400 focus:outline-none rounded-xl"
            />
          </div>
        </div>

        {/* Real Data Table Grid */}
        <div className="overflow-x-auto">
          <table className="w-full text-left border-collapse">
            <thead>
              <tr className="bg-white/5 border-b border-white/10 font-mono text-[10px] font-bold text-slate-300 uppercase tracking-widest leading-none">
                <th className="px-5 py-3.5">Item Name</th>
                <th className="px-5 py-3.5">Material Type</th>
                <th className="px-5 py-3.5">Dimensions (LxW)</th>
                <th className="px-5 py-3.5 text-right">Quantity</th>
                <th className="px-5 py-3.5 text-right">Unit Cost</th>
                <th className="px-5 py-3.5 text-center">Status</th>
                <th className="px-5 py-3.5 w-16"></th>
              </tr>
            </thead>
            <tbody className="text-xs text-slate-300 divide-y divide-[#ffffff]/5">
              {currentItems.length === 0 ? (
                <tr>
                  <td colSpan={7} className="text-center py-14 text-slate-400 font-mono">
                    No items registered in {selectedCategory}.
                  </td>
                </tr>
              ) : (
                currentItems.map((item) => (
                  <tr
                    key={item.id}
                    className="hover:bg-white/5 transition-colors group"
                  >
                    <td className="px-5 py-4">
                      <div className="flex flex-col text-left">
                        <span className="font-bold text-white leading-snug">{item.name}</span>
                        <span className="font-mono text-[9px] text-slate-400 mt-0.5">{item.id}</span>
                      </div>
                    </td>
                    <td className="px-5 py-4 font-mono text-[11px] text-slate-300">
                      {item.materialType}
                    </td>
                    <td className="px-5 py-4 font-mono text-[11px] text-slate-300">
                      {item.dimensions}
                    </td>
                    <td className={`px-5 py-4 text-right font-mono font-bold ${
                      item.status === 'Critical' || item.status === 'Low Stock' ? 'text-rose-400 font-extrabold' : 'text-white'
                    }`}>
                      {item.quantity} {item.unit}
                    </td>
                    <td className="px-5 py-4 text-right font-mono text-slate-200">
                      ${item.unitCost.toFixed(2)}
                    </td>
                    <td className="px-5 py-4 text-center">
                      <span className={`inline-flex px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wide leading-none select-none ${getStatusBadge(item.status)}`}>
                        {item.status}
                      </span>
                    </td>
                    <td className="px-5 py-4 text-right">
                      <button
                        onClick={() => handleDeleteItem(item.id, item.name)}
                        className="p-1 hover:bg-white/10 hover:text-rose-400 rounded-lg text-slate-400 group-hover:opacity-100 md:opacity-0 transition-all cursor-pointer"
                        title="Delete material from inventory log"
                      >
                        <Trash2 className="h-4 w-4" />
                      </button>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>

        {/* Table Footer Pagination */}
        <div className="px-5 py-3 bg-white/5 border-t border-white/10 flex items-center justify-between font-mono text-[10px] text-slate-400 font-semibold select-none">
          <span>
            Showing {filteredItems.length === 0 ? 0 : startIndex + 1}-
            {Math.min(startIndex + itemsPerPage, filteredItems.length)} of {filteredItems.length} items
          </span>
          <div className="flex items-center gap-2">
            <button
              onClick={() => setCurrentPage((c) => Math.max(c - 1, 1))}
              disabled={currentPage === 1}
              className="w-7 h-7 flex items-center justify-center rounded-lg border border-white/10 bg-white/5 hover:bg-white/10 disabled:opacity-40 disabled:hover:bg-white/5 cursor-pointer text-slate-300"
            >
              <ChevronLeft className="h-4 w-4" />
            </button>
            <span className="text-slate-300">
              {currentPage} / {totalPages}
            </span>
            <button
              onClick={() => setCurrentPage((c) => Math.min(c + 1, totalPages))}
              disabled={currentPage === totalPages}
              className="w-7 h-7 flex items-center justify-center rounded-lg border border-white/10 bg-white/5 hover:bg-white/10 disabled:opacity-40 disabled:hover:bg-white/5 cursor-pointer text-slate-300"
            >
              <ChevronRight className="h-4 w-4" />
            </button>
          </div>
        </div>
      </div>

      {/* MANUAL ENTRY ADDITION MODAL */}
      {showAddModal && (
        <div className="fixed inset-0 bg-slate-950/60 backdrop-blur-md flex items-center justify-center z-50 p-4">
          <div className="glass-heavy border border-white/12 rounded-2xl max-w-md w-full p-6 shadow-2xl relative animate-scale-up text-left">
            <button
              onClick={() => setShowAddModal(false)}
              className="absolute top-4 right-4 text-slate-400 hover:text-white cursor-pointer"
            >
              <X className="h-5 w-5" />
            </button>

            <div className="mb-4">
              <h3 className="text-sm font-bold text-white tracking-tight">
                Add Stock Entry Manual Item
              </h3>
              <p className="text-xs text-slate-400">
                Increment database counts manually with specific dimensions and costs.
              </p>
            </div>

            <form onSubmit={handleAddItem} className="flex flex-col gap-3">
              {/* Category Select toggle */}
              <div className="flex flex-col gap-1">
                <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                  Location Inventory Cluster
                </label>
                <div className="grid grid-cols-2 gap-2 mt-0.5">
                  {(['Raw Materials', 'Scraps/Offcuts'] as const).map((c) => (
                    <button
                      key={c}
                      type="button"
                      onClick={() => setNewCat(c)}
                      className={`py-1.5 px-3 border rounded-xl text-[11px] font-bold font-mono text-center transition-all cursor-pointer ${
                        newCat === c
                          ? 'border-indigo-400 bg-indigo-500/15 text-indigo-300'
                          : 'border-white/10 text-slate-400 hover:bg-white/5 hover:text-slate-300'
                      }`}
                    >
                      {c === 'Raw Materials' ? 'Raw Materials' : 'Offcuts/Scraps'}
                    </button>
                  ))}
                </div>
              </div>

              {/* Name input */}
              <div className="flex flex-col gap-1">
                <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                  Item Description / SKU Name
                </label>
                <input
                  type="text"
                  required
                  placeholder="e.g. Cedar Wood Plank 10mm or Quartz trim"
                  value={newName}
                  onChange={(e) => setNewName(e.target.value)}
                  className="bg-white/5 border border-white/10 rounded-xl px-2.5 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none"
                />
              </div>

              {/* Material Cluster and Dimension size */}
              <div className="grid grid-cols-2 gap-2">
                <div className="flex flex-col gap-1">
                  <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                    Material Type Classification
                  </label>
                  <select
                    value={newType}
                    onChange={(e) => setNewType(e.target.value)}
                    className="bg-white/5 border border-white/10 rounded-xl px-2 py-2 text-xs text-slate-300 focus:ring-1 focus:ring-indigo-400 focus:outline-none appearance-none"
                  >
                    <option className="bg-[#111424]" value="Engineered Wood">Engineered Wood</option>
                    <option className="bg-[#111424]" value="Natural Stone">Natural Stone</option>
                    <option className="bg-[#111424]" value="Engineered Stone">Engineered Stone</option>
                    <option className="bg-[#111424]" value="Natural Wood">Natural Wood</option>
                    <option className="bg-[#111424]" value="Metal">Metal</option>
                  </select>
                </div>

                <div className="flex flex-col gap-1">
                  <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                    Dimensions (LxW)
                  </label>
                  <input
                    type="text"
                    required
                    placeholder="e.g. 2440 x 1220 mm"
                    value={newDim}
                    onChange={(e) => setNewDim(e.target.value)}
                    className="bg-white/5 border border-white/10 rounded-xl px-2.5 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none"
                  />
                </div>
              </div>

              {/* Quantity size and units */}
              <div className="grid grid-cols-3 gap-2">
                <div className="flex flex-col gap-1">
                  <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                    Initial Count
                  </label>
                  <input
                    type="number"
                    required
                    min={1}
                    value={newQty}
                    onChange={(e) => setNewQty(Number(e.target.value))}
                    className="bg-white/5 border border-white/10 rounded-xl px-2.5 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none font-mono"
                  />
                </div>

                <div className="flex flex-col gap-1">
                  <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                    Count Units
                  </label>
                  <select
                    value={newUnit}
                    onChange={(e) => setNewUnit(e.target.value)}
                    className="bg-white/5 border border-white/10 rounded-xl px-2 py-2 text-xs text-slate-300 focus:ring-1 focus:ring-indigo-400 focus:outline-none appearance-none"
                  >
                    <option className="bg-[#111424]" value="Sht">Sht (Sheet)</option>
                    <option className="bg-[#111424]" value="Slb">Slb (Slab)</option>
                    <option className="bg-[#111424]" value="Pcs">Pcs (Pieces)</option>
                  </select>
                </div>

                <div className="flex flex-col gap-1">
                  <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                    Unit Cost (USD)
                  </label>
                  <input
                    type="number"
                    required
                    min={1}
                    value={newCost}
                    onChange={(e) => setNewCost(Number(e.target.value))}
                    className="bg-white/5 border border-white/10 rounded-xl px-2.5 py-2 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none font-mono"
                  />
                </div>
              </div>

              {/* Submit triggers */}
              <div className="flex justify-end gap-2 pt-3 border-t border-white/10 mt-2">
                <button
                  type="button"
                  onClick={() => setShowAddModal(false)}
                  className="px-3.5 py-2 border border-white/10 rounded-xl text-xs font-mono font-medium text-slate-400 hover:bg-white/5 cursor-pointer"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  className="px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 border border-white/10 text-white font-mono text-xs font-bold rounded-xl transition-all cursor-pointer shadow-lg"
                >
                  Confirm Addition
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* XML INVOICE LOADER IMPORT MODAL */}
      {showXmlModal && (
        <div className="fixed inset-0 bg-slate-950/60 backdrop-blur-md flex items-center justify-center z-50 p-4">
          <div className="glass-heavy border border-white/12 rounded-2xl max-w-md w-full p-6 shadow-2xl relative animate-scale-up text-center">
            <button
              onClick={() => setShowXmlModal(false)}
              className="absolute top-4 right-4 text-slate-400 hover:text-white cursor-pointer"
              disabled={isXmlLoading}
            >
              <X className="h-5 w-5" />
            </button>

            <div className="mb-5 flex flex-col items-center">
              <div className="w-12 h-12 rounded-full bg-indigo-500/10 flex items-center justify-center border border-indigo-500/20 mb-2">
                <UploadCloud className="h-6 w-6 text-indigo-400 animate-pulse" />
              </div>
              <h3 className="text-sm font-bold text-white tracking-tight">
                Import NFe Electronic Invoice (XML)
              </h3>
              <p className="text-xs text-slate-400 max-w-[280px] mt-1 mx-auto leading-relaxed">
                Connect external digital XML invoicing codes directly into Marc0 Stock levels.
              </p>
            </div>

            {isXmlLoading ? (
              <div className="flex flex-col items-center justify-center p-8 bg-white/5 border border-white/10 rounded-xl">
                <FileCode className="h-10 w-10 text-indigo-400 animate-bounce mb-3" />
                <span className="text-xs font-mono font-bold text-indigo-300 leading-none">
                  Compiling Brazilian XML Tax fields...
                </span>
                <span className="text-[10px] text-slate-400 mt-1 uppercase tracking-widest leading-none">
                  Deriving dimensions & cost averages
                </span>
              </div>
            ) : (
                <div
                  onClick={handleImportXmlFile}
                  className="border-2 border-dashed border-white/10 hover:border-indigo-400 bg-white/5 hover:bg-white/10 rounded-xl p-10 cursor-pointer transition-all flex flex-col items-center justify-center"
                >
                  <UploadCloud className="h-8 w-8 text-slate-400 mb-2" />
                  <span className="text-xs font-semibold text-slate-200 leading-none">
                    Select invoice XML code file
                  </span>
                  <span className="text-[10px] text-slate-400 mt-1 uppercase tracking-wider">
                    Or click here to simulate importing typical NFe invoice
                  </span>
                </div>
            )}

            <div className="flex justify-end gap-2 pt-3 border-t border-white/10 mt-5">
              <button
                type="button"
                onClick={() => setShowXmlModal(false)}
                className="px-3.5 py-2 border border-white/10 rounded-xl text-xs font-mono font-medium text-slate-400 hover:bg-white/5 cursor-pointer"
                disabled={isXmlLoading}
              >
                Cancel
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
