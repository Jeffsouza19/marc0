/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import { useState } from 'react';
import Sidebar from './components/Sidebar';
import Header from './components/Header';
import DashboardTab from './components/DashboardTab';
import ProjectsTab from './components/ProjectsTab';
import InventoryTab from './components/InventoryTab';
import FinanceTab from './components/FinanceTab';

import { Project, ActivityItem, TransactionLog, InventoryItem } from './types';
import {
  initialProjects,
  initialActivities,
  initialTransactions,
  initialInventory
} from './data';

export default function App() {
  // Navigation tabs layout tracking
  const [activeTab, setActiveTab] = useState<'dashboard' | 'projects' | 'inventory' | 'finance'>('dashboard');
  const [searchQuery, setSearchQuery] = useState('');
  const [mobileOpen, setMobileOpen] = useState(false);

  // Centralized synchronization states representing shop floor files
  const [projects, setProjects] = useState<Project[]>(initialProjects);
  const [activities, setActivities] = useState<ActivityItem[]>(initialActivities);
  const [inventory, setInventory] = useState<InventoryItem[]>(initialInventory);
  const [transactions, setTransactions] = useState<TransactionLog[]>(initialTransactions);

  // Helper action to prepend news in Activity Feed chronological lists
  const addActivity = (newAct: Omit<ActivityItem, 'id' | 'timeDesc'>) => {
    const actItem: ActivityItem = {
      ...newAct,
      id: `act-${Math.floor(1000 + Math.random() * 9000)}`,
      timeDesc: 'Just Now'
    };
    setActivities((prev) => [actItem, ...prev]);

    // Also increase/adjust local states if matched rules are triggered
    // E.g., if a material shortage is logged, we can flag specific things automatically
  };

  // Render proper tab container
  const renderTabContent = () => {
    switch (activeTab) {
      case 'dashboard':
        return (
          <DashboardTab
            projects={projects}
            activities={activities}
            addActivity={addActivity}
            setTab={setActiveTab}
            searchQuery={searchQuery}
          />
        );
      case 'projects':
        return (
          <ProjectsTab
            projects={projects}
            setProjects={setProjects}
            addActivity={addActivity}
            searchQuery={searchQuery}
          />
        );
      case 'inventory':
        return (
          <InventoryTab
            inventory={inventory}
            setInventory={setInventory}
            addActivity={addActivity}
            searchQuery={searchQuery}
          />
        );
      case 'finance':
        return (
          <FinanceTab
            transactions={transactions}
            setTransactions={setTransactions}
            addActivity={addActivity}
            searchQuery={searchQuery}
          />
        );
      default:
        return (
          <div className="py-20 text-center text-slate-400 font-mono">
            Tab panel structure exception. Reset state.
          </div>
        );
    }
  };

  return (
    <div className="min-h-screen flex bg-transparent antialiased text-slate-100 relative">
      {/* Background Animated Blobs */}
      <div className="mesh-bg">
        <div className="blob blob-1"></div>
        <div className="blob blob-2"></div>
      </div>

      {/* Drawer navigation sidebar panel */}
      <Sidebar
        activeTab={activeTab}
        setActiveTab={setActiveTab}
        mobileOpen={mobileOpen}
        setMobileOpen={setMobileOpen}
      />

      {/* Main app floor wrapper on desktop (offsets sidebar width) */}
      <div className="flex-1 flex flex-col min-w-0 md:ml-64 min-h-screen relative z-10">
        {/* Global header searches & admin metadata */}
        <Header
          searchQuery={searchQuery}
          setSearchQuery={setSearchQuery}
          setMobileOpen={setMobileOpen}
          activeTab={activeTab}
        />

        {/* Content sheet canvas container */}
        <main className="flex-1 p-6 max-w-[1440px] w-full mx-auto overflow-y-auto">
          {renderTabContent()}
        </main>
      </div>
    </div>
  );
}
