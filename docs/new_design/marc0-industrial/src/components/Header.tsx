/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import { Search, Bell, Settings, HelpCircle, Menu } from 'lucide-react';
import { AVATARS } from '../data';

interface HeaderProps {
  searchQuery: string;
  setSearchQuery: (query: string) => void;
  setMobileOpen: (open: boolean) => void;
  activeTab: string;
}

export default function Header({
  searchQuery,
  setSearchQuery,
  setMobileOpen,
  activeTab
}: HeaderProps) {
  // Determine search placeholder based on current context
  const getSearchPlaceholder = () => {
    switch (activeTab) {
      case 'inventory':
        return 'Search inventory SKU, name, or material category...';
      case 'finance':
        return 'Search transaction logs, tx IDs, or tenants...';
      case 'projects':
        return 'Search project names, clients, stage status...';
      default:
        return 'Search logs, IDs, or raw materials...';
    }
  };

  return (
    <header className="sticky top-0 z-30 flex justify-between items-center w-full px-6 h-16 bg-[#070913]/30 backdrop-blur-xl border-b border-white/10 shrink-0">
      {/* Left Area: Mobile Menu Trigger + Screen Indicator */}
      <div className="flex items-center gap-4">
        <button
          onClick={() => setMobileOpen(true)}
          className="md:hidden text-white hover:bg-white/10 p-2 rounded-xl transition-colors outline-none cursor-pointer"
          title="Toggle Menu"
        >
          <Menu className="h-5 w-5" />
        </button>
        <span className="text-lg font-bold text-white md:hidden">Marc0 ERP</span>
        
        {/* Desktop Global Search Bar */}
        <div className="hidden md:flex items-center bg-white/5 border border-white/10 focus-within:border-indigo-400 focus-within:ring-2 focus-within:ring-indigo-950/45 rounded-xl px-3 py-1.5 transition-all w-80">
          <Search className="h-4 w-4 text-slate-400 mr-2 shrink-0" />
          <input
            type="text"
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            placeholder={getSearchPlaceholder()}
            className="bg-transparent border-none text-xs text-white placeholder-slate-400 outline-none w-full"
          />
          {searchQuery && (
            <button
              onClick={() => setSearchQuery('')}
              className="text-xs text-slate-400 hover:text-slate-200 ml-1"
            >
              clear
            </button>
          )}
        </div>
      </div>

      {/* Right Area: System Settings, Alerts, & Admin Control */}
      <div className="flex items-center gap-2">
        {/* System Alert / Notifications */}
        <button
          onClick={() => alert('No unread alerts. Current systems running within nominal limit bounds.')}
          className="w-9 h-9 flex items-center justify-center rounded-xl text-slate-300 hover:bg-white/10 hover:text-white border border-white/5 transition-colors relative"
          title="System Notifications"
        >
          <Bell className="h-4.5 w-4.5" />
          {/* Notification Indicator Dot */}
          <span className="absolute top-2.5 right-2.5 w-1.5 h-1.5 bg-rose-500 rounded-full" />
        </button>

        {/* Global ERP Configuration */}
        <button
          onClick={() => alert('ERP system properties loaded successfully in configuration editor mode (v2.4).')}
          className="w-9 h-9 flex items-center justify-center rounded-xl text-slate-300 hover:bg-white/10 hover:text-white border border-white/5 transition-colors"
          title="ERP Settings"
        >
          <Settings className="h-4.5 w-4.5" />
        </button>

        {/* Technical Support File Log Documentation */}
        <button
          onClick={() => alert('Opening Marc0 Shop Floor v2.4 technical instruction manuals...')}
          className="w-9 h-9 flex items-center justify-center rounded-xl text-slate-300 hover:bg-white/10 hover:text-white border border-white/5 transition-colors"
          title="Manual Documentation"
        >
          <HelpCircle className="h-4.5 w-4.5" />
        </button>

        {/* Vertical divider */}
        <div className="w-px h-5 bg-white/10 mx-1 hidden sm:block" />

        {/* User profile capsule with photo */}
        <div className="flex items-center gap-2 pl-1">
          <div className="w-8 h-8 rounded-xl overflow-hidden border border-white/20 shrink-0">
            <img
              src={AVATARS.admin}
              alt="User Administrator Profile"
              referrerPolicy="no-referrer"
              className="w-full h-full object-cover"
            />
          </div>
          <div className="hidden lg:flex flex-col text-left">
            <span className="text-xs font-semibold text-white leading-tight">Admin System</span>
            <span className="text-[10px] text-slate-400 font-mono">ID: USR-442</span>
          </div>
        </div>
      </div>
    </header>
  );
}
