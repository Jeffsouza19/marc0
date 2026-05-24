/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import {
  Factory,
  LayoutDashboard,
  Kanban,
  Boxes,
  DollarSign,
  HelpCircle,
  LogOut,
  Menu
} from 'lucide-react';

interface SidebarProps {
  activeTab: 'dashboard' | 'projects' | 'inventory' | 'finance';
  setActiveTab: (tab: 'dashboard' | 'projects' | 'inventory' | 'finance') => void;
  mobileOpen: boolean;
  setMobileOpen: (open: boolean) => void;
}

export default function Sidebar({
  activeTab,
  setActiveTab,
  mobileOpen,
  setMobileOpen
}: SidebarProps) {
  const mainNav = [
    { id: 'dashboard', label: 'Dashboard', icon: LayoutDashboard },
    { id: 'projects', label: 'Projects', icon: Kanban },
    { id: 'inventory', label: 'Inventory', icon: Boxes },
    { id: 'finance', label: 'Finance', icon: DollarSign }
  ] as const;

  const footerNav = [
    { id: 'support', label: 'Support', icon: HelpCircle },
    { id: 'logout', label: 'Log Out', icon: LogOut }
  ] as const;

  const handleNavClick = (tabId: 'dashboard' | 'projects' | 'inventory' | 'finance') => {
    setActiveTab(tabId);
    setMobileOpen(false);
  };

  return (
    <>
      {/* Mobile Sidebar Overlay */}
      {mobileOpen && (
        <div
          className="fixed inset-0 bg-slate-950/65 backdrop-blur-sm z-40 md:hidden transition-opacity"
          onClick={() => setMobileOpen(false)}
        />
      )}

      {/* Navigation Container */}
      <nav
        className={`fixed left-0 top-0 h-screen flex flex-col p-4 bg-[#0d0f21]/45 backdrop-filter backdrop-blur-xl border-r border-white/10 text-slate-300 z-50 w-64 transition-transform duration-300 md:translate-x-0 ${
          mobileOpen ? 'translate-x-0' : '-translate-x-full'
        }`}
      >
        {/* Header Branding */}
        <div className="flex items-center gap-3 mb-8 px-2 mt-2">
          <div className="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 flex items-center justify-center border border-white/15 shadow-md">
            <Factory className="h-5 w-5 text-white" />
          </div>
          <div>
            <h1 className="text-base font-bold text-white tracking-tight">Marc0 ERP</h1>
            <p className="text-[10px] font-mono tracking-wider uppercase text-slate-400">
              Glass Edition v2.4
            </p>
          </div>
        </div>

        {/* Main Navigation Links */}
        <div className="flex flex-col gap-1 flex-1">
          {mainNav.map((item) => {
            const Icon = item.icon;
            const isActive = activeTab === item.id;
            return (
              <button
                key={item.id}
                onClick={() => handleNavClick(item.id)}
                className={`flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 text-left outline-none ${
                  isActive
                    ? 'bg-white/10 text-white border border-white/10 shadow-inner'
                    : 'text-slate-300 hover:bg-white/5 hover:text-white opacity-85'
                }`}
              >
                <Icon className={`h-4.5 w-4.5 ${isActive ? 'text-indigo-400' : 'text-slate-400'}`} />
                <span>{item.label}</span>
              </button>
            );
          })}
        </div>

        {/* Footer Links */}
        <div className="flex flex-col gap-1 pt-4 border-t border-white/10">
          {footerNav.map((item) => {
            const Icon = item.icon;
            return (
              <button
                key={item.id}
                onClick={() => {
                  if (item.id === 'logout') {
                    if (confirm('Simulate Logout from Marc0 ERP?')) {
                      alert('Goodbye! (ERP system state reset simulation)');
                      window.location.reload();
                    }
                  } else {
                    alert('Support ticket line initiated. Simulated response incoming...');
                  }
                  setMobileOpen(false);
                }}
                className="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 text-left text-slate-300 hover:bg-white/5 hover:text-white opacity-85"
              >
                <Icon className="h-4.5 w-4.5 text-slate-400" />
                <span>{item.label}</span>
              </button>
            );
          })}
        </div>
      </nav>
    </>
  );
}
