/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

export interface Project {
  id: string; // e.g., 'PRJ-1042'
  title: string;
  client: string; // e.g., 'Kitchen Cabinetry'
  stage: 'Measurement' | 'Design' | 'Presentation' | 'Revision' | 'Approved';
  version: string; // e.g., 'v1', 'v2', 'v3'
  dueDateDesc: string;
  overdue: boolean;
  progress: number | null; // e.g., percentage 0-100 or null if none
  currentActivity: string | null; // e.g., 'Drafting'
  assigneeAvatar?: string;
  hasHistory: boolean;
  notes?: string;
}

export interface ActivityItem {
  id: string;
  projectCode?: string;
  text: string;
  timeDesc: string;
  user: string;
  type: 'success' | 'info' | 'error' | 'update';
}

export interface TransactionLog {
  timestamp: string;
  txId: string;
  type: string;
  userId: string;
  tenantOrg: string;
  amount: number; // Positive (deposit/settlement) or Negative (expense)
}

export interface InventoryItem {
  id: string; // SKU or inventory ID
  name: string;
  materialType: string;
  dimensions: string;
  quantity: number;
  unit: string; // e.g., 'Sht', 'Slb', 'Pcs'
  unitCost: number;
  status: 'Low Stock' | 'Optimal' | 'Critical';
  category: 'Raw Materials' | 'Scraps/Offcuts';
}
