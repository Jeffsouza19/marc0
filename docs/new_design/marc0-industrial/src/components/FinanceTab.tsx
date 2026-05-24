/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import React, { useState } from 'react';
import {
  Download,
  DollarSign,
  TrendingUp,
  Boxes,
  History,
  ChevronLeft,
  ChevronRight,
  Search,
  Plus,
  X
} from 'lucide-react';
import { TransactionLog } from '../types';

interface FinanceTabProps {
  transactions: TransactionLog[];
  setTransactions: React.Dispatch<React.SetStateAction<TransactionLog[]>>;
  addActivity: (activity: any) => void;
  searchQuery: string;
}

export default function FinanceTab({
  transactions,
  setTransactions,
  addActivity,
  searchQuery
}: FinanceTabProps) {
  // Dropdown Filtering States
  const [dateRange, setDateRange] = useState('All Periods');
  const [tenantOrg, setTenantOrg] = useState('All Tenants');
  const [localSearch, setLocalSearch] = useState('');
  const [currentPage, setCurrentPage] = useState(1);
  const itemsPerPage = 6;

  // New Transaction entry State
  const [showLogModal, setShowLogModal] = useState(false);
  const [newTxType, setNewTxType] = useState('Project Settlement');
  const [newTxUser, setNewTxUser] = useState('USR-442');
  const [newTxOrg, setNewTxOrg] = useState('Marc0 Fabrication HQ');
  const [newTxAmount, setNewTxAmount] = useState(15000);
  const [isDeposit, setIsDeposit] = useState(true);

  // Apply filters in sequence
  const combinedSearch = (localSearch || searchQuery).toLowerCase();
  const filteredTransactions = transactions.filter((tx) => {
    // Filter 1: Tenant Organization matches dropdown
    if (tenantOrg !== 'All Tenants' && tx.tenantOrg !== tenantOrg) return false;

    // Filter 2: Search input text match
    if (combinedSearch) {
      const match =
        tx.txId.toLowerCase().includes(combinedSearch) ||
        tx.type.toLowerCase().includes(combinedSearch) ||
        tx.tenantOrg.toLowerCase().includes(combinedSearch) ||
        tx.userId.toLowerCase().includes(combinedSearch);
      if (!match) return false;
    }

    return true;
  });

  // Calculate dynamic P&L totals from filtered list
  const grossRevenue = filteredTransactions
    .filter((tx) => tx.amount > 0)
    .reduce((sum, tx) => sum + tx.amount, 0);

  const cogsMaterials = Math.abs(
    filteredTransactions
      .filter((tx) => tx.amount < 0)
      .reduce((sum, tx) => sum + tx.amount, 0)
  );

  const netMargin = grossRevenue - cogsMaterials;
  const marginPercentage = grossRevenue !== 0 ? (netMargin / grossRevenue) * 100 : 0;

  // Page split variables
  const totalPages = Math.ceil(filteredTransactions.length / itemsPerPage) || 1;
  const startIndex = (currentPage - 1) * itemsPerPage;
  const currentPageItems = filteredTransactions.slice(startIndex, startIndex + itemsPerPage);

  // Add Transaction trigger submit
  const handleAddTransaction = (e: React.FormEvent) => {
    e.preventDefault();
    if (newTxAmount <= 0) return;

    const actualAmount = isDeposit ? newTxAmount : -newTxAmount;
    const code = `TRX-${Math.floor(8800 + Math.random() * 100)}-A`;
    const formatTimestamp = new Date().toISOString().replace('T', ' ').substring(0, 19);

    const newTx: TransactionLog = {
      timestamp: formatTimestamp,
      txId: code,
      type: newTxType,
      userId: newTxUser,
      tenantOrg: newTxOrg,
      amount: actualAmount
    };

    setTransactions((prev) => [newTx, ...prev]);
    addActivity({
      text: `Logged financial ledger log ${code} [${newTxType}] totaling $${newTxAmount}`,
      user: newTxUser,
      type: isDeposit ? 'success' : 'update'
    });

    setNewTxAmount(15000);
    setShowLogModal(false);
    alert(`Ledge event ${code} registered successfully under UTC standard ledger rules.`);
  };

  // Trigger spreadsheet CSV generation downloads
  const handleExportCSV = () => {
    const headers = ['Timestamp (UTC)', 'Tx ID', 'Type', 'User ID', 'Tenant Org', 'Amount'];
    const rows = filteredTransactions.map((tx) => [
      tx.timestamp,
      tx.txId,
      tx.type,
      tx.userId,
      tx.tenantOrg,
      tx.amount
    ]);

    const csvContent =
      'data:text/csv;charset=utf-8,' +
      [headers.join(','), ...rows.map((r) => r.map(val => `"${val}"`).join(','))].join('\n');
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement('a');
    link.setAttribute('href', encodedUri);
    link.setAttribute('download', 'marc0_transactions_log.csv');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  };

  return (
    <div className="flex flex-col gap-6 w-full animate-fade-in text-left text-slate-100 font-sans">
      {/* Top Header Row with Selective Filters dropdown HUD */}
      <div className="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-4 border-b border-white/10">
        <div>
          <h2 className="text-xl md:text-2xl font-bold text-white tracking-tight font-sans">Financial Overview</h2>
          <p className="text-xs text-slate-400 mt-0.5 font-sans">
            Real-time P&L ledger summarization and immutable transaction logging records.
          </p>
        </div>

        {/* Modular Selective filters */}
        <div className="flex items-center gap-4 p-2.5 bg-white/5 border border-white/10 rounded-xl shrink-0">
          {/* Date Range Select */}
          <div className="flex flex-col gap-0.5 px-2">
            <span className="font-mono text-[9px] font-bold text-slate-400 uppercase tracking-wider">
              Date Range
            </span>
            <select
              value={dateRange}
              onChange={(e) => setDateRange(e.target.value)}
              className="bg-transparent border-none p-0 pr-6 text-xs text-slate-200 font-semibold focus:ring-0 outline-none cursor-pointer appearance-none"
            >
              <option className="bg-[#111424]" value="All Periods">All Periods</option>
              <option className="bg-[#111424]" value="Q3 2023 (Current)">Q3 2023 (Current)</option>
              <option className="bg-[#111424]" value="Q2 2023">Q2 2023</option>
              <option className="bg-[#111424]" value="YTD 2023">YTD 2023</option>
            </select>
          </div>

          <div className="w-px h-6 bg-white/10" />

          {/* Tenant Org Select */}
          <div className="flex flex-col gap-0.5 px-2">
            <span className="font-mono text-[9px] font-bold text-slate-400 uppercase tracking-wider">
              Tenant Org
            </span>
            <select
              value={tenantOrg}
              onChange={(e) => {
                setTenantOrg(e.target.value);
                setCurrentPage(1);
              }}
              className="bg-transparent border-none p-0 pr-6 text-xs text-slate-200 font-semibold focus:ring-0 outline-none cursor-pointer appearance-none"
            >
              <option className="bg-[#111424]" value="All Tenants">All Tenants</option>
              <option className="bg-[#111424]" value="Marc0 Wood & Stone">Marc0 Wood & Stone</option>
              <option className="bg-[#111424]" value="Marc0 Fabrication HQ">Marc0 Fabrication HQ</option>
              <option className="bg-[#111424]" value="Northside Stone Mill">Northside Stone Mill</option>
            </select>
          </div>
        </div>
      </div>

      {/* Dynamic P&L Calculations Cards */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        {/* Gross Revenue card */}
        <div className="glass rounded-2xl p-5 flex flex-col justify-between">
          <div className="flex items-center justify-between mb-6">
            <span className="font-mono text-[10px] font-bold text-slate-400 uppercase tracking-widest font-semibold">
              Gross Revenue
            </span>
            <span className="p-1 px-1.5 bg-indigo-500/10 border border-indigo-500/20 rounded-md text-indigo-400 hover:bg-indigo-500/20 cursor-pointer transition-all">
              <TrendingUp className="h-4 w-4" />
            </span>
          </div>
          <div>
            <h3 className="text-2xl font-bold font-mono tracking-tight text-white leading-none">
              ${grossRevenue.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}
            </h3>
            <p className="text-[10px] text-slate-400 font-mono mt-2 uppercase tracking-wide">
              {tenantOrg === 'All Tenants' ? 'All active locations summed' : `${tenantOrg} slice`}
            </p>
          </div>
        </div>

        {/* COGS (materials expense) card */}
        <div className="glass rounded-2xl p-5 flex flex-col justify-between">
          <div className="flex items-center justify-between mb-6">
            <span className="font-mono text-[10px] font-bold text-slate-400 uppercase tracking-widest font-semibold">
              Cogs (Materials)
            </span>
            <span className="p-1.5 border border-white/10 bg-white/5 text-slate-400 rounded-md">
              <Boxes className="h-4 w-4 text-slate-300" />
            </span>
          </div>
          <div>
            <h3 className="text-2xl font-bold font-mono tracking-tight text-white leading-none">
              ${cogsMaterials.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}
            </h3>
            <p className="text-[10px] text-slate-400 font-mono mt-2 uppercase tracking-wide">
              Blade tooling, stone & wood costs
            </p>
          </div>
        </div>

        {/* Net Margin profit card with distinct diagonal stripe design */}
        <div className="glass rounded-2xl p-5 flex flex-col justify-between relative overflow-hidden">
          {/* Subtle industrial stripe background pattern */}
          <div
            className="absolute inset-0 opacity-[0.015] pointer-events-none"
            style={{
              backgroundImage:
                'repeating-linear-gradient(45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff), repeating-linear-gradient(45deg, #fff 25%, #222 25%, #222 75%, #fff 75%, #fff)',
              backgroundPosition: '0 0, 10px 10px',
              backgroundSize: '20px 20px'
            }}
          />

          <div className="flex items-center justify-between mb-6 relative z-10">
            <span className="font-mono text-[10px] font-bold text-slate-400 uppercase tracking-widest font-semibold">
              Net Margin
            </span>
            <span className="p-1 bg-gradient-to-tr from-indigo-500 to-purple-500 text-white border border-white/10 rounded-md">
              <DollarSign className="h-4 w-4" />
            </span>
          </div>
          <div className="relative z-10">
            <h3 className={`text-2xl font-bold font-mono tracking-tight leading-none ${netMargin >= 0 ? 'text-emerald-400' : 'text-rose-400'}`}>
              ${netMargin.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}
            </h3>
            <p className="text-[10px] text-indigo-400 font-bold font-mono mt-2 uppercase tracking-wider">
              {marginPercentage.toFixed(1)}% margin efficiency ratio
            </p>
          </div>
        </div>
      </div>

      {/* Ledger Logs table pane */}
      <div className="glass rounded-2xl overflow-hidden flex flex-col">
        {/* Table Toolbar Header area */}
        <div className="px-5 py-4 border-b border-white/10 flex flex-col sm:flex-row justify-between items-center bg-white/5 gap-4">
          <div className="flex items-center gap-2 self-start sm:self-auto">
            <History className="h-4 w-4 text-slate-400 shrink-0 animate-pulse" />
            <h3 className="text-xs font-bold font-mono text-slate-200 tracking-wider uppercase">
              Immutable Transaction Logs Ledger
            </h3>
          </div>

          <div className="flex items-center gap-2 w-full sm:w-auto">
            {/* Quick search filter specifically for logs */}
            <div className="relative w-full sm:w-48">
              <Search className="h-3.5 w-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2" />
              <input
                type="text"
                placeholder="Search ledger..."
                value={localSearch}
                onChange={(e) => {
                  setLocalSearch(e.target.value);
                  setCurrentPage(1);
                }}
                className="w-full text-xs h-8 pl-8 pr-2 bg-white/5 border border-white/10 text-white placeholder-slate-500 rounded-xl focus:border-indigo-400 focus:outline-none"
              />
            </div>

            {/* Manual entry of transaction log */}
            <button
              onClick={() => setShowLogModal(true)}
              className="p-1 h-8 border border-white/10 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 flex items-center justify-center shrink-0 w-8 cursor-pointer transition-all"
              title="Manually record a transaction"
            >
              <Plus className="h-3.5 w-3.5" />
            </button>

            <button
              onClick={handleExportCSV}
              className="px-3 h-8 text-[10px] font-mono font-bold bg-white/5 border border-white/10 hover:bg-white/10 text-slate-300 rounded-xl flex items-center gap-1 transition-all cursor-pointer"
            >
              <Download className="h-3 w-3" />
              <span>Export CSV</span>
            </button>
          </div>
        </div>

        {/* Transaction Table contents */}
        <div className="overflow-x-auto">
          <table className="w-full text-left border-collapse">
            <thead>
              <tr className="bg-white/5 border-b border-white/10 font-mono text-[9px] font-bold text-slate-300 uppercase tracking-widest select-none">
                <th className="px-5 py-3.5 pl-5">Timestamp (UTC)</th>
                <th className="px-5 py-3.5">Tx ID</th>
                <th className="px-5 py-3.5">Type</th>
                <th className="px-5 py-3.5">User ID</th>
                <th className="px-5 py-3.5">Tenant Org</th>
                <th className="px-5 py-3.5 text-right pr-6">Amount</th>
              </tr>
            </thead>
            <tbody className="font-mono text-[10px] text-slate-300 divide-y divide-white/5">
              {currentPageItems.length === 0 ? (
                <tr>
                  <td colSpan={6} className="text-center py-12 text-slate-400">
                    No matching transaction logs found.
                  </td>
                </tr>
              ) : (
                currentPageItems.map((tx) => {
                  const isPositive = tx.amount > 0;
                  return (
                    <tr
                      key={tx.txId}
                      className="hover:bg-white/5 transition-colors group"
                    >
                      <td className="px-5 py-3.5 pl-5 text-slate-400">
                        {tx.timestamp}
                      </td>
                      <td className="px-5 py-3.5 font-bold text-white">
                        {tx.txId}
                      </td>
                      <td className="px-5 py-3.5 text-white font-sans font-medium">
                        <div className="flex items-center gap-2">
                          <div className={`w-1.5 h-1.5 rounded-full ${isPositive ? 'bg-emerald-400 animate-pulse' : 'bg-rose-400'}`} />
                          <span>{tx.type}</span>
                        </div>
                      </td>
                      <td className="px-5 py-3.5 text-slate-400 font-mono">
                        {tx.userId}
                      </td>
                      <td className="px-5 py-3.5 text-slate-300 font-sans">
                        {tx.tenantOrg}
                      </td>
                      <td className={`px-5 py-3.5 text-right font-bold pr-6 ${isPositive ? 'text-emerald-400' : 'text-slate-300'}`}>
                        {isPositive ? '+' : '-'}${Math.abs(tx.amount).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}
                      </td>
                    </tr>
                  );
                })
              )}
            </tbody>
          </table>
        </div>

        {/* Action Pagination footer logs */}
        <div className="p-3 bg-white/5 border-t border-white/10 flex justify-between items-center text-slate-400 font-mono text-[10px] uppercase tracking-wide select-none">
          <span>
            Showing {filteredTransactions.length === 0 ? 0 : startIndex + 1}-
            {Math.min(startIndex + itemsPerPage, filteredTransactions.length)} of {filteredTransactions.length} transaction entries
          </span>
          <div className="flex gap-2 items-center">
            <button
              onClick={() => setCurrentPage((p) => Math.max(p - 1, 1))}
              disabled={currentPage === 1}
              className="hover:text-white text-slate-400 disabled:opacity-30 disabled:hover:text-slate-400 px-1 hover:underline outline-none cursor-pointer"
            >
              Prev
            </button>
            <div className="w-px h-3 bg-white/10 self-center" />
            <button
              onClick={() => setCurrentPage((p) => Math.min(p + 1, totalPages))}
              disabled={currentPage === totalPages}
              className="hover:text-white text-slate-400 disabled:opacity-30 disabled:hover:text-slate-400 px-1 hover:underline outline-none cursor-pointer"
            >
              Next
            </button>
          </div>
        </div>
      </div>

      {/* MODAL: LOG NEW TRANSACTION LEDGER MANUALLY */}
      {showLogModal && (
        <div className="fixed inset-0 bg-slate-950/60 backdrop-blur-md flex items-center justify-center z-50 p-4">
          <div className="glass-heavy border border-white/12 rounded-2xl max-w-md w-full p-6 shadow-2xl relative animate-scale-up text-left">
            <button
              onClick={() => setShowLogModal(false)}
              className="absolute top-4 right-4 text-slate-400 hover:text-white cursor-pointer"
            >
              <X className="h-5 w-5" />
            </button>

            <div className="mb-4 text-left">
              <h3 className="text-sm font-bold text-white tracking-tight">
                Record Manual Transaction Entry
              </h3>
              <p className="text-xs text-slate-400 mt-0.5">
                Register an immutable financial event into shop accounts ledger logs.
              </p>
            </div>

            <form onSubmit={handleAddTransaction} className="flex flex-col gap-3.5">
              {/* Event category flow type */}
              <div className="flex flex-col gap-1 text-left">
                <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                  Flow category direction
                </label>
                <div className="grid grid-cols-2 gap-2 mt-0.5">
                  <button
                    type="button"
                    onClick={() => {
                      setIsDeposit(true);
                      setNewTxType('Project Settlement');
                    }}
                    className={`py-1.5 px-3 border rounded-xl text-[11px] font-bold font-mono text-center transition-all cursor-pointer ${
                      isDeposit
                        ? 'border-indigo-400 bg-indigo-500/15 text-indigo-300'
                        : 'border-white/10 text-slate-400 hover:bg-white/5 hover:text-slate-300'
                    }`}
                  >
                    Deposit / Gain (+)
                  </button>
                  <button
                    type="button"
                    onClick={() => {
                      setIsDeposit(false);
                      setNewTxType('Inventory Purchase');
                    }}
                    className={`py-1.5 px-3 border rounded-xl text-[11px] font-bold font-mono text-center transition-all cursor-pointer ${
                      !isDeposit
                        ? 'border-indigo-400 bg-indigo-500/15 text-indigo-300'
                        : 'border-white/10 text-slate-400 hover:bg-white/5 hover:text-slate-300'
                    }`}
                  >
                    Expense / Outflow (-)
                  </button>
                </div>
              </div>

              {/* Amount value */}
              <div className="flex flex-col gap-1 text-left">
                <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                  Cash Value (USD)
                </label>
                <input
                  type="number"
                  required
                  min={1}
                  value={newTxAmount}
                  onChange={(e) => setNewTxAmount(Number(e.target.value))}
                  className="bg-white/5 border border-white/10 rounded-xl px-2.5 py-2 text-xs text-white focus:ring-1 focus:ring-indigo-400 focus:outline-none font-mono"
                />
              </div>

              {/* Dropdown presets based on category */}
              <div className="flex flex-col gap-1 text-left">
                <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                  Classification Log Type Label
                </label>
                <select
                  value={newTxType}
                  onChange={(e) => setNewTxType(e.target.value)}
                  className="bg-white/5 border border-white/10 rounded-xl px-2.5 py-2 text-xs text-slate-300 focus:ring-1 focus:ring-indigo-400 focus:outline-none appearance-none"
                >
                  {isDeposit ? (
                    <>
                      <option className="bg-[#111424]" value="Project Settlement">Project Settlement</option>
                      <option className="bg-[#111424]" value="Client Deposit">Client Deposit</option>
                      <option className="bg-[#111424]" value="Slab Cut Offcut Yield Sale">Slab Cut Offcut Yield Sale</option>
                      <option className="bg-[#111424]" value="General Asset Injection">General Asset Injection</option>
                    </>
                  ) : (
                    <>
                      <option className="bg-[#111424]" value="Inventory Purchase">Inventory Purchase</option>
                      <option className="bg-[#111424]" value="Equipment Maintenance">Equipment Maintenance</option>
                      <option className="bg-[#111424]" value="Logistics Carrier Fee">Logistics Carrier Fee</option>
                      <option className="bg-[#111424]" value="Blade Tooling Hardware">Blade Tooling Hardware</option>
                      <option className="bg-[#111424]" value="Waterjet Service Call">Waterjet Service Call</option>
                    </>
                  )}
                </select>
              </div>

              {/* Responsible user ID */}
              <div className="grid grid-cols-2 gap-2 text-left">
                <div className="flex flex-col gap-1 text-left">
                  <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                    Responsible User Log
                  </label>
                  <input
                    type="text"
                    required
                    maxLength={10}
                    value={newTxUser}
                    onChange={(e) => setNewTxUser(e.target.value)}
                    placeholder="USR-109 or SYS-AUTO"
                    className="bg-white/5 border border-white/10 rounded-xl px-2.5 py-2 text-xs text-white focus:ring-1 focus:ring-indigo-400 focus:outline-none font-mono"
                  />
                </div>

                <div className="flex flex-col gap-1 text-left">
                  <label className="font-mono text-[9px] font-semibold text-slate-400 uppercase">
                    Tenant Office Location
                  </label>
                  <select
                    value={newTxOrg}
                    onChange={(e) => setNewTxOrg(e.target.value)}
                    className="bg-white/5 border border-white/10 rounded-xl px-2.5 py-2 text-xs text-slate-300 focus:ring-1 focus:ring-indigo-400 focus:outline-none appearance-none"
                  >
                    <option className="bg-[#111424]" value="Marc0 Wood & Stone">Marc0 Wood & Stone</option>
                    <option className="bg-[#111424]" value="Marc0 Fabrication HQ">Marc0 Fabrication HQ</option>
                    <option className="bg-[#111424]" value="Northside Stone Mill">Northside Stone Mill</option>
                  </select>
                </div>
              </div>

              {/* Controls */}
              <div className="flex justify-end gap-2 pt-3 border-t border-white/10 mt-2">
                <button
                  type="button"
                  onClick={() => setShowLogModal(false)}
                  className="px-3.5 py-2 border border-white/10 rounded-xl text-xs font-mono font-medium text-slate-400 hover:bg-white/5 cursor-pointer"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  className="px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 border border-white/10 text-white font-mono text-xs font-bold rounded-xl transition-all cursor-pointer shadow-lg"
                >
                  Commit Entry Ledger
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
