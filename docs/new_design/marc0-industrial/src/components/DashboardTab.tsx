/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import React, { useState } from 'react';
import {
  Download,
  Plus,
  Compass,
  DollarSign,
  AlertTriangle,
  Check,
  TrendingUp,
  FileText,
  AlertOctagon,
  X
} from 'lucide-react';
import { Project, ActivityItem } from '../types';

interface DashboardTabProps {
  projects: Project[];
  activities: ActivityItem[];
  addActivity: (activity: Omit<ActivityItem, 'id' | 'timeDesc'>) => void;
  setTab: (tab: 'dashboard' | 'projects' | 'inventory' | 'finance') => void;
  searchQuery: string;
}

export default function DashboardTab({
  projects,
  activities,
  addActivity,
  setTab,
  searchQuery
}: DashboardTabProps) {
  const [showOrderModal, setShowOrderModal] = useState(false);
  const [orderText, setOrderText] = useState('');
  const [orderProduct, setOrderProduct] = useState('PRJ-1042');
  const [orderUser, setOrderUser] = useState('Sarah J.');
  const [orderType, setOrderType] = useState<'success' | 'info' | 'error' | 'update'>('info');

  // Filter activities based on search query if any
  const filteredActivities = activities.filter((act) => {
    if (!searchQuery) return true;
    const query = searchQuery.toLowerCase();
    return (
      act.text.toLowerCase().includes(query) ||
      (act.projectCode && act.projectCode.toLowerCase().includes(query)) ||
      act.user.toLowerCase().includes(query)
    );
  });

  // Calculate stats dynamically
  const activeCount = projects.length;
  const overdueCount = projects.filter((p) => p.overdue).length;

  // Handle Form Submission of New Work Order
  const handleCreateWorkOrder = (e: React.FormEvent) => {
    e.preventDefault();
    if (!orderText.trim()) return;

    addActivity({
      projectCode: orderProduct || undefined,
      text: orderText.trim(),
      user: orderUser,
      type: orderType
    });

    setOrderText('');
    setShowOrderModal(false);
    alert('Work Order compiled successfully! Appended to shop floor logs.');
  };

  // Static chart data with weekly unit production totals
  const chartWeeks = [
    { label: 'W1', value: 40, color: 'bg-slate-200' },
    { label: 'W2', value: 65, color: 'bg-[#006780]' },
    { label: 'W3', value: 45, color: 'bg-slate-200' },
    { label: 'W4', value: 80, color: 'bg-[#006780]' },
    { label: 'W5', value: 55, color: 'bg-slate-200' },
    { label: 'W6', value: 90, color: 'bg-[#006780]' },
    { label: 'W7', value: 70, color: 'bg-slate-200' }
  ];

  const handleExportCSV = () => {
    const headers = ['Timestamp', 'Project', 'Log Text', 'Author', 'Category'];
    const rows = activities.map((a) => [
      'Just Now',
      a.projectCode || 'N/A',
      a.text,
      a.user,
      a.type
    ]);
    const csvContent =
      'data:text/csv;charset=utf-8,' +
      [headers.join(','), ...rows.map((r) => r.map(val => `"${val}"`).join(','))].join('\n');
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement('a');
    link.setAttribute('href', encodedUri);
    link.setAttribute('download', 'marc0_activities_report.csv');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  };

  return (
    <div className="flex flex-col gap-6 w-full animate-fade-in text-slate-100">
      {/* Tab Sub-Header Actions */}
      <div className="flex justify-between items-end pb-4 border-b border-white/10">
        <div>
          <p className="text-[10px] font-mono font-medium text-slate-400 uppercase tracking-wider mb-1">
            Overview
          </p>
          <h2 className="text-2xl md:text-3xl font-bold text-white tracking-tight">
            Executive Dashboard
          </h2>
        </div>
        <div className="hidden md:flex items-center gap-3">
          <button
            onClick={handleExportCSV}
            className="flex items-center gap-1.5 px-3.5 py-2 border border-white/10 rounded-xl text-slate-200 hover:bg-white/10 bg-white/5 backdrop-blur-md transition-all font-mono text-xs font-semibold cursor-pointer"
          >
            <Download className="h-4 w-4 text-slate-300" />
            <span>Export Report</span>
          </button>
          <button
            onClick={() => setShowOrderModal(true)}
            className="flex items-center gap-1.5 px-4 py-2 bg-gradient-to-tr from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white rounded-xl transition-all font-mono text-xs font-bold shadow-lg border border-white/15 cursor-pointer"
          >
            <Plus className="h-4 w-4 text-white animate-pulse" />
            <span>New Work Order</span>
          </button>
        </div>
      </div>

      {/* KPI Info Bento Panels */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        {/* Metric 1: Active Projects */}
        <div
          onClick={() => setTab('projects')}
          className="glass glass-interactive rounded-2xl p-5 flex flex-col justify-between cursor-pointer group"
        >
          <div className="flex justify-between items-start mb-6">
            <div className="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center border border-white/10">
              <Compass className="h-4.5 w-4.5 text-indigo-300" />
            </div>
            <span className="flex items-center gap-1 font-mono text-[10px] text-indigo-300 bg-indigo-500/10 border border-indigo-500/20 px-2 py-1 rounded-lg font-bold">
              <TrendingUp className="h-3.5 w-3.5" />
              <span>+12%</span>
            </span>
          </div>
          <div>
            <h3 className="text-3xl font-bold text-white tracking-tight mb-0.5">
              {activeCount}
            </h3>
            <p className="font-mono text-[11px] font-medium text-slate-400">
              Total Active Projects
            </p>
          </div>
        </div>

        {/* Metric 2: Monthly Financial Bounds */}
        <div
          onClick={() => setTab('finance')}
          className="glass glass-interactive rounded-2xl p-5 flex flex-col justify-between cursor-pointer group"
        >
          <div className="flex justify-between items-start mb-6">
            <div className="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center border border-white/10">
              <DollarSign className="h-4.5 w-4.5 text-indigo-300" />
            </div>
            <span className="flex items-center gap-1 font-mono text-[10px] text-indigo-300 bg-indigo-500/10 border border-indigo-500/20 px-2 py-1 rounded-lg font-bold">
              <TrendingUp className="h-3.5 w-3.5" />
              <span>+4.2%</span>
            </span>
          </div>
          <div>
            <h3 className="text-3xl font-bold text-white tracking-tight mb-0.5">$1.2M</h3>
            <p className="font-mono text-[11px] font-medium text-slate-400">Monthly Revenue</p>
          </div>
        </div>

        {/* Metric 3: System Warning Stock Indicators */}
        <div
          onClick={() => setTab('inventory')}
          className="glass glass-interactive rounded-2xl p-5 flex flex-col justify-between cursor-pointer"
        >
          <div className="flex justify-between items-start mb-4">
            <div className="w-8 h-8 rounded-xl bg-rose-500/10 flex items-center justify-center border border-rose-500/20">
              <AlertTriangle className="h-4.5 w-4.5 text-rose-400 animate-pulse" />
            </div>
            <span className="font-mono text-[10px] text-rose-300 bg-rose-500/10 border border-rose-500/20 px-2 py-0.5 rounded-lg font-semibold uppercase tracking-wider">
              Action Required
            </span>
          </div>
          <div>
            <div className="flex items-baseline gap-1.5 mb-1">
              <h3 className="text-3xl font-bold text-rose-400 tracking-tight">14</h3>
              <span className="text-xs text-slate-400 font-medium">Items Flagged</span>
            </div>
            <p className="font-mono text-[11px] font-medium text-slate-400 mb-4">
              Low Stock Alert Inventory Limits
            </p>
            {/* Split Breakdown */}
            <div className="flex gap-4 border-t border-white/10 pt-3">
              <div className="flex-1">
                <p className="font-mono text-[10px] text-slate-400 leading-tight">Materials</p>
                <p className="text-base font-bold text-white">9</p>
              </div>
              <div className="w-px bg-white/10 self-stretch" />
              <div className="flex-1">
                <p className="font-mono text-[10px] text-slate-400 leading-tight">Scraps</p>
                <p className="text-base font-bold text-white">5</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Main Layout Area: Graphic Chart + Activity */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-5">
        {/* Production Output Graphics Panel */}
        <div className="col-span-1 lg:col-span-8 glass rounded-2xl p-5 flex flex-col min-h-[380px]">
          <div className="flex justify-between items-center mb-6 pb-2 border-b border-white/10">
            <h3 className="text-sm font-bold text-white tracking-tight">Production Output</h3>
            <span className="font-mono text-[11px] text-slate-400 uppercase tracking-widest font-semibold">
              Last 30 Days
            </span>
          </div>

          {/* Graphical Bar Container */}
          <div className="flex-1 flex items-end justify-between gap-2.5 h-48 px-1">
            {chartWeeks.map((week, idx) => (
              <div
                key={week.label}
                className="flex-grow flex flex-col items-center group relative cursor-pointer"
              >
                {/* Float-over Tooltip HUD */}
                <div className="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 bg-slate-950/90 text-white font-mono text-[10px] px-2.5 py-1.5 rounded-xl opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity duration-150 border border-white/15 backdrop-blur-md shadow-2xl whitespace-nowrap z-10">
                  <span className="font-semibold text-cyan-300">Week {idx + 1}: </span>
                  <span>{week.value} units</span>
                  <div className="w-1.5 h-1.5 bg-slate-950 border-r border-b border-white/15 rotate-45 absolute top-full left-1/2 -translate-x-1/2 -translate-y-1" />
                </div>

                {/* Vertical Bar Cylinder */}
                <div className="w-full bg-white/5 border border-white/5 rounded-t-xl relative overflow-hidden h-40 flex items-end">
                  <div
                    className={`w-full ${
                      week.color === 'bg-[#006780]' 
                        ? 'bg-gradient-to-t from-indigo-500 to-cyan-400' 
                        : 'bg-white/10'
                    } rounded-t-lg hover:brightness-125 transition-all duration-300 origin-bottom`}
                    style={{
                      height: `${week.value}%`,
                      animationDelay: `${idx * 100}ms`
                    }}
                  />
                </div>

                {/* Label Ticker */}
                <span className="font-mono text-[10px] font-bold text-slate-400 mt-2">
                  {week.label}
                </span>
              </div>
            ))}
          </div>
        </div>

        {/* Recent Activity Log Feeds Panel */}
        <div className="col-span-1 lg:col-span-4 glass rounded-2xl flex flex-col h-[380px]">
          <div className="p-4 border-b border-white/10 flex justify-between items-center bg-white/5 rounded-t-2xl">
            <h3 className="text-sm font-bold text-white tracking-tight">Recent Activity</h3>
            <span className="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-lg shadow-emerald-400/40 animate-pulse" title="System Live" />
          </div>

          {/* Event Stream List */}
          <div className="flex-1 overflow-y-auto p-4 flex flex-col gap-4 custom-scrollbar">
            {filteredActivities.length === 0 ? (
              <div className="flex-1 flex flex-col items-center justify-center text-center opacity-60 py-10">
                <AlertOctagon className="h-8 w-8 text-slate-400 mb-2" />
                <p className="text-xs text-slate-500">No logs found matching filter criteria.</p>
              </div>
            ) : (
              filteredActivities.map((act, idx) => {
                const isLast = idx === filteredActivities.length - 1;
                return (
                  <div key={act.id} className="flex gap-3 relative">
                    {/* Vertical connecting line */}
                    {!isLast && (
                      <div className="absolute left-[11px] top-6 bottom-[-20px] w-px bg-white/10" />
                    )}

                    {/* Left icon node */}
                    <div className="relative z-10 shrink-0">
                      {act.type === 'success' && (
                        <div className="w-5.5 h-5.5 rounded-full bg-emerald-500/10 border border-emerald-500/40 flex items-center justify-center">
                          <Check className="h-3 w-3 text-emerald-400" />
                        </div>
                      )}
                      {act.type === 'error' && (
                        <div className="w-5.5 h-5.5 rounded-full bg-rose-500/10 border border-rose-500/40 flex items-center justify-center">
                          <AlertTriangle className="h-3 w-3 text-rose-400" />
                        </div>
                      )}
                      {act.type === 'update' && (
                        <div className="w-5.5 h-5.5 rounded-full bg-blue-500/10 border border-blue-500/40 flex items-center justify-center">
                          <FileText className="h-3 w-3 text-blue-400" />
                        </div>
                      )}
                      {act.type === 'info' && (
                        <div className="w-5.5 h-5.5 rounded-full bg-white/5 border border-white/10 flex items-center justify-center">
                          <div className="w-1.5 h-1.5 rounded-full bg-slate-300" />
                        </div>
                      )}
                    </div>

                    {/* Event item text */}
                    <div className="flex-1 text-left">
                      <p className="text-xs text-slate-200 leading-tight font-medium">
                        {act.projectCode ? (
                          <>
                            <span className="font-bold font-mono text-indigo-300 hover:text-indigo-200 cursor-pointer">
                              {act.projectCode}
                            </span>{' '}
                            {act.text.replace(act.projectCode, '')}
                          </>
                        ) : (
                          act.text
                        )}
                      </p>
                      <p className="font-mono text-[9px] text-slate-400 mt-1">
                        {act.timeDesc} • {act.user}
                      </p>
                    </div>
                  </div>
                );
              })
            )}
          </div>

          {/* Quick interactive trigger to switch to projects logs */}
          <div className="p-3 border-t border-white/10 text-center bg-white/5 rounded-b-2xl">
            <button
              onClick={() => {
                alert('Detailed Activity Timeline initialized representing shop floor stations.');
                setTab('projects');
              }}
              className="font-mono text-[10px] font-bold text-indigo-300 hover:text-indigo-200 transition-colors uppercase tracking-wider cursor-pointer"
            >
              View Board Workflows
            </button>
          </div>
        </div>
      </div>

      {/* NEW WORK ORDER CREATION MODAL */}
      {showOrderModal && (
        <div className="fixed inset-0 bg-slate-950/60 backdrop-blur-md flex items-center justify-center z-50 animate-fade-in p-4">
          <div className="glass-heavy border border-white/12 rounded-2xl max-w-md w-full p-6 shadow-2xl relative animate-scale-up text-left">
            {/* Close Button Button */}
            <button
              onClick={() => setShowOrderModal(false)}
              className="absolute top-4 right-4 text-slate-400 hover:text-white transition-colors cursor-pointer"
            >
              <X className="h-5 w-5" />
            </button>

            {/* Header Content */}
            <div className="mb-4">
              <h3 className="text-base font-bold text-white tracking-tight">
                Schedule New Work Order
              </h3>
              <p className="text-xs text-slate-400">
                Register tasks to active shop floor operators and log status.
              </p>
            </div>

            {/* Creation Form body */}
            <form onSubmit={handleCreateWorkOrder} className="flex flex-col gap-4">
              {/* Product Identifier */}
              <div className="flex flex-col gap-1 text-left">
                <label className="font-mono text-[10px] font-semibold text-slate-400 uppercase">
                  Project reference
                </label>
                <select
                  value={orderProduct}
                  onChange={(e) => setOrderProduct(e.target.value)}
                  className="bg-white/5 border border-white/10 rounded-xl px-3 py-2.5 text-xs text-slate-300 focus:ring-1 focus:ring-indigo-400 focus:outline-none appearance-none"
                >
                  <option className="bg-[#111424]" value="">None (General Maintenance alert)</option>
                  {projects.map((p) => (
                    <option className="bg-[#111424]" key={p.id} value={p.id}>
                      {p.id} - {p.title}
                    </option>
                  ))}
                </select>
              </div>

              {/* Work Log Description text */}
              <div className="flex flex-col gap-1 text-left">
                <label className="font-mono text-[10px] font-semibold text-slate-400 uppercase">
                  Log Text Instructions
                </label>
                <input
                  type="text"
                  required
                  placeholder="e.g. Dimensions review passed or CNC router updated"
                  value={orderText}
                  onChange={(e) => setOrderText(e.target.value)}
                  className="bg-white/5 border border-white/10 rounded-xl px-3 py-2.5 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none"
                />
              </div>

              {/* Executor Selector */}
              <div className="flex flex-col gap-1 text-left">
                <label className="font-mono text-[10px] font-semibold text-slate-400 uppercase">
                  Responsible operator
                </label>
                <input
                  type="text"
                  placeholder="e.g. Mike T., Sarah J., System"
                  value={orderUser}
                  onChange={(e) => setOrderUser(e.target.value)}
                  className="bg-white/5 border border-white/10 rounded-xl px-3 py-2.5 text-xs text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-400 focus:outline-none"
                  required
                />
              </div>

              {/* Action alert Level Type */}
              <div className="flex flex-col gap-1 text-left">
                <label className="font-mono text-[10px] font-semibold text-slate-400 uppercase">
                  Log Category indicator
                </label>
                <div className="grid grid-cols-4 gap-1.5 mt-1">
                  {(['info', 'success', 'update', 'error'] as const).map((t) => (
                    <button
                      key={t}
                      type="button"
                      onClick={() => setOrderType(t)}
                      className={`py-1.5 px-1 border rounded-xl text-[10px] uppercase font-mono tracking-wider transition-all cursor-pointer ${
                        orderType === t
                          ? 'border-indigo-400 bg-indigo-500/15 text-indigo-300 font-bold'
                          : 'border-white/10 text-slate-400 hover:bg-white/5'
                      }`}
                    >
                      {t}
                    </button>
                  ))}
                </div>
              </div>

              {/* Submit triggers */}
              <div className="flex justify-end gap-2 pt-3 border-t border-white/10 mt-2">
                <button
                  type="button"
                  onClick={() => setShowOrderModal(false)}
                  className="px-3.5 py-2 border border-white/10 rounded-xl text-xs font-mono font-medium text-slate-400 hover:bg-white/5 cursor-pointer"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  className="px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 border border-white/10 text-white font-mono text-xs font-bold rounded-xl transition-all cursor-pointer shadow-lg"
                >
                  Confirm dispatch
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
